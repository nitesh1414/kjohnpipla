<?php
/**
 * KJPS bootstrap.
 *
 * Loads the database layer, helpers and starts the session. Credentials can be
 * supplied by environment variables (KJPS_DB_HOST, KJPS_DB_USER, KJPS_DB_PASS,
 * KJPS_DB_NAME, KJPS_DB_PORT) so the same code runs on the school server and in
 * the local preview harness without edits.
 */

if (defined('KJPS_BOOTSTRAPPED')) {
    return;
}
define('KJPS_BOOTSTRAPPED', true);

if (!defined('KJPS_ROOT')) {
    define('KJPS_ROOT', dirname(__DIR__));
}

require_once __DIR__ . '/db.php';

// Display errors only when explicitly enabled during development.
$debug = getenv('KJPS_DEBUG');
if ($debug === false) {
    // The local preview harness enables verbose errors via its marker file.
    $debug = is_file(__DIR__ . '/../preview/data/.sqlite-mode') ? '1' : '0';
}
if ($debug === '1' || $debug === 'true') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING);
}

if (session_status() === PHP_SESSION_NONE) {
    // The sandboxed preview cannot write to the system session directory;
    // give it a writable folder inside the repository. Production keeps the
    // hosting default.
    if (is_file(__DIR__ . '/../preview/data/.sqlite-mode')) {
        $sessionDir = __DIR__ . '/../preview/data/sessions';
        if (!is_dir($sessionDir)) {
            @mkdir($sessionDir, 0775, true);
        }
        if (is_dir($sessionDir) && is_writable($sessionDir)) {
            @ini_set('session.save_path', $sessionDir);
        }
    }
    $cookie = session_get_cookie_params();
    session_name('kjpssess');
    @session_set_cookie_params(array(
        'lifetime' => 0,
        'path' => $cookie['path'] ?: '/',
        'domain' => $cookie['domain'],
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ));
    @session_start();
}

$conn = db();

require_once __DIR__ . '/app.php';
