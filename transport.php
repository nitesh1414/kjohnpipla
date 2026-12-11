<?php
require_once __DIR__ . '/include/config.php';
$rows = db_all("SELECT * FROM transport_committee ORDER BY id ASC");
$transport = db_all("SELECT * FROM transport ORDER BY id ASC");

$page_title = 'Transport Committee';
$page_desc = 'School transport routes, bus safety arrangements and the transport committee at K John Public School, Pipla Nagpur.';
include __DIR__ . '/header.php';
page_hero('Transport', 'Safe, reliable school transport across Pipla, Besa and nearby areas.', 'assets/img/page-hero/children.webp', array(array('label' => 'Transport')));
?>
<section class="section">
  <div class="container">
    <div class="split">
      <div class="split__body" data-reveal>
        <span class="eyebrow">Getting to school</span>
        <h2>Looked after from doorstep to classroom</h2>
        <p class="lead">Our buses are driven by trained drivers and supported by attendants. Routes are planned so that no child travels longer than necessary.</p>
        <ul class="check-list">
          <li><?php echo icon('check-circle'); ?><span>Verified drivers and trained attendants on every route</span></li>
          <li><?php echo icon('check-circle'); ?><span>GPS-monitored buses with first-aid kits and fire extinguishers</span></li>
          <li><?php echo icon('check-circle'); ?><span>Pick-up and drop updates shared with parents on request</span></li>
        </ul>
      </div>
      <div class="card card--pad" data-reveal>
        <span class="eyebrow">Ask us</span>
        <h3 style="font-size:1.1rem">Find the stop nearest to you</h3>
        <p class="muted" style="font-size:.9rem">Share your locality and we will confirm the closest stop, timing and monthly fee.</p>
        <a class="btn btn--accent btn--sm" href="contact.php?subject=Transport"><?php echo icon('message'); ?>Request route details</a>
      </div>
    </div>

    <?php if ($transport): ?>
      <div class="table-wrap mt-4" data-reveal>
        <table class="table">
          <thead><tr><th>Facility</th><th>Details</th></tr></thead>
          <tbody>
            <?php foreach ($transport as $t): ?>
              <tr><td><?php echo e($t['Transport_Facility']); ?></td><td><?php echo e($t['Facility']); ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <div class="section-heading mt-4" data-reveal>
      <span class="eyebrow">Governance</span>
      <h2 style="font-size:1.8rem">Transport committee</h2>
    </div>
    <?php if ($rows): ?>
      <div class="table-wrap" data-reveal>
        <table class="table">
          <thead><tr><th>Name</th><th>Description</th><th>Address</th><th>Contact</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <tr><td><strong><?php echo e($row['name']); ?></strong></td><td><?php echo e($row['description']); ?></td><td><?php echo e($row['address']); ?></td><td><?php echo e($row['contact']); ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div data-reveal><?php empty_state('Committee details are being updated', 'Please contact the school office for transport-related concerns.'); ?></div>
    <?php endif; ?>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/footer.php'; ?>
