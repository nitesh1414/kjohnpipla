<?php
require_once __DIR__ . '/include/config.php';

if (admin_session_user()) {
    redirect('dashboard.php');
}

$error = '';
$username = '';
$lockedUntil = (int) ($_SESSION['login_locked_until'] ?? 0);
$remaining = max(0, $lockedUntil - time());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $error = 'Your session expired. Please try again.';
    } elseif ($remaining > 0) {
        $error = 'Too many attempts. Please wait ' . ceil($remaining / 60) . ' minute(s) and try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Enter your username and password.';
    } else {
        $row = db_row("SELECT * FROM login WHERE username = ? LIMIT 1", array($username));
        $valid = false;
        if ($row) {
            $hash = trim((string) ($row['password_hash'] ?? ''));
            $legacy = (string) ($row['Password'] ?? '');
            if ($hash !== '') {
                $valid = password_verify($password, $hash);
                if ($valid && password_needs_rehash($hash, PASSWORD_DEFAULT)) {
                    db_query("UPDATE login SET password_hash = ? WHERE id = ?", array(password_hash($password, PASSWORD_DEFAULT), $row['id']));
                }
            } elseif ($legacy !== '') {
                if (hash_equals($legacy, $password)) {
                    $valid = true;
                } elseif (strlen($legacy) === 32 && ctype_xdigit($legacy) && hash_equals(strtolower($legacy), md5($password))) {
                    $valid = true;
                }
                if ($valid) {
                    db_query(
                        "UPDATE login SET password_hash = ?, Password = '' WHERE id = ?",
                        array(password_hash($password, PASSWORD_DEFAULT), $row['id'])
                    );
                }
            }
        }

        if ($valid) {
            unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);
            session_regenerate_id(true);
            $_SESSION['start'] = array(
                'id' => (int) $row['id'],
                'username' => $row['username'],
                'name' => trim((string) ($row['display_name'] ?? '')) ?: $row['username'],
                'role' => (string) ($row['role'] ?? 'editor'),
                'time' => time(),
            );
            db_query("UPDATE login SET last_login = ? WHERE id = ?", array(date('Y-m-d H:i:s'), $row['id']));
            activity_log('signed in', 'login', $row['id'], 'From ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));

            $next = basename((string) ($_GET['next'] ?? 'dashboard.php'));
            if (!preg_match('/^[a-z0-9-]+\.php$/i', $next) || in_array($next, array('index.php', 'logout.php'), true)) {
                $next = 'dashboard.php';
            }
            redirect($next);
        }

        $attempts = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
        $_SESSION['login_attempts'] = $attempts;
        if ($attempts >= 5) {
            $_SESSION['login_locked_until'] = time() + 300;
            $_SESSION['login_attempts'] = 0;
            $error = 'Too many attempts. Please wait 5 minutes before trying again.';
        } else {
            $error = 'Those details do not match. Please check and try again.';
        }
    }
}

$site = site();
$logo = 'site_logo/' . setting('site_logo', 'kjps_logo.png');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#171034">
  <title>Sign in · KJPS Content Studio</title>
  <link rel="icon" href="../assets/icons/favicon-32.png" sizes="32x32">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="cms">
<?php include __DIR__ . '/include/sprite.php'; ?>
<main class="login-page">
  <section class="login-art" aria-hidden="true">
    <div class="login-art__brand">
      <img src="../<?php echo e($logo); ?>" alt="">
      <div>
        <strong>K John Public School</strong>
        <span>Pipla · Besa Road · Nagpur</span>
      </div>
    </div>
    <div class="login-art__body">
      <h1>Everything the school publishes, in one place.</h1>
      <p>News, admissions, gallery, staff and documents — updated by the office, live on the website in a click.</p>
    </div>
    <p class="login-art__foot">Content studio for the school office · CBSE affiliated</p>
  </section>

  <section class="login-panel">
    <div class="login-card">
      <h2>Welcome back</h2>
      <p>Sign in with the credentials issued by the school administrator.</p>

      <?php if ($error): ?>
        <div class="cms-flash cms-flash--error" role="alert"><?php echo icon('alert'); ?><span><?php echo e($error); ?></span></div>
      <?php endif; ?>
      <?php if ($msg = flash('success')): ?>
        <div class="cms-flash cms-flash--success"><?php echo icon('check-circle'); ?><span><?php echo e($msg); ?></span></div>
      <?php endif; ?>

      <form method="post" action="index.php" novalidate>
        <?php echo csrf_field(); ?>
        <div class="cms-field">
          <label for="username">Username</label>
          <input id="username" type="text" name="username" value="<?php echo e($username); ?>" autocomplete="username" required autofocus>
        </div>
        <div class="cms-field">
          <label for="password">Password</label>
          <div class="cms-pass">
            <input id="password" type="password" name="password" autocomplete="current-password" required>
            <button class="cms-pass__toggle" type="button" data-toggle-password="#password" aria-label="Show password"><?php echo icon('eye'); ?></button>
          </div>
        </div>
        <p class="login-meta">
          <span>Secure sign-in</span>
          <a href="../contact.php">Need help?</a>
        </p>
        <button class="cms-btn cms-btn--block" type="submit"><?php echo icon('lock'); ?>Sign in</button>
      </form>

      <p class="login-note">Protected area. Activity is logged for the safety of school records.</p>
    </div>
  </section>
</main>
</body>
</html>
