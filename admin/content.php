<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

list($moduleKey, $module) = admin_current_module();
if (!$module) {
    redirect('dashboard.php');
}

$q = get_param('q');
$page = max(1, (int) get_param('page', '1'));
$perPage = 20;
$table = $module['table'];
$pk = $module['pk'] ?? 'id';

$where = '1=1';
$params = array();
if ($q !== '') {
    $clauses = array();
    foreach (($module['search'] ?? array()) as $column) {
        $clauses[] = "`$column` LIKE ?";
        $params[] = '%' . $q . '%';
    }
    if ($clauses) {
        $where .= ' AND (' . implode(' OR ', $clauses) . ')';
    }
}

$total = (int) db_value("SELECT COUNT(*) FROM `$table` WHERE $where", $params);
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;
$rows = db_all("SELECT * FROM `$table` WHERE $where ORDER BY " . $module['order'] . " LIMIT $perPage OFFSET $offset", $params);

function cms_cell(array $module, $column, array $row, $moduleKey)
{
    $field = $module['fields'][$column] ?? array();
    $type = $field['type'] ?? 'text';
    $value = $row[$column] ?? '';
    if ($type === 'toggle') {
        return (int) $value === 1
            ? '<span class="cms-pill cms-pill--green">Live</span>'
            : '<span class="cms-pill cms-pill--grey">Hidden</span>';
    }
    if ($type === 'image') {
        $thumb = admin_img($value, 160, $field['dir'] ?? '');
        return $thumb
            ? '<img class="cms-table__thumb" src="' . e($thumb) . '" alt="" loading="lazy">'
            : '<span class="cms-table__thumb" aria-hidden="true"></span>';
    }
    if ($type === 'file') {
        $value = trim((string) $value);
        return $value !== '' ? '<span class="u-flex">' . icon('file') . '<span class="u-small">' . e(basename($value)) . '</span></span>' : '<span class="u-muted">—</span>';
    }
    if ($type === 'date') {
        $ts = strtotime((string) $value);
        return $ts ? e(date('d M Y', $ts)) : '<span class="u-muted">—</span>';
    }
    $text = trim(strip_tags((string) $value));
    if ($text === '') {
        return '<span class="u-muted">—</span>';
    }
    return e(mb_strimwidth($text, 0, 90, '…'));
}

$titleFor = function (array $row) use ($module) {
    $title = trim((string) ($row[$module['title_field']] ?? ''));
    if ($title === '') {
        $title = 'Untitled ' . $module['singular'];
    }
    if (($module['title_field'] ?? '') === 'img_path') {
        $title = basename($title);
    }
    return $title;
};

admin_layout_start($module['label'], 'content.php?module=' . $moduleKey, array('crumb' => 'Website content'));
?>
<div class="cms-page-head">
  <div>
    <h2><?php echo e($module['label']); ?></h2>
    <p><?php echo e($module['help'] ?? ''); ?></p>
  </div>
  <div class="cms-actions">
    <a class="cms-btn" href="edit.php?module=<?php echo e($moduleKey); ?>&amp;action=new"><?php echo icon('plus'); ?>Add <?php echo e($module['singular']); ?></a>
  </div>
</div>

<form class="cms-toolbar" method="get" action="content.php">
  <input type="hidden" name="module" value="<?php echo e($moduleKey); ?>">
  <div class="cms-search">
    <?php echo icon('search'); ?>
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search <?php echo e($module['plural']); ?>…" aria-label="Search">
  </div>
  <button class="cms-btn cms-btn--ghost" type="submit">Search</button>
  <?php if ($q !== ''): ?><a class="cms-link" href="content.php?module=<?php echo e($moduleKey); ?>">Clear</a><?php endif; ?>
  <span class="u-spacer"></span>
  <span class="u-small u-muted"><?php echo $total; ?> <?php echo e($total === 1 ? $module['singular'] : $module['plural']); ?></span>
</form>

<?php if (!$rows): ?>
  <div class="cms-card cms-empty">
    <?php echo icon($module['icon'] ?? 'file'); ?>
    <h3><?php echo $q !== '' ? 'Nothing matches that search' : 'Nothing here yet'; ?></h3>
    <p><?php echo $q !== '' ? 'Try a different word, or clear the search.' : 'Add your first ' . e($module['singular']) . ' to publish it on the website.'; ?></p>
    <a class="cms-btn" href="edit.php?module=<?php echo e($moduleKey); ?>&amp;action=new"><?php echo icon('plus'); ?>Add <?php echo e($module['singular']); ?></a>
  </div>
<?php else: ?>
  <div class="cms-table-wrap">
    <table class="cms-table">
      <thead>
        <tr>
          <th><?php echo e($module['columns'] ? reset($module['columns']) : 'Title'); ?></th>
          <?php foreach (array_slice($module['columns'], 1, null, true) as $column => $label): ?>
            <th><?php echo e($label); ?></th>
          <?php endforeach; ?>
          <th class="u-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <?php $firstColumn = key($module['columns']); ?>
          <tr>
            <td>
              <div class="cms-table__title">
                <?php
                $firstType = $module['fields'][$firstColumn]['type'] ?? 'text';
                if ($firstType === 'image') {
                    $thumb = admin_img($row[$firstColumn] ?? '', 160, $module['fields'][$firstColumn]['dir'] ?? '');
                    if ($thumb) {
                        echo '<img class="cms-table__thumb" src="' . e($thumb) . '" alt="" loading="lazy">';
                    }
                } else {
                    echo '<span class="cms-avatar" style="width:34px;height:34px;font-size:.8rem;border-radius:9px;">' . e(strtoupper(mb_substr($titleFor($row), 0, 1))) . '</span>';
                }
                ?>
                <span>
                  <strong><?php echo e($titleFor($row)); ?></strong>
                  <span>#<?php echo (int) $row[$pk]; ?></span>
                </span>
              </div>
            </td>
            <?php foreach (array_slice($module['columns'], 1, null, true) as $column => $label): ?>
              <td><?php echo cms_cell($module, $column, $row, $moduleKey); ?></td>
            <?php endforeach; ?>
            <td>
              <div class="cms-table__actions">
                <a class="cms-row-btn" href="edit.php?module=<?php echo e($moduleKey); ?>&amp;id=<?php echo (int) $row[$pk]; ?>" aria-label="Edit <?php echo e($titleFor($row)); ?>" title="Edit"><?php echo icon('edit'); ?></a>
                <form method="post" action="delete.php" data-confirm="Delete “<?php echo e(mb_strimwidth($titleFor($row), 0, 50, '…')); ?>”? This cannot be undone.">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="module" value="<?php echo e($moduleKey); ?>">
                  <input type="hidden" name="id" value="<?php echo (int) $row[$pk]; ?>">
                  <button class="cms-row-btn cms-row-btn--danger" type="submit" aria-label="Delete" title="Delete"><?php echo icon('trash'); ?></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php admin_pagination($page, $pages, array('module' => $moduleKey, 'q' => $q ?: null)); ?>
<?php endif; ?>
<?php admin_layout_end(); ?>
