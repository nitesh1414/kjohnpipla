<?php
require_once __DIR__ . '/include/config.php';
$row = db_row("SELECT * FROM vice_principle WHERE id = 1") ?: array();
$name = trim((string) ($row['name'] ?? ''));
$message = trim((string) ($row['des2'] ?? ''));
$image = media_url($row['image'] ?? '', 'vice_principle_gallery');

$page_title = 'Vice Principal';
$page_desc = 'Academic leadership at K John Public School — the Vice Principal guides teaching, assessment and co-curricular life.';
include __DIR__ . '/header.php';
page_hero('Vice Principal', 'Supporting teachers so every classroom works for every child.', 'assets/img/page-hero/campus.webp', array(array('label' => 'Vice Principal')));
?>
<section class="section">
  <div class="container">
    <div class="profile">
      <div class="profile__photo" data-reveal>
        <?php if ($image && is_file(KJPS_ROOT . '/' . $image)): ?>
          <img src="<?php echo e(img_variant($image, 760)); ?>" alt="<?php echo e($name ?: 'Vice Principal'); ?>">
        <?php else: ?>
          <div style="aspect-ratio:4/5;display:grid;place-items:center;background:linear-gradient(160deg,var(--brand-050),#fff);color:var(--brand-500)">
            <?php echo icon('user'); ?>
          </div>
        <?php endif; ?>
      </div>
      <div data-reveal>
        <span class="badge">Vice Principal</span>
        <h2 class="mt-2"><?php echo e($name ?: 'Vice Principal, K John Public School'); ?></h2>
        <div class="prose">
          <?php if ($message): ?>
            <?php echo $message; ?>
          <?php else: ?>
            <p>Details are being updated. For academic queries — syllabus coverage, assessments, remedial support — please contact the school office.</p>
            <?php empty_state('Profile coming soon', 'The Vice Principal\'s message will be published here shortly.'); ?>
          <?php endif; ?>
        </div>
        <div class="btn-group mt-3">
          <a class="btn" href="staff-list.php"><?php echo icon('users'); ?>Meet our faculty</a>
          <a class="btn btn--outline" href="school-incharge.php">School incharge <?php echo icon('arrow-right'); ?></a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/footer.php'; ?>
