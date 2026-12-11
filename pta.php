<?php
require_once __DIR__ . '/include/config.php';
$row = db_row("SELECT * FROM pta WHERE id = 1") ?: array();

$page_title = 'Parents Teacher Association';
$page_desc = 'The PTA at K John Public School brings parents and teachers together to support every child.';
include __DIR__ . '/header.php';
page_hero('Parents Teacher Association', 'Parents and teachers, working on the same side.', 'assets/img/page-hero/campus.webp', array(array('label' => 'PTA')));
?>
<section class="section">
  <div class="container">
    <div class="split">
      <div class="split__body" data-reveal>
        <span class="eyebrow">PTA</span>
        <h2>Partnership, not a formality</h2>
        <div class="prose">
          <?php if (!empty($row['description'])): ?>
            <?php echo $row['description']; ?>
          <?php else: ?>
            <?php empty_state('PTA information is being updated'); ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="split__media" data-reveal>
        <div class="card card--pad">
          <span class="eyebrow">PTA at a glance</span>
          <ul class="check-list" style="margin-bottom:1rem">
            <li><?php echo icon('check-circle'); ?><span>Termly parent-teacher meetings for every class</span></li>
            <li><?php echo icon('check-circle'); ?><span>Parent representatives from each section</span></li>
            <li><?php echo icon('check-circle'); ?><span>Feedback channel for academics, transport and safety</span></li>
          </ul>
          <a class="btn btn--outline btn--sm" href="contact.php?subject=PTA"><?php echo icon('message'); ?>Write to the PTA</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/footer.php'; ?>
