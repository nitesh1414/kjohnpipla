<?php
require_once __DIR__ . '/include/config.php';

$errors = array();
$sent = false;
$old = array('name' => '', 'email' => '', 'phone' => '', 'subject' => get_param('subject', ''), 'message' => '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = post('name');
    $old['email'] = post('email');
    $old['phone'] = post('phone');
    $old['subject'] = post('subject');
    $old['message'] = post('message');

    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    }
    if (post('website') !== '') {
        $errors[] = 'Submission blocked.';
    }
    if ($old['name'] === '' || mb_strlen($old['name']) < 2) {
        $errors[] = 'Please enter your name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($old['message'] === '' || mb_strlen($old['message']) < 10) {
        $errors[] = 'Please tell us a little more (at least 10 characters).';
    }
    $last = $_SESSION['last_contact'] ?? 0;
    if (!$errors && (time() - (int) $last) < 20) {
        $errors[] = 'Please wait a few seconds before sending another message.';
    }

    if (!$errors) {
        $result = db_query(
            "INSERT INTO messages (name, email, phone, subject, message, source, status, created_at, ip) VALUES (?, ?, ?, ?, ?, 'contact', 'new', ?, ?)",
            array($old['name'], $old['email'], $old['phone'], $old['subject'], $old['message'], date('Y-m-d H:i:s'), $_SERVER['REMOTE_ADDR'] ?? '')
        );
        if ($result !== false) {
            $_SESSION['last_contact'] = time();
            flash('contact', 'Thank you! Your message has reached the school office. We usually reply within two working days.');
            redirect('contact.php?sent=1');
        }
        $errors[] = 'We could not save your message right now. Please call the office instead.';
    }
}
if (get_param('sent') === '1') {
    $sent = true;
}
$success = flash('contact');

$info = site();
$address = trim(preg_replace('/\s+/', ' ', (string) ($info['address'] ?? 'Pipla, Besa Road, Nagpur - 440034')));
$phones = array_filter(arr_filter_phones(array(
    $info['mobile1'] ?? '', $info['mobile2'] ?? '', $info['landline1'] ?? '', $info['landline2'] ?? '',
)));
$email = trim((string) ($info['email'] ?? 'kjpspipla@gmail.com'));
$mapQuery = rawurlencode('K John Public School Pipla Besa Road Nagpur');

$page_title = 'Contact Us';
$page_desc = 'Contact K John Public School, Pipla Nagpur — phone, email, address and enquiry form.';
include __DIR__ . '/header.php';
page_hero('Contact Us', 'We are a phone call away — or send us a message and we will get back to you.', 'assets/img/page-hero/campus.webp', array(array('label' => 'Contact')));
?>
<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-card" data-reveal>
        <span class="contact-card__icon"><?php echo icon('map-pin'); ?></span>
        <h3>Visit the school</h3>
        <p><?php echo e($address); ?></p>
        <a class="link-arrow mt-2" href="https://www.google.com/maps/search/?api=1&query=<?php echo $mapQuery; ?>" target="_blank" rel="noopener">Open in maps <?php echo icon('external'); ?></a>
      </div>
      <div class="contact-card" data-reveal>
        <span class="contact-card__icon"><?php echo icon('phone'); ?></span>
        <h3>Call or WhatsApp</h3>
        <?php if ($phones): ?>
          <?php foreach ($phones as $phone): ?>
            <p><a href="<?php echo e(telephone_href($phone)); ?>"><?php echo e($phone); ?></a></p>
          <?php endforeach; ?>
        <?php else: ?>
          <p>Phone numbers are being updated.</p>
        <?php endif; ?>
        <p class="muted" style="font-size:.8rem;margin-top:.35rem">Office hours: Mon–Sat, 8:00 AM – 3:30 PM</p>
      </div>
      <div class="contact-card" data-reveal>
        <span class="contact-card__icon"><?php echo icon('mail'); ?></span>
        <h3>Email us</h3>
        <p><a href="mailto:<?php echo e($email); ?>"><?php echo e($email); ?></a></p>
        <a class="link-arrow mt-2" href="online-reg.php">Admission enquiry <?php echo icon('arrow-right'); ?></a>
      </div>
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="contact-split">
      <div class="card card--pad" data-reveal>
        <span class="eyebrow">Send a message</span>
        <h2 style="font-size:1.7rem">How can we help?</h2>

        <?php if ($success || $sent): ?>
          <div class="alert alert--success"><?php echo icon('check-circle'); ?><span><?php echo e($success ?: 'Message received. Thank you for writing to us.'); ?></span></div>
        <?php endif; ?>
        <?php if ($errors): ?>
          <div class="alert alert--error"><?php echo icon('alert'); ?><span><?php echo e(implode(' ', $errors)); ?></span></div>
        <?php endif; ?>

        <form class="form" method="post" action="contact.php" data-validate>
          <?php echo csrf_field(); ?>
          <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
          <div class="form-grid">
            <div class="field">
              <label for="c-name">Your name</label>
              <input id="c-name" name="name" type="text" required value="<?php echo e($old['name']); ?>" placeholder="Full name">
            </div>
            <div class="field">
              <label for="c-email">Email address</label>
              <input id="c-email" name="email" type="email" required value="<?php echo e($old['email']); ?>" placeholder="you@example.com">
            </div>
            <div class="field">
              <label for="c-phone">Phone <span class="hint">(optional)</span></label>
              <input id="c-phone" name="phone" type="tel" value="<?php echo e($old['phone']); ?>" placeholder="10-digit mobile number">
            </div>
            <div class="field">
              <label for="c-subject">Subject</label>
              <select id="c-subject" name="subject">
                <?php foreach (array('Admission enquiry', 'Fees', 'Transport', 'PTA', 'Academic', 'Other') as $option): ?>
                  <option value="<?php echo e($option); ?>" <?php echo $old['subject'] === $option ? 'selected' : ''; ?>><?php echo e($option); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field field--full">
              <label for="c-message">Message</label>
              <textarea id="c-message" name="message" required placeholder="Tell us how we can help…"><?php echo e($old['message']); ?></textarea>
            </div>
          </div>
          <div class="cluster" style="justify-content:space-between">
            <p class="form-note" style="margin:0">We use your details only to respond to this enquiry.</p>
            <button class="btn btn--accent" type="submit"><?php echo icon('message'); ?>Send message</button>
          </div>
        </form>
      </div>

      <div class="map-frame" data-reveal>
        <iframe title="K John Public School location" src="https://www.google.com/maps?q=<?php echo $mapQuery; ?>&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
