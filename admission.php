<?php
require_once __DIR__ . '/include/config.php';
$row = db_row("SELECT * FROM admission WHERE id = 1") ?: array();
$brochure = trim((string) ($row['pdf'] ?? ''));
$brochureHref = $brochure ? media_url($brochure, 'admission_pdf') : '';

$sessionYear = admission_year();
$page_title = 'Admissions ' . $sessionYear;
$page_desc = 'Admission procedure, eligibility and online registration for Nursery to Class XII at K John Public School, Pipla Nagpur.';
include __DIR__ . '/header.php';
page_hero('Admissions ' . $sessionYear, 'Nursery to Class XII · CBSE · Applications open for the ' . $sessionYear . ' session.', 'assets/img/page-hero/children.webp', array(array('label' => 'Admissions')));
?>
<section class="section">
  <div class="container">
    <div class="split">
      <div class="split__body" data-reveal>
        <span class="eyebrow">Start here</span>
        <h2>A clear, unhurried admission process</h2>
        <div class="prose">
          <?php echo !empty($row['description']) ? $row['description'] : '<p>Admission details are being updated. Please call the school office for the current procedure.</p>'; ?>
        </div>
        <div class="btn-group mt-3">
          <a class="btn btn--accent" href="online-reg.php"><?php echo icon('edit'); ?>Registration form</a>
          <?php if ($brochureHref): ?>
            <a class="btn btn--outline" href="<?php echo e($brochureHref); ?>" target="_blank" rel="noopener"><?php echo icon('download'); ?>Download brochure</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="split__media" data-reveal>
        <div class="card card--pad">
          <span class="eyebrow">At a glance</span>
          <div class="info-list" style="border:0">
            <div class="info-row"><strong>Session</strong><dd><?php echo e($sessionYear); ?></dd></div>
            <div class="info-row"><strong>Classes</strong><dd>Nursery to Class XII</dd></div>
            <div class="info-row"><strong>Board</strong><dd>CBSE</dd></div>
            <div class="info-row"><strong>Medium</strong><dd>English</dd></div>
            <div class="info-row"><strong>Registration</strong><dd>Online or at the school office</dd></div>
            <div class="info-row"><strong>Documents</strong><dd>Birth certificate, previous report card, photographs</dd></div>
          </div>
          <div class="alert alert--info mt-3" style="margin-bottom:0"><?php echo icon('info'); ?><span>Submitting the registration form does not guarantee admission.</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section--alt">
  <div class="container">
    <?php section_heading('How it works', 'Three steps from enquiry to admission'); ?>
    <div class="grid-3">
      <article class="card card--pad card--hover" data-reveal>
        <span class="badge badge--accent">Step 1</span>
        <h3 class="mt-2">Enquire online</h3>
        <p class="muted" style="font-size:.92rem">Complete the registration form. Our team will acknowledge within two working days and share the next available interaction date.</p>
      </article>
      <article class="card card--pad card--hover" data-reveal>
        <span class="badge badge--accent">Step 2</span>
        <h3 class="mt-2">Visit &amp; interact</h3>
        <p class="muted" style="font-size:.92rem">Meet the teachers, see the classrooms and bring your child along. For senior classes a short interaction helps us place the student correctly.</p>
      </article>
      <article class="card card--pad card--hover" data-reveal>
        <span class="badge badge--accent">Step 3</span>
        <h3 class="mt-2">Confirm admission</h3>
        <p class="muted" style="font-size:.92rem">Submit the documents and pay the fee at the office. You will receive the school diary, uniform and transport details.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <div class="card card--pad" data-reveal>
        <span class="feature__icon"><?php echo icon('rupee'); ?></span>
        <h3>Fees</h3>
        <p class="muted">Class-wise fee structure, including transport and other charges, is published for parents.</p>
        <a class="link-arrow" href="fees-structure.php">View fee structure <?php echo icon('arrow-right'); ?></a>
      </div>
      <div class="card card--pad" data-reveal>
        <span class="feature__icon"><?php echo icon('bus'); ?></span>
        <h3>Transport</h3>
        <p class="muted">Bus routes, stops and safety arrangements for families across Pipla, Besa and nearby areas.</p>
        <a class="link-arrow" href="transport.php">Transport details <?php echo icon('arrow-right'); ?></a>
      </div>
    </div>
  </div>
</section>
<?php cta_band('Questions before you apply?', 'Speak to our admission team — we will explain the process, fees and documents in simple terms.'); ?>
<?php include __DIR__ . '/footer.php'; ?>
