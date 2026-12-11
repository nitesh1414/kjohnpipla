<?php
require_once __DIR__ . '/include/config.php';

$home = db_row("SELECT * FROM home1 WHERE id = 1") ?: array();
$offer = db_row("SELECT * FROM offer ORDER BY id ASC LIMIT 1") ?: array();
$slides = db_all("SELECT * FROM home_slider WHERE is_active = 1 AND img_path <> '' ORDER BY sort_order ASC, id ASC");
if (!$slides) {
    $slides = db_all("SELECT * FROM home_slider ORDER BY id ASC");
}
$stats = site();
$news = latest_news(3);
$events = latest_events(3);
$testimonials = db_all("SELECT * FROM testimonial ORDER BY id DESC LIMIT 8");
$founder = db_row("SELECT * FROM founders ORDER BY id DESC LIMIT 1") ?: array();
$galleryPhotos = db_all("SELECT * FROM tblimages ORDER BY imgID DESC LIMIT 5");
$footerShots = db_all("SELECT * FROM footer_image ORDER BY id ASC LIMIT 4");

$heroSlides = array();
if ($slides) {
    foreach ($slides as $i => $slide) {
        $heroSlides[] = array(
            'image' => 'home_slider/' . ($slide['img_path'] ?? ''),
            'description' => trim((string) ($slide['description'] ?? '')),
        );
    }
} else {
    $heroSlides[] = array('image' => 'assets/img/page-hero/children.webp', 'description' => '');
}
$albumCount = (int) db_value("SELECT COUNT(*) FROM tblalbum");
$photoCount = (int) db_value("SELECT COUNT(*) FROM tblimages");

$page_title = 'A CBSE school in Pipla, Nagpur';
$page_desc = 'A CBSE co-educational school by the Montfort Education Society on Besa Road, Nagpur. Admissions open for Nursery to Class XII.';
$body_class = 'page-home';
include __DIR__ . '/header.php';
?>

<section class="hero" data-hero-slider>
  <div class="hero__slides">
    <?php foreach ($heroSlides as $i => $slide): ?>
      <?php
      $photoSrc = img_variant($slide['image'], 1800);
      $photoAlt = $slide['description'] !== '' ? $slide['description'] : 'Students of K John Public School, Pipla';
      ?>
      <div class="hero__slide<?php echo $i === 0 ? ' is-active' : ''; ?>">
        <div class="hero__bg" style="background-image:url('<?php echo e($photoSrc); ?>')" aria-hidden="true"></div>
        <img class="hero__photo" src="<?php echo e($photoSrc); ?>" alt="<?php echo e($photoAlt); ?>" decoding="async"
             <?php echo $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
        <div class="container">
          <div class="hero__body">
            <span class="hero__eyebrow"><span class="dot"></span> Admissions open · <?php echo e(admission_year()); ?></span>
            <h1>Dare to dream and <em>soar</em></h1>
            <p class="hero__lead">
              <?php if ($slide['description']): ?>
                <?php echo e(excerpt($slide['description'], 180)); ?>
              <?php else: ?>
                A CBSE school in Pipla, Nagpur where every child is recognised, challenged and cared for — from the first day of Nursery to the final board exam.
              <?php endif; ?>
            </p>
            <div class="hero__actions">
              <a class="btn btn--accent btn--lg" href="online-reg.php"><?php echo icon('edit'); ?>Start an application</a>
              <a class="btn btn--light btn--lg" href="admission.php"><?php echo icon('book'); ?>Admission process</a>
            </div>
            <div class="hero__highlights">
              <span class="hero__highlight"><?php echo icon('graduation'); ?>CBSE affiliated</span>
              <span class="hero__highlight"><?php echo icon('bus'); ?>Safe school transport</span>
              <span class="hero__highlight"><?php echo icon('shield'); ?>Secure, inclusive campus</span>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (count($heroSlides) > 1): ?>
    <div class="hero__ui">
      <button class="hero__arrow hero__arrow--prev" type="button" aria-label="Previous slide"><?php echo icon('chevron-right'); ?></button>
      <div class="hero__dots" role="tablist" aria-label="Hero slides">
        <?php foreach ($heroSlides as $i => $slide): ?>
          <button class="hero__dot<?php echo $i === 0 ? ' is-active' : ''; ?>" type="button" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-label="Slide <?php echo $i + 1; ?>"></button>
        <?php endforeach; ?>
      </div>
      <button class="hero__arrow hero__arrow--next" type="button" aria-label="Next slide"><?php echo icon('chevron-right'); ?></button>
      <span class="hero__count" aria-hidden="true"><b data-hero-current>1</b> / <?php echo count($heroSlides); ?></span>
    </div>
  <?php endif; ?>
</section>

<div class="container">
  <div class="quicklinks">
    <a class="quicklink" href="admission.php">
      <span class="quicklink__icon"><?php echo icon('clipboard'); ?></span>
      <span>
        <span class="quicklink__label">Admissions</span>
        <span class="quicklink__desc">Open for <?php echo e(admission_year()); ?> · apply online</span>
      </span>
      <span class="quicklink__arrow"><?php echo icon('arrow-right'); ?></span>
    </a>
    <a class="quicklink" href="fees-structure.php">
      <span class="quicklink__icon"><?php echo icon('rupee'); ?></span>
      <span>
        <span class="quicklink__label">Fee structure</span>
        <span class="quicklink__desc">Transparent class-wise fee details</span>
      </span>
      <span class="quicklink__arrow"><?php echo icon('arrow-right'); ?></span>
    </a>
    <a class="quicklink" href="mandatory-disclosures.php">
      <span class="quicklink__icon"><?php echo icon('shield'); ?></span>
      <span>
        <span class="quicklink__label">Disclosures</span>
        <span class="quicklink__desc">CBSE documents &amp; compliance</span>
      </span>
      <span class="quicklink__arrow"><?php echo icon('arrow-right'); ?></span>
    </a>
    <a class="quicklink" href="contact.php">
      <span class="quicklink__icon"><?php echo icon('map-pin'); ?></span>
      <span>
        <span class="quicklink__label">Visit the campus</span>
        <span class="quicklink__desc">Besa Road, Pipla · Nagpur</span>
      </span>
      <span class="quicklink__arrow"><?php echo icon('arrow-right'); ?></span>
    </a>
  </div>
</div>

<section class="section">
  <div class="container split">
    <div class="split__media" data-reveal>
      <div class="media-collage">
        <img class="media-collage__main" src="<?php echo e(img_variant($heroSlides[0]['image'] ?: 'home_slider/Pipla-2.jpg', 700)); ?>" alt="Students at K John Public School" loading="lazy">
        <img class="media-collage__small" src="<?php echo e(img_variant($heroSlides[1]['image'] ?? 'home_slider/Slide2.JPG', 420)); ?>" alt="School campus" loading="lazy">
        <img class="media-collage__small" src="<?php echo e(img_variant($heroSlides[2]['image'] ?? 'home_slider/Pipla-3.jpg', 420)); ?>" alt="Classroom learning" loading="lazy">
        <div class="media-collage__badge">
          <?php echo icon('award'); ?>
          <span>
            <strong>2019</strong>
            <span>Serving Nagpur</span>
          </span>
        </div>
      </div>
    </div>
    <div class="split__body" data-reveal>
      <span class="eyebrow">Welcome to KJPS</span>
      <h2>A school where character grows alongside knowledge</h2>
      <div class="lead">
        <?php echo excerpt($home['our_school'] ?? '', 330); ?>
      </div>
      <ul class="check-list">
        <li><?php echo icon('check-circle'); ?><span>CBSE curriculum delivered by qualified, caring teachers</span></li>
        <li><?php echo icon('check-circle'); ?><span>Montfort values — love, service and truth — in everyday school life</span></li>
        <li><?php echo icon('check-circle'); ?><span>Sports, arts and clubs that help every child find their strength</span></li>
      </ul>
      <div class="btn-group">
        <a class="btn" href="our-founder.php"><?php echo icon('info'); ?>Our story</a>
        <a class="btn btn--outline" href="kjohn-aims.php">Aims &amp; vision <?php echo icon('arrow-right'); ?></a>
      </div>
    </div>
  </div>
</section>

<section class="section section--ink section--tight">
  <div class="container">
    <div class="stats">
      <div class="stat" data-reveal>
        <span class="stat__icon"><?php echo icon('graduation'); ?></span>
        <div class="stat__number"><span data-count="<?php echo (int) ($stats['certified_teachers'] ?? 0); ?>" data-suffix="+">0</span></div>
        <span class="stat__label">Qualified teachers</span>
      </div>
      <div class="stat" data-reveal>
        <span class="stat__icon"><?php echo icon('users'); ?></span>
        <div class="stat__number"><span data-count="<?php echo (int) ($stats['successfull_kids'] ?? 0); ?>" data-suffix="+">0</span></div>
        <span class="stat__label">Happy students</span>
      </div>
      <div class="stat" data-reveal>
        <span class="stat__icon"><?php echo icon('heart'); ?></span>
        <div class="stat__number"><span data-count="<?php echo (int) ($stats['happy_parents'] ?? 0); ?>" data-suffix="+">0</span></div>
        <span class="stat__label">Parent community</span>
      </div>
      <div class="stat" data-reveal>
        <span class="stat__icon"><?php echo icon('award'); ?></span>
        <div class="stat__number"><span data-count="<?php echo (int) ($stats['awards_won'] ?? 0); ?>" data-suffix="+">0</span></div>
        <span class="stat__label">Awards &amp; honours</span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_heading('Why families choose us', $offer['main_title'] ?? 'An education that goes beyond the textbook', excerpt($offer['main_desc'] ?? '', 180)); ?>
    <div class="features">
      <?php
      $featureIcons = array('shield', 'book', 'award', 'graduation', 'sparkles', 'bus');
      for ($i = 1; $i <= 6; $i++):
          $title = trim((string) ($offer['title' . $i] ?? ''));
          $desc = trim((string) ($offer['title' . $i . '_desc'] ?? ''));
          if ($title === '' && $desc === '') {
              continue;
          }
          ?>
        <article class="feature" data-reveal>
          <span class="feature__icon"><?php echo icon($featureIcons[$i - 1]); ?></span>
          <h3><?php echo e($title); ?></h3>
          <p><?php echo e($desc); ?></p>
        </article>
      <?php endfor; ?>
    </div>
  </div>
</section>

<section class="section section--alt">
  <div class="container">
    <div class="cluster" style="justify-content:space-between;align-items:flex-end;margin-bottom:1.75rem">
      <div class="section-heading" style="margin-bottom:0" data-reveal>
        <span class="eyebrow">Notice board</span>
        <h2>News &amp; upcoming events</h2>
        <p>Announcements, celebrations and achievements from our campus.</p>
      </div>
      <a class="link-arrow" href="recent_news.php">View all updates <?php echo icon('arrow-right'); ?></a>
    </div>

    <?php if ($news || $events): ?>
      <div class="news-grid">
        <?php foreach (array_merge($news, $events) as $post):
            $isEvent = isset($post['headline']) && in_array($post, $events, true);
            $image = $post['image'] ?? '';
            $imagePath = $isEvent ? media_url($image, 'recent_events_gallary') : media_url($image, 'news_image');
            $link = ($isEvent ? 'recent_events.php?eventid=' : 'recent_news.php?newsid=') . (int) $post['id'];
            ?>
          <article class="card card--hover news-card" data-reveal>
            <a class="news-card__media" href="<?php echo e($link); ?>" aria-label="<?php echo e($post['headline']); ?>">
              <?php if ($imagePath && is_file(KJPS_ROOT . '/' . $imagePath)): ?>
                <img src="<?php echo e($imagePath); ?>" alt="<?php echo e($post['headline']); ?>" loading="lazy">
              <?php else: ?>
                <img src="assets/img/page-hero/children.webp" alt="" loading="lazy">
              <?php endif; ?>
              <?php if (!empty($post['date'])): ?>
                <span class="news-card__date"><strong><?php echo e(date('d', strtotime($post['date']))); ?></strong><span><?php echo e(date('M', strtotime($post['date']))); ?></span></span>
              <?php endif; ?>
            </a>
            <div class="news-card__body">
              <span class="news-card__tag"><?php echo $isEvent ? 'Event' : 'News'; ?></span>
              <h3><a href="<?php echo e($link); ?>"><?php echo e($post['headline']); ?></a></h3>
              <p><?php echo e(excerpt($post['description'] ?? '', 110)); ?></p>
              <a class="link-arrow" href="<?php echo e($link); ?>">Read more <?php echo icon('arrow-right'); ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="grid-3">
        <article class="card card--pad" data-reveal>
          <span class="badge badge--accent">Admissions</span>
          <h3 class="mt-2">Registration open for <?php echo e(admission_year()); ?></h3>
          <p class="muted">Applications are invited for Nursery to Class XII. Submit the online enquiry form and our team will call you back.</p>
          <a class="link-arrow" href="online-reg.php">Apply online <?php echo icon('arrow-right'); ?></a>
        </article>
        <article class="card card--pad" data-reveal>
          <span class="badge">Disclosure</span>
          <h3 class="mt-2">Mandatory disclosures published</h3>
          <p class="muted">School land documents, affiliation details and fee statements are available for parents to download.</p>
          <a class="link-arrow" href="mandatory-disclosures.php">View documents <?php echo icon('arrow-right'); ?></a>
        </article>
        <article class="card card--pad" data-reveal>
          <span class="badge badge--green">Campus</span>
          <h3 class="mt-2">Plan a campus visit</h3>
          <p class="muted">Walk through our classrooms, labs, library and play areas. Visits run Monday to Saturday, 9 AM to 3 PM.</p>
          <a class="link-arrow" href="contact.php">Book a visit <?php echo icon('arrow-right'); ?></a>
        </article>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container split split--reverse">
    <div class="split__media" data-reveal>
      <div class="card card--pad" style="background:linear-gradient(150deg,#fff,#f7f4ff);border:1px solid var(--line)">
        <span class="eyebrow">Admission <?php echo e(admission_year()); ?></span>
        <h2 style="font-size:clamp(1.5rem,2.6vw,2rem)">Three simple steps to join KJPS</h2>
        <ol class="stack" style="list-style:none;padding:0;margin:1.25rem 0 0;gap:1.1rem">
          <li style="display:flex;gap:.9rem">
            <span class="avatar" style="background:var(--brand-700);color:#fff">1</span>
            <span><strong style="display:block">Enquire online</strong><span class="muted" style="font-size:.88rem">Fill the registration form — it takes about five minutes.</span></span>
          </li>
          <li style="display:flex;gap:.9rem">
            <span class="avatar" style="background:var(--accent-500);color:#fff">2</span>
            <span><strong style="display:block">Campus interaction</strong><span class="muted" style="font-size:.88rem">Meet the teachers and see the learning spaces with your child.</span></span>
          </li>
          <li style="display:flex;gap:.9rem">
            <span class="avatar" style="background:var(--green-500);color:#fff">3</span>
            <span><strong style="display:block">Confirm admission</strong><span class="muted" style="font-size:.88rem">Complete the paperwork and fee payment at the school office.</span></span>
          </li>
        </ol>
        <a class="btn btn--accent mt-3" href="online-reg.php"><?php echo icon('edit'); ?>Start your application</a>
      </div>
    </div>
    <div class="split__body" data-reveal>
      <span class="eyebrow">Our promise</span>
      <h2>Every child known, every child encouraged</h2>
      <div class="prose">
        <?php echo excerpt($home['vision'] ?? '', 380); ?>
      </div>
      <div class="grid-2 mt-3">
        <div class="card card--pad">
          <span class="badge">Vision</span>
          <p class="mt-2" style="font-size:.92rem;color:var(--ink-soft)">The best education for all — enabling every learner to live well and lead with purpose.</p>
        </div>
        <div class="card card--pad">
          <span class="badge badge--green">Values</span>
          <p class="mt-2" style="font-size:.92rem;color:var(--ink-soft)">Love, service and truth shape the way our students think, speak and act.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if ($testimonials): ?>
  <section class="section section--alt">
    <div class="container">
      <?php section_heading('In their words', 'What our parents say', 'Real experiences from families in our school community.'); ?>
      <div class="testimonial-track" data-reveal>
        <?php foreach ($testimonials as $item): ?>
          <figure class="testimonial">
            <?php echo icon('quote', 'testimonial__quote'); ?>
            <blockquote style="margin:0"><p><?php echo e(excerpt($item['text'] ?? '', 260)); ?></p></blockquote>
            <figcaption class="testimonial__person">
              <span class="avatar"><?php echo e(strtoupper(substr(trim($item['name'] ?? 'P'), 0, 1))); ?></span>
              <span><strong><?php echo e($item['name'] ?? 'Parent'); ?></strong><span><?php echo e($item['relation'] ?? 'Parent'); ?></span></span>
            </figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php elseif (!empty($founder['description'])): ?>
  <section class="section section--alt">
    <div class="container container--narrow text-center" data-reveal>
      <span class="eyebrow" style="justify-content:center">In their words</span>
      <h2>From our founder</h2>
      <div class="card card--pad" style="text-align:left;margin-top:1.5rem">
        <?php echo icon('quote', 'testimonial__quote'); ?>
        <div class="prose mt-2"><?php echo $founder['description']; ?></div>
        <div class="testimonial__person">
          <span class="avatar">KV</span>
          <span><strong><?php echo e($founder['name'] ?? 'Dr. K. V. John'); ?></strong><span>Founder, K John Group of Schools</span></span>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="cluster" style="justify-content:space-between;align-items:flex-end;margin-bottom:1.75rem">
      <div class="section-heading" style="margin-bottom:0" data-reveal>
        <span class="eyebrow">Campus life</span>
        <h2>Life at K John Public School</h2>
        <p><?php echo (int) $albumCount; ?> albums · <?php echo (int) $photoCount; ?> photographs of everyday learning and celebration.</p>
      </div>
      <a class="link-arrow" href="gallery.php">Open gallery <?php echo icon('arrow-right'); ?></a>
    </div>
    <div class="gallery-strip" data-reveal>
      <?php
      $shots = $galleryPhotos;
      if (!$shots) {
          $shots = array_map(function ($s) { return array('imgPath' => $s['image'], 'title' => ''); }, $footerShots);
      }
      foreach (array_slice($shots, 0, 5) as $shot):
          $src = media_url($shot['imgPath'] ?? '');
          if (!is_file(KJPS_ROOT . '/' . $src)) {
              continue;
          }
          ?>
        <a href="<?php echo e($src); ?>" data-lightbox=".gallery-strip a" data-caption="<?php echo e($shot['title'] ?? ''); ?>">
          <img src="<?php echo e(img_variant($src, 640)); ?>" alt="<?php echo e($shot['title'] ?: 'Life at KJPS'); ?>" loading="lazy">
          <span class="gallery-strip__zoom"><?php echo icon('search'); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="cta-band" data-reveal>
      <div class="cta-band__inner">
        <div>
          <span class="eyebrow" style="color:var(--accent-400)">Admissions <?php echo e(admission_year()); ?></span>
          <h2>Come see what your child could become</h2>
          <p>Speak with our admission team, tour the campus and ask us anything — we are happy to help.</p>
        </div>
        <div class="btn-group">
          <a class="btn btn--white btn--lg" href="online-reg.php"><?php echo icon('edit'); ?>Apply online</a>
          <a class="btn btn--light btn--lg" href="contact.php"><?php echo icon('phone'); ?>Talk to us</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
