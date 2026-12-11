<?php
require_once __DIR__ . '/include/config.php';
$rows = db_all("SELECT * FROM school_fees_structure ORDER BY id ASC");

$page_title = 'Fee Structure';
$page_desc = 'Class-wise fee structure for K John Public School, Pipla Nagpur — published for parents and guardians.';
include __DIR__ . '/header.php';
page_hero('Fee Structure', 'Transparent, published fee details for every class.', 'assets/img/page-hero/campus.webp', array(array('label' => 'Fee Structure')));
?>
<section class="section">
  <div class="container">
    <div class="cluster" style="justify-content:space-between;align-items:flex-end;margin-bottom:1.5rem">
      <div class="section-heading" style="margin:0" data-reveal>
        <span class="eyebrow"><?php echo e(admission_year()); ?></span>
        <h2>Fees at a glance</h2>
        <p>Fee statements are published as PDF documents. For instalment dates and payment modes, contact the office.</p>
      </div>
      <a class="btn btn--outline btn--sm" href="contact.php"><?php echo icon('phone'); ?>Fee enquiry</a>
    </div>
    <div data-reveal>
      <?php document_list($rows, 'school_fees_structure_gallary'); ?>
    </div>
    <div class="grid-3 mt-4">
      <div class="card card--pad" data-reveal>
        <span class="badge">Payment</span>
        <h3 class="mt-2" style="font-size:1rem">How to pay</h3>
        <p class="muted" style="font-size:.88rem">Fees are accepted at the school office by cheque, demand draft or the approved digital modes notified each term.</p>
      </div>
      <div class="card card--pad" data-reveal>
        <span class="badge badge--green">Concessions</span>
        <h3 class="mt-2" style="font-size:1rem">Concessions</h3>
        <p class="muted" style="font-size:.88rem">Sibling and staff concessions are available as per school policy. Please ask the office for eligibility details.</p>
      </div>
      <div class="card card--pad" data-reveal>
        <span class="badge badge--accent">Receipts</span>
        <h3 class="mt-2" style="font-size:1rem">Receipts</h3>
        <p class="muted" style="font-size:.88rem">Always collect a numbered receipt. For duplicate receipts or fee reconciliation, write to the accounts desk.</p>
      </div>
    </div>
  </div>
</section>
<?php cta_band('Need help with fees?', 'Our accounts desk can explain instalments, concessions and receipts. Call or visit during office hours.'); ?>
<?php include __DIR__ . '/footer.php'; ?>
