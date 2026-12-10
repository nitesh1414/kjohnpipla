<?php
require_once __DIR__ . '/include/config.php';
$albums = db_all("SELECT * FROM tblalbum ORDER BY albumID DESC");
$activeId = (int) get_param('q', '0');
if ($activeId === 0 && $albums) {
    $activeId = (int) $albums[0]['albumID'];
}
$activeAlbum = null;
foreach ($albums as $album) {
    if ((int) $album['albumID'] === $activeId) {
        $activeAlbum = $album;
        break;
    }
}
$photos = $activeId ? db_all("SELECT * FROM tblimages WHERE albumID = ? ORDER BY imgID DESC", array($activeId)) : array();

$page_title = 'Photo Gallery';
$page_desc = 'Photographs from celebrations, sports, assemblies and everyday learning at K John Public School, Pipla.';
include __DIR__ . '/header.php';
page_hero('Gallery', 'Celebrations, competitions and the ordinary days that make a school.', 'assets/img/page-hero/celebration.webp', array(array('label' => 'Gallery')));
?>
<section class="section">
  <div class="container">
    <div class="gallery-layout">
      <aside class="album-list" data-reveal>
        <h2 class="album-list__title">Albums (<?php echo count($albums); ?>)</h2>
        <?php if ($albums): ?>
          <ul class="album-list__items">
            <?php foreach ($albums as $album): ?>
              <li>
                <a class="<?php echo (int) $album['albumID'] === $activeId ? 'is-active' : ''; ?>" href="gallery.php?q=<?php echo (int) $album['albumID']; ?>">
                  <span><?php echo e($album['albumName']); ?></span>
                  <?php echo icon('chevron-right'); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="muted" style="font-size:.86rem;padding:.5rem">No albums yet.</p>
        <?php endif; ?>
      </aside>

      <div>
        <?php if ($activeAlbum && $photos): ?>
          <div class="cluster" style="justify-content:space-between;margin-bottom:1.1rem">
            <div>
              <span class="eyebrow">Album</span>
              <h2 style="font-size:1.7rem;margin:0"><?php echo e($activeAlbum['albumName']); ?></h2>
            </div>
            <span class="badge"><?php echo count($photos); ?> photographs</span>
          </div>
          <div class="photo-grid" data-reveal>
            <?php foreach ($photos as $photo): ?>
              <a href="<?php echo e(media_url($photo['imgPath'])); ?>" data-lightbox=".photo-grid a" data-caption="<?php echo e($photo['title'] ?: $activeAlbum['albumName']); ?>">
                <img src="<?php echo e(img_variant(media_url($photo['imgPath']), 720)); ?>" alt="<?php echo e($photo['title'] ?: $activeAlbum['albumName']); ?>" loading="lazy">
              </a>
            <?php endforeach; ?>
          </div>
        <?php elseif ($activeAlbum): ?>
          <?php empty_state('No photographs in this album yet', 'Pictures from this event will be added soon.'); ?>
        <?php else: ?>
          <?php empty_state('Gallery is being organised', 'Albums and photographs will appear here shortly. Meanwhile, our Facebook page has the latest pictures.'); ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/footer.php'; ?>
