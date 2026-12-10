#!/usr/bin/env python3
"""Convert the MySQL dump in ../database into a SQLite mirror used by the preview harness.

This is a development convenience only – production runs on MySQL/MariaDB.
"""
import os
import re
import sqlite3
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DUMP = os.path.join(ROOT, "database", "kjohnpipla.sql")
MIGRATIONS = os.path.join(ROOT, "database", "upgrade-cms-2026.sql")
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "data", "kjps.sqlite")


def split_statements(sql):
    """Split a MySQL dump into statements, respecting quotes and comments."""
    statements, buf = [], []
    i, n = 0, len(sql)
    quote = None
    while i < n:
        ch = sql[i]
        if quote:
            buf.append(ch)
            if ch == "\\" and i + 1 < n:
                buf.append(sql[i + 1])
                i += 2
                continue
            if ch == quote:
                quote = None
            i += 1
            continue
        if ch == "-" and sql.startswith("--", i):
            j = sql.find("\n", i)
            i = n if j == -1 else j + 1
            continue
        if ch == "#" :
            j = sql.find("\n", i)
            i = n if j == -1 else j + 1
            continue
        if ch in "'\"":
            quote = ch
            buf.append(ch)
            i += 1
            continue
        if ch == ";":
            statements.append("".join(buf).strip())
            buf = []
            i += 1
            continue
        buf.append(ch)
        i += 1
    tail = "".join(buf).strip()
    if tail:
        statements.append(tail)
    return statements


TYPE_MAP = [
    (r"^(bigint|int|integer|smallint|tinyint|mediumint|bit)\b", "INTEGER"),
    (r"^(decimal|numeric|double|float|real)\b", "REAL"),
    (r"^(blob|longblob|mediumblob|tinyblob|binary|varbinary)\b", "BLOB"),
    (r"^(char|varchar|text|tinytext|mediumtext|longtext|enum|set|json|date|datetime|timestamp|time|year)\b", "TEXT"),
]


def map_type(mysql_type):
    t = mysql_type.strip().lower()
    for pattern, replacement in TYPE_MAP:
        if re.match(pattern, t):
            return replacement
    return "TEXT"


def unescape_mysql(value):
    value = value.replace("\\'", "''").replace('\\"', '"')
    value = value.replace("\\\\", "\\")
    value = value.replace("\\n", "\n").replace("\\r", "\r").replace("\\t", "\t")
    return value


def convert_create(stmt, pks=None):
    m = re.match(r"CREATE TABLE (?:IF NOT EXISTS )?`?([A-Za-z0-9_-]+)`?", stmt, re.I | re.S)
    if not m:
        return None
    table = m.group(1)
    body_start = stmt.find("(")
    # find the matching closing paren for the column list
    depth, body_end = 0, None
    for idx in range(body_start, len(stmt)):
        if stmt[idx] == "(":
            depth += 1
        elif stmt[idx] == ")":
            depth -= 1
            if depth == 0:
                body_end = idx
                break
    if body_end is None:
        return None
    body = stmt[body_start + 1:body_end]

    # split top-level commas
    parts, buf, depth, quote = [], [], 0, None
    for ch in body:
        if quote:
            buf.append(ch)
            if ch == quote:
                quote = None
            continue
        if ch in "'\"":
            quote = ch
            buf.append(ch)
            continue
        if ch == "(":
            depth += 1
        elif ch == ")":
            depth -= 1
        if ch == "," and depth == 0:
            parts.append("".join(buf).strip())
            buf = []
            continue
        buf.append(ch)
    if "".join(buf).strip():
        parts.append("".join(buf).strip())

    cols, primary = [], None
    for part in parts:
        low = part.lower()
        if re.match(r"^(primary|key|unique|index|constraint|fulltext|spatial)\b", low):
            pm = re.match(r"PRIMARY KEY\s*\(([^)]+)\)", part, re.I)
            if pm:
                primary = [c.strip().strip("`") for c in pm.group(1).split(",")]
            continue
        cm = re.match(r"`([^`]+)`\s+([A-Za-z]+)(\([^)]*\))?(.*)$", part, re.S)
        if not cm:
            cm2 = re.match(r"([A-Za-z0-9_]+)\s+([A-Za-z]+)(\([^)]*\))?(.*)$", part, re.S)
            if not cm2:
                continue
            name, ctype, args, extra = cm2.groups()
        else:
            name, ctype, args, extra = cm.groups()
        extra = (extra or "").lower()
        sql_type = map_type(ctype)
        col = f'"{name}" {sql_type}'
        if "auto_increment" in extra:
            col = f'"{name}" INTEGER PRIMARY KEY AUTOINCREMENT'
        elif "not null" in extra and sql_type != "INTEGER":
            col += " NOT NULL"
        default_m = re.search(r"DEFAULT\s+('(?:[^']|'')*'|[\w.()\-]+)", extra, re.I)
        if default_m and "auto_increment" not in extra:
            value = default_m.group(1)
            if value.upper() in ("NULL",):
                pass
            elif value.upper() == "CURRENT_TIMESTAMP":
                col += " DEFAULT CURRENT_TIMESTAMP"
            else:
                col += f" DEFAULT {value}"
        cols.append(col)

    if not primary and pks:
        key = re.match(r"CREATE TABLE (?:IF NOT EXISTS )?`?([A-Za-z0-9_-]+)`?", stmt, re.I | re.S)
        if key and key.group(1) in pks:
            primary = pks[key.group(1)]
    if primary and not any("PRIMARY KEY AUTOINCREMENT" in c for c in cols):
        if len(primary) == 1:
            # SQLite only auto-increments an INTEGER PRIMARY KEY declared inline.
            key = primary[0]
            for i, col in enumerate(cols):
                if col.startswith(f'"{key}"'):
                    cols[i] = f'"{key}" INTEGER PRIMARY KEY AUTOINCREMENT'
                    break
            else:
                cols.append("PRIMARY KEY (" + ", ".join(f'"{c}"' for c in primary) + ")")
        else:
            cols.append("PRIMARY KEY (" + ", ".join(f'"{c}"' for c in primary) + ")")

    return f'CREATE TABLE IF NOT EXISTS "{table}" (\n  ' + ",\n  ".join(cols) + "\n)"


def convert_insert(stmt):
    stmt = re.sub(r"\s*ON DUPLICATE KEY UPDATE.*$", "", stmt, flags=re.I | re.S)
    # MySQL uses backslash escapes, SQLite uses doubled quotes.
    out, i, n, quote = [], 0, len(stmt), None
    while i < n:
        ch = stmt[i]
        if quote:
            if ch == "\\" and i + 1 < n:
                nxt = stmt[i + 1]
                out.append({"n": "\n", "r": "\r", "t": "\t", "0": ""}.get(nxt, nxt))
                i += 2
                continue
            out.append(ch)
            i += 1
            continue
        if ch in "'\"":
            quote = ch
            out.append(ch)
        else:
            out.append(ch)
        i += 1
    return "".join(out)


def main():
    with open(DUMP, encoding="utf-8", errors="replace") as fh:
        sql = fh.read()
    os.makedirs(os.path.dirname(OUT), exist_ok=True)
    if os.path.exists(OUT):
        os.remove(OUT)
    db = sqlite3.connect(OUT)
    db.execute("PRAGMA foreign_keys=OFF")
    statements = split_statements(sql)
    # phpMyAdmin dumps declare keys in separate ALTER TABLE statements.
    pks = {}
    for stmt in statements:
        m = re.match(r"ALTER TABLE\s+`?([\w-]+)`?\s+ADD\s+PRIMARY KEY\s*\(([^)]+)\)", stmt.strip(), re.I)
        if m:
            pks[m.group(1)] = [c.strip().strip("`") for c in m.group(2).split(",")]
        auto = re.match(r"ALTER TABLE\s+`?([\w-]+)`?\s+MODIFY\s+`?(\w+)`?[^;]*AUTO_INCREMENT", stmt.strip(), re.I | re.S)
        if auto and auto.group(1) not in pks:
            pks[auto.group(1)] = [auto.group(2)]
    ok, skipped, errors = 0, 0, []
    for stmt in statements:
        s = stmt.strip()
        if not s or s.startswith("/*!") or s.startswith("--"):
            continue
        upper = s.upper()
        try:
            if upper.startswith("CREATE TABLE"):
                converted = convert_create(s, pks)
                if not converted:
                    skipped += 1
                    continue
                converted = converted.replace("CREATE TABLE", "CREATE TABLE", 1)
                db.execute(re.sub(r"^CREATE TABLE IF NOT EXISTS", "CREATE TABLE", converted, flags=re.I))
                ok += 1
            elif upper.startswith("INSERT"):
                db.execute(convert_insert(s))
                ok += 1
            elif upper.startswith(("SET ", "LOCK ", "UNLOCK", "START TRANSACTION", "COMMIT", "ALTER TABLE", "/*!")):
                skipped += 1
            elif upper.startswith("DROP TABLE"):
                db.execute(re.sub(r"^DROP TABLE IF EXISTS", "DROP TABLE IF EXISTS", s, flags=re.I))
                ok += 1
            else:
                skipped += 1
        except Exception as exc:  # noqa: BLE001
            errors.append(f"{s[:90]!r}: {exc}")
    # Apply the production upgrade script (it is written in portable SQL apart
    # from ENGINE/CHARSET suffixes, which SQLite ignores once stripped).
    if os.path.exists(MIGRATIONS):
        with open(MIGRATIONS, encoding="utf-8") as fh:
            migration_sql = fh.read()
        applied = 0
        for stmt in split_statements(migration_sql):
            stmt = stmt.strip()
            if not stmt or stmt.startswith("--"):
                continue
            stmt = re.sub(r"ENGINE=\w+ DEFAULT CHARSET=\w+", "", stmt, flags=re.I)
            # New tables from the CMS migration keep their MySQL definition
            # (including AUTO_INCREMENT) — convert them properly so SQLite
            # assigns integer primary keys.
            if re.match(r"^CREATE TABLE", stmt, re.I):
                converted = convert_create(stmt, pks)
                if converted:
                    try:
                        db.execute(re.sub(r"^CREATE TABLE IF NOT EXISTS", "CREATE TABLE", converted, flags=re.I))
                        applied += 1
                        continue
                    except Exception as exc:  # noqa: BLE001
                        errors.append(f"migration {stmt[:60]!r}: {exc}")
            stmt = re.sub(r"\bTINYINT\(1\)", "INTEGER", stmt, flags=re.I)
            stmt = re.sub(r"\bDATETIME\b", "TEXT", stmt, flags=re.I)
            stmt = re.sub(r"\bVARCHAR\(\d+\)", "TEXT", stmt, flags=re.I)
            stmt = re.sub(r"\bINT NOT NULL AUTO_INCREMENT", "INTEGER", stmt, flags=re.I)
            lines = [ln for ln in stmt.splitlines() if not re.match(r"\s*(KEY|UNIQUE KEY|PRIMARY KEY|CONSTRAINT|INDEX|FULLTEXT)\b", ln, re.I)]
            stmt = "\n".join(lines)
            stmt = re.sub(r",(\s*\))", r"\1", stmt)
            stmt = re.sub(r"\bAUTO_INCREMENT\b", "", stmt, flags=re.I)
            stmt = re.sub(r"CREATE INDEX (\w+) ON", r"CREATE INDEX IF NOT EXISTS \1 ON", stmt, flags=re.I)
            try:
                if re.match(r"^ALTER TABLE", stmt, re.I):
                    table = re.search(r"ALTER TABLE\s+`?(\w+)`?", stmt).group(1)
                    existing = {r[1] for r in db.execute(f'PRAGMA table_info("{table}")')}
                    col = re.search(r"ADD COLUMN\s+`?(\w+)`?", stmt)
                    if col and col.group(1) in existing:
                        continue
                db.execute(stmt)
                applied += 1
            except Exception as exc:  # noqa: BLE001
                errors.append(f"migration {stmt[:60]!r}: {exc}")
        print(f"Migrations applied: {applied}")

    # Mark this checkout as running on the SQLite mirror (see include/db.php).
    marker = os.path.join(os.path.dirname(OUT), ".sqlite-mode")
    with open(marker, "w", encoding="utf-8") as fh:
        fh.write("preview")

    db.commit()
    tables = [r[0] for r in db.execute("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")]
    rows = sum(db.execute(f'SELECT COUNT(*) FROM "{t}"').fetchone()[0] for t in tables)
    db.close()
    print(f"OK: {ok} statements, {skipped} skipped, {len(tables)} tables, {rows} rows")
    if errors:
        print("Errors:")
        for err in errors[:10]:
            print(" -", err)
    print("Wrote", OUT)


if __name__ == "__main__":
    main()
