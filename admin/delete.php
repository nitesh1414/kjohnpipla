<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf'] ?? '')) {
    flash('error', 'That delete request could not be verified.');
    redirect('dashboard.php');
}

$modules = admin_modules();
$moduleKey = post('module');
$id = (int) post('id');

if (!isset($modules[$moduleKey]) || $id <= 0) {
    flash('error', 'Unknown item.');
    redirect('dashboard.php');
}

$module = $modules[$moduleKey];
$table = $module['table'];
$pk = $module['pk'] ?? 'id';
$row = db_row("SELECT * FROM `$table` WHERE `$pk` = ?", array($id));

if ($row) {
    // Remove stored files so nothing is orphaned on disk.
    foreach ($module['fields'] as $name => $field) {
        if (in_array($field['type'] ?? '', array('image', 'file'), true) && !empty($row[$name])) {
            $path = media_url($row[$name], $field['dir'] ?? '');
            if ($path && strpos($path, '..') === false && is_file(KJPS_ROOT . '/' . $path)) {
                @unlink(KJPS_ROOT . '/' . $path);
            }
        }
    }
    db_query("DELETE FROM `$table` WHERE `$pk` = ?", array($id));
    activity_log('deleted', $moduleKey, $id, (string) ($row[$module['title_field']] ?? ''));
    flash('success', ucfirst($module['singular']) . ' deleted.');
} else {
    flash('error', 'That ' . $module['singular'] . ' was already removed.');
}

redirect('content.php?module=' . $moduleKey);
