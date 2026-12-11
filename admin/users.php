<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

$me = admin_user();
$isAdmin = admin_is_admin();
$errors = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $errors[] = 'Your session expired. Please submit the form again.';
    } else {
        $action = post('action');

        if ($action === 'password') {
            $current = (string) ($_POST['current_password'] ?? '');
            $new = (string) ($_POST['new_password'] ?? '');
            $confirm = (string) ($_POST['confirm_password'] ?? '');
            $row = db_row("SELECT * FROM login WHERE id = ?", array((int) $me['id']));
            $hash = (string) ($row['password_hash'] ?? '');
            $validCurrent = $hash !== '' ? password_verify($current, $hash) : hash_equals((string) ($row['Password'] ?? ''), $current);
            if (!$validCurrent) {
                $errors[] = 'Your current password is not correct.';
            } elseif (strlen($new) < 8) {
                $errors[] = 'Choose a password with at least 8 characters.';
            } elseif ($new !== $confirm) {
                $errors[] = 'The new passwords do not match.';
            } else {
                db_query("UPDATE login SET password_hash = ?, Password = '' WHERE id = ?", array(password_hash($new, PASSWORD_DEFAULT), (int) $me['id']));
                activity_log('changed password', 'login', (int) $me['id']);
                flash('success', 'Your password has been updated.');
                redirect('users.php');
            }
        } elseif ($action === 'save' && $isAdmin) {
            $id = (int) post('id');
            $username = strtolower(post('username'));
            $display = post('display_name');
            $email = post('email');
            $role = post('role') === 'admin' ? 'admin' : 'editor';
            $password = (string) ($_POST['password'] ?? '');

            if (!preg_match('/^[a-z0-9._-]{3,32}$/', $username)) {
                $errors[] = 'Username must be 3–32 characters (letters, numbers, dot, dash, underscore).';
            }
            if ($display === '') {
                $errors[] = 'Add a display name.';
            }
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'That email address does not look right.';
            }
            $duplicate = db_row("SELECT id FROM login WHERE username = ? AND id <> ?", array($username, $id));
            if ($duplicate) {
                $errors[] = 'That username is already taken.';
            }
            if (!$id && strlen($password) < 8) {
                $errors[] = 'Set a password of at least 8 characters for the new user.';
            }
            if ($id && $password !== '' && strlen($password) < 8) {
                $errors[] = 'The new password must be at least 8 characters.';
            }

            if (!$errors) {
                if ($id) {
                    db_query("UPDATE login SET username = ?, display_name = ?, email = ?, role = ? WHERE id = ?", array($username, $display, $email, $role, $id));
                    if ($password !== '') {
                        db_query("UPDATE login SET password_hash = ?, Password = '' WHERE id = ?", array(password_hash($password, PASSWORD_DEFAULT), $id));
                    }
                    activity_log('updated user', 'login', $id, $username);
                    flash('success', 'User updated.');
                } else {
                    db_query(
                        "INSERT INTO login (username, Password, password_hash, display_name, email, role) VALUES (?, '', ?, ?, ?, ?)",
                        array($username, password_hash($password, PASSWORD_DEFAULT), $display, $email, $role)
                    );
                    activity_log('created user', 'login', db_insert_id(), $username);
                    flash('success', 'User created. Share the username and password with them privately.');
                }
                redirect('users.php');
            }
        } elseif ($action === 'delete' && $isAdmin) {
            $id = (int) post('id');
            $target = db_row("SELECT * FROM login WHERE id = ?", array($id));
            if (!$target) {
                $errors[] = 'That user no longer exists.';
            } elseif ($id === (int) $me['id']) {
                $errors[] = 'You cannot delete your own account.';
            } elseif ($target['role'] === 'admin' && (int) db_value("SELECT COUNT(*) FROM login WHERE role = 'admin'") <= 1) {
                $errors[] = 'Keep at least one administrator account.';
            } else {
                db_query("DELETE FROM login WHERE id = ?", array($id));
                activity_log('deleted user', 'login', $id, $target['username']);
                flash('success', 'User removed.');
                redirect('users.php');
            }
        }
    }
}

$editId = (int) get_param('id', '0');
$editing = $editId ? db_row("SELECT * FROM login WHERE id = ?", array($editId)) : null;
if ($editing && !$isAdmin && $editId !== (int) $me['id']) {
    $editing = null;
}
$users = $isAdmin ? db_all("SELECT * FROM login ORDER BY id ASC") : array(db_row("SELECT * FROM login WHERE id = ?", array((int) $me['id'])));

admin_layout_start($isAdmin ? 'Users & access' : 'My account', 'users.php', array('crumb' => 'Admin'));
?>
<div class="cms-page-head">
  <div>
    <h2><?php echo $isAdmin ? 'Users & access' : 'My account'; ?></h2>
    <p><?php echo $isAdmin ? 'Give office staff their own sign-in. Editors can publish content; administrators can also manage users and settings.' : 'Update your display name or change your password.'; ?></p>
  </div>
</div>

<?php foreach ($errors as $error): ?>
  <div class="cms-flash cms-flash--error"><?php echo icon('alert'); ?><span><?php echo e($error); ?></span></div>
<?php endforeach; ?>

<?php if ($isAdmin): ?>
<div class="cms-grid cms-grid--3" style="align-items:start;">
  <div style="grid-column: span 2;">
    <div class="cms-table-wrap">
      <table class="cms-table">
        <thead><tr><th>User</th><th>Role</th><th>Last sign-in</th><th class="u-right">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <tr>
              <td>
                <div class="cms-table__title">
                  <span class="cms-avatar" style="width:34px;height:34px;font-size:.8rem;"><?php echo e(strtoupper(substr($user['display_name'] ?: $user['username'], 0, 1))); ?></span>
                  <span>
                    <strong><?php echo e($user['display_name'] ?: $user['username']); ?></strong>
                    <span><?php echo e($user['username']); ?><?php echo $user['email'] ? ' · ' . e($user['email']) : ''; ?></span>
                  </span>
                </div>
              </td>
              <td><span class="cms-pill <?php echo $user['role'] === 'admin' ? 'cms-pill--orange' : 'cms-pill--grey'; ?>"><?php echo e(ucfirst($user['role'])); ?></span></td>
              <td class="u-small u-muted"><?php echo e($user['last_login'] ? admin_time_ago($user['last_login']) : 'Never'); ?></td>
              <td>
                <div class="cms-table__actions">
                  <a class="cms-row-btn" href="users.php?id=<?php echo (int) $user['id']; ?>" aria-label="Edit user"><?php echo icon('edit'); ?></a>
                  <?php if ((int) $user['id'] !== (int) $me['id']): ?>
                    <form method="post" action="users.php" data-confirm="Remove <?php echo e($user['username']); ?>? They will lose access immediately.">
                      <?php echo csrf_field(); ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?php echo (int) $user['id']; ?>">
                      <button class="cms-row-btn cms-row-btn--danger" type="submit" aria-label="Delete user"><?php echo icon('trash'); ?></button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <section class="cms-card cms-card--pad">
    <h3 class="u-mt-0"><?php echo $editing ? 'Edit user' : 'Add a user'; ?></h3>
    <form method="post" action="users.php">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?php echo $editing ? (int) $editing['id'] : 0; ?>">
      <div class="cms-field">
        <label for="username">Username</label>
        <input id="username" type="text" name="username" value="<?php echo e($editing['username'] ?? ''); ?>" required autocomplete="off">
      </div>
      <div class="cms-field u-mt-2">
        <label for="display_name">Display name</label>
        <input id="display_name" type="text" name="display_name" value="<?php echo e($editing['display_name'] ?? ''); ?>" placeholder="e.g. Fr. Principal" required>
      </div>
      <div class="cms-field u-mt-2">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?php echo e($editing['email'] ?? ''); ?>" placeholder="optional">
      </div>
      <div class="cms-field u-mt-2">
        <label for="role">Role</label>
        <select id="role" name="role">
          <option value="editor"<?php echo ($editing['role'] ?? '') === 'editor' ? ' selected' : ''; ?>>Editor — publish content</option>
          <option value="admin"<?php echo ($editing['role'] ?? '') === 'admin' ? ' selected' : ''; ?>>Administrator — full access</option>
        </select>
      </div>
      <div class="cms-field u-mt-2">
        <label for="password"><?php echo $editing ? 'New password (optional)' : 'Password'; ?></label>
        <input id="password" type="password" name="password" autocomplete="new-password" <?php echo $editing ? '' : 'required'; ?> minlength="8">
        <p class="cms-hint">At least 8 characters. Stored securely with one-way hashing.</p>
      </div>
      <div class="u-flex u-mt-2">
        <button class="cms-btn" type="submit"><?php echo icon('check'); ?><?php echo $editing ? 'Save user' : 'Create user'; ?></button>
        <?php if ($editing): ?><a class="cms-link" href="users.php">Cancel</a><?php endif; ?>
      </div>
    </form>
  </section>
</div>
<?php endif; ?>

<section class="cms-card cms-card--pad u-mt-2">
  <h3 class="u-mt-0">Change my password</h3>
  <p class="u-small u-muted">Signed in as <strong><?php echo e($me['username']); ?></strong>. Use a memorable passphrase that is not shared with anyone.</p>
  <form method="post" action="users.php">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="password">
    <div class="cms-form-grid">
      <div class="cms-field">
        <label for="current_password">Current password</label>
        <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
      </div>
      <div class="cms-field">
        <label for="new_password">New password</label>
        <input id="new_password" type="password" name="new_password" required minlength="8" autocomplete="new-password">
      </div>
      <div class="cms-field">
        <label for="confirm_password">Confirm new password</label>
        <input id="confirm_password" type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
      </div>
    </div>
    <button class="cms-btn u-mt-2" type="submit"><?php echo icon('lock'); ?>Update password</button>
  </form>
</section>
<?php admin_layout_end(); ?>
