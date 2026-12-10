<?php
require_once __DIR__ . '/include/config.php';
http_response_code(404);
$page_title = 'Page not found';
$page_desc = 'The page you are looking for could not be found.';
include __DIR__ . '/header.php';
page_hero('Page not found', 'The page you were looking for may have moved.', 'assets/img/page-hero/celebration.webp', array(array('label' => '404')));
?>
<section class="section">
  <div class="container container--narrow text-center">
    <div class="card card--pad" data-reveal>
      <span class="feature__icon" style="margin:0 auto 1rem"><?php echo icon('search'); ?></span>
      <h2 style="font-size:1.8rem">We could not find that page</h2>
      <p class="lead">Try one of these instead, or search the school office directly.</p>
      <div class="grid-2 mt-3" style="text-align:left">
        <a class="doc-card" href="index.php"><span class="doc-card__icon"><?php echo icon('home'); ?></span><span class="doc-card__body"><strong>Home</strong><span>School overview</span></span></a>
        <a class="doc-card" href="admission.php"><span class="doc-card__icon"><?php echo icon('clipboard'); ?></span><span class="doc-card__body"><strong>Admissions</strong><span>Process and registration</span></span></a>
        <a class="doc-card" href="gallery.php"><span class="doc-card__icon"><?php echo icon('camera'); ?></span><span class="doc-card__body"><strong>Gallery</strong><span>Photos and events</span></span></a>
        <a class="doc-card" href="contact.php"><span class="doc-card__icon"><?php echo icon('phone'); ?></span><span class="doc-card__body"><strong>Contact</strong><span>Reach the school</span></span></a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
