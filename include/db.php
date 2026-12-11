<?php
/**
 * KJPS database layer.
 *
 * One small API used across the site and the CMS:
 *   db_query(), db_fetch_assoc(), db_fetch_array(), db_fetch_row(),
 *   db_num_rows(), db_num_fields(), db_error(), db_errno(), db_escape(),
 *   db_insert_id(), db_affected_rows(), db_close(), db_transaction()
 *
 * Production runs on MySQL/MariaDB through mysqli (the hosting stack the
 * school already uses). The preview harness configured in /preview can opt
 * into a SQLite mirror with KJPS_DB_DRIVER=sqlite, which keeps local
 * development and automated screenshots possible without a MySQL server.
 */

if (defined('KJPS_DB_LOADED')) {
    return;
}
define('KJPS_DB_LOADED', true);

final class KJPS_Result
{
    /** @var array<int, array<string, mixed>> */
    public $rows = array();
    public $position = 0;
    public $affected_rows = 0;
    public $insert_id = 0;
    public $num_fields = 0;

    public function __construct(array $rows = array())
    {
        $this->rows = $rows;
        $this->num_fields = $rows ? count($rows[0]) : 0;
    }
}

final class KJPS_DB
{
    public $driver;
    public $link = null;
    public $error = '';
    public $errno = 0;
    private $pdo = null;

    public function __construct($driver, array $dsn)
    {
        $this->driver = $driver;
        if ($driver === 'sqlite') {
            $path = isset($dsn['path']) ? $dsn['path'] : ':memory:';
            if ($path !== ':memory:') {
                $dir = dirname($path);
                if (!is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }
            }
            try {
                $this->pdo = new PDO('sqlite:' . $path);
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->pdo->exec('PRAGMA journal_mode = WAL');
                $this->pdo->exec('PRAGMA foreign_keys = OFF');
            } catch (Exception $e) {
                $this->fail($e->getMessage());
            }
            return;
        }

        // mysqli keeps compatibility with the school's existing hosting.
        if (!function_exists('mysqli_connect')) {
            $this->fail('The mysqli extension is not available on this server.');
            return;
        }
        mysqli_report(MYSQLI_REPORT_OFF);
        $link = @mysqli_connect(
            $dsn['host'],
            $dsn['user'],
            $dsn['pass'],
            $dsn['name'],
            isset($dsn['port']) ? (int) $dsn['port'] : 3306
        );
        if (!$link) {
            $this->fail(mysqli_connect_error() ?: 'Database connection failed.');
            return;
        }
        $this->link = $link;
        @mysqli_set_charset($link, 'utf8mb4');
    }

    public function connect_error()
    {
        return $this->error !== '' ? $this->error : null;
    }

    private function fail($message)
    {
        $this->error = $message;
        $this->errno = 1;
        error_log('[KJPS DB] ' . $message);
    }

    /**
     * Run a statement. Pass values positionally to use a prepared statement.
     *
     * @return KJPS_Result|false
     */
    public function query($sql, array $params = array())
    {
        $sql = trim($sql);
        if ($sql === '') {
            return false;
        }
        $sql = $this->translate($sql);

        if ($this->driver === 'sqlite') {
            return $this->querySqlite($sql, $params);
        }
        return $this->queryMysql($sql, $params);
    }

    private function queryMysql($sql, array $params)
    {
        if (!$this->link) {
            return false;
        }
        if ($params) {
            $stmt = @mysqli_prepare($this->link, $sql);
            if (!$stmt) {
                $this->fail(mysqli_error($this->link) . ' -- ' . $sql);
                return false;
            }
            $types = '';
            foreach ($params as $value) {
                if (is_int($value) || is_bool($value)) {
                    $types .= 'i';
                } elseif (is_float($value)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
            }
            $bind = array($stmt, $types);
            foreach (array_keys($params) as $i) {
                $bind[] = &$params[$i];
            }
            call_user_func_array('mysqli_stmt_bind_param', $bind);
            if (!@mysqli_stmt_execute($stmt)) {
                $this->fail(mysqli_stmt_error($stmt) . ' -- ' . $sql);
                mysqli_stmt_close($stmt);
                return false;
            }
            $raw = mysqli_stmt_get_result($stmt);
            $result = new KJPS_Result();
            if ($raw instanceof mysqli_result) {
                $result->rows = $this->fetchAllMysql($raw);
                $result->num_fields = (int) db_num_fields($raw);
                mysqli_free_result($raw);
            }
            $result->affected_rows = (int) mysqli_stmt_affected_rows($stmt);
            $result->insert_id = (int) mysqli_stmt_insert_id($stmt);
            mysqli_stmt_close($stmt);
            return $result;
        }

        $raw = @mysqli_query($this->link, $sql);
        if ($raw === false) {
            $this->fail(mysqli_error($this->link) . ' -- ' . $sql);
            return false;
        }
        $result = new KJPS_Result();
        if ($raw instanceof mysqli_result) {
            $result->rows = $this->fetchAllMysql($raw);
            $result->num_fields = (int) db_num_fields($raw);
            mysqli_free_result($raw);
        } else {
            $result->affected_rows = (int) mysqli_affected_rows($this->link);
            $result->insert_id = (int) mysqli_insert_id($this->link);
        }
        return $result;
    }

    private function fetchAllMysql($raw)
    {
        $rows = array();
        while ($row = mysqli_fetch_assoc($raw)) {
            $rows[] = $row;
        }
        return $rows;
    }

    private function querySqlite($sql, array $params)
    {
        if (!$this->pdo) {
            return false;
        }
        try {
            $stmt = $this->pdo->prepare($sql);
            if (!$stmt) {
                return false;
            }
            $stmt->execute(array_values($params));
            $result = new KJPS_Result();
            if (preg_match('/^\s*(select|pragma|with|show|describe)\b/i', $sql)) {
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $result->rows = $rows ? $rows : array();
                $result->num_fields = $result->rows ? count($result->rows[0]) : 0;
            }
            $result->affected_rows = $stmt->rowCount();
            $result->insert_id = (int) $this->pdo->lastInsertId();
            return $result;
        } catch (Exception $e) {
            $this->fail($e->getMessage() . ' -- ' . $sql);
            return false;
        }
    }

    /** Small compatibility shim between MySQL and SQLite dialects. */
    private function translate($sql)
    {
        if ($this->driver !== 'sqlite') {
            return $sql;
        }
        $sql = preg_replace('/\bNOW\(\)/i', "datetime('now','localtime')", $sql);
        $sql = preg_replace('/\bCURDATE\(\)/i', "date('now','localtime')", $sql);
        $sql = preg_replace('/\bCURRENT_DATE\(\)/i', "date('now','localtime')", $sql);
        $sql = preg_replace('/\bLENGTH\(/i', 'LENGTH(', $sql);
        $sql = preg_replace('/\bIFNULL\(/i', 'IFNULL(', $sql);
        // LIMIT a, b -> LIMIT b OFFSET a
        $sql = preg_replace('/LIMIT\s+(\d+)\s*,\s*(\d+)/i', 'LIMIT $2 OFFSET $1', $sql);
        return $sql;
    }

    public function escape($value)
    {
        if ($this->driver === 'sqlite') {
            return str_replace("'", "''", (string) $value);
        }
        return $this->link ? mysqli_real_escape_string($this->link, (string) $value) : addslashes((string) $value);
    }

    public function error()
    {
        if ($this->driver === 'mysql' && $this->link) {
            $e = mysqli_error($this->link);
            if ($e) {
                return $e;
            }
        }
        return $this->error;
    }

    public function errno()
    {
        if ($this->driver === 'mysql' && $this->link) {
            return (int) mysqli_errno($this->link);
        }
        return (int) $this->errno;
    }

    public function close()
    {
        if ($this->driver === 'mysql' && $this->link) {
            @mysqli_close($this->link);
        }
        $this->link = null;
        $this->pdo = null;
        return true;
    }
}

/** @var KJPS_DB|null */
$GLOBALS['KJPS_DB'] = isset($GLOBALS['KJPS_DB']) ? $GLOBALS['KJPS_DB'] : null;

function db()
{
    if (!$GLOBALS['KJPS_DB']) {
        db_connect();
    }
    return $GLOBALS['KJPS_DB'];
}

function db_driver()
{
    return db()->driver;
}

/**
 * Open the configured connection. Credentials can be overridden with the
 * KJPS_DB_* environment variables, which is how the preview harness hooks in.
 */
function db_connect()
{
    if ($GLOBALS['KJPS_DB']) {
        return $GLOBALS['KJPS_DB'];
    }
    $env = function ($key, $default = '') {
        $value = getenv($key);
        if ($value === false && isset($_SERVER[$key])) {
            $value = $_SERVER[$key];
        }
        if ($value === false && isset($_ENV[$key])) {
            $value = $_ENV[$key];
        }
        return ($value === false || $value === null) ? $default : $value;
    };

    // The preview harness drops a marker file next to the SQLite mirror so the
    // same checkout can serve locally without a MySQL server. Production never
    // has that file and always talks to MySQL.
    $driver = strtolower($env('KJPS_DB_DRIVER', ''));
    if ($driver === '' && is_file(dirname(__DIR__) . '/preview/data/.sqlite-mode')) {
        $driver = 'sqlite';
    }
    if ($driver === '') {
        $driver = 'mysql';
    }
    if ($driver === 'sqlite') {
        $path = $env('KJPS_SQLITE', dirname(__DIR__) . '/preview/data/kjps.sqlite');
        $GLOBALS['KJPS_DB'] = new KJPS_DB('sqlite', array('path' => $path));
    } else {
        $GLOBALS['KJPS_DB'] = new KJPS_DB('mysql', array(
            'host' => $env('KJPS_DB_HOST', 'localhost'),
            'user' => $env('KJPS_DB_USER', 'root'),
            'pass' => $env('KJPS_DB_PASS', ''),
            'name' => $env('KJPS_DB_NAME', 'u784555160_kjohnpipla'),
            'port' => $env('KJPS_DB_PORT', '3306'),
        ));
    }
    return $GLOBALS['KJPS_DB'];
}

function db_query($conn, $sql = null, array $params = array())
{
    // Accept db_query($sql), db_query($sql, $params) and the legacy
    // db_query($conn, $sql) shape used by the original admin screens.
    if (is_array($sql)) {
        $params = $sql;
        $sql = $conn;
    } elseif ($sql === null) {
        $sql = $conn;
    }
    return db()->query($sql, $params);
}

function db_fetch_assoc($result)
{
    if (!$result instanceof KJPS_Result || $result->position >= count($result->rows)) {
        return null;
    }
    $row = $result->rows[$result->position];
    $result->position++;
    return $row;
}

function db_fetch_array($result, $mode = null)
{
    $row = db_fetch_assoc($result);
    if ($row === null) {
        return null;
    }
    $both = array();
    $i = 0;
    foreach ($row as $key => $value) {
        $both[$i++] = $value;
        $both[$key] = $value;
    }
    return $both;
}

function db_fetch_row($result)
{
    $row = db_fetch_assoc($result);
    if ($row === null) {
        return null;
    }
    return array_values($row);
}

function db_num_rows($result)
{
    return $result instanceof KJPS_Result ? count($result->rows) : 0;
}

function db_num_fields($result)
{
    return $result instanceof KJPS_Result ? $result->num_fields : 0;
}

function db_insert_id()
{
    // last insert id is per-result; helper reads the most recent query result
    return isset($GLOBALS['KJPS_LAST_INSERT_ID']) ? (int) $GLOBALS['KJPS_LAST_INSERT_ID'] : 0;
}

function db_affected_rows($result)
{
    return $result instanceof KJPS_Result ? (int) $result->affected_rows : 0;
}

function db_error()
{
    return db()->error();
}

function db_errno()
{
    return db()->errno();
}

function db_escape($value)
{
    return db()->escape($value);
}

function db_close()
{
    return db()->close();
}

/** Fetch one row. */
function db_row($sql, array $params = array())
{
    $result = db()->query($sql, $params);
    if (!$result) {
        return null;
    }
    $row = db_fetch_assoc($result);
    return $row === null ? null : $row;
}

/** Fetch all rows. */
function db_all($sql, array $params = array())
{
    $result = db()->query($sql, $params);
    return $result ? $result->rows : array();
}

/** Fetch a single scalar value. */
function db_value($sql, array $params = array())
{
    $row = db_row($sql, $params);
    if (!$row) {
        return null;
    }
    $values = array_values($row);
    return $values ? $values[0] : null;
}

function db_transaction(callable $work)
{
    $db = db();
    if ($db->driver === 'sqlite') {
        $db->query('BEGIN');
        try {
            $out = $work($db);
            $db->query('COMMIT');
            return $out;
        } catch (Exception $e) {
            $db->query('ROLLBACK');
            throw $e;
        }
    }
    $db->query('START TRANSACTION');
    try {
        $out = $work($db);
        $db->query('COMMIT');
        return $out;
    } catch (Exception $e) {
        $db->query('ROLLBACK');
        throw $e;
    }
}
