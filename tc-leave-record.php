<?php
require_once __DIR__ . '/include/config.php';
$rows = db_all("SELECT * FROM tcleave_record_data ORDER BY id DESC LIMIT 200");
$docs = db_all("SELECT * FROM tcleave_record_pdf ORDER BY id ASC");

$page_title = 'TC & Leave Record';
$page_desc = 'Transfer certificate and leave records published by K John Public School, Pipla Nagpur.';
include __DIR__ . '/header.php';
page_hero('TC & Leave Record', 'Transfer certificate registers and published records.', 'assets/img/page-hero/campus.webp', array(array('label' => 'TC & Leave Record')));
?>
<section class="section">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="eyebrow">Records</span>
      <h2>Transfer certificates issued</h2>
      <p>For a duplicate TC or a correction, please write to the school office with the pupil name, class and admission number.</p>
    </div>
    <?php if ($rows): ?>
      <div class="table-wrap" data-reveal>
        <table class="table">
          <thead><tr><th>TC No.</th><th>Adm. No.</th><th>Pupil name</th><th>Class last studied</th><th>Last attendance</th><th>Date of issue</th><th>Year</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <tr>
                <td><?php echo e($row['tc_no']); ?></td>
                <td><?php echo e($row['adm_no']); ?></td>
                <td><strong><?php echo e($row['pupil_name']); ?></strong></td>
                <td><?php echo e($row['class_last_studied']); ?></td>
                <td><?php echo e(kjps_date($row['last_date_of_attendance'])); ?></td>
                <td><?php echo e(kjps_date($row['date_of_issue'])); ?></td>
                <td><?php echo e($row['year']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div data-reveal><?php empty_state('No TC records published yet', 'The register will appear here once the office publishes it. You can still request a transcript or duplicate certificate.'); ?></div>
    <?php endif; ?>

    <div class="mt-4" data-reveal>
      <span class="eyebrow">Documents</span>
      <h3 style="font-size:1.3rem;margin-bottom:1rem">Published PDFs</h3>
      <?php document_list($docs, 'tcleave_record_pdf'); ?>
    </div>
  </div>
</section>
<?php cta_band('Need your child’s TC?', 'Apply at the office with the pupil name, class and admission number. We will confirm the status by phone.'); ?>
<?php include __DIR__ . '/footer.php'; ?>
