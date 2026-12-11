<?php
require_once __DIR__ . '/include/config.php';
$rows = db_all("SELECT * FROM school_particular ORDER BY id ASC");
$info = site();

$page_title = 'School Particulars';
$page_desc = 'Recognition details, society registration and school particulars for K John Public School, Pipla Nagpur.';
include __DIR__ . '/header.php';
page_hero('School Particulars', 'Recognition, registration and institutional details.', 'assets/img/page-hero/campus.webp', array(array('label' => 'School Particulars')));
?>
<section class="section">
  <div class="container">
    <div class="split" style="align-items:start">
      <div data-reveal>
        <span class="eyebrow">Institutional details</span>
        <h2>Recognised. Registered. Accountable.</h2>
        <div class="prose">
          <?php if ($rows): ?>
            <?php foreach ($rows as $row): ?>
              <div class="card card--pad mb-2"><?php echo $row['value']; ?></div>
            <?php endforeach; ?>
          <?php else: ?>
            <?php empty_state('Particulars are being updated'); ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="card card--pad" data-reveal>
        <span class="eyebrow">Quick facts</span>
        <div class="info-list" style="border:0">
          <div class="info-row"><strong>School</strong><dd><?php echo e(setting('school_name', 'K John Public School')); ?></dd></div>
          <div class="info-row"><strong>Society</strong><dd>Montfort Education Society</dd></div>
          <div class="info-row"><strong>Board</strong><dd>CBSE</dd></div>
          <div class="info-row"><strong>Medium</strong><dd>English</dd></div>
          <div class="info-row"><strong>Address</strong><dd><?php echo e(preg_replace('/\s+/', ' ', (string) ($info['address'] ?? ''))); ?></dd></div>
          <div class="info-row"><strong>Email</strong><dd><a href="mailto:<?php echo e($info['email'] ?? ''); ?>"><?php echo e($info['email'] ?? ''); ?></a></dd></div>
          <div class="info-row"><strong>Phone</strong><dd><?php echo e($info['mobile1'] ?? ''); ?></dd></div>
        </div>
        <a class="btn btn--outline btn--sm mt-3" href="mandatory-disclosures.php"><?php echo icon('file'); ?>Certificates</a>
      </div>
    </div>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/footer.php'; ?>
