<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

$q = get_param('q');
$where = '1=1';
$params = array();
if ($q !== '') {
    $where = "(username LIKE ? OR action LIKE ? OR entity LIKE ? OR detail LIKE ?)";
    $like = '%' . $q . '%';
    $params = array($like, $like, $like, $like);
}
$page = max(1, (int) get_param('page', '1'));
$perPage = 30;
$total = (int) db_value("SELECT COUNT(*) FROM activity_log WHERE $where", $params);
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;
$rows = db_all("SELECT * FROM activity_log WHERE $where ORDER BY id DESC LIMIT $perPage OFFSET $offset", $params);

admin_layout_start('Activity log', 'activity.php', array('crumb' => 'Admin'));
?>
<div class="cms-page-head">
  <div>
    <h2>Activity log</h2>
    <p>A record of who changed what in the content studio. Useful when something on the website looks different.</p>
  </div>
  <form method="get" action="activity.php" class="cms-search" style="margin:0;">
    <?php echo icon('search'); ?>
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Filter by user or action…" aria-label="Filter activity">
  </form>
</div>

<?php if (!$rows): ?>
  <div class="cms-card cms-empty">
    <?php echo icon('clock'); ?>
    <h3>No activity recorded</h3>
    <p>Editing, uploading and sign-in events appear here.</p>
  </div>
<?php else: ?>
  <div class="cms-table-wrap">
    <table class="cms-table">
      <thead>
        <tr><th>When</th><th>User</th><th>Action</th><th>Item</th><th>Details</th></tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td class="u-nowrap u-small"><?php echo e(date('d M Y, H:i', strtotime($row['created_at']))); ?></td>
            <td><strong><?php echo e($row['username']); ?></strong></td>
            <td><span class="cms-pill cms-pill--grey"><?php echo e($row['action']); ?></span></td>
            <td class="u-small"><?php echo e($row['entity'] ?: '—'); ?><?php echo $row['entity_id'] ? ' #' . e($row['entity_id']) : ''; ?></td>
            <td class="u-small u-muted"><?php echo e($row['detail'] ?: '—'); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php admin_pagination($page, $pages, array('q' => $q ?: null)); ?>
<?php endif; ?>
<?php admin_layout_end(); ?>
