<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

$stats = array(
    'applications' => (int) db_value("SELECT COUNT(*) FROM tbl_onlinereg"),
    'applications_new' => (int) db_value("SELECT COUNT(*) FROM tbl_onlinereg WHERE status = 'open' OR status IS NULL OR status = ''"),
    'messages_new' => (int) db_value("SELECT COUNT(*) FROM messages WHERE status = 'new'"),
    'news' => (int) db_value("SELECT COUNT(*) FROM recent_news"),
    'events' => (int) db_value("SELECT COUNT(*) FROM recent_events"),
    'photos' => (int) db_value("SELECT COUNT(*) FROM tblimages"),
    'staff' => (int) db_value("SELECT COUNT(*) FROM staff_list"),
    'slides' => (int) db_value("SELECT COUNT(*) FROM home_slider WHERE is_active = 1"),
);

$recentApplications = db_all("SELECT regid, studentname, class, intname, gender, fathername, ctnno, dor, status FROM tbl_onlinereg ORDER BY regid DESC LIMIT 6");
$recentMessages = db_all("SELECT id, name, email, phone, subject, message, status, created_at FROM messages ORDER BY id DESC LIMIT 5");

// Applications for the last six months.
$months = array();
$counts = array();
for ($i = 5; $i >= 0; $i--) {
    $key = date('Y-m', strtotime("-$i months"));
    $months[$key] = date('M', strtotime($key . '-01'));
    $counts[$key] = 0;
}
$rows = db_all("SELECT substr(dor, 1, 7) AS ym, COUNT(*) AS total FROM tbl_onlinereg WHERE dor IS NOT NULL GROUP BY substr(dor, 1, 7)");
foreach ($rows as $row) {
    if (isset($counts[$row['ym']])) {
        $counts[$row['ym']] = (int) $row['total'];
    }
}
$maxCount = max(1, max($counts));

// Content readiness checklist.
$checks = array(
    array('label' => 'Home slider has live slides', 'ok' => $stats['slides'] > 0, 'href' => 'content.php?module=slider'),
    array('label' => 'Mandatory disclosures uploaded', 'ok' => (int) db_value("SELECT COUNT(*) FROM mandatory_disclosure WHERE file_name <> ''") >= 5, 'href' => 'content.php?module=disclosures'),
    array('label' => 'Staff directory published', 'ok' => $stats['staff'] > 0, 'href' => 'content.php?module=staff'),
    array('label' => 'Gallery albums visible', 'ok' => $stats['photos'] > 0, 'href' => 'media.php'),
    array('label' => 'Contact details set', 'ok' => (setting('mobile1') !== '' && setting('email') !== ''), 'href' => 'settings.php'),
    array('label' => 'School logo uploaded', 'ok' => is_file(KJPS_ROOT . '/site_logo/' . setting('site_logo', 'kjps_logo.png')), 'href' => 'settings.php'),
);
$done = count(array_filter($checks, function ($c) { return $c['ok']; }));

admin_layout_start('Dashboard', 'dashboard.php', array('crumb' => 'Overview'));
?>
<section class="cms-hero">
  <div>
    <h2>Good <?php echo (date('H') < 12 ? 'morning' : (date('H') < 17 ? 'afternoon' : 'evening')); ?>, <?php echo e(admin_name()); ?>.</h2>
    <p><?php echo $stats['applications_new']; ?> admission enquir<?php echo $stats['applications_new'] === 1 ? 'y' : 'ies'; ?> and <?php echo $stats['messages_new']; ?> new message<?php echo $stats['messages_new'] === 1 ? '' : 's'; ?> are waiting. Everything else on the site is up to date.</p>
  </div>
  <div class="cms-hero__actions">
    <a class="cms-btn cms-btn--accent" href="content.php?module=news&amp;action=new"><?php echo icon('plus'); ?>Post news</a>
    <a class="cms-btn" href="../index.php" target="_blank" rel="noopener"><?php echo icon('external'); ?>View website</a>
  </div>
</section>

<div class="cms-stats">
  <a class="cms-stat" href="applications.php">
    <span class="cms-stat__icon"><?php echo icon('clipboard'); ?></span>
    <div class="cms-stat__value"><?php echo $stats['applications']; ?></div>
    <div class="cms-stat__label">Admission enquiries</div>
    <?php if ($stats['applications_new']): ?><span class="cms-stat__trend"><?php echo $stats['applications_new']; ?> new</span><?php endif; ?>
  </a>
  <a class="cms-stat" href="messages.php">
    <span class="cms-stat__icon"><?php echo icon('message'); ?></span>
    <div class="cms-stat__value"><?php echo $stats['messages_new']; ?></div>
    <div class="cms-stat__label">Unread messages</div>
  </a>
  <a class="cms-stat" href="content.php?module=news">
    <span class="cms-stat__icon"><?php echo icon('newspaper'); ?></span>
    <div class="cms-stat__value"><?php echo $stats['news'] + $stats['events']; ?></div>
    <div class="cms-stat__label">News &amp; events published</div>
  </a>
  <a class="cms-stat" href="media.php">
    <span class="cms-stat__icon"><?php echo icon('camera'); ?></span>
    <div class="cms-stat__value"><?php echo $stats['photos']; ?></div>
    <div class="cms-stat__label">Gallery photographs</div>
  </a>
</div>

<div class="cms-grid cms-grid--3">
  <section class="cms-card" style="grid-column: span 2;">
    <header class="cms-card__head">
      <div>
        <h3>Admission enquiries</h3>
        <p>Last six months</p>
      </div>
      <a class="cms-link" href="applications.php">Open inbox →</a>
    </header>
    <div class="cms-card--pad">
      <div class="cms-chart" role="img" aria-label="Admission enquiries per month">
        <?php foreach ($counts as $key => $total): ?>
          <div class="cms-chart__bar">
            <div class="cms-chart__fill" style="height: <?php echo max(4, round($total / $maxCount * 100)); ?>%;">
              <span><?php echo $total; ?></span>
            </div>
            <div class="cms-chart__label"><?php echo e($months[$key]); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cms-card">
    <header class="cms-card__head">
      <div>
        <h3>Quick actions</h3>
        <p>Common office tasks</p>
      </div>
    </header>
    <div class="cms-card--pad">
      <div class="cms-quick">
        <a href="content.php?module=news&amp;action=new"><?php echo icon('newspaper'); ?>Post news</a>
        <a href="content.php?module=events&amp;action=new"><?php echo icon('calendar'); ?>Add an event</a>
        <a href="media.php#upload"><?php echo icon('camera'); ?>Upload photos</a>
        <a href="content.php?module=staff&amp;action=new"><?php echo icon('users'); ?>Add staff</a>
        <a href="documents.php"><?php echo icon('folder'); ?>Documents</a>
        <a href="settings.php"><?php echo icon('settings'); ?>Site settings</a>
      </div>
    </div>
  </section>
</div>

<div class="cms-grid cms-grid--2 u-mt-2">
  <section class="cms-card">
    <header class="cms-card__head">
      <div>
        <h3>Latest enquiries</h3>
        <p>Newest admission forms</p>
      </div>
      <a class="cms-link" href="applications.php">All →</a>
    </header>
    <?php if ($recentApplications): ?>
      <div class="cms-table-wrap" style="border:0;box-shadow:none;">
        <table class="cms-table" style="min-width:0;">
          <tbody>
          <?php foreach ($recentApplications as $app): ?>
            <tr>
              <td>
                <div class="cms-table__title">
                  <span class="cms-avatar" style="width:32px;height:32px;font-size:.8rem;"><?php echo e(strtoupper(substr($app['studentname'] ?: '?', 0, 1))); ?></span>
                  <span>
                    <strong><?php echo e($app['studentname'] ?: 'Unnamed enquiry'); ?></strong>
                    <span>Class <?php echo e($app['class']); ?> · <?php echo e($app['intname']); ?></span>
                  </span>
                </div>
              </td>
              <td class="u-small u-muted u-nowrap"><?php echo e(admin_time_ago($app['dor'])); ?></td>
              <td class="u-right"><a class="cms-row-btn" href="applications.php?id=<?php echo (int) $app['regid']; ?>" aria-label="Open enquiry"><?php echo icon('chevron-right'); ?></a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="cms-empty">
        <?php echo icon('clipboard'); ?>
        <h3>No enquiries yet</h3>
        <p>Forms submitted through the website will appear here.</p>
      </div>
    <?php endif; ?>
  </section>

  <section class="cms-card">
    <header class="cms-card__head">
      <div>
        <h3>Inbox</h3>
        <p>Latest messages from the contact form</p>
      </div>
      <a class="cms-link" href="messages.php">All →</a>
    </header>
    <?php if ($recentMessages): ?>
      <?php foreach ($recentMessages as $message): ?>
        <div class="message-item">
          <div class="message-item__head">
            <div>
              <strong><?php echo e($message['name']); ?></strong>
              <span><?php echo e($message['subject'] ?: 'General enquiry'); ?> · <?php echo e(admin_time_ago($message['created_at'])); ?></span>
            </div>
            <span class="cms-pill <?php echo $message['status'] === 'new' ? 'cms-pill--orange' : 'cms-pill--grey'; ?>"><?php echo e($message['status']); ?></span>
          </div>
        </div>
      <?php endforeach; ?>
      <div class="cms-card--pad">
        <a class="cms-btn cms-btn--soft cms-btn--block" href="messages.php">Open inbox</a>
      </div>
    <?php else: ?>
      <div class="cms-empty">
        <?php echo icon('message'); ?>
        <h3>Inbox is clear</h3>
        <p>Messages from parents appear here.</p>
      </div>
    <?php endif; ?>
  </section>
</div>

<section class="cms-card u-mt-2">
  <header class="cms-card__head">
    <div>
      <h3>Website readiness</h3>
      <p><?php echo $done; ?> of <?php echo count($checks); ?> checks complete</p>
    </div>
    <a class="cms-link" href="../index.php" target="_blank" rel="noopener">Preview site →</a>
  </header>
  <div class="cms-card--pad">
    <div class="cms-grid cms-grid--2">
      <?php foreach ($checks as $check): ?>
        <a class="u-flex" href="<?php echo e($check['href']); ?>" style="padding:.55rem .7rem;border:1px solid var(--line);border-radius:10px;color:<?php echo $check['ok'] ? 'var(--ink-soft)' : 'var(--ink)'; ?>;">
          <span style="color: <?php echo $check['ok'] ? 'var(--green)' : 'var(--muted)'; ?>; display:inline-flex;"><?php echo icon($check['ok'] ? 'check-circle' : 'alert'); ?></span>
          <span class="u-small"><?php echo e($check['label']); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php admin_layout_end(); ?>
