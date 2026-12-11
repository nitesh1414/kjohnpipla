<?php
require_once __DIR__ . '/include/config.php';

$institutes = array(
    'K John Public School Sr. Secondary Asoli Nagpur',
    'K John Public School Sr. Secondary Saoner',
    'K John Public School Pipla-Besa',
    "Little Johnny's Kindergarten Pardi (Nur–UKG)",
    "Little Johnny's Kindergarten Shanti Nagar (Nur–UKG)",
    "Little Johnny's Kindergarten Omkar Nagar (Nur–UKG)",
);
$classes = array('Nursery', 'LKG', 'UKG', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII');

$errors = array();
$reference = null;
$old = array(
    'intname' => $institutes[2], 'moe' => 'DAY SCHOLAR', 'studentname' => '', 'gender' => '', 'dob' => '',
    'fathername' => '', 'fatherq' => '', 'fathero' => '', 'mothername' => '', 'motherq' => '', 'mothero' => '',
    'aclass' => '', 'psname' => '', 'psaddr' => '', 'reason' => '', 'ctno' => '', 'whatsappno' => '',
    'emailid' => '', 'addr1' => '', 'addr2' => '', 'bstop' => '', 'queries' => '',
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $value) {
        $old[$key] = post($key, $key === 'intname' || $key === 'moe' ? $value : '');
    }
    $old['intname'] = post('intname', $institutes[2]);
    $old['moe'] = post('moe', 'DAY SCHOLAR');

    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please refresh and submit again.';
    }
    if (post('website') !== '') {
        $errors[] = 'Submission blocked.';
    }
    if (mb_strlen($old['studentname']) < 2) {
        $errors[] = 'Please enter the student\'s full name.';
    }
    if ($old['gender'] === '') {
        $errors[] = 'Please select the student\'s gender.';
    }
    if (!in_array($old['aclass'], $classes, true)) {
        $errors[] = 'Please choose the class you are applying for.';
    }
    if (mb_strlen($old['fathername']) < 2) {
        $errors[] = 'Please enter the father\'s name.';
    }
    if (!preg_match('/^[0-9+\-\s]{10,15}$/', $old['ctno'])) {
        $errors[] = 'Please enter a valid contact number.';
    }
    if (!filter_var($old['emailid'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($old['dob'] !== '' && strtotime($old['dob']) > time()) {
        $errors[] = 'Date of birth cannot be in the future.';
    }
    $last = $_SESSION['last_registration'] ?? 0;
    if (!$errors && (time() - (int) $last) < 30) {
        $errors[] = 'Please wait a moment before submitting another application.';
    }

    if (!$errors) {
        $row = db_query(
            "INSERT INTO tbl_onlinereg (intname, moe, studentname, gender, fathername, fatherq, fathero, mothername, motherq, mothero, dob, class, psname, psaddr, reason, ctnno, wctno, emailid, addr1, addr2, bstop, quries, status, remark, regyear, dor)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'open', 'no remark', ?, ?)",
            array(
                $old['intname'], $old['moe'], $old['studentname'], $old['gender'], $old['fathername'], $old['fatherq'], $old['fathero'],
                $old['mothername'], $old['motherq'], $old['mothero'], $old['dob'] !== '' ? $old['dob'] : null, $old['aclass'], $old['psname'], $old['psaddr'],
                $old['reason'], $old['ctno'], $old['whatsappno'], $old['emailid'], $old['addr1'], $old['addr2'], $old['bstop'],
                $old['queries'], admission_registration_year(), date('Y-m-d H:i:s'),
            )
        );
        if ($row !== false) {
            $_SESSION['last_registration'] = time();
            $_SESSION['registration_year'] = admission_year();
            $reference = $row->insert_id;
            flash('registration', 'Application received. Our admission team will contact you within two working days.');
            redirect('online-reg.php?ref=' . (int) $reference);
        } else {
            $errors[] = 'We could not submit your application right now. Please try again or call the office.';
        }
    }
}
$success = flash('registration');
if (!$reference && get_param('ref') !== '') {
    $reference = (int) get_param('ref');
}

$page_title = 'Online Registration';
$page_desc = 'Register online for admission to K John Public School, Pipla (Nursery to Class XII) for the ' . admission_year() . ' session.';
$registeredYear = $_SESSION['registration_year'] ?? admission_year();
include __DIR__ . '/header.php';
page_hero('Online Registration', 'Admission enquiry form for the ' . admission_year() . ' session · Nursery to Class XII.', 'assets/img/page-hero/children.webp', array(array('label' => 'Admissions', 'href' => 'admission.php'), array('label' => 'Online Registration')));
?>
<section class="section">
  <div class="container">
    <?php if ($success): ?>
      <div class="card card--pad text-center" data-reveal style="max-width:680px;margin:0 auto">
        <span class="feature__icon" style="margin:0 auto 1rem"><?php echo icon('check-circle'); ?></span>
        <h2 style="font-size:1.8rem">Application received</h2>
        <p class="lead"><?php echo e($success); ?></p>
        <p class="muted">Registered for the <strong><?php echo e($registeredYear); ?></strong> academic session.</p>
        <?php if ($reference): ?>
          <p class="muted">Your reference number is <strong>#<?php echo (int) $reference; ?></strong>. Please quote it in any follow-up call.</p>
        <?php endif; ?>
        <div class="btn-group" style="justify-content:center;margin-top:1.5rem">
          <a class="btn" href="index.php"><?php echo icon('home'); ?>Back to home</a>
          <a class="btn btn--outline" href="fees-structure.php"><?php echo icon('rupee'); ?>Fee structure</a>
        </div>
      </div>
    <?php else: ?>
      <div class="split" style="align-items:start">
        <div data-reveal>
          <?php if ($errors): ?>
            <div class="alert alert--error"><?php echo icon('alert'); ?><span><?php echo e(implode(' ', $errors)); ?></span></div>
          <?php endif; ?>

          <div class="session-note" data-reveal>
            <span class="badge badge--accent">Session <?php echo e(admission_year()); ?></span>
            <p>This application will be registered for the <strong><?php echo e(admission_year()); ?></strong> academic year. It takes about five minutes — have the student's details and a contact number ready.</p>
          </div>

          <form class="form" method="post" action="online-reg.php" data-validate>
            <?php echo csrf_field(); ?>
            <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">

            <fieldset class="form-section">
              <legend>1 · Institute &amp; mode</legend>
              <div class="form-grid">
                <div class="field">
                  <label for="intname">Select institute</label>
                  <select id="intname" name="intname" required>
                    <?php foreach ($institutes as $institute): ?>
                      <option value="<?php echo e($institute); ?>" <?php echo $old['intname'] === $institute ? 'selected' : ''; ?>><?php echo e($institute); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="field">
                  <label for="moe">Mode of education</label>
                  <select id="moe" name="moe" required>
                    <option value="DAY SCHOLAR" <?php echo $old['moe'] === 'DAY SCHOLAR' ? 'selected' : ''; ?>>Day scholar</option>
                    <option value="RESIDENTIAL" <?php echo $old['moe'] === 'RESIDENTIAL' ? 'selected' : ''; ?>>Residential (boys, Std IV–XII)</option>
                  </select>
                </div>
              </div>
            </fieldset>

            <fieldset class="form-section">
              <legend>2 · Student details</legend>
              <div class="form-grid">
                <div class="field field--full">
                  <label for="studentname">Full name of student</label>
                  <input id="studentname" name="studentname" type="text" required value="<?php echo e($old['studentname']); ?>" placeholder="As per birth certificate">
                </div>
                <div class="field">
                  <label for="gender">Gender</label>
                  <select id="gender" name="gender" required>
                    <option value="">Select</option>
                    <?php foreach (array('Male', 'Female', 'Other') as $g): ?>
                      <option value="<?php echo e($g); ?>" <?php echo $old['gender'] === $g ? 'selected' : ''; ?>><?php echo e($g); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="field">
                  <label for="dob">Date of birth</label>
                  <input id="dob" name="dob" type="date" max="<?php echo date('Y-m-d'); ?>" value="<?php echo e($old['dob']); ?>">
                </div>
                <div class="field">
                  <label for="aclass">Class applying for</label>
                  <select id="aclass" name="aclass" required>
                    <option value="">Select class</option>
                    <?php foreach ($classes as $class): ?>
                      <option value="<?php echo e($class); ?>" <?php echo $old['aclass'] === $class ? 'selected' : ''; ?>><?php echo e($class); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="field">
                  <label for="bstop">Nearest bus stop <span class="hint">(optional)</span></label>
                  <input id="bstop" name="bstop" type="text" value="<?php echo e($old['bstop']); ?>" placeholder="Locality / stop name">
                </div>
              </div>
            </fieldset>

            <fieldset class="form-section">
              <legend>3 · Parent / guardian</legend>
              <div class="form-grid">
                <div class="field">
                  <label for="fathername">Father's name</label>
                  <input id="fathername" name="fathername" type="text" required value="<?php echo e($old['fathername']); ?>">
                </div>
                <div class="field">
                  <label for="fatherq">Father's qualification</label>
                  <input id="fatherq" name="fatherq" type="text" value="<?php echo e($old['fatherq']); ?>">
                </div>
                <div class="field">
                  <label for="fathero">Father's occupation</label>
                  <input id="fathero" name="fathero" type="text" value="<?php echo e($old['fathero']); ?>">
                </div>
                <div class="field">
                  <label for="mothername">Mother's name</label>
                  <input id="mothername" name="mothername" type="text" value="<?php echo e($old['mothername']); ?>">
                </div>
                <div class="field">
                  <label for="motherq">Mother's qualification</label>
                  <input id="motherq" name="motherq" type="text" value="<?php echo e($old['motherq']); ?>">
                </div>
                <div class="field">
                  <label for="mothero">Mother's occupation</label>
                  <input id="mothero" name="mothero" type="text" value="<?php echo e($old['mothero']); ?>">
                </div>
              </div>
            </fieldset>

            <fieldset class="form-section">
              <legend>4 · Contact &amp; address</legend>
              <div class="form-grid">
                <div class="field">
                  <label for="ctno">Contact number</label>
                  <input id="ctno" name="ctno" type="tel" required value="<?php echo e($old['ctno']); ?>" placeholder="10-digit mobile number">
                </div>
                <div class="field">
                  <label for="whatsappno">WhatsApp number <span class="hint">(optional)</span></label>
                  <input id="whatsappno" name="whatsappno" type="tel" value="<?php echo e($old['whatsappno']); ?>">
                </div>
                <div class="field field--full">
                  <label for="emailid">Email address</label>
                  <input id="emailid" name="emailid" type="email" required value="<?php echo e($old['emailid']); ?>">
                </div>
                <div class="field">
                  <label for="addr1">Residential address</label>
                  <input id="addr1" name="addr1" type="text" value="<?php echo e($old['addr1']); ?>">
                </div>
                <div class="field">
                  <label for="addr2">Area / locality</label>
                  <input id="addr2" name="addr2" type="text" value="<?php echo e($old['addr2']); ?>">
                </div>
              </div>
            </fieldset>

            <fieldset class="form-section">
              <legend>5 · Previous school</legend>
              <div class="form-grid">
                <div class="field">
                  <label for="psname">Previous school name</label>
                  <input id="psname" name="psname" type="text" value="<?php echo e($old['psname']); ?>">
                </div>
                <div class="field">
                  <label for="psaddr">Previous school address</label>
                  <input id="psaddr" name="psaddr" type="text" value="<?php echo e($old['psaddr']); ?>">
                </div>
                <div class="field field--full">
                  <label for="reason">Reason for seeking admission</label>
                  <input id="reason" name="reason" type="text" value="<?php echo e($old['reason']); ?>" placeholder="Relocation, school change, first admission…">
                </div>
                <div class="field field--full">
                  <label for="queries">Anything we should know? <span class="hint">(optional)</span></label>
                  <textarea id="queries" name="queries" placeholder="Learning support needs, transport questions, etc."><?php echo e($old['queries']); ?></textarea>
                </div>
              </div>
            </fieldset>

            <div class="card card--pad" style="display:flex;gap:1rem;justify-content:space-between;align-items:center;flex-wrap:wrap;background:var(--canvas-alt);border:0">
              <p class="form-note" style="margin:0;max-width:44ch">Submitting this form is an enquiry, not a confirmed admission. Fields marked required must be filled.</p>
              <button class="btn btn--accent btn--lg" type="submit"><?php echo icon('edit'); ?>Submit application</button>
            </div>
          </form>
        </div>

        <aside class="stack" data-reveal>
          <div class="card card--pad" style="background:var(--brand-050);border:0">
            <span class="eyebrow">Before you start</span>
            <ul class="check-list" style="margin-bottom:0">
              <li><?php echo icon('check-circle'); ?><span>Keep the birth certificate handy for the date of birth.</span></li>
              <li><?php echo icon('check-circle'); ?><span>Have the previous school details ready, if applicable.</span></li>
              <li><?php echo icon('check-circle'); ?><span>Use a phone number that can receive calls during office hours.</span></li>
            </ul>
          </div>
          <div class="card card--pad">
            <span class="eyebrow">Need help?</span>
            <h3 style="font-size:1.05rem">Call the admission desk</h3>
            <?php $p = trim((string) setting('mobile1', '')); ?>
            <?php if ($p): ?>
              <a class="btn btn--sm" href="<?php echo e(telephone_href($p)); ?>"><?php echo icon('phone'); ?><?php echo e($p); ?></a>
            <?php endif; ?>
            <a class="btn btn--outline btn--sm mt-2" href="contact.php"><?php echo icon('message'); ?>Send an enquiry</a>
          </div>
          <div class="card card--pad">
            <span class="eyebrow">Documents later</span>
            <p class="muted" style="font-size:.87rem;margin:0">Photographs, report card and address proof are collected at the school office after the interaction.</p>
          </div>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
