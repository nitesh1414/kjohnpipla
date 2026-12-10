<?php
require_once __DIR__ . '/include/config.php';
$row = db_row("SELECT * FROM school_incharge WHERE id = 1") ?: array();
$name = trim((string) ($row['name'] ?? ''));
$message = trim((string) ($row['des2'] ?? ''));
$image = media_url($row['image'] ?? '', 'school_incharge');

$page_title = 'School Incharge';
$page_desc = 'The School Incharge at K John Public School supports students, parents and teachers every day.';
include __DIR__ . '/header.php';
page_hero('School Incharge', 'The first point of contact for students and families through the school day.', 'assets/img/page-hero/children.webp', array(array('label' => 'School Incharge')));
?>
<section class="section">
  <div class="container">
    <div class="profile">
      <div class="profile__photo" data-reveal>
        <?php if ($image && is_file(KJPS_ROOT . '/' . $image)): ?>
          <img src="<?php echo e(img_variant($image, 760)); ?>" alt="<?php echo e($name ?: 'School Incharge'); ?>">
        <?php else: ?>
          <div style="aspect-ratio:4/5;display:grid;place-items:center;background:linear-gradient(160deg,var(--brand-050),#fff);color:var(--brand-500)">
            <?php echo icon('user'); ?>
          </div>
        <?php endif; ?>
      </div>
      <div data-reveal>
        <span class="badge">School Incharge</span>
        <h2 class="mt-2"><?php echo e($name ?: 'School Incharge, K John Public School'); ?></h2>
        <div class="prose">
          <?php if ($message): ?>
            <?php echo $message; ?>
          <?php else: ?>
            <p>Profile details are being updated. For day-to-day matters — attendance, leave, transport or discipline — the school office will connect you with the incharge.</p>
            <?php empty_state('Profile coming soon', 'This profile will be published shortly.'); ?>
          <?php endif; ?>
        </div>
        <div class="btn-group mt-3">
          <a class="btn" href="contact.php"><?php echo icon('message'); ?>Reach the office</a>
          <a class="btn btn--outline" href="our-founder.php">Our founder <?php echo icon('arrow-right'); ?></a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/footer.php'; ?>
