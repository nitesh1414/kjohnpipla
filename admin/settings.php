<?php
require_once __DIR__ . '/include/config.php';
admin_require_login();

$tabs = array(
    'general' => 'School details',
    'home' => 'Home page',
    'offer' => 'Why choose us',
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

$config = $map[$tab];
$values = db_row("SELECT * FROM `" . $config['table'] . "` ORDER BY id ASC LIMIT 1") ?: array();

admin_layout_start('Site settings', $tab === 'home' ? 'settings.php?tab=home' : 'settings.php', array('crumb' => 'Admin'));
?>
<div class="cms-page-head">
  <div>
    <h2>Site settings</h2>
    <p>The details that appear across every page — name, contact information, branding and home page copy.</p>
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

<?php if ($tab === 'general'): ?>
  <section class="cms-card cms-card--pad u-mt-2">
    <h3 class="u-mt-0">Where these details appear</h3>
    <p class="u-small u-muted u-mb-0">The school name, address, phone numbers and email are used in the header, footer, contact page, admission forms and search-engine metadata. Keep them exactly as they should read publicly.</p>
  </section>
<?php endif; ?>
<?php admin_layout_end(); ?>
