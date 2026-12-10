<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

$pages = admin_page_defs();
$pageKey = get_param('page');
if (!isset($pages[$pageKey])) {
    redirect('pages.php');
}

$def = $pages[$pageKey];
$table = $def['table'];
$pk = 'id';

$row = db_row("SELECT * FROM `$table` ORDER BY `$pk` ASC LIMIT 1");
if (!$row) {
    $row = array();
}
$errors = array();
$values = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $errors[] = 'Your session expired. Please submit the form again.';
    } else {
        try {
            list($values, $fieldErrors) = admin_collect_values($def['fields'], $row);
            $errors = array_merge($errors, $fieldErrors);
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
            $values = array_merge($row, $_POST);
        }

        if (!$errors) {
            $columns = array_keys($def['fields']);
            $bindings = array();
            foreach ($columns as $column) {
                $bindings[] = $values[$column] ?? '';
            }
            if ($row) {
                $assignments = array();
                foreach ($columns as $column) {
                    $assignments[] = "`$column` = ?";
                }
                $bindings[] = $row[$pk];
                db_query("UPDATE `$table` SET " . implode(', ', $assignments) . " WHERE `$pk` = ?", $bindings);
            } else {
                db_query("INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', array_fill(0, count($columns), '?')) . ")", $bindings);
            }
            activity_log('updated page', $pageKey, $row[$pk] ?? db_insert_id(), $def['label']);
            flash('success', $def['label'] . ' saved. The website is up to date.');
            redirect('page-edit.php?page=' . $pageKey);
        }
    }
}

admin_layout_start($def['label'], 'pages.php', array('crumb' => 'Content pages'));
?>
<div class="cms-page-head">
  <div>
    <h2><?php echo e($def['label']); ?></h2>
    <p>Changes appear on the public website as soon as you save.</p>
  </div>
  <div class="cms-actions">
    <a class="cms-btn cms-btn--ghost" href="pages.php"><?php echo icon('chevron-left'); ?>All pages</a>
    <a class="cms-btn cms-btn--soft" href="../<?php echo e(admin_preview_url($pageKey)); ?>" target="_blank" rel="noopener"><?php echo icon('external'); ?>Preview</a>
  </div>
</div>

<?php foreach ($errors as $error): ?>
  <div class="cms-flash cms-flash--error"><?php echo icon('alert'); ?><span><?php echo e($error); ?></span></div>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" action="page-edit.php?page=<?php echo e($pageKey); ?>">
  <?php echo csrf_field(); ?>
  <div class="cms-card cms-card--pad">
    <div class="cms-form-grid">
      <?php admin_render_fields($def['fields'], $values); ?>
    </div>
  </div>
  <div class="cms-card cms-card--pad u-mt-2 u-flex cms-savebar">
    <button class="cms-btn" type="submit"><?php echo icon('check'); ?>Save changes</button>
    <span class="u-muted u-small">Last edited <?php echo e(date('d M Y, H:i')); ?></span>
  </div>
</form>
<?php admin_layout_end(); ?>
