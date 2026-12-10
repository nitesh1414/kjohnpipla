<?php
require_once __DIR__ . '/include/config.php';
$founder = db_row("SELECT * FROM founders ORDER BY id DESC LIMIT 1") ?: array();
$quote = db_row("SELECT * FROM founder_text WHERE id = 1") ?: array();
$name = trim((string) ($founder['name'] ?? '')) ?: 'Dr. K. V. John';
$image = media_url($founder['image'] ?? '', 'member_gallery');

$page_title = 'Our Founder';
$page_desc = 'The vision behind K John Group of Schools — Dr. K. V. John and the Montfort philosophy of holistic education.';
include __DIR__ . '/header.php';
page_hero('Our Founder', 'The vision that started it all — education that shapes character, not just marks.', 'assets/img/page-hero/campus.webp', array(array('label' => 'Our Founder')));
?>
<section class="section">
  <div class="container">
    <div class="profile">
      <div class="profile__photo" data-reveal>
        <?php if ($image && is_file(KJPS_ROOT . '/' . $image)): ?>
          <img src="<?php echo e(img_variant($image, 760)); ?>" alt="<?php echo e($name); ?>">
        <?php else: ?>
          <div style="aspect-ratio:4/5;display:grid;place-items:center;background:var(--brand-050);color:var(--brand-600)">
            <?php echo icon('user', 'icon'); ?>
          </div>
        <?php endif; ?>
      </div>
      <div data-reveal>
        <span class="badge">Founder</span>
        <h2 class="mt-2"><?php echo e($name); ?></h2>
        <div class="prose">
          <?php if (!empty($founder['description'])): ?>
            <?php echo $founder['description']; ?>
          <?php else: ?>
            <p>Content for this section is being updated by the school office.</p>
          <?php endif; ?>
        </div>
        <?php if (!empty($quote['description'])): ?>
          <blockquote class="mt-4"><?php echo $quote['description']; ?></blockquote>
        <?php endif; ?>
        <div class="btn-group mt-3">
          <a class="btn" href="mes.php"><?php echo icon('users'); ?>Montfort Education Society</a>
          <a class="btn btn--outline" href="kjohn-aims.php">Aims &amp; vision <?php echo icon('arrow-right'); ?></a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php cta_band('Come and experience the KJPS difference', 'Book a campus visit and meet the team that will guide your child every day.'); ?>
<?php include __DIR__ . '/footer.php'; ?>
