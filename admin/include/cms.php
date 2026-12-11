<?php
/**
 * CMS authentication, layout and form helpers.
 */

if (defined('KJPS_CMS_LOADED')) {
    return;
}
define('KJPS_CMS_LOADED', true);

require_once __DIR__ . '/modules.php';

function admin_session_user()
{
    return $_SESSION['start'] ?? null;
}

function admin_user()
{
    $user = admin_session_user();
    if (!$user) {
        return null;
    }
    static $fresh = null;
    if ($fresh === null) {
        $fresh = db_row("SELECT id, username, display_name, email, role, last_login FROM login WHERE id = ?", array((int) $user['id']));
        if (!$fresh) {
            $fresh = false;
        }
    }
    return $fresh ?: $user;
}

function admin_require_login()
{
    if (!admin_session_user()) {
        redirect('index.php?next=' . urlencode(basename($_SERVER['SCRIPT_NAME'] ?? 'dashboard.php')));
    }
}

function admin_is_admin()
{
    $user = admin_user();
    return $user && (($user['role'] ?? '') === 'admin');
}

function admin_name()
{
    $user = admin_user();
    if (!$user) {
        return 'Team';
    }
    $display = trim((string) ($user['display_name'] ?? ''));
    return $display !== '' ? $display : (string) ($user['username'] ?? 'Team');
}

function activity_log($action, $entity = null, $entityId = null, $detail = null)
{
    $user = admin_user();
    $username = $user['username'] ?? 'system';
    db_query(
        "INSERT INTO activity_log (username, action, entity, entity_id, detail, created_at) VALUES (?, ?, ?, ?, ?, ?)",
        array($username, $action, $entity, (string) $entityId, $detail !== null ? mb_substr($detail, 0, 250) : null, date('Y-m-d H:i:s'))
    );
}

/** Current module definition from ?module=. */
function admin_current_module()
{
    $modules = admin_modules();
    $key = get_param('module', '');
    if (isset($modules[$key])) {
        return array($key, $modules[$key]);
    }
    return array(null, null);
}

/** Root-relative image that still works from /admin pages. */
function admin_img($path, $width = 320, $folder = '')
{
    $path = media_url($path, $folder);
    if ($path === '' || strpos($path, '..') !== false) {
        return '';
    }
    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }
    if (!is_file(KJPS_ROOT . '/' . $path)) {
        return '';
    }
    return '../' . ltrim(img_variant($path, $width), '/');
}

function admin_preview_url($moduleKey, array $row = array())
{
    $id = (int) ($row['id'] ?? 0);
    switch ($moduleKey) {
        case 'news':
            return 'recent_news.php' . ($id ? '?newsid=' . $id : '');
        case 'events':
            return 'recent_events.php' . ($id ? '?eventid=' . $id : '');
        case 'slider':
        case 'footer':
        case 'testimonials':
            return 'index.php';
        case 'staff':
            return 'staff-list.php';
        case 'disclosures':
            return 'mandatory-disclosures.php';
        case 'fees_docs':
            return 'fees-structure.php';
        case 'tc_docs':
        case 'tc_records':
            return 'tc-leave-record.php';
        case 'anti_harassment':
            return 'infrastructure.php';
        case 'transport_committee':
            return 'transport.php';
        case 'mes_brothers':
            return 'mes.php';
        case 'admission':
            return 'admission.php';
        case 'founder':
            return 'our-founder.php';
        case 'founder_quote':
        case 'aims':
            return 'kjohn-aims.php';
        case 'mes':
            return 'mes.php';
        case 'principal':
            return 'principal.php';
        case 'vice_principal':
            return 'vice-principal.php';
        case 'school_incharge':
            return 'school-incharge.php';
        case 'particulars':
            return 'school-particulars.php';
        case 'pta':
            return 'pta.php';
        case 'mc_text':
        case 'smc':
            return 'school-managing-committee.php';
        case 'infrastructure':
            return 'infrastructure.php';
        default:
            return 'index.php';
    }
}

function admin_badge_count($table, $where = '1=1')
{
    static $cache = array();
    $key = $table . '|' . $where;
    if (!isset($cache[$key])) {
        $cache[$key] = (int) db_value("SELECT COUNT(*) FROM `$table` WHERE $where");
    }
    return $cache[$key];
}

/* -------------------------------------------------------------------------
 | Layout
 |------------------------------------------------------------------------*/

function admin_nav_groups()
{
    $newApps = admin_badge_count('tbl_onlinereg', "(status = 'open' OR status IS NULL OR status = '')");
    $newMessages = admin_badge_count('messages', "status = 'new'");
    return array(
        'Overview' => array(
            array('label' => 'Dashboard', 'href' => 'dashboard.php', 'icon' => 'layout'),
        ),
        'Website' => array(
            array('label' => 'Home page', 'href' => 'settings.php?tab=home', 'icon' => 'home'),
            array('label' => 'Slider', 'href' => 'content.php?module=slider', 'icon' => 'image'),
            array('label' => 'News', 'href' => 'content.php?module=news', 'icon' => 'newspaper'),
            array('label' => 'Events', 'href' => 'content.php?module=events', 'icon' => 'calendar'),
            array('label' => 'Gallery', 'href' => 'media.php', 'icon' => 'camera'),
            array('label' => 'Testimonials', 'href' => 'content.php?module=testimonials', 'icon' => 'quote'),
            array('label' => 'Footer photos', 'href' => 'content.php?module=footer', 'icon' => 'image'),
        ),
        'School pages' => array(
            array('label' => 'Content pages', 'href' => 'pages.php', 'icon' => 'file'),
            array('label' => 'Documents', 'href' => 'documents.php', 'icon' => 'folder'),
            array('label' => 'Staff directory', 'href' => 'content.php?module=staff', 'icon' => 'users'),
            array('label' => 'School particulars', 'href' => 'content.php?module=particulars', 'icon' => 'book'),
        ),
        'Enquiries' => array(
            array('label' => 'Applications', 'href' => 'applications.php', 'icon' => 'clipboard', 'count' => $newApps),
            array('label' => 'Messages', 'href' => 'messages.php', 'icon' => 'message', 'count' => $newMessages),
        ),
        'Admin' => array(
            array('label' => 'Appearance', 'href' => 'settings.php?tab=theme', 'icon' => 'sparkles'),
            array('label' => 'Site settings', 'href' => 'settings.php', 'icon' => 'settings'),
            array('label' => 'Users', 'href' => 'users.php', 'icon' => 'lock'),
            array('label' => 'Activity log', 'href' => 'activity.php', 'icon' => 'clock'),
        ),
    );
}

function admin_layout_start($title, $activeHref = '', array $options = array())
{
    $user = admin_user();
    $site = site();
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $query = $_SERVER['QUERY_STRING'] ?? '';
    $activeKey = $current . ($query ? '?' . $query : '');
    $newApps = admin_badge_count('tbl_onlinereg', "status = 'open'");
    $newMessages = admin_badge_count('messages', "status = 'new'");
    $pageTitle = $title;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#171034">
  <title><?php echo e($title); ?> · KJPS CMS</title>
  <link rel="icon" href="../assets/icons/favicon-32.png" sizes="32x32">
  <link rel="stylesheet" href="assets/css/admin.css?v=<?php echo e((string) (@filemtime(__DIR__ . '/../assets/css/admin.css') ?: 1)); ?>">
</head>
<body class="cms">
<?php include __DIR__ . '/../include/sprite.php'; ?>
<a class="cms-skip" href="#cms-main">Skip to content</a>

<div class="cms-shell">
  <aside class="cms-sidebar" id="cmsSidebar" aria-label="CMS navigation">
    <div class="cms-brand">
      <a href="dashboard.php">
        <img src="../site_logo/<?php echo e($site['site_logo'] ?? 'kjps_logo.png'); ?>" alt="" width="38" height="38">
        <span>
          <strong>KJPS</strong>
          <small>Content studio</small>
        </span>
      </a>
      <button class="cms-sidebar__close" type="button" data-cms-close aria-label="Close menu"><?php echo icon('close'); ?></button>
    </div>

    <nav class="cms-nav">
      <?php foreach (admin_nav_groups() as $group => $items): ?>
        <div class="cms-nav__group">
          <p class="cms-nav__label"><?php echo e($group); ?></p>
          <?php foreach ($items as $item): ?>
            <?php
            $href = $item['href'];
            $isActive = ($activeHref && $activeHref === $href) || (!$activeHref && strpos($href, $current) === 0);
            ?>
            <a class="cms-nav__link<?php echo $isActive ? ' is-active' : ''; ?>" href="<?php echo e($href); ?>">
              <?php echo icon($item['icon']); ?>
              <span><?php echo e($item['label']); ?></span>
              <?php if (!empty($item['count'])): ?><em class="cms-nav__count"><?php echo (int) $item['count']; ?></em><?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </nav>

    <div class="cms-sidebar__foot">
      <a class="cms-user" href="users.php">
        <span class="cms-avatar"><?php echo e(strtoupper(substr(admin_name(), 0, 1))); ?></span>
        <span class="cms-user__meta">
          <strong><?php echo e(admin_name()); ?></strong>
          <small><?php echo e(ucfirst((string) ($user['role'] ?? 'editor'))); ?></small>
        </span>
      </a>
      <a class="cms-logout" href="logout.php"><?php echo icon('logout'); ?> Sign out</a>
    </div>
  </aside>

  <div class="cms-body">
    <header class="cms-topbar">
      <button class="cms-icon-btn cms-burger" type="button" data-cms-open aria-label="Open menu" aria-controls="cmsSidebar" aria-expanded="false"><?php echo icon('menu'); ?></button>
      <div class="cms-topbar__title">
        <p class="cms-topbar__crumb"><?php echo e($options['crumb'] ?? 'Content studio'); ?></p>
        <h1><?php echo e($title); ?></h1>
      </div>
      <div class="cms-topbar__actions">
        <a class="cms-icon-btn" href="../index.php" target="_blank" rel="noopener" title="Open website" aria-label="Open website"><?php echo icon('external'); ?></a>
        <a class="cms-icon-btn" href="applications.php" title="New applications" aria-label="New applications">
          <?php echo icon('clipboard'); ?>
          <?php if ($newApps): ?><span class="cms-dot"></span><?php endif; ?>
        </a>
        <a class="cms-icon-btn" href="messages.php" title="New messages" aria-label="New messages">
          <?php echo icon('message'); ?>
          <?php if ($newMessages): ?><span class="cms-dot"></span><?php endif; ?>
        </a>
        <div class="cms-usermenu">
          <button class="cms-avatar" type="button" data-menu-toggle aria-label="Account menu"><?php echo e(strtoupper(substr(admin_name(), 0, 1))); ?></button>
          <div class="cms-usermenu__panel" hidden>
            <div class="cms-usermenu__head">
              <strong><?php echo e(admin_name()); ?></strong>
              <span><?php echo e($user['username'] ?? ''); ?> · <?php echo e(ucfirst((string) ($user['role'] ?? 'editor'))); ?></span>
            </div>
            <a href="users.php"><?php echo icon('user'); ?>My account</a>
            <a href="settings.php"><?php echo icon('settings'); ?>Site settings</a>
            <a href="logout.php"><?php echo icon('logout'); ?>Sign out</a>
          </div>
        </div>
      </div>
    </header>

    <main class="cms-main" id="cms-main">
      <?php
      $flashSuccess = flash('success');
      $flashError = flash('error');
      if ($flashSuccess) {
          echo '<div class="cms-flash cms-flash--success">' . icon('check-circle') . '<span>' . e($flashSuccess) . '</span></div>';
      }
      if ($flashError) {
          echo '<div class="cms-flash cms-flash--error">' . icon('alert') . '<span>' . e($flashError) . '</span></div>';
      }
}

function admin_layout_end()
{
    ?>
    </main>
    <footer class="cms-footer">
      <span>© <?php echo date('Y'); ?> K John Public School · Content studio</span>
      <span>Built for the school office — every change appears on the website instantly.</span>
    </footer>
  </div>
</div>
<div class="cms-overlay" data-cms-close hidden></div>
<script src="assets/js/editor.js" defer></script>
<script src="assets/js/crop.js" defer></script>
<script src="assets/js/admin.js" defer></script>
</body>
</html>
    <?php
}

/* -------------------------------------------------------------------------
 | Form rendering
 |------------------------------------------------------------------------*/

function admin_render_fields(array $fields, array $values = array())
{
    foreach ($fields as $name => $field) {
        $type = $field['type'] ?? 'text';
        if ($type === 'hidden') {
            continue;
        }
        $label = $field['label'] ?? ucfirst(str_replace('_', ' ', $name));
        $hint = $field['hint'] ?? '';
        $required = !empty($field['required']);
        $id = 'f_' . preg_replace('/[^a-z0-9_]/i', '_', $name);
        $value = array_key_exists($name, $values) ? $values[$name] : ($field['default'] ?? '');
        $full = in_array($type, array('richtext', 'textarea', 'image', 'file'), true) || !empty($field['full']);
        echo '<div class="cms-field' . ($full ? ' cms-field--full' : '') . '">';
        echo '<label for="' . e($id) . '">' . e($label) . ($required ? ' <span class="req">*</span>' : '') . '</label>';

        switch ($type) {
            case 'textarea':
                echo '<textarea id="' . e($id) . '" name="' . e($name) . '" rows="4" ' . ($required ? 'required' : '') . '>' . e($value) . '</textarea>';
                break;
            case 'richtext':
                echo '<textarea id="' . e($id) . '" name="' . e($name) . '" rows="10" data-richtext data-editor-height="300"' . ($required ? ' required' : '') . '>' . e($value) . '</textarea>';
                break;
            case 'date':
                echo '<input id="' . e($id) . '" type="date" name="' . e($name) . '" value="' . e($value ? date('Y-m-d', strtotime($value)) : '') . '"' . ($required ? ' required' : '') . '>';
                break;
            case 'number':
                echo '<input id="' . e($id) . '" type="number" name="' . e($name) . '" value="' . e($value) . '"' . (isset($field['min']) ? ' min="' . (int) $field['min'] . '"' : '') . '>';
                break;
            case 'toggle':
                $checked = (int) $value === 1 ? ' checked' : '';
                echo '<label class="cms-switch"><input type="checkbox" name="' . e($name) . '" value="1"' . $checked . '><span></span><em>' . e($field['on_label'] ?? 'Enabled') . '</em></label>';
                break;
            case 'select':
                echo '<select id="' . e($id) . '" name="' . e($name) . '"' . ($required ? ' required' : '') . '>';
                foreach (($field['options'] ?? array()) as $optValue => $optLabel) {
                    echo '<option value="' . e($optValue) . '"' . ((string) $value === (string) $optValue ? ' selected' : '') . '>' . e($optLabel) . '</option>';
                }
                echo '</select>';
                break;
            case 'image':
            case 'file':
                $accept = $type === 'image' ? 'image/*' : '.pdf,.doc,.docx';
                $ratio = (string) ($field['ratio'] ?? '');
                $cropW = (int) ($field['crop_width'] ?? 1920);
                $cropH = (int) ($field['crop_height'] ?? 1080);
                $cropAttrs = $ratio !== ''
                    ? ' data-crop-ratio="' . e($ratio) . '" data-crop-output="' . $cropW . 'x' . $cropH .'"'
                    : '';
                $existingUrl = '';
                if ($type === 'image' && $value) {
                    $candidate = media_url($value, $field['dir'] ?? '');
                    if ($candidate && strpos($candidate, '..') === false && is_file(KJPS_ROOT . '/' . $candidate)) {
                        $existingUrl = '../' . ltrim($candidate, '/');
                    }
                }
                echo '<div class="cms-upload">';
                if ($value) {
                    $preview = media_url($value, $field['dir'] ?? '');
                    $previewSrc = $type === 'image' ? admin_img($value, 320, $field['dir'] ?? '') : '';
                    if ($previewSrc) {
                        echo '<img class="cms-upload__preview" src="' . e($previewSrc) . '" alt="" data-preview>';
                    } else {
                        echo '<span class="cms-upload__file">' . icon('file') . '<span>' . e(basename((string) $value)) . '</span></span>';
                    }
                    echo '<label class="cms-checkbox"><input type="checkbox" name="' . e($name) . '__remove" value="1"><span>Remove current file</span></label>';
                }
                echo '<input id="' . e($id) . '" type="file" name="' . e($name) . '" accept="' . e($accept) . '" data-upload-input' . $cropAttrs . '>';
                if ($ratio !== '') {
                    echo '<div class="cms-crop">';
                    echo '<div class="cms-crop__meta">';
                    echo '<strong>Recommended ' . e($field['recommended'] ?? ($cropW . ' × ' . $cropH . ' px')) . ' · ' . e($ratio) . '</strong>';
                    echo '<span>Minimum ' . e($field['min_size'] ?? '1200 × 675 px') . '. Choose a photo, then crop it to this exact shape — optional, the website always shows the whole picture.</span>';
                    echo '</div>';
                    echo '<button class="cms-btn cms-btn--sm cms-btn--ghost" type="button" data-crop-open data-crop-existing="' . e($existingUrl) . '">' . icon('edit') . ($existingUrl ? 'Crop current photo' : 'Crop to ' . e($ratio)) . '</button>';
                    echo '</div>';
                }
                echo '<p class="cms-hint">' . e($hint ?: ($type === 'image' ? 'JPG, PNG or WebP up to 8 MB. Large images are optimised automatically.' : 'PDF up to 12 MB.')) . '</p>';
                echo '<input type="hidden" name="' . e($name) . '__current" value="' . e($value) . '">';
                echo '</div>';
                break;
            default:
                echo '<input id="' . e($id) . '" type="text" name="' . e($name) . '" value="' . e($value) . '"' . ($required ? ' required' : '') . '>';
        }
        if ($hint && !in_array($type, array('image', 'file'), true)) {
            echo '<p class="cms-hint">' . e($hint) . '</p>';
        }
        echo '</div>';
    }
}

/** Persist an uploaded image/file for a field and return the stored relative path. */
function admin_handle_upload($fieldName, array $field, $currentValue = '')
{
    $remove = isset($_POST[$fieldName . '__remove']);
    $hasUpload = isset($_FILES[$fieldName]) && ($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if (!$hasUpload) {
        return $remove ? '' : $currentValue;
    }
    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed (code ' . $file['error'] . '). Please try again.');
    }
    $maxBytes = $field['type'] === 'image' ? 8 * 1024 * 1024 : 12 * 1024 * 1024;
    if ($file['size'] > $maxBytes) {
        throw new RuntimeException('The file is larger than the allowed size.');
    }
    $allowed = $field['type'] === 'image'
        ? array('jpg', 'jpeg', 'png', 'webp', 'gif')
        : array('pdf', 'doc', 'docx');
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        throw new RuntimeException('That file type is not allowed.');
    }
    if ($field['type'] === 'image' && @getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('That file is not a valid image.');
    }
    $dir = trim((string) ($field['dir'] ?? 'uploads'), '/');
    $targetDir = KJPS_ROOT . '/' . $dir;
    if (!is_dir($targetDir) && !@mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        throw new RuntimeException('Could not create the upload folder.');
    }
    $base = preg_replace('/[^a-z0-9]+/i', '-', pathinfo($file['name'], PATHINFO_FILENAME));
    $base = trim(strtolower($base), '-');
    if ($base === '') {
        $base = 'upload';
    }
    $name = $base . '-' . date('Ymd-His') . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $targetDir . '/' . $name)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }
    return $dir . '/' . $name;
}

/** Collect and validate posted field values for a module. */
function admin_collect_values(array $fields, array $existing = array())
{
    $values = array();
    $errors = array();
    foreach ($fields as $name => $field) {
        $type = $field['type'] ?? 'text';
        if ($type === 'image' || $type === 'file') {
            $values[$name] = admin_handle_upload($name, $field, (string) ($existing[$name] ?? ''));
            continue;
        }
        if ($type === 'toggle') {
            $values[$name] = isset($_POST[$name]) ? 1 : 0;
            continue;
        }
        $value = isset($_POST[$name]) ? trim((string) $_POST[$name]) : '';
        if ($type === 'richtext') {
            $value = admin_clean_html($value);
        }
        if (!empty($field['required']) && $value === '') {
            $errors[] = ($field['label'] ?? $name) . ' is required.';
        }
        if ($type === 'date' && $value !== '' && !strtotime($value)) {
            $errors[] = ($field['label'] ?? $name) . ' must be a valid date.';
        }
        $values[$name] = $value;
    }
    return array($values, $errors);
}

/** Very small HTML sanitiser for the rich-text editor. */
function admin_clean_html($html)
{
    $html = (string) $html;
    $html = preg_replace('#<\s*(script|style|iframe|object|embed)[^>]*>.*?<\s*/\s*\1\s*>#is', '', $html);
    $html = preg_replace('#\son\w+\s*=\s*(".*?"|\'.*?\'|[^\s>]+)#is', '', $html);
    $html = preg_replace('#javascript\s*:#i', '', $html);
    return trim($html);
}

/* -------------------------------------------------------------------------
 | Misc UI
 |------------------------------------------------------------------------*/

function admin_pagination($page, $pages, array $params = array())
{
    if ($pages <= 1) {
        return;
    }
    $build = function ($target) use ($params) {
        $params['page'] = $target;
        return '?' . http_build_query($params);
    };
    echo '<nav class="cms-pagination" aria-label="Pagination">';
    if ($page > 1) {
        echo '<a class="cms-page" href="' . e($build($page - 1)) . '" aria-label="Previous page">' . icon('chevron-left') . '</a>';
    }
    $start = max(1, $page - 2);
    $end = min($pages, $page + 2);
    if ($start > 1) {
        echo '<a class="cms-page" href="' . e($build(1)) . '">1</a><span class="cms-page cms-page--gap">…</span>';
    }
    for ($i = $start; $i <= $end; $i++) {
        echo '<a class="cms-page' . ($i === $page ? ' is-active' : '') . '" href="' . e($build($i)) . '">' . $i . '</a>';
    }
    if ($end < $pages) {
        echo '<span class="cms-page cms-page--gap">…</span><a class="cms-page" href="' . e($build($pages)) . '">' . $pages . '</a>';
    }
    if ($page < $pages) {
        echo '<a class="cms-page" href="' . e($build($page + 1)) . '" aria-label="Next page">' . icon('chevron-right') . '</a>';
    }
    echo '</nav>';
}

function admin_time_ago($datetime)
{
    if (!$datetime) {
        return '—';
    }
    $ts = strtotime($datetime);
    if (!$ts) {
        return (string) $datetime;
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return 'just now';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . ' min ago';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . ' hr ago';
    }
    if ($diff < 604800) {
        return floor($diff / 86400) . ' days ago';
    }
    return date('d M Y', $ts);
}
