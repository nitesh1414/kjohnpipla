<?php
/**
 * Admissions session helpers.
 *
 * The CMS stores the academic year that admissions are currently open for in
 * `admission_settings`. The public site prints that year on every admission
 * page (home hero, admissions page, fee page, footer, CTA bands, the online
 * registration form) and stamps it on each application as the registration
 * year. When the table has not been created yet — or the year was never set —
 * everything falls back to the session that starts this academic year, so the
 * site never shows an empty label.
 */

if (defined('KJPS_ADMISSIONS_LOADED')) {
    return;
}
define('KJPS_ADMISSIONS_LOADED', true);

/**
 * The academic session that begins in the current academic year, e.g. "2026–27".
 * Indian schools start a session in April, so January–March still belong to the
 * session that opened the previous April.
 */
function kjps_admission_default_year()
{
    $year = (int) date('Y');
    if ((int) date('n') < 4) {
        $year--;
    }
    return $year . '–' . substr((string) ($year + 1), -2);
}

/**
 * Normalise anything an editor might type ("2027-28", "2027–2028", "2027 / 28")
 * to the canonical "2027–28" form. Returns '' when the value is not a valid
 * consecutive pair of years.
 */
function kjps_admission_normalise_year($value)
{
    $value = preg_replace('/\s+/', '', trim((string) $value));
    $value = str_replace(array('–', '—', '−', '/', '\\'), '-', $value);
    if (!preg_match('/^(\d{4})-(\d{2}|\d{4})$/', $value, $match)) {
        return '';
    }
    $start = (int) $match[1];
    $end = (int) $match[2];
    if (strlen($match[2]) === 2) {
        $end += (int) floor($start / 100) * 100;
    }
    if ($start < 2000 || $start > 2098 || $end !== $start + 1) {
        return '';
    }
    return $start . '–' . substr((string) $end, -2);
}

/**
 * Academic year admissions are open for, plus whether the CMS has a value.
 *
 * @return array{year:string, custom:bool}
 */
function kjps_admission_settings()
{
    static $settings = null;
    if ($settings !== null) {
        return $settings;
    }

    $settings = array('year' => kjps_admission_default_year(), 'custom' => false);
    try {
        $row = db_row('SELECT * FROM admission_settings WHERE id = 1');
    } catch (Throwable $exception) {
        $row = null;
    }
    if ($row) {
        $year = kjps_admission_normalise_year($row['academic_year'] ?? '');
        if ($year !== '') {
            $settings = array('year' => $year, 'custom' => true);
        }
    }
    return $settings;
}

/** Academic year label for display, e.g. "2026–27". */
function admission_year()
{
    $settings = kjps_admission_settings();
    return $settings['year'];
}

/** Short registration-year code stored on applications, e.g. "26-27". */
function admission_registration_year()
{
    if (preg_match('/^(\d{4})–(\d{2})$/', admission_year(), $match)) {
        return substr($match[1], -2) . '-' . $match[2];
    }
    return admission_year();
}

/** Friendly label for a registration year stored on an application ("26-27" → "2026–27"). */
function admission_year_display($stored)
{
    $stored = trim((string) $stored);
    if (preg_match('/^(\d{2})-(\d{2})$/', $stored, $match)) {
        return '20' . $match[1] . '–' . $match[2];
    }
    $normalised = kjps_admission_normalise_year($stored);
    return $normalised !== '' ? $normalised : $stored;
}

/** Is this year already published from the CMS (rather than the fallback)? */
function admission_year_is_set()
{
    $settings = kjps_admission_settings();
    return $settings['custom'];
}

/** Persist the academic year. Creates the table on first use. */
function kjps_admission_save($year)
{
    $year = kjps_admission_normalise_year($year);
    if ($year === '') {
        throw new InvalidArgumentException('Enter the academic year as 2027–28 (or 2027-28).');
    }

    db_query("CREATE TABLE IF NOT EXISTS admission_settings (
        id INT NOT NULL PRIMARY KEY,
        academic_year VARCHAR(20) NOT NULL,
        updated_at VARCHAR(32) NOT NULL DEFAULT ''
    )");

    $exists = db_row('SELECT id FROM admission_settings WHERE id = 1');
    if ($exists) {
        db_query('UPDATE admission_settings SET academic_year = ?, updated_at = ? WHERE id = 1', array($year, gmdate('Y-m-d H:i:s')));
    } else {
        db_query('INSERT INTO admission_settings (id, academic_year, updated_at) VALUES (1, ?, ?)', array($year, gmdate('Y-m-d H:i:s')));
    }

    return $year;
}
