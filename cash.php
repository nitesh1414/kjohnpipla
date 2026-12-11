<?php
require_once __DIR__ . '/include/config.php';
$rows = db_all("SELECT * FROM `committee-for-anti-sexual` ORDER BY id ASC");

$page_title = 'Anti-Sexual Harassment Committee';
$page_desc = 'The Committee for Anti Sexual Harassment (CASH) at K John Public School — members and how to reach them.';
include __DIR__ . '/header.php';
page_hero('Committee Against Sexual Harassment', 'A safe, confidential channel for students and staff under the POSH framework.', 'assets/img/page-hero/campus.webp', array(array('label' => 'CASH')));
?>
<section class="section">
  <div class="container">
    <div class="alert alert--info" data-reveal><?php echo icon('shield'); ?><span>Any concern shared with this committee is treated with strict confidentiality. You may also write directly to the Principal or the school office.</span></div>
    <?php if ($rows): ?>
      <div class="table-wrap mt-2" data-reveal>
        <table class="table">
          <thead><tr><th>Designation</th><th>Name</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <tr><td><?php echo e($row['key_name']); ?></td><td><strong><?php echo e($row['value']); ?></strong></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="mt-2" data-reveal><?php empty_state('Committee details are being updated', 'Please contact the Principal\'s office for the current committee composition.'); ?></div>
    <?php endif; ?>
    <div class="grid-3 mt-4" data-reveal>
      <div class="card card--pad">
        <span class="feature__icon"><?php echo icon('lock'); ?></span>
        <h3 style="font-size:1rem">Confidential</h3>
        <p class="muted" style="font-size:.88rem">Complaints are recorded privately and reviewed only by committee members.</p>
      </div>
      <div class="card card--pad">
        <span class="feature__icon"><?php echo icon('clock'); ?></span>
        <h3 style="font-size:1rem">Timely response</h3>
        <p class="muted" style="font-size:.88rem">Every written complaint is acknowledged and a hearing is scheduled promptly.</p>
      </div>
      <div class="card card--pad">
        <span class="feature__icon"><?php echo icon('users'); ?></span>
        <h3 style="font-size:1rem">Support</h3>
        <p class="muted" style="font-size:.88rem">Counselling and support are arranged for anyone who needs it.</p>
      </div>
    </div>
  </div>
</section>
<?php cta_band('Reach the committee', 'Write to the school office marked “Confidential — CASH” or call to schedule a private meeting.'); ?>
<?php include __DIR__ . '/footer.php'; ?>
