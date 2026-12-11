<?php
require_once __DIR__ . '/include/config.php';
$aim = db_row("SELECT * FROM kjohn_aim WHERE id = 1") ?: array();

$page_title = 'K John Aims';
$page_desc = 'What learning at K John Public School stands for — curiosity, character, service and academic rigour.';
include __DIR__ . '/header.php';
page_hero('K John Aims', 'Our aims, our approach, and the kind of young people we hope to graduate.', 'assets/img/page-hero/children.webp', array(array('label' => 'K John Aims')));
?>
<section class="section">
  <div class="container container--narrow">
    <div class="cluster" style="gap:.6rem;margin-bottom:1.5rem" data-reveal>
      <span class="badge badge--accent">Curriculum</span>
      <span class="badge">Character</span>
      <span class="badge badge--green">Community</span>
    </div>
    <div class="prose" data-reveal>
      <?php if (!empty($aim['description'])): ?>
        <?php echo $aim['description']; ?>
      <?php else: ?>
        <?php empty_state('Aims are being updated'); ?>
      <?php endif; ?>
    </div>
    <div class="grid-3 mt-4">
      <article class="card card--pad card--hover" data-reveal>
        <span class="feature__icon"><?php echo icon('graduation'); ?></span>
        <h3>Academic excellence</h3>
        <p class="muted" style="font-size:.9rem">A CBSE curriculum delivered with clear expectations, regular feedback and individual attention.</p>
      </article>
      <article class="card card--pad card--hover" data-reveal>
        <span class="feature__icon"><?php echo icon('heart'); ?></span>
        <h3>Character &amp; values</h3>
        <p class="muted" style="font-size:.9rem">Love, service and truth — practised daily through classroom culture, assemblies and service.</p>
      </article>
      <article class="card card--pad card--hover" data-reveal>
        <span class="feature__icon"><?php echo icon('globe'); ?></span>
        <h3>Readiness for life</h3>
        <p class="muted" style="font-size:.9rem">Communication, collaboration and confidence built through sport, arts, clubs and leadership roles.</p>
      </article>
    </div>
  </div>
</section>
<?php cta_band('See our aims in action', 'Walk through a school day at KJPS — classrooms, labs, library and playing fields.'); ?>
<?php include __DIR__ . '/footer.php'; ?>
