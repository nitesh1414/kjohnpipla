<?php
require_once __DIR__ . '/include/config.php';
$row = db_row("SELECT * FROM infrastructure ORDER BY id DESC LIMIT 1") ?: array();
$photos = gallery_files('infrastructure_gallery', 24);

$page_title = 'Infrastructure & Campus';
$page_desc = 'Classrooms, laboratories, library, sports facilities and transport at K John Public School, Pipla Nagpur.';
include __DIR__ . '/header.php';
page_hero('Our Campus', 'Purpose-built learning spaces on Besa Road, with room to grow.', 'assets/img/page-hero/campus.webp', array(array('label' => 'Campus')));
?>
<section class="section">
  <div class="container">
    <div class="split">
      <div class="split__body" data-reveal>
        <span class="eyebrow">The campus</span>
        <h2>Designed for how children actually learn</h2>
        <div class="prose">
          <?php if (!empty($row['description'])): ?>
            <?php echo $row['description']; ?>
          <?php else: ?>
            <?php empty_state('Campus information is being updated'); ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="split__media" data-reveal>
        <div class="card card--pad" style="background:var(--brand-050);border:0">
          <span class="eyebrow">Facilities at a glance</span>
          <ul class="check-list" style="margin-bottom:0">
            <li><?php echo icon('check-circle'); ?><span>Smart classrooms and activity rooms</span></li>
            <li><?php echo icon('check-circle'); ?><span>Science, computer and language laboratories</span></li>
            <li><?php echo icon('check-circle'); ?><span>Library and reading corner</span></li>
            <li><?php echo icon('check-circle'); ?><span>Playground, indoor games and assembly ground</span></li>
            <li><?php echo icon('check-circle'); ?><span>Safe drinking water, medical room and transport</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if ($photos): ?>
<section class="section section--alt">
  <div class="container">
    <?php section_heading('Walk through', 'Campus gallery', 'Photographs of our classrooms, corridors and grounds.'); ?>
    <div class="photo-grid" data-reveal>
      <?php foreach (array_slice($photos, 0, 12) as $photo): ?>
        <a href="<?php echo e($photo); ?>" data-lightbox=".photo-grid a" data-caption="K John Public School campus">
          <img src="<?php echo e(img_variant($photo, 720)); ?>" alt="Campus photograph" loading="lazy">
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="grid-3">
      <article class="feature" data-reveal>
        <span class="feature__icon"><?php echo icon('bus'); ?></span>
        <h3>School transport</h3>
        <p>Route-based bus service covering Pipla, Besa, Mihan and nearby localities, with trained drivers and attendants.</p>
        <a class="link-arrow mt-2" href="transport.php">Transport committee <?php echo icon('arrow-right'); ?></a>
      </article>
      <article class="feature" data-reveal>
        <span class="feature__icon"><?php echo icon('shield'); ?></span>
        <h3>Safety &amp; wellbeing</h3>
        <p>CCTV coverage, verified staff, fire safety certification, sanitation checks and a trained first-aid team.</p>
        <a class="link-arrow mt-2" href="mandatory-disclosures.php">Safety certificates <?php echo icon('arrow-right'); ?></a>
      </article>
      <article class="feature" data-reveal>
        <span class="feature__icon"><?php echo icon('book'); ?></span>
        <h3>Learning resources</h3>
        <p>Well-stocked library, digital smart boards and a computer lab that supports the CBSE curriculum.</p>
        <a class="link-arrow mt-2" href="gallery.php">See the gallery <?php echo icon('arrow-right'); ?></a>
      </article>
    </div>
  </div>
</section>
<?php cta_band('Visit the campus yourself', 'Campus tours run Monday to Saturday, 9:00 AM to 3:00 PM. Call ahead so we can plan with you.'); ?>
<?php include __DIR__ . '/footer.php'; ?>
