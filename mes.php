<?php
require_once __DIR__ . '/include/config.php';
$text = db_row("SELECT * FROM brothers_text WHERE id = 1") ?: array();
$brothers = db_all("SELECT * FROM mes_brothers ORDER BY id ASC");

$page_title = 'Montfort Education Society';
$page_desc = 'K John Public School is a unit of the Montfort Education Society, Nagpur — a network of schools serving the region.';
include __DIR__ . '/header.php';
page_hero('Montfort Education Society', 'A community of schools united by a common purpose and shared values.', 'assets/img/page-hero/campus.webp', array(array('label' => 'Montfort Education Society')));
?>
<section class="section">
  <div class="container">
    <div class="prose container--narrow" style="padding:0" data-reveal>
      <?php if (!empty($text['description'])): ?>
        <?php echo $text['description']; ?>
      <?php else: ?>
        <?php empty_state('Society information is being updated'); ?>
      <?php endif; ?>
    </div>
    <?php if ($brothers): ?>
      <div class="grid-3 mt-4">
        <?php foreach ($brothers as $member): ?>
          <article class="card card--pad card--hover" data-reveal>
            <?php $img = media_url($member['image'] ?? '', 'mes_brothers'); ?>
            <?php if ($img && is_file(KJPS_ROOT . '/' . $img)): ?>
              <img src="<?php echo e(img_variant($img, 420)); ?>" alt="<?php echo e($member['name']); ?>" style="border-radius:var(--radius-sm);aspect-ratio:1;object-fit:cover;margin-bottom:1rem">
            <?php endif; ?>
            <h3><?php echo e($member['name']); ?></h3>
            <p class="muted" style="font-size:.9rem"><?php echo excerpt($member['description'] ?? '', 180); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php cta_band('Part of something larger', 'Learn how our society supports teacher training, values education and community outreach.'); ?>
<?php include __DIR__ . '/footer.php'; ?>
