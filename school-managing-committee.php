<?php
require_once __DIR__ . '/include/config.php';
$text = db_row("SELECT * FROM managing_committee_text WHERE id = 1") ?: array();
$members = db_all("SELECT * FROM school_managing_committee ORDER BY id ASC");

$page_title = 'School Managing Committee';
$page_desc = 'Members of the School Managing Committee at K John Public School, Pipla Nagpur.';
include __DIR__ . '/header.php';
page_hero('School Managing Committee', 'Governance that keeps the school accountable to students and families.', 'assets/img/page-hero/children.webp', array(array('label' => 'Managing Committee')));
?>
<section class="section">
  <div class="container">
    <?php if (!empty($text['description']) && trim(strip_tags($text['description'])) !== 'Updating Text now5'): ?>
      <div class="prose container--narrow" style="padding:0" data-reveal><?php echo $text['description']; ?></div>
    <?php endif; ?>

    <?php if ($members): ?>
      <div class="table-wrap mt-3" data-reveal>
        <table class="table">
          <thead><tr><th>Name</th><th>Father / Spouse</th><th>Designation</th><th>Occupation</th><th>Residential address</th></tr></thead>
          <tbody>
            <?php foreach ($members as $m): ?>
              <tr>
                <td><strong><?php echo e($m['member_name']); ?></strong></td>
                <td><?php echo e($m['father_spouse_name']); ?></td>
                <td><?php echo e($m['designation']); ?></td>
                <td><?php echo e($m['occupation']); ?></td>
                <td><?php echo e($m['res_address']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="mt-2" data-reveal><?php empty_state('Committee list is being updated', 'The current committee members will be published here shortly. Please contact the office for details.'); ?></div>
    <?php endif; ?>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/footer.php'; ?>
