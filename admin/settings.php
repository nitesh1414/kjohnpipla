<?php
require_once __DIR__ . '/include/config.php';
require_once dirname(__DIR__) . '/include/theme.php';
admin_require_login();

$tabs = array(
    'general' => 'School details',
    'home' => 'Home page',
    'offer' => 'Why choose us',
    'theme' => 'Colours & theme',
    'admissions' => 'Admissions',
);

$generalFields = array(
    'school_name' => array('label' => 'School name', 'type' => 'text', 'required' => true),
    'year' => array('label' => 'Established / affiliated note', 'type' => 'text', 'hint' => 'Shown beside the school name in the footer.'),
    'description' => array('label' => 'Short description', 'type' => 'textarea', 'hint' => 'One or two sentences used in search results and social previews.'),
    'address' => array('label' => 'Address', 'type' => 'text', 'required' => true),
    'email' => array('label' => 'Email', 'type' => 'text', 'required' => true),
    'mobile1' => array('label' => 'Mobile 1', 'type' => 'text'),
    'mobile2' => array('label' => 'Mobile 2', 'type' => 'text'),
    'landline1' => array('label' => 'Landline 1', 'type' => 'text'),
    'landline2' => array('label' => 'Landline 2', 'type' => 'text'),
    'fax' => array('label' => 'Fax', 'type' => 'text'),
    'googlemaplocation' => array('label' => 'Google Maps embed URL', 'type' => 'text', 'hint' => 'Used by the contact page map, e.g. https://www.google.com/maps?q=…&output=embed'),
    'site_logo' => array('label' => 'School logo', 'type' => 'image', 'dir' => 'site_logo', 'hint' => 'PNG with transparency, at least 300px wide.'),
    'certified_teachers' => array('label' => 'Qualified teachers', 'type' => 'number'),
    'successfull_kids' => array('label' => 'Successful students', 'type' => 'number'),
    'happy_parents' => array('label' => 'Happy parents', 'type' => 'number'),
    'awards_won' => array('label' => 'Awards won', 'type' => 'number'),
);

$homeFields = array(
    'school_imformation' => array('label' => 'School information strip', 'type' => 'richtext'),
    'our_school' => array('label' => 'Welcome / about the school', 'type' => 'richtext'),
    'vision' => array('label' => 'Vision & mission', 'type' => 'richtext'),
    'our_impact' => array('label' => 'Our impact', 'type' => 'richtext'),
    'get_involved' => array('label' => 'Get involved', 'type' => 'richtext'),
    'exp_lead' => array('label' => 'Experience introduction', 'type' => 'richtext'),
    'image' => array('label' => 'Welcome section photo', 'type' => 'image', 'dir' => 'home_slider'),
);

$offerFields = array(
    'main_title' => array('label' => 'Section title', 'type' => 'text'),
    'main_desc' => array('label' => 'Section introduction', 'type' => 'textarea'),
);
for ($i = 1; $i <= 6; $i++) {
    $offerFields['title' . $i] = array('label' => 'Feature ' . $i . ' title', 'type' => 'text');
    $offerFields['title' . $i . '_desc'] = array('label' => 'Feature ' . $i . ' description', 'type' => 'textarea');
}

$tab = get_param('tab', 'general');
if (!isset($tabs[$tab])) {
    $tab = 'general';
}

$map = array(
    'general' => array('table' => 'school_info', 'fields' => $generalFields),
    'home' => array('table' => 'home1', 'fields' => $homeFields),
    'offer' => array('table' => 'offer', 'fields' => $offerFields),
);

$errors = array();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $errors[] = 'Your session expired. Please submit the form again.';
    } elseif ($tab === 'admissions') {
        $year = kjps_admission_normalise_year($_POST['academic_year'] ?? '');
        if ($year === '') {
            $errors[] = 'Enter the academic year as a pair of consecutive years, for example 2027–28.';
            $draftYear = trim((string) ($_POST['academic_year'] ?? ''));
        } else {
            try {
                kjps_admission_save($year);
                activity_log('updated admissions session', 'settings', null, $year);
                flash('success', 'Admissions are now open for the ' . $year . ' session. The year is shown on every admission page and saved as the registration year on new applications.');
                redirect('settings.php?tab=admissions');
            } catch (Throwable $exception) {
                $errors[] = $exception->getMessage();
            }
        }
    } elseif ($tab === 'theme') {
        $presets = kjps_theme_presets();
        $preset = (string) ($_POST['theme_preset'] ?? 'indigo');
        if ($preset !== 'custom' && isset($presets[$preset])) {
            $primary = $presets[$preset]['primary'];
            $accent = $presets[$preset]['accent'];
        } else {
            $preset = 'custom';
            $primary = kjps_theme_hex($_POST['theme_primary'] ?? '');
            $accent = kjps_theme_hex($_POST['theme_accent'] ?? '');
            if ($primary === '' || $accent === '') {
                $errors[] = 'Choose a preset, or enter two valid hex colours such as #4a3aa8 and #f5821f.';
            }
        }
        if (!$errors) {
            try {
                kjps_theme_save($preset, $primary, $accent);
                activity_log('updated colours', 'theme', null, $presets[$preset]['label'] ?? 'Custom palette');
                flash('success', 'Colour theme saved. Every page now uses the new palette.');
                redirect('settings.php?tab=theme');
            } catch (Throwable $exception) {
                $errors[] = $exception->getMessage();
            }
        }
        $themeDraft = array(
            'preset' => $preset,
            'primary' => $primary !== '' ? $primary : kjps_theme_current()['primary'],
            'accent' => $accent !== '' ? $accent : kjps_theme_current()['accent'],
        );
    } else {
        $config = $map[$tab];
        $table = $config['table'];
        $fields = $config['fields'];
        $existing = db_row("SELECT * FROM `$table` ORDER BY id ASC LIMIT 1") ?: array();
        try {
            list($values, $fieldErrors) = admin_collect_values($fields, $existing);
            $errors = array_merge($errors, $fieldErrors);
            if (!$errors) {
                if ($existing) {
                    $assignments = array();
                    $bindings = array();
                    foreach ($fields as $name => $field) {
                        $assignments[] = "`$name` = ?";
                        $bindings[] = $values[$name] ?? '';
                    }
                    $bindings[] = $existing['id'];
                    db_query("UPDATE `$table` SET " . implode(', ', $assignments) . " WHERE id = ?", $bindings);
                    if ($tab === 'general' && (int) $existing['id'] !== 1) {
                        // Normalised settings row for the public site.
                        db_query("UPDATE `$table` SET id = 1 WHERE id = ?", array($existing['id']));
                    }
                } else {
                    db_query("INSERT INTO `$table` (`" . implode('`, `', array_keys($fields)) . "`) VALUES (" . implode(', ', array_fill(0, count($fields), '?')) . ")", array_values($values));
                }
                activity_log('updated settings', $tab, null, $tabs[$tab]);
                flash('success', $tabs[$tab] . ' saved. The website has been updated.');
                redirect('settings.php?tab=' . $tab);
            }
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

$config = $map[$tab] ?? array('table' => '', 'fields' => array());
$values = $config['table'] !== '' ? (db_row("SELECT * FROM `" . $config['table'] . "` ORDER BY id ASC LIMIT 1") ?: array()) : array();
$themeNow = $tab === 'theme' ? (isset($themeDraft) ? $themeDraft : kjps_theme_current()) : null;
$admissionYear = isset($draftYear) && $draftYear !== '' ? $draftYear : admission_year();
$admissionYearSet = admission_year_is_set();
$admissionYearChoices = array();
for ($offset = 0; $offset <= 3; $offset++) {
    $start = (int) substr(kjps_admission_default_year(), 0, 4) + $offset;
    $admissionYearChoices[] = $start . '–' . substr((string) ($start + 1), -2);
}
$admissionShort = kjps_admission_normalise_year($admissionYear);
$admissionShort = $admissionShort !== '' ? preg_replace('/^(\d{2})(\d{2})–(\d{2})$/', '$2-$3', $admissionShort) : '';
$themePresets = $tab === 'theme' ? kjps_theme_presets() : array();

$activeHref = 'settings.php';
if ($tab === 'home') {
    $activeHref = 'settings.php?tab=home';
} elseif ($tab === 'theme') {
    $activeHref = 'settings.php?tab=theme';
} elseif ($tab === 'admissions') {
    $activeHref = 'settings.php?tab=admissions';
}
admin_layout_start('Site settings', $activeHref, array('crumb' => 'Admin'));
?>
<div class="cms-page-head">
  <div>
    <h2>Site settings</h2>
    <p>School details, home page copy, the colour theme that brands every page, and the academic year admissions are open for.</p>
  </div>
  <div class="cms-actions">
    <a class="cms-btn cms-btn--ghost" href="../contact.php" target="_blank" rel="noopener"><?php echo icon('external'); ?>Check contact page</a>
  </div>
</div>

<nav class="cms-tabs" aria-label="Settings sections">
  <?php foreach ($tabs as $key => $label): ?>
    <a class="cms-tab<?php echo $key === $tab ? ' is-active' : ''; ?>" href="settings.php?tab=<?php echo e($key); ?>"><?php echo e($label); ?></a>
  <?php endforeach; ?>
</nav>

<?php foreach ($errors as $error): ?>
  <div class="cms-flash cms-flash--error"><?php echo icon('alert'); ?><span><?php echo e($error); ?></span></div>
<?php endforeach; ?>

<?php if ($tab === 'admissions'): ?>
<form method="post" action="settings.php?tab=admissions" data-admission-form>
  <?php echo csrf_field(); ?>

  <div class="cms-card cms-card--pad">
    <div class="cms-theme-intro">
      <div>
        <h3 class="u-mt-0">Admissions session</h3>
        <p class="u-small u-muted u-mb-0">Choose the academic year admissions are open for. The same year is printed across the website and stamped on every online application as its registration year.</p>
      </div>
      <a class="cms-btn cms-btn--ghost cms-btn--sm" href="../admission.php" target="_blank" rel="noopener"><?php echo icon('external'); ?>View admissions page</a>
    </div>

    <div class="cms-field cms-field--full u-mt-2">
      <label for="academic_year">Academic year admissions are open for</label>
      <input id="academic_year" name="academic_year" type="text" value="<?php echo e($admissionYear); ?>"
             placeholder="2027–28" maxlength="12" spellcheck="false" autocomplete="off" required
             inputmode="numeric" data-year-input>
      <p class="u-small u-muted u-mb-0">Write it as a pair of consecutive years — <strong>2027–28</strong>. “2027-28” and “2027/28” are accepted too.</p>
      <div class="cms-year-chips" role="group" aria-label="Quick pick an academic year">
        <?php foreach ($admissionYearChoices as $choice): ?>
          <button type="button" class="cms-chip" data-year-chip="<?php echo e($choice); ?>"><?php echo e($choice); ?></button>
        <?php endforeach; ?>
      </div>
      <?php if (!$admissionYearSet): ?>
        <p class="u-small u-muted u-mb-0">No year saved yet — the website is showing the automatic session <strong><?php echo e(admission_year()); ?></strong> until you save one here.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="cms-card cms-card--pad u-mt-2">
    <h3 class="u-mt-0">Where it appears</h3>
    <div class="cms-year-preview">
      <div class="cms-year-preview__row">
        <span>Home page hero &amp; calls to action</span>
        <b>Admissions open · <span data-preview-year><?php echo e($admissionYear); ?></span></b>
      </div>
      <div class="cms-year-preview__row">
        <span>Admissions, fee structure and footer</span>
        <b>Admissions <span data-preview-year><?php echo e($admissionYear); ?></span></b>
      </div>
      <div class="cms-year-preview__row">
        <span>Registration year saved on applications</span>
        <b data-preview-short><?php echo e($admissionShort ?: '—'); ?></b>
      </div>
    </div>
    <p class="u-small u-muted u-mb-0">Existing applications keep the registration year they were submitted with; new applications use the year above.</p>
  </div>

  <div class="cms-card cms-card--pad u-mt-2 u-flex cms-savebar">
    <button class="cms-btn" type="submit"><?php echo icon('check'); ?>Save academic year</button>
    <span class="u-muted u-small">Takes effect immediately on every page.</span>
  </div>
</form>

<script>
(function () {
  var form = document.querySelector('[data-admission-form]');
  if (!form) return;
  var input = form.querySelector('[data-year-input]');
  var chips = Array.prototype.slice.call(form.querySelectorAll('[data-year-chip]'));
  var yearTargets = Array.prototype.slice.call(form.querySelectorAll('[data-preview-year]'));
  var shortTarget = form.querySelector('[data-preview-short]');

  function normalise(value) {
    value = (value || '').replace(/\s+/g, '').replace(/[\u2013\u2014\u2212\/\\]/g, '-');
    var match = value.match(/^(\d{4})-(\d{2}|\d{4})$/);
    if (!match) return null;
    var start = parseInt(match[1], 10);
    var end = match[2].length === 2 ? Math.floor(start / 100) * 100 + parseInt(match[2], 10) : parseInt(match[2], 10);
    if (end !== start + 1) return null;
    return { year: start + '–' + String(end).slice(-2), short: String(start).slice(-2) + '-' + String(end).slice(-2) };
  }

  function paint() {
    var parsed = normalise(input.value);
    var label = parsed ? parsed.year : (input.value || '…');
    yearTargets.forEach(function (el) { el.textContent = label; });
    shortTarget.textContent = parsed ? parsed.short : '—';
    chips.forEach(function (chip) {
      chip.classList.toggle('is-active', chip.getAttribute('data-year-chip') === label);
    });
  }

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      input.value = chip.getAttribute('data-year-chip');
      paint();
    });
  });
  input.addEventListener('input', paint);
  input.addEventListener('blur', function () {
    var parsed = normalise(input.value);
    if (parsed) input.value = parsed.year;
    paint();
  });
  paint();
})();
</script>

<?php elseif ($tab === 'theme'): ?>
<form method="post" action="settings.php?tab=theme" class="cms-theme-form" data-theme-form>
  <?php echo csrf_field(); ?>

  <div class="cms-card cms-card--pad">
    <div class="cms-theme-intro">
      <div>
        <h3 class="u-mt-0">School palette</h3>
        <p class="u-small u-muted u-mb-0">Pick a ready-made palette or set your own school colours. The header, buttons, links, hero and footer all follow it instantly.</p>
      </div>
      <a class="cms-btn cms-btn--ghost cms-btn--sm" href="../index.php" target="_blank" rel="noopener"><?php echo icon('external'); ?>View website</a>
    </div>

    <div class="cms-theme-grid">
      <?php foreach ($themePresets as $key => $preset): ?>
        <?php $isActive = $themeNow['preset'] === $key; ?>
        <label class="cms-theme-card<?php echo $isActive ? ' is-active' : ''; ?>">
          <input type="radio" name="theme_preset" value="<?php echo e($key); ?>"
                 data-primary="<?php echo e($preset['primary']); ?>"
                 data-accent="<?php echo e($preset['accent']); ?>"
                 <?php echo $isActive ? 'checked' : ''; ?>>
          <span class="cms-theme-swatch" style="--swatch-a:<?php echo e($preset['primary']); ?>;--swatch-b:<?php echo e($preset['accent']); ?>">
            <i></i><i></i><i></i>
          </span>
          <span class="cms-theme-card__body">
            <strong><?php echo e($preset['label']); ?></strong>
            <small><?php echo e($preset['note']); ?></small>
            <em><?php echo e($preset['primary']); ?> · <?php echo e($preset['accent']); ?></em>
          </span>
          <span class="cms-theme-check" aria-hidden="true"><?php echo icon('check'); ?></span>
        </label>
      <?php endforeach; ?>

      <?php $isCustom = $themeNow['preset'] === 'custom'; ?>
      <label class="cms-theme-card cms-theme-card--custom<?php echo $isCustom ? ' is-active' : ''; ?>">
        <input type="radio" name="theme_preset" value="custom" <?php echo $isCustom ? 'checked' : ''; ?>>
        <span class="cms-theme-swatch cms-theme-swatch--custom" style="--swatch-a:<?php echo e($themeNow['primary']); ?>;--swatch-b:<?php echo e($themeNow['accent']); ?>">
          <i></i><i></i><i></i>
        </span>
        <span class="cms-theme-card__body">
          <strong>Custom colours</strong>
          <small>Use the two colours below for a fully bespoke palette.</small>
          <em>Your school, your colours</em>
        </span>
        <span class="cms-theme-check" aria-hidden="true"><?php echo icon('check'); ?></span>
      </label>
    </div>
  </div>

  <div class="cms-card cms-card--pad u-mt-2">
    <h3 class="u-mt-0">Custom colours</h3>
    <p class="u-small u-muted">Applied when “Custom colours” is selected. Use a hex value with the # (dark, saturated colours give the best contrast).</p>
    <div class="cms-theme-colors">
      <label class="cms-color-field">
        <span class="cms-color-field__label">Primary colour <small>Header, buttons, links</small></span>
        <span class="cms-color-field__inputs">
          <input type="color" value="<?php echo e($themeNow['primary']); ?>" data-theme-picker="primary" aria-label="Primary colour picker">
          <input type="text" name="theme_primary" value="<?php echo e($themeNow['primary']); ?>" maxlength="7" spellcheck="false" autocomplete="off" data-theme-hex="primary" aria-label="Primary colour hex value">
        </span>
      </label>
      <label class="cms-color-field">
        <span class="cms-color-field__label">Accent colour <small>Buttons, highlights, hover states</small></span>
        <span class="cms-color-field__inputs">
          <input type="color" value="<?php echo e($themeNow['accent']); ?>" data-theme-picker="accent" aria-label="Accent colour picker">
          <input type="text" name="theme_accent" value="<?php echo e($themeNow['accent']); ?>" maxlength="7" spellcheck="false" autocomplete="off" data-theme-hex="accent" aria-label="Accent colour hex value">
        </span>
      </label>
    </div>
  </div>

  <div class="cms-card cms-card--pad u-mt-2">
    <div class="cms-theme-intro">
      <h3 class="u-mt-0">Live preview</h3>
      <span class="u-small u-muted">Updates as you choose — save to publish.</span>
    </div>
    <div class="cms-theme-preview" data-theme-preview style="--pv-brand:<?php echo e($themeNow['primary']); ?>;--pv-accent:<?php echo e($themeNow['accent']); ?>">
      <div class="cms-theme-preview__bar">
        <span class="cms-theme-preview__brand"><i></i>K John Public School</span>
        <span class="cms-theme-preview__nav"><i></i><i></i><i></i><i></i></span>
        <span class="cms-theme-preview__pill">Apply online</span>
      </div>
      <div class="cms-theme-preview__body">
        <div class="cms-theme-preview__copy">
          <span class="cms-theme-preview__eyebrow">Admissions open</span>
          <strong>Dare to dream and soar</strong>
          <p>A CBSE school in Pipla, Nagpur where every child is recognised.</p>
          <span class="cms-theme-preview__cta">Start an application</span>
        </div>
        <span class="cms-theme-preview__photo"></span>
      </div>
    </div>
  </div>

  <div class="cms-card cms-card--pad u-mt-2 u-flex cms-savebar">
    <button class="cms-btn" type="submit"><?php echo icon('check'); ?>Save theme</button>
    <button class="cms-btn cms-btn--ghost" type="button" data-theme-reset>Reset to Royal indigo</button>
    <span class="u-muted u-small">Changes take effect immediately on every page.</span>
  </div>
</form>

<script>
(function () {
  var form = document.querySelector('[data-theme-form]');
  if (!form) return;
  var preview = form.querySelector('[data-theme-preview]');
  var radios = Array.prototype.slice.call(form.querySelectorAll('input[name="theme_preset"]'));
  var pickers = {
    primary: form.querySelector('[data-theme-picker="primary"]'),
    accent: form.querySelector('[data-theme-picker="accent"]')
  };
  var hexes = {
    primary: form.querySelector('[data-theme-hex="primary"]'),
    accent: form.querySelector('[data-theme-hex="accent"]')
  };

  function paint(primary, accent) {
    preview.style.setProperty('--pv-brand', primary);
    preview.style.setProperty('--pv-accent', accent);
  }

  function select(value) {
    radios.forEach(function (radio) {
      radio.checked = radio.value === value;
      radio.closest('.cms-theme-card').classList.toggle('is-active', radio.checked);
    });
  }

  function syncFromSelection() {
    var active = radios.filter(function (r) { return r.checked; })[0];
    if (!active) return;
    if (active.value === 'custom') {
      paint(hexes.primary.value || '#4a3aa8', hexes.accent.value || '#f5821f');
    } else {
      paint(active.getAttribute('data-primary'), active.getAttribute('data-accent'));
    }
  }

  function normalise(value) {
    value = (value || '').trim();
    if (value && value.charAt(0) !== '#') value = '#' + value;
    return /^#[0-9a-fA-F]{6}$/.test(value) ? value.toLowerCase() : '';
  }

  radios.forEach(function (radio) {
    radio.addEventListener('change', function () {
      radios.forEach(function (other) {
        other.closest('.cms-theme-card').classList.toggle('is-active', other.checked);
      });
      syncFromSelection();
    });
  });

  ['primary', 'accent'].forEach(function (key) {
    pickers[key].addEventListener('input', function () {
      hexes[key].value = pickers[key].value;
      select('custom');
      syncFromSelection();
    });
    hexes[key].addEventListener('input', function () {
      var value = normalise(hexes[key].value);
      if (value) pickers[key].value = value;
      select('custom');
      syncFromSelection();
    });
  });

  var reset = form.querySelector('[data-theme-reset]');
  if (reset) {
    reset.addEventListener('click', function () {
      var indigo = radios.filter(function (r) { return r.value === 'indigo'; })[0];
      if (!indigo) return;
      select('indigo');
      hexes.primary.value = indigo.getAttribute('data-primary');
      hexes.accent.value = indigo.getAttribute('data-accent');
      pickers.primary.value = indigo.getAttribute('data-primary');
      pickers.accent.value = indigo.getAttribute('data-accent');
      syncFromSelection();
    });
  }

  syncFromSelection();
})();
</script>
<?php else: ?>

<form method="post" enctype="multipart/form-data" action="settings.php?tab=<?php echo e($tab); ?>">
  <?php echo csrf_field(); ?>
  <div class="cms-card cms-card--pad">
    <div class="cms-form-grid">
      <?php admin_render_fields($config['fields'], $values); ?>
    </div>
  </div>
  <div class="cms-card cms-card--pad u-mt-2 u-flex cms-savebar">
    <button class="cms-btn" type="submit"><?php echo icon('check'); ?>Save <?php echo e(strtolower($tabs[$tab])); ?></button>
    <span class="u-muted u-small">Changes take effect immediately.</span>
  </div>
</form>
<?php endif; ?>

<?php if ($tab === 'general'): ?>
  <section class="cms-card cms-card--pad u-mt-2">
    <h3 class="u-mt-0">Where these details appear</h3>
    <p class="u-small u-muted u-mb-0">The school name, address, phone numbers and email are used in the header, footer, contact page, admission forms and search-engine metadata. Keep them exactly as they should read publicly.</p>
  </section>
<?php endif; ?>
<?php admin_layout_end(); ?>
