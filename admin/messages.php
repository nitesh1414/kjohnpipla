<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

$statuses = array('new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? '')) {
        flash('error', 'Your session expired. Please try again.');
        redirect('messages.php');
    }
    $id = (int) post('id');
    $action = post('action');
    if ($action === 'delete' && $id) {
        db_query("DELETE FROM messages WHERE id = ?", array($id));
        activity_log('deleted', 'message', $id, '');
        flash('success', 'Message deleted.');
    } elseif ($id && isset($statuses[post('status')])) {
        $status = post('status');
        db_query("UPDATE messages SET status = ? WHERE id = ?", array($status, $id));
        activity_log('updated', 'message', $id, 'Status → ' . $status);
        flash('success', 'Message marked as ' . strtolower($statuses[$status]) . '.');
    }
    redirect('messages.php' . (get_param('status') ? '?status=' . urlencode(get_param('status')) : ''));
}

$q = get_param('q');
$statusFilter = get_param('status');
$where = '1=1';
$params = array();
if ($q !== '') {
    $where .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR subject LIKE ? OR message LIKE ?)";
    $like = '%' . $q . '%';
    $params = array_merge($params, array($like, $like, $like, $like, $like));
}
if (isset($statuses[$statusFilter])) {
    $where .= " AND status = ?";
    $params[] = $statusFilter;
}

$page = max(1, (int) get_param('page', '1'));
$perPage = 15;
$total = (int) db_value("SELECT COUNT(*) FROM messages WHERE $where", $params);
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;
$messages = db_all("SELECT * FROM messages WHERE $where ORDER BY id DESC LIMIT $perPage OFFSET $offset", $params);
$newCount = (int) db_value("SELECT COUNT(*) FROM messages WHERE status = 'new'");

admin_layout_start('Messages', 'messages.php', array('crumb' => 'Enquiries'));
?>
<div class="cms-page-head">
  <div>
    <h2>Inbox</h2>
    <p><?php echo $newCount; ?> unread · <?php echo (int) db_value("SELECT COUNT(*) FROM messages"); ?> total. Messages sent through the contact form on the website.</p>
  </div>
</div>

<div class="cms-toolbar">
  <div class="cms-tabs" style="margin:0;border:0;flex:1;">
    <a class="cms-tab<?php echo $statusFilter === '' ? ' is-active' : ''; ?>" href="messages.php">All</a>
    <?php foreach ($statuses as $key => $label): ?>
      <a class="cms-tab<?php echo $statusFilter === $key ? ' is-active' : ''; ?>" href="messages.php?status=<?php echo e($key); ?>"><?php echo e($label); ?><?php if ($key === 'new' && $newCount): ?> (<?php echo $newCount; ?>)<?php endif; ?></a>
    <?php endforeach; ?>
  </div>
  <form method="get" action="messages.php" class="cms-search" style="margin:0;">
    <?php echo icon('search'); ?>
    <?php if ($statusFilter): ?><input type="hidden" name="status" value="<?php echo e($statusFilter); ?>"><?php endif; ?>
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search messages…" aria-label="Search messages">
  </form>
</div>

<?php if (!$messages): ?>
  <div class="cms-card cms-empty">
    <?php echo icon('message'); ?>
    <h3><?php echo $q !== '' ? 'No messages match that search' : 'Nothing in the inbox'; ?></h3>
    <p><?php echo $q !== '' ? 'Try another word or clear the search.' : 'Messages from the contact form will land here.'; ?></p>
  </div>
<?php else: ?>
  <div class="cms-card">
    <?php foreach ($messages as $message): ?>
      <?php $isNew = $message['status'] === 'new'; ?>
      <article class="message-item" style="<?php echo $isNew ? 'background:#fffdf8;' : ''; ?>">
        <div class="message-item__head">
          <div>
            <strong><?php echo e($message['name']); ?></strong>
            <span>
              <?php echo e($message['subject'] ?: 'General enquiry'); ?> ·
              <?php echo e(admin_time_ago($message['created_at'])); ?>
              <?php if ($message['source']): ?> · via <?php echo e($message['source']); ?><?php endif; ?>
            </span>
            <span class="u-small u-muted">
              <?php if ($message['email']): ?><a href="mailto:<?php echo e($message['email']); ?>"><?php echo e($message['email']); ?></a><?php endif; ?>
              <?php if ($message['phone']): ?> · <a href="tel:<?php echo e($message['phone']); ?>"><?php echo e($message['phone']); ?></a><?php endif; ?>
            </span>
          </div>
          <span class="cms-pill <?php echo $message['status'] === 'new' ? 'cms-pill--orange' : ($message['status'] === 'replied' ? 'cms-pill--green' : 'cms-pill--grey'); ?>"><?php echo e($statuses[$message['status']] ?? $message['status']); ?></span>
        </div>
        <p class="message-item__body"><?php echo nl2br(e($message['message'])); ?></p>
        <div class="message-item__actions">
          <?php if ($message['email']): ?>
            <a class="cms-btn cms-btn--sm cms-btn--ghost" href="mailto:<?php echo e($message['email']); ?>?subject=<?php echo e(rawurlencode('Re: ' . ($message['subject'] ?: 'Your enquiry to K John Public School'))); ?>"><?php echo icon('message'); ?>Reply by email</a>
          <?php endif; ?>
          <?php foreach ($statuses as $key => $label): ?>
            <?php if ($key === $message['status']) { continue; } ?>
            <form method="post" action="messages.php<?php echo $statusFilter ? '?status=' . e($statusFilter) : ''; ?>">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo (int) $message['id']; ?>">
              <input type="hidden" name="status" value="<?php echo e($key); ?>">
              <button class="cms-btn cms-btn--sm cms-btn--soft" type="submit">Mark <?php echo e(strtolower($label)); ?></button>
            </form>
          <?php endforeach; ?>
          <form method="post" action="messages.php" data-confirm="Delete this message? This cannot be undone.">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int) $message['id']; ?>">
            <input type="hidden" name="action" value="delete">
            <button class="cms-row-btn cms-row-btn--danger" type="submit" aria-label="Delete message"><?php echo icon('trash'); ?></button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php admin_pagination($page, $pages, array('q' => $q ?: null, 'status' => $statusFilter ?: null)); ?>
<?php endif; ?>
<?php admin_layout_end(); ?>
