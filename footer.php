<?php
require_once __DIR__ . '/include/config.php';
$footerSite = site();
$fPhone = trim((string) ($footerSite['mobile1'] ?? ''));
$fPhone2 = trim((string) ($footerSite['mobile2'] ?? ''));
$fLandline = trim((string) ($footerSite['landline1'] ?? ''));
$fEmail = trim((string) ($footerSite['email'] ?? 'kjpspipla@gmail.com'));
$fAddress = trim(preg_replace('/\s+/', ' ', (string) ($footerSite['address'] ?? 'Pipla, Besa Road, Nagpur - 440034')));
$fName = trim((string) ($footerSite['school_name'] ?? 'K John Public School'));
$year = date('Y');
?>
</main>

<footer class="site-footer">
  <div class="container footer__top">
    <div class="footer__brand">
      <a class="brand" href="index.php">
        <img class="brand__logo" src="<?php echo e('site_logo/' . ($footerSite['site_logo'] ?? 'kjps_logo.png')); ?>" alt="" width="52" height="52">
        <span>
          <span class="brand__name"><?php echo e($fName); ?></span>
          <span class="brand__tagline">Fully Human · Fully Alive</span>
        </span>
      </a>
      <p>A CBSE school by the Montfort Education Society, nurturing curious minds and compassionate hearts on Besa Road, Nagpur.</p>
      <div class="footer__socials">
        <a href="https://www.facebook.com/kjpspipla/" target="_blank" rel="noopener" aria-label="Facebook"><?php echo icon('facebook'); ?></a>
        <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Instagram"><?php echo icon('instagram'); ?></a>
        <a href="https://www.youtube.com/" target="_blank" rel="noopener" aria-label="YouTube"><?php echo icon('youtube'); ?></a>
        <?php if ($fPhone): ?>
          <a href="https://wa.me/91<?php echo e(preg_replace('/\D/', '', $fPhone)); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo icon('whatsapp'); ?></a>
        <?php endif; ?>
      </div>
    </div>

    <div class="footer">
      <h3>Quick Links</h3>
      <ul class="footer__links">
        <li><a href="index.php">Home</a></li>
        <li><a href="our-founder.php">About the School</a></li>
        <li><a href="admission.php">Admissions</a></li>
        <li><a href="infrastructure.php">Infrastructure</a></li>
        <li><a href="gallery.php">Photo Gallery</a></li>
        <li><a href="contact.php">Contact Us</a></li>
      </ul>
    </div>

    <div class="footer">
      <h3>Information</h3>
      <ul class="footer__links">
        <li><a href="fees-structure.php">Fee Structure</a></li>
        <li><a href="mandatory-disclosures.php">Mandatory Disclosures</a></li>
        <li><a href="staff-list.php">Staff List</a></li>
        <li><a href="tc-leave-record.php">TC &amp; Leave Record</a></li>
        <li><a href="school-particulars.php">School Particulars</a></li>
        <li><a href="online-reg.php">Online Registration</a></li>
      </ul>
    </div>

    <div class="footer">
      <h3>Reach Us</h3>
      <ul class="footer-contact">
        <li><?php echo icon('map-pin'); ?><span><?php echo e($fAddress); ?></span></li>
        <?php if ($fPhone): ?>
          <li><?php echo icon('phone'); ?><span><a href="<?php echo e(telephone_href($fPhone)); ?>"><?php echo e($fPhone); ?></a><?php if ($fPhone2): ?> · <a href="<?php echo e(telephone_href($fPhone2)); ?>"><?php echo e($fPhone2); ?></a><?php endif; ?><?php if ($fLandline): ?><br><a href="<?php echo e(telephone_href($fLandline)); ?>"><?php echo e($fLandline); ?></a><?php endif; ?></span></li>
        <?php endif; ?>
        <li><?php echo icon('mail'); ?><span><a href="mailto:<?php echo e($fEmail); ?>"><?php echo e($fEmail); ?></a></span></li>
        <li><?php echo icon('clock'); ?><span>Office hours: Mon–Sat, 8:00 AM – 3:30 PM</span></li>
      </ul>
      <button class="btn btn--light btn--sm mt-3" type="button" data-pwa-install hidden><?php echo icon('smartphone'); ?>Install our app</button>
    </div>
  </div>

  <div class="container footer__bottom">
    <p>© <?php echo $year; ?> <?php echo e($fName); ?>. All rights reserved.</p>
    <p><a href="https://www.facebook.com/kjpspipla/" target="_blank" rel="noopener">Facebook</a> · <a href="online-reg.php">Admissions <?php echo e(admission_year()); ?></a> · <a href="contact.php">Support</a></p>
  </div>
</footer>

<div class="fab-stack">
  <?php if ($fPhone): ?>
    <a class="fab fab--whatsapp" href="https://wa.me/91<?php echo e(preg_replace('/\D/', '', $fPhone)); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?php echo icon('whatsapp'); ?></a>
    <a class="fab" href="<?php echo e(telephone_href($fPhone)); ?>" aria-label="Call the school"><?php echo icon('phone'); ?></a>
  <?php endif; ?>
  <button class="fab fab--top" type="button" data-back-to-top aria-label="Back to top"><?php echo icon('arrow-up'); ?></button>
</div>

<div class="install-banner" id="installBanner" role="dialog" aria-label="Install app">
  <div class="install-banner__icon"><img src="assets/icons/icon-192.png" alt="" width="32" height="32" loading="lazy"></div>
  <div>
    <strong>Install KJPS app</strong>
    <span>Fee dates, news &amp; enquiries — one tap away.</span>
  </div>
  <button class="btn btn--accent btn--sm" type="button" data-pwa-install>Install</button>
  <button class="install-banner__close" type="button" data-install-dismiss aria-label="Dismiss"><?php echo icon('close'); ?></button>
</div>

<div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-label="Image viewer">
  <button class="lightbox__close" type="button" data-lightbox-close aria-label="Close"><?php echo icon('close'); ?></button>
  <button class="lightbox__nav lightbox__nav--prev" type="button" data-lightbox-prev aria-label="Previous image"><?php echo icon('chevron-right'); ?></button>
  <img alt="">
  <button class="lightbox__nav lightbox__nav--next" type="button" data-lightbox-next aria-label="Next image"><?php echo icon('chevron-right'); ?></button>
  <p class="lightbox__caption"></p>
</div>

<script src="<?php echo e(asset('assets/js/kjps.js')); ?>" defer></script>
<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('sw.js', { scope: './' }).catch(function () {});
    });
  }
</script>
</body>
</html>
