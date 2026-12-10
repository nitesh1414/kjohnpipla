<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

$pages = admin_page_defs();
$modules = admin_modules();

admin_layout_start('Content pages', 'pages.php', array('crumb' => 'School website'));
?>
<div class="cms-page-head">
  <div>
    <h2>Content pages</h2>
    <p>Every fixed page on the website. Open one to edit its text, photographs and documents.</p>
  </div>
  <div class="cms-actions">
    <a class="cms-btn cms-btn--ghost" href="../index.php" target="_blank" rel="noopener"><?php echo icon('external'); ?>Open website</a>
  </div>
</div>

<?php foreach (array('Website', 'Pages') as $group): ?>
  <?php $groupPages = array_filter($pages, function ($page) use ($group) { return ($page['group'] ?? 'Pages') === $group; }); ?>
  <?php if (!$groupPages) { continue; } ?>
  <h3 class="u-small u-muted" style="text-transform:uppercase;letter-spacing:.12em;margin:1.25rem 0 .75rem;"><?php echo e($group); ?></h3>
  <div class="cms-grid cms-grid--3">
    <?php foreach ($groupPages as $key => $page): ?>
      <?php
      $count = (int) db_value("SELECT COUNT(*) FROM `" . $page['table'] . "`");
      ?>
      <a class="cms-card cms-card--pad" href="page-edit.php?page=<?php echo e($key); ?>" style="color:inherit;display:flex;gap:.85rem;align-items:flex-start;">
        <span class="cms-stat__icon" style="margin:0;"><?php echo icon($page['icon'] ?? 'file'); ?></span>
        <span style="min-width:0;">
          <strong style="display:block;font-size:.95rem;"><?php echo e($page['label']); ?></strong>
          <span class="u-small u-muted"><?php echo $count; ?> record<?php echo $count === 1 ? '' : 's'; ?> · <?php echo e(ucfirst($page['table'])); ?></span>
        </span>
        <span style="margin-left:auto;color:var(--muted);"><?php echo icon('chevron-right'); ?></span>
      </a>
    <?php endforeach; ?>
  </div>
<?php endforeach; ?>

<h3 class="u-small u-muted" style="text-transform:uppercase;letter-spacing:.12em;margin:1.75rem 0 .75rem;">Lists &amp; records</h3>
<div class="cms-grid cms-grid--2">
  <?php foreach (array('staff', 'smc', 'anti_harassment', 'transport_committee', 'tc_records', 'particulars', 'mes_brothers') as $key): ?>
    <?php $module = $modules[$key]; ?>
    <a class="cms-card cms-card--pad" href="content.php?module=<?php echo e($key); ?>" style="color:inherit;display:flex;gap:.85rem;align-items:center;">
      <span class="cms-stat__icon" style="margin:0;"><?php echo icon($module['icon']); ?></span>
      <span style="min-width:0;">
        <strong style="display:block;font-size:.92rem;"><?php echo e($module['label']); ?></strong>
        <span class="u-small u-muted"><?php echo (int) db_value("SELECT COUNT(*) FROM `" . $module['table'] . "`"); ?> entries · manage list</span>
      </span>
      <span style="margin-left:auto;color:var(--muted);"><?php echo icon('chevron-right'); ?></span>
    </a>
  <?php endforeach; ?>
</div>
<?php admin_layout_end(); ?>
