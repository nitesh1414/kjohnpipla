<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

list($moduleKey, $module) = admin_current_module();
if (!$module) {
    redirect('dashboard.php');
}

$table = $module['table'];
$pk = $module['pk'] ?? 'id';
$id = (int) get_param('id', '0');
$isNew = $id <= 0;
$row = array();
if (!$isNew) {
    $row = db_row("SELECT * FROM `$table` WHERE `$pk` = ?", array($id));
    if (!$row) {
        flash('error', 'That ' . $module['singular'] . ' no longer exists.');
        redirect('content.php?module=' . $moduleKey);
    }
}

$errors = array();
$values = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $errors[] = 'Your session expired. Please submit the form again.';
    } else {
        try {
            list($values, $fieldErrors) = admin_collect_values($module['fields'], $row);
            $errors = array_merge($errors, $fieldErrors);
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
            $values = array_merge($row, $_POST);
        }

        if (!$errors) {
            $columns = array();
            $bindings = array();
            foreach ($module['fields'] as $name => $field) {
                $columns[] = $name;
                $bindings[] = $values[$name] ?? '';
            }
            if ($isNew) {
                $sql = "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', array_fill(0, count($columns), '?')) . ")";
                db_query($sql, $bindings);
                $newId = db_insert_id();
                activity_log('created', $moduleKey, $newId, (string) ($values[$module['title_field']] ?? ''));
                flash('success', ucfirst($module['singular']) . ' created and published to the website.');
                if (isset($_POST['save_and_new'])) {
                    redirect('edit.php?module=' . $moduleKey . '&action=new');
                }
                redirect('content.php?module=' . $moduleKey);
            }

            $assignments = array();
            foreach ($columns as $column) {
                $assignments[] = "`$column` = ?";
            }
            $bindings[] = $id;
            db_query("UPDATE `$table` SET " . implode(', ', $assignments) . " WHERE `$pk` = ?", $bindings);
            activity_log('updated', $moduleKey, $id, '');
            flash('success', ucfirst($module['singular']) . ' saved.');
            redirect('content.php?module=' . $moduleKey);
        }
    }
}

admin_layout_start(($isNew ? 'Add ' : 'Edit ') . $module['singular'], 'content.php?module=' . $moduleKey, array('crumb' => $module['label']));
?>
<div class="cms-page-head">
  <div>
    <h2><?php echo e(($isNew ? 'Add ' : 'Edit ') . $module['singular']); ?></h2>
    <p><?php echo e($module['help'] ?? ''); ?></p>
  </div>
  <div class="cms-actions">
    <a class="cms-btn cms-btn--ghost" href="content.php?module=<?php echo e($moduleKey); ?>"><?php echo icon('chevron-left'); ?>Back to list</a>
  </div>
</div>

<?php foreach ($errors as $error): ?>
  <div class="cms-flash cms-flash--error"><?php echo icon('alert'); ?><span><?php echo e($error); ?></span></div>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" action="edit.php?module=<?php echo e($moduleKey); ?>&amp;<?php echo $isNew ? 'action=new' : 'id=' . $id; ?>">
  <?php echo csrf_field(); ?>
  <div class="cms-card cms-card--pad">
    <div class="cms-form-grid">
      <?php admin_render_fields($module['fields'], $values); ?>
    </div>
  </div>

  <div class="cms-card cms-card--pad u-mt-2 u-flex cms-savebar">
    <button class="cms-btn" type="submit"><?php echo icon('check'); ?>Save <?php echo e($module['singular']); ?></button>
    <?php if ($isNew): ?>
      <button class="cms-btn cms-btn--soft" type="submit" name="save_and_new" value="1">Save &amp; add another</button>
    <?php endif; ?>
    <span class="u-spacer"></span>
    <?php if (!$isNew): ?>
      <a class="cms-btn cms-btn--ghost" href="../<?php echo e(admin_preview_url($moduleKey, $values)); ?>" target="_blank" rel="noopener"><?php echo icon('external'); ?>Preview</a>
    <?php endif; ?>
  </div>
</form>
<?php admin_layout_end(); ?>
