<?php
require_once __DIR__ . '/include/config.php';
$newsId = (int) get_param('newsid', '0');
$item = $newsId ? db_row("SELECT * FROM recent_news WHERE id = ? AND (is_published IS NULL OR is_published = 1)", array($newsId)) : null;
$items = db_all("SELECT * FROM recent_news WHERE (is_published IS NULL OR is_published = 1) ORDER BY date DESC, id DESC LIMIT 24");

$page_title = $item ? $item['headline'] : 'News';
$page_desc = $item ? excerpt($item['description'], 155) : 'Latest news and announcements from K John Public School, Pipla Nagpur.';

if ($item) {
    include __DIR__ . '/header.php';
    page_hero('News', '', 'assets/img/page-hero/celebration.webp', array(array('label' => 'News', 'href' => 'recent_news.php'), array('label' => 'Article')));
    ?>
    <section class="section">
      <div class="container container--narrow">
        <article class="card card--pad" data-reveal>
          <span class="badge badge--accent">News</span>
          <h2 class="mt-2" style="font-size:clamp(1.5rem,3vw,2.1rem)"><?php echo e($item['headline']); ?></h2>
          <div class="card__meta mb-3">
            <span><?php echo icon('calendar'); ?><?php echo e(kjps_date($item['date'])); ?></span>
            <span><?php echo icon('user'); ?>Admin</span>
          </div>
          <?php $img = media_url($item['image'], 'news_image'); ?>
          <?php if ($img && is_file(KJPS_ROOT . '/' . $img)): ?>
            <img src="<?php echo e(img_variant($img, 1200)); ?>" alt="<?php echo e($item['headline']); ?>" style="border-radius:var(--radius);margin-bottom:1.5rem">
          <?php endif; ?>
          <div class="prose"><?php echo $item['description']; ?></div>
          <div class="btn-group mt-3">
            <a class="btn btn--outline" href="recent_news.php"><?php echo icon('chevron-left'); ?>All news</a>
            <a class="btn" href="contact.php"><?php echo icon('message'); ?>Enquire</a>
          </div>
        </article>
      </div>
    </section>
    <?php
} else {
    include __DIR__ . '/header.php';
    page_hero('News', 'Announcements, results, achievements and letters to parents.', 'assets/img/page-hero/celebration.webp', array(array('label' => 'News')));
    ?>
    <section class="section">
      <div class="container">
        <?php if ($items): ?>
          <div class="news-grid">
            <?php foreach ($items as $post): ?>
              <?php
              $img = media_url($post['image'], 'news_image');
              $link = 'recent_news.php?newsid=' . (int) $post['id'];
              ?>
              <article class="card card--hover news-card" data-reveal>
                <a class="news-card__media" href="<?php echo e($link); ?>">
                  <?php if ($img && is_file(KJPS_ROOT . '/' . $img)): ?>
                    <img src="<?php echo e(img_variant($img, 720)); ?>" alt="<?php echo e($post['headline']); ?>" loading="lazy">
                  <?php else: ?>
                    <div class="card__media--icon" style="height:100%;border-radius:0"><?php echo icon('newspaper'); ?></div>
                  <?php endif; ?>
                  <span class="news-card__date"><strong><?php echo e(date('d', strtotime($post['date'] ?: 'now'))); ?></strong><span><?php echo e(date('M', strtotime($post['date'] ?: 'now'))); ?></span></span>
                </a>
                <div class="news-card__body">
                  <span class="news-card__tag">News</span>
                  <h3><a href="<?php echo e($link); ?>"><?php echo e($post['headline']); ?></a></h3>
                  <p><?php echo e(excerpt($post['description'], 120)); ?></p>
                  <a class="link-arrow" href="<?php echo e($link); ?>">Read more <?php echo icon('arrow-right'); ?></a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <?php empty_state('No news published yet', 'Announcements from the school office will appear here. Please check back soon.'); ?>
        <?php endif; ?>
      </div>
    </section>
    <?php
}
cta_band();
include __DIR__ . '/footer.php';
