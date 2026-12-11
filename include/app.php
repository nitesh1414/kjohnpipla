<?php
/**
 * Shared helpers for the public site and the CMS.
 */

if (defined('KJPS_APP_LOADED')) {
    return;
}
define('KJPS_APP_LOADED', true);

require_once __DIR__ . '/media.php';
require_once __DIR__ . '/admissions.php';

/** HTML-escape any value for safe output. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Escape a value for use inside an HTML attribute. */
function attr($value)
{
    return e($value);
}

/** Site-wide settings row from the CMS (cached per request). */
function site()
{
    static $row = null;
    if ($row === null) {
        $row = db_row("SELECT * FROM school_info WHERE id = 1");
        if (!$row) {
            $row = array(
                'school_name' => 'K John Public School, Pipla',
                'email' => 'kjpspipla@gmail.com',
                'address' => 'Pipla, Besa Road, Nagpur - 440034',
                'mobile1' => '',
                'mobile2' => '',
                'landline1' => '',
                'landline2' => '',
                'fax' => '',
                'site_logo' => 'kjps_logo.png',
                'certified_teachers' => 50,
                'successfull_kids' => 1600,
                'happy_parents' => 1600,
                'awards_won' => 250,
                'year' => '',
                'description' => '',
            );
        }
    }
    return $row;
}

function setting($key, $default = '')
{
    $row = site();
    $value = isset($row[$key]) ? $row[$key] : '';
    if ($value === '' || $value === null) {
        return $default;
    }
    return $value;
}

/** Cache-busting URL for a static asset. */
function asset($path)
{
    $file = KJPS_ROOT . '/' . ltrim($path, '/');
    $version = is_file($file) ? filemtime($file) : '1';
    return $path . '?v=' . $version;
}

/** Absolute-ish URL for a page (site is deployed at the web root). */
function url($path = '')
{
    return ltrim($path, '/');
}

function is_current($page)
{
    $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
    return $script === $page ? ' is-active' : '';
}

function active_if(array $pages)
{
    $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
    return in_array($script, $pages, true) ? ' is-active' : '';
}

/** Trim rich text into a plain-text excerpt. */
function excerpt($html, $limit = 160)
{
    $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8');
    $text = trim(preg_replace('/\s+/u', ' ', $text));
    if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $limit) {
        return rtrim(mb_substr($text, 0, $limit, 'UTF-8'), ' ,.;:') . '…';
    }
    if (strlen($text) > $limit) {
        return rtrim(substr($text, 0, $limit), ' ,.;:') . '…';
    }
    return $text;
}

function kjps_date($value, $format = 'd M Y')
{
    if (!$value) {
        return '';
    }
    $ts = strtotime((string) $value);
    return $ts ? date($format, $ts) : (string) $value;
}

function telephone_href($number)
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', (string) $number);
}

/** Human friendly file size. */
function human_size($bytes)
{
    $bytes = (float) $bytes;
    $units = array('B', 'KB', 'MB', 'GB');
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, $i ? 1 : 0) . ' ' . $units[$i];
}

/* -------------------------------------------------------------------------
 | Navigation
 |------------------------------------------------------------------------*/

function kjps_menu()
{
    return array(
        array('label' => 'Home', 'href' => 'index.php', 'match' => array('index.php')),
        array(
            'label' => 'About Us',
            'href' => 'our-founder.php',
            'match' => array('our-founder.php', 'kjohn-aims.php', 'mes.php', 'principal.php', 'vice-principal.php', 'school-incharge.php'),
            'children' => array(
                array('label' => 'Our Founder', 'href' => 'our-founder.php', 'desc' => 'The vision of Dr. K. V. John'),
                array('label' => 'K John Aims', 'href' => 'kjohn-aims.php', 'desc' => 'What we stand for'),
                array('label' => 'Montfort Education Society', 'href' => 'mes.php', 'desc' => 'Our governing society'),
                array('label' => 'Principal', 'href' => 'principal.php', 'desc' => 'Message from the Principal'),
                array('label' => 'Vice Principal', 'href' => 'vice-principal.php', 'desc' => 'Academic leadership'),
                array('label' => 'School Incharge', 'href' => 'school-incharge.php', 'desc' => 'Day to day guidance'),
            ),
        ),
        array('label' => 'Campus', 'href' => 'infrastructure.php', 'match' => array('infrastructure.php')),
        array('label' => 'Admissions', 'href' => 'admission.php', 'match' => array('admission.php', 'online-reg.php', 'fees-structure.php')),
        array(
            'label' => 'Info',
            'href' => 'school-particulars.php',
            'match' => array('school-particulars.php', 'school-managing-committee.php', 'cash.php', 'transport.php', 'pta.php', 'staff-list.php', 'tc-leave-record.php', 'mandatory-disclosures.php', 'fees-structure.php'),
            'children' => array(
                array('label' => 'School Particulars', 'href' => 'school-particulars.php', 'desc' => 'Recognition & details'),
                array('label' => 'Managing Committee', 'href' => 'school-managing-committee.php', 'desc' => 'School managing committee'),
                array('label' => 'Anti-Sexual Harassment Cell', 'href' => 'cash.php', 'desc' => 'Committee & contact'),
                array('label' => 'Transport Committee', 'href' => 'transport.php', 'desc' => 'Safe commute information'),
                array('label' => 'Parents Teacher Association', 'href' => 'pta.php', 'desc' => 'PTA members & role'),
                array('label' => 'Staff List', 'href' => 'staff-list.php', 'desc' => 'Our teaching faculty'),
                array('label' => 'TC & Leave Record', 'href' => 'tc-leave-record.php', 'desc' => 'Transfer certificate records'),
                array('label' => 'Mandatory Disclosures', 'href' => 'mandatory-disclosures.php', 'desc' => 'CBSE disclosures'),
                array('label' => 'Fees Structure', 'href' => 'fees-structure.php', 'desc' => 'Class-wise fee details'),
            ),
        ),
        array('label' => 'Gallery', 'href' => 'gallery.php', 'match' => array('gallery.php')),
        array('label' => 'News', 'href' => 'recent_news.php', 'match' => array('recent_news.php', 'recent_events.php'), 'children' => array(
            array('label' => 'News', 'href' => 'recent_news.php', 'desc' => 'Latest school news'),
            array('label' => 'Events', 'href' => 'recent_events.php', 'desc' => 'Celebrations & activities'),
        )),
        array('label' => 'Contact', 'href' => 'contact.php', 'match' => array('contact.php')),
    );
}

/* -------------------------------------------------------------------------
 | UI helpers
 |------------------------------------------------------------------------*/

/** Inline SVG icon from the sprite printed in the header. */
function icon($name, $class = '')
{
    $cls = $class ? ' ' . $class : '';
    return '<svg class="icon' . $cls . '" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"></use></svg>';
}

/**
 * Inner page hero.
 *
 * @param string $title
 * @param string $subtitle
 * @param string $image  Path to the background image
 * @param array  $crumbs array of ['label' => ..., 'href' => ...]
 */
function page_hero($title, $subtitle = '', $image = 'assets/img/page-hero/campus.webp', array $crumbs = array())
{
    $image = $image ?: 'assets/img/page-hero/campus.webp';
    echo '<section class="page-hero" style="background-image:url(\'' . e($image) . '\')">';
    echo '<div class="page-hero__overlay"></div>';
    echo '<div class="container page-hero__inner">';
    echo '<nav class="breadcrumb" aria-label="Breadcrumb"><a href="index.php">Home</a>';
    foreach ($crumbs as $crumb) {
        echo '<span aria-hidden="true">/</span>';
        if (!empty($crumb['href'])) {
            echo '<a href="' . e($crumb['href']) . '">' . e($crumb['label']) . '</a>';
        } else {
            echo '<span aria-current="page">' . e($crumb['label']) . '</span>';
        }
    }
    if (!$crumbs) {
        echo '<span aria-hidden="true">/</span><span aria-current="page">' . e($title) . '</span>';
    }
    echo '</nav>';
    echo '<h1>' . e($title) . '</h1>';
    if ($subtitle) {
        echo '<p class="page-hero__sub">' . e($subtitle) . '</p>';
    }
    echo '</div></section>';
}

/** Section heading block. */
function section_heading($eyebrow, $title, $lead = '', $align = 'center')
{
    echo '<div class="section-heading section-heading--' . e($align) . '" data-reveal>';
    if ($eyebrow) {
        echo '<span class="eyebrow">' . e($eyebrow) . '</span>';
    }
    echo '<h2>' . $title . '</h2>';
    if ($lead) {
        echo '<p>' . e($lead) . '</p>';
    }
    echo '</div>';
}

/* -------------------------------------------------------------------------
 | Security helpers
 |------------------------------------------------------------------------*/

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid($token = null)
{
    $token = $token === null ? ($_POST['csrf'] ?? '') : $token;
    return !empty($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

function flash($key, $message = null)
{
    if ($message === null) {
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $value;
    }
    $_SESSION['flash'][$key] = $message;
    return null;
}

/** Treat any posted value as a trimmed string. */
function post($key, $default = '')
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

function get_param($key, $default = '')
{
    return isset($_GET[$key]) ? trim((string) $_GET[$key]) : $default;
}

/** Only allow same-site relative redirects. */
function redirect($path)
{
    $path = str_replace(array("\r", "\n"), '', $path);
    header('Location: ' . $path);
    exit;
}

/* -------------------------------------------------------------------------
 | Content helpers
 |------------------------------------------------------------------------*/

/** YouTube / Vimeo aware embed markup for URLs pasted in rich text. */
function embed_video($url)
{
    if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/)([\w-]{6,})~', $url, $m)) {
        return '<div class="video-embed"><iframe src="https://www.youtube.com/embed/' . e($m[1]) . '" title="School video" loading="lazy" allowfullscreen></iframe></div>';
    }
    return '';
}

/** Normalise gallery image paths that were stored with or without folders. */
function media_url($path, $folder = '')
{
    $path = trim((string) $path);
    if ($path === '') {
        return '';
    }
    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }
    if (strpos($path, '/') !== false) {
        return ltrim($path, '/');
    }
    return trim($folder, '/') . '/' . ltrim($path, '/');
}

/** Drop empty phone numbers and keep the rest trimmed. */
function arr_filter_phones(array $values)
{
    $out = array();
    foreach ($values as $value) {
        $value = trim((string) $value);
        if ($value !== '') {
            $out[] = $value;
        }
    }
    return $out;
}

/** Latest news with graceful empty state. */
function latest_news($limit = 3)
{
    return db_all("SELECT * FROM recent_news WHERE (is_published IS NULL OR is_published = 1) ORDER BY date DESC, id DESC LIMIT " . (int) $limit);
}

function latest_events($limit = 3)
{
    return db_all("SELECT * FROM recent_events WHERE (is_published IS NULL OR is_published = 1) ORDER BY date DESC, id DESC LIMIT " . (int) $limit);
}

/** Friendly empty state used across content pages. */
function empty_state($title = 'Information coming soon', $message = 'This section is being updated. Please contact the school office for the latest details.')
{
    echo '<div class="empty-state" data-reveal>';
    echo icon('file');
    echo '<h3>' . e($title) . '</h3>';
    echo '<p>' . e($message) . '</p>';
    echo '<div class="btn-group" style="justify-content:center;margin-top:1.25rem">';
    echo '<a class="btn btn--sm" href="contact.php">' . icon('phone') . 'Contact office</a>';
    echo '<a class="btn btn--outline btn--sm" href="online-reg.php">' . icon('edit') . 'Enquire online</a>';
    echo '</div></div>';
}

/** Downloadable document list. */
function document_list(array $rows, $folder, $nameField = 'name', $fileField = 'file_name')
{
    if (!$rows) {
        empty_state('Documents are being updated', 'The latest documents will be published here shortly.');
        return;
    }
    echo '<div class="doc-grid">';
    foreach ($rows as $row) {
        $file = trim((string) ($row[$fileField] ?? ''));
        $title = trim((string) ($row[$nameField] ?? '')) ?: basename($file);
        $href = $file ? media_url($file, $folder) : '';
        $exists = $href && is_file(KJPS_ROOT . '/' . $href);
        echo '<a class="doc-card" href="' . e($exists ? $href : '#') . '" ' . ($exists ? 'target="_blank" rel="noopener"' : 'aria-disabled="true"') . '>';
        echo '<span class="doc-card__icon">' . icon('file') . '</span>';
        echo '<span class="doc-card__body"><strong>' . e($title) . '</strong><span>' . ($exists ? 'PDF document · tap to open' : 'Document not uploaded yet') . '</span></span>';
        echo '<span class="doc-card__arrow">' . icon('download') . '</span>';
        echo '</a>';
    }
    echo '</div>';
}

/** Standard CTA band at the bottom of inner pages. */
function cta_band($heading = 'Ready to take the next step?', $text = 'Our admission team is happy to answer questions about fees, transport, curriculum and campus visits.', $primary = 'Apply online', $primaryHref = 'online-reg.php')
{
    echo '<section class="section section--tight"><div class="container"><div class="cta-band" data-reveal>';
    echo '<div class="cta-band__inner"><div>';
    echo '<span class="eyebrow" style="color:var(--accent-400)">Admissions ' . e(admission_year()) . '</span>';
    echo '<h2>' . e($heading) . '</h2><p>' . e($text) . '</p>';
    echo '</div><div class="btn-group">';
    echo '<a class="btn btn--white btn--lg" href="' . e($primaryHref) . '">' . icon('edit') . e($primary) . '</a>';
    echo '<a class="btn btn--light btn--lg" href="contact.php">' . icon('phone') . 'Talk to us</a>';
    echo '</div></div></div></div></section>';
}

/** List image files inside a top-level media folder. */
function gallery_files($folder, $limit = 60)
{
    $dir = KJPS_ROOT . '/' . trim($folder, '/');
    if (!is_dir($dir)) {
        return array();
    }
    $out = array();
    $entries = @scandir($dir);
    if (!$entries) {
        return array();
    }
    foreach ($entries as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        if (preg_match('/\.(jpe?g|png|webp|gif)$/i', $entry)) {
            $out[] = trim($folder, '/') . '/' . $entry;
        }
        if (count($out) >= $limit) {
            break;
        }
    }
    return $out;
}
