<?php
require_once __DIR__ . '/include/config.php';
$row = db_row("SELECT * FROM principle WHERE id = 1") ?: array();
$name = trim((string) ($row['name'] ?? ''));
$message = trim((string) ($row['des2'] ?? ''));
$image = media_url($row['image'] ?? '', 'principle_gallery');

$page_title = 'Principal';
$page_desc = 'A message from the Principal of K John Public School, Pipla — our approach to learning and student wellbeing.';
include __DIR__ . '/header.php';
page_hero('Principal', 'Leadership that keeps learning, wellbeing and values at the centre.', 'assets/img/page-hero/campus.webp', array(array('label' => 'Principal')));
?>
<section class="section">
  <div class="container">
    <div class="profile">
      <div class="profile__photo" data-reveal>
        <?php if ($image && is_file(KJPS_ROOT . '/' . $image)): ?>
          <img src="<?php echo e(img_variant($image, 760)); ?>" alt="<?php echo e($name ?: 'Principal'); ?>">
        <?php else: ?>
          <div style="aspect-ratio:4/5;display:grid;place-items:center;background:linear-gradient(160deg,var(--brand-050),#fff);color:var(--brand-500)">
            <?php echo icon('user'); ?>
          </div>
        <?php endif; ?>
      </div>
      <div data-reveal>
        <span class="badge">Principal's message</span>
        <h2 class="mt-2"><?php echo e($name ?: 'Principal, K John Public School'); ?></h2>
        <div class="prose">
          <?php if ($message): ?>
            <?php echo $message; ?>
          <?php else: ?>
            <p>The Principal's message is being updated. In the meantime, our office is happy to answer any question about curriculum, assessment or student support.</p>
            <?php empty_state('Message coming soon', 'Please contact the school office for a conversation with the Principal.'); ?>
          <?php endif; ?>
        </div>
        <div class="btn-group mt-3">
          <a class="btn" href="contact.php"><?php echo icon('phone'); ?>Contact the office</a>
          <a class="btn btn--outline" href="vice-principal.php">Vice Principal <?php echo icon('arrow-right'); ?></a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/footer.php'; ?>
