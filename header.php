<?php
require_once __DIR__ . '/include/config.php';

$site = site();
$schoolName = trim((string) ($site['school_name'] ?? 'K John Public School'));
$displayName = trim(preg_replace('/\s*[\(,]?\s*CBSE\s*\)?/i', '', $schoolName));
$nameParts = array_map('trim', explode(',', $displayName, 2));
$brandName = $nameParts[0] !== '' ? $nameParts[0] : 'K John Public School';
$brandLine = (isset($nameParts[1]) && $nameParts[1] !== '' ? $nameParts[1] : 'Pipla') . ' · CBSE · Nagpur';
$pageTitle = isset($page_title) && $page_title !== '' ? $page_title : $schoolName;
$metaTitle = $pageTitle === $schoolName ? $schoolName . ' | Nagpur' : $pageTitle . ' | ' . $schoolName;
$pageDesc = isset($page_desc) && $page_desc !== ''
    ? $page_desc
    : 'K John Public School, Pipla (CBSE) — a Montfort Education Society school on Besa Road, Nagpur. Admissions open for Nur–XII.';
$ogImage = isset($page_image) && $page_image !== '' ? $page_image : 'assets/icons/og-image.jpg';
$bodyClass = isset($body_class) ? $body_class : '';
$logo = 'site_logo/' . ($site['site_logo'] ?? 'kjps_logo.png');
$address = trim(preg_replace('/\s+/', ' ', (string) ($site['address'] ?? 'Pipla, Besa Road, Nagpur - 440034')));
$phone = trim((string) ($site['mobile1'] ?? ''));
$phone2 = trim((string) ($site['mobile2'] ?? ''));
$email = trim((string) ($site['email'] ?? 'kjpspipla@gmail.com'));
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');

require_once __DIR__ . '/include/theme.php';
$kjpsTheme = kjps_theme_current();
$kjpsThemeColor = kjps_theme_value('brand-900', $kjpsTheme);
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo e($kjpsTheme['preset']); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?php echo e($metaTitle); ?></title>
  <meta name="description" content="<?php echo e($pageDesc); ?>">
  <meta name="theme-color" content="<?php echo e($kjpsThemeColor); ?>">
  <meta name="color-scheme" content="light">
  <link rel="canonical" href="<?php echo e('https://kjohnpublicschool.com/' . ($currentPage === 'index.php' ? '' : $currentPage)); ?>">

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?php echo e($schoolName); ?>">
  <meta property="og:title" content="<?php echo e($metaTitle); ?>">
  <meta property="og:description" content="<?php echo e($pageDesc); ?>">
  <meta property="og:image" content="<?php echo e($ogImage); ?>">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="manifest" href="manifest.webmanifest">
  <link rel="icon" href="assets/icons/favicon-32.png" sizes="32x32">
  <link rel="icon" href="assets/icons/icon-192.png" sizes="192x192">
  <link rel="apple-touch-icon" href="assets/icons/apple-touch-icon.png">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="KJPS">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="mobile-web-app-capable" content="yes">

  <link rel="preload" href="assets/fonts/plus-jakarta-sans.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="assets/fonts/fraunces.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/kjps.css')); ?>">
  <style id="theme-tokens"><?php echo kjps_theme_css($kjpsTheme); ?></style>
  <script>document.documentElement.classList.add('js-reveal');</script>

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "School",
    "name": <?php echo json_encode($schoolName); ?>,
    "description": <?php echo json_encode($pageDesc); ?>,
    "url": "https://kjohnpublicschool.com/",
    "logo": <?php echo json_encode($logo); ?>,
    "telephone": <?php echo json_encode($phone); ?>,
    "email": <?php echo json_encode($email); ?>,
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Pipla, Besa Road",
      "addressLocality": "Nagpur",
      "postalCode": "440034",
      "addressRegion": "Maharashtra",
      "addressCountry": "IN"
    }
  }
  </script>
</head>
<body class="<?php echo e($bodyClass); ?>">
<a class="skip-link" href="#main">Skip to main content</a>

<?php include __DIR__ . '/include/icons.php'; ?>

<div class="topbar">
  <div class="container topbar__inner">
    <ul class="topbar__list">
      <li><?php echo icon('map-pin'); ?><span><?php echo e($address); ?></span></li>
      <?php if ($phone): ?>
        <li><a href="<?php echo e(telephone_href($phone)); ?>"><?php echo icon('phone'); ?><?php echo e($phone); ?></a></li>
      <?php endif; ?>
      <li><a href="mailto:<?php echo e($email); ?>"><?php echo icon('mail'); ?><?php echo e($email); ?></a></li>
    </ul>
    <div class="topbar__socials">
      <a href="https://www.facebook.com/kjpspipla/" target="_blank" rel="noopener" aria-label="Facebook"><?php echo icon('facebook'); ?></a>
      <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Instagram"><?php echo icon('instagram'); ?></a>
      <a href="https://www.youtube.com/" target="_blank" rel="noopener" aria-label="YouTube"><?php echo icon('youtube'); ?></a>
      <?php if ($phone): ?>
        <a href="https://wa.me/91<?php echo e(preg_replace('/\D/', '', $phone)); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo icon('whatsapp'); ?></a>
      <?php endif; ?>
    </div>
  </div>
</div>

<header class="site-header" id="siteHeader">
  <div class="container header__inner">
    <a class="brand" href="index.php">
      <img class="brand__logo" src="<?php echo e($logo); ?>" alt="<?php echo e($schoolName); ?> logo" width="100" height="100">
      <span>
        <span class="brand__name"><?php echo e($brandName); ?></span>
        <span class="brand__tagline"><?php echo e($brandLine); ?></span>
      </span>
    </a>

    <nav class="nav" aria-label="Primary navigation">
      <?php foreach (kjps_menu() as $item): ?>
        <?php
        $isActive = in_array($currentPage, $item['match'] ?? array(), true);
        $hasChildren = !empty($item['children']);
        ?>
        <div class="nav__item">
          <a class="nav__link<?php echo $isActive ? ' is-active' : ''; ?>" href="<?php echo e($item['href']); ?>"<?php echo $hasChildren ? ' aria-haspopup="true"' : ''; ?>>
            <?php echo e($item['label']); ?>
            <?php if ($hasChildren): ?><?php echo icon('chevron-down'); ?><?php endif; ?>
          </a>
          <?php if ($hasChildren): ?>
            <ul class="nav__dropdown">
              <?php foreach ($item['children'] as $child): ?>
                <li>
                  <a href="<?php echo e($child['href']); ?>">
                    <strong><?php echo e($child['label']); ?></strong>
                    <?php if (!empty($child['desc'])): ?><span><?php echo e($child['desc']); ?></span><?php endif; ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </nav>

    <div class="header__actions">
      <a class="btn btn--outline btn--sm header__cta" href="contact.php"><?php echo icon('message'); ?><span>Enquire</span></a>
      <a class="btn btn--accent btn--sm header__cta" href="online-reg.php"><?php echo icon('edit'); ?><span>Apply Online</span></a>
      <button class="menu-toggle" type="button" data-nav-open aria-label="Open menu" aria-controls="mobileDrawer" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<div class="drawer-backdrop" data-nav-close hidden></div>
<aside class="drawer" id="mobileDrawer" aria-label="Mobile menu" aria-hidden="true">
  <div class="drawer__head">
    <a class="brand" href="index.php">
      <img class="brand__logo" src="<?php echo e($logo); ?>" alt="" width="46" height="46" style="width:46px;height:46px">
      <span class="brand__name" style="font-size:1rem"><?php echo e($brandName); ?></span>
    </a>
    <button class="drawer__close" type="button" data-nav-close aria-label="Close menu"><?php echo icon('close'); ?></button>
  </div>
  <ul class="drawer__nav">
    <?php foreach (kjps_menu() as $index => $item): ?>
      <?php
      $isActive = in_array($currentPage, $item['match'] ?? array(), true);
      $hasChildren = !empty($item['children']);
      ?>
      <li>
        <?php if ($hasChildren): ?>
          <a href="#" class="drawer-toggle" data-sub="sub-<?php echo (int) $index; ?>">
            <?php echo e($item['label']); ?>
            <span class="drawer-toggle-sub" aria-hidden="true"><?php echo icon('chevron-down'); ?></span>
          </a>
          <ul class="drawer__sub" id="sub-<?php echo (int) $index; ?>">
            <?php foreach ($item['children'] as $child): ?>
              <li><a href="<?php echo e($child['href']); ?>"><?php echo e($child['label']); ?></a></li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <a class="<?php echo $isActive ? 'is-active' : ''; ?>" href="<?php echo e($item['href']); ?>"><?php echo e($item['label']); ?> <?php echo icon('chevron-right'); ?></a>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="drawer__foot">
    <a class="btn btn--accent btn--block" href="online-reg.php"><?php echo icon('edit'); ?>Apply Online</a>
    <button class="btn btn--outline btn--block" type="button" data-pwa-install hidden><?php echo icon('smartphone'); ?>Install app</button>
    <div class="drawer__contact">
      <?php if ($phone): ?><a href="<?php echo e(telephone_href($phone)); ?>"><?php echo icon('phone'); ?><?php echo e($phone); ?></a><?php endif; ?>
      <a href="mailto:<?php echo e($email); ?>"><?php echo icon('mail'); ?><?php echo e($email); ?></a>
      <span style="display:flex;gap:.55rem"><?php echo icon('map-pin'); ?><span><?php echo e($address); ?></span></span>
    </div>
  </div>
</aside>

<nav class="bottom-nav" aria-label="Quick navigation">
  <a class="bottom-nav__item<?php echo $currentPage === 'index.php' ? ' is-active' : ''; ?>" href="index.php">
    <?php echo icon('home'); ?><span>Home</span>
  </a>
  <a class="bottom-nav__item<?php echo in_array($currentPage, array('our-founder.php', 'kjohn-aims.php', 'principal.php', 'mes.php'), true) ? ' is-active' : ''; ?>" href="our-founder.php">
    <?php echo icon('info'); ?><span>About</span>
  </a>
  <a class="bottom-nav__item bottom-nav__item--cta" href="online-reg.php">
    <?php echo icon('edit'); ?><span>Apply</span>
  </a>
  <a class="bottom-nav__item<?php echo $currentPage === 'gallery.php' ? ' is-active' : ''; ?>" href="gallery.php">
    <?php echo icon('camera'); ?><span>Gallery</span>
  </a>
  <button class="bottom-nav__item" type="button" data-nav-open aria-label="Open menu">
    <?php echo icon('grid'); ?><span>Menu</span>
  </button>
</nav>

<main id="main">
