<?php
/**
 * Website colour themes.
 *
 * The CMS stores one row in `site_theme`. The public site turns that row into
 * CSS custom properties so the whole design system (buttons, links, hero,
 * footer, cards) follows the school's chosen colours. Everything falls back to
 * the royal-indigo palette when the table has not been created yet, so the
 * site never breaks on an older database.
 */

if (defined('KJPS_THEME_LOADED')) {
    return;
}
define('KJPS_THEME_LOADED', true);

/** Curated palettes offered in the CMS. */
function kjps_theme_presets()
{
    return array(
        'indigo' => array(
            'label' => 'Royal indigo',
            'note' => 'The school’s signature indigo with a warm saffron accent.',
            'primary' => '#4a3aa8',
            'accent' => '#f5821f',
        ),
        'forest' => array(
            'label' => 'Forest & gold',
            'note' => 'Deep green with a golden accent — calm and academic.',
            'primary' => '#1f6b52',
            'accent' => '#d99a2b',
        ),
        'ocean' => array(
            'label' => 'Ocean blue',
            'note' => 'Bright academic blue with a coral accent.',
            'primary' => '#1d5fa8',
            'accent' => '#ef7a34',
        ),
        'maroon' => array(
            'label' => 'Maroon & marigold',
            'note' => 'Traditional school maroon with a festive marigold accent.',
            'primary' => '#8a2233',
            'accent' => '#e0a13a',
        ),
        'graphite' => array(
            'label' => 'Graphite & copper',
            'note' => 'Modern graphite with a warm copper accent.',
            'primary' => '#3a3f4b',
            'accent' => '#c9783c',
        ),
        'teal' => array(
            'label' => 'Teal & coral',
            'note' => 'Fresh teal with a friendly coral accent.',
            'primary' => '#0f6672',
            'accent' => '#ef6f61',
        ),
    );
}

/** Normalise #rgb / #rrggbb to lowercase #rrggbb, or return '' when invalid. */
function kjps_theme_hex($value)
{
    $value = trim((string) $value);
    if (!preg_match('/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i', $value, $match)) {
        return '';
    }
    $hex = strtolower($match[1]);
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    return '#' . $hex;
}

/** @return array{0:int,1:int,2:int} */
function kjps_theme_rgb($hex)
{
    $hex = ltrim(kjps_theme_hex($hex), '#');
    if ($hex === '') {
        $hex = '4a3aa8';
    }
    return array(
        hexdec(substr($hex, 0, 2)),
        hexdec(substr($hex, 2, 2)),
        hexdec(substr($hex, 4, 2)),
    );
}

/** Blend $hex toward $target by $weight (0 = $hex, 1 = $target). */
function kjps_theme_mix($hex, $target, $weight)
{
    $from = kjps_theme_rgb($hex);
    $to = kjps_theme_rgb($target);
    $weight = max(0, min(1, (float) $weight));
    $parts = array();
    for ($i = 0; $i < 3; $i++) {
        $parts[$i] = (int) round($from[$i] + ($to[$i] - $from[$i]) * $weight);
    }
    return sprintf('#%02x%02x%02x', $parts[0], $parts[1], $parts[2]);
}

/** rgba() string for a colour at the given alpha. */
function kjps_theme_rgba($hex, $alpha)
{
    list($r, $g, $b) = kjps_theme_rgb($hex);
    return sprintf('rgba(%d, %d, %d, %s)', $r, $g, $b, rtrim(rtrim(number_format((float) $alpha, 3, '.', ''), '0'), '.'));
}

function kjps_theme_defaults()
{
    $presets = kjps_theme_presets();
    $preset = $presets['indigo'];
    return array(
        'preset' => 'indigo',
        'primary' => $preset['primary'],
        'accent' => $preset['accent'],
    );
}

/**
 * The active theme. Reads `site_theme`; missing table or errors fall back to
 * the defaults, so the public site always renders.
 */
function kjps_theme_current()
{
    static $theme = null;
    if ($theme !== null) {
        return $theme;
    }

    $theme = kjps_theme_defaults();
    try {
        $row = db_row("SELECT * FROM site_theme WHERE id = 1");
    } catch (Throwable $exception) {
        $row = null;
    }
    if (!$row) {
        return $theme;
    }

    $presets = kjps_theme_presets();
    $preset = isset($row['preset']) ? (string) $row['preset'] : '';
    $primary = kjps_theme_hex($row['primary_color'] ?? '');
    $accent = kjps_theme_hex($row['accent_color'] ?? '');

    if ($preset !== '' && $preset !== 'custom' && isset($presets[$preset])) {
        $primary = $presets[$preset]['primary'];
        $accent = $presets[$preset]['accent'];
    } elseif ($primary === '' || $accent === '') {
        return $theme;
    } else {
        $preset = 'custom';
    }

    $theme = array(
        'preset' => $preset,
        'primary' => $primary,
        'accent' => $accent,
    );
    return $theme;
}

/** Persist the chosen palette. Creates the table on first use. */
function kjps_theme_save($preset, $primary, $accent)
{
    $preset = preg_match('/^[a-z0-9_-]{1,32}$/', (string) $preset) ? $preset : 'custom';
    $primary = kjps_theme_hex($primary);
    $accent = kjps_theme_hex($accent);
    if ($primary === '' || $accent === '') {
        throw new InvalidArgumentException('Please choose a preset or enter valid hex colours.');
    }

    db_query("CREATE TABLE IF NOT EXISTS site_theme (
        id INT PRIMARY KEY,
        preset VARCHAR(40) NOT NULL DEFAULT 'custom',
        primary_color VARCHAR(16) NOT NULL,
        accent_color VARCHAR(16) NOT NULL,
        updated_at VARCHAR(32) NOT NULL DEFAULT ''
    )");

    $payload = array($preset, $primary, $accent, gmdate('Y-m-d H:i:s'));
    $exists = db_row("SELECT id FROM site_theme WHERE id = 1");
    if ($exists) {
        db_query(
            "UPDATE site_theme SET preset = ?, primary_color = ?, accent_color = ?, updated_at = ? WHERE id = 1",
            $payload
        );
    } else {
        db_query(
            "INSERT INTO site_theme (id, preset, primary_color, accent_color, updated_at) VALUES (1, ?, ?, ?, ?)",
            $payload
        );
    }

    return array('preset' => $preset, 'primary' => $primary, 'accent' => $accent);
}

/**
 * CSS custom properties for a theme, ready to print inside :root {}.
 *
 * @return array<string, string>
 */
function kjps_theme_variables($theme = null, $prefix = '--')
{
    $theme = $theme ?: kjps_theme_current();
    $primary = kjps_theme_hex($theme['primary'] ?? '') ?: '#4a3aa8';
    $accent = kjps_theme_hex($theme['accent'] ?? '') ?: '#f5821f';

    $dark = '#0c081f';
    $brand800 = kjps_theme_mix($primary, $dark, 0.60);

    return array(
        $prefix . 'brand-900' => kjps_theme_mix($primary, $dark, 0.72),
        $prefix . 'brand-800' => $brand800,
        $prefix . 'brand-700' => kjps_theme_mix($primary, $dark, 0.46),
        $prefix . 'brand-600' => kjps_theme_mix($primary, $dark, 0.30),
        $prefix . 'brand-500' => $primary,
        $prefix . 'brand-100' => kjps_theme_mix($primary, '#ffffff', 0.90),
        $prefix . 'brand-050' => kjps_theme_mix($primary, '#ffffff', 0.955),
        $prefix . 'accent-600' => kjps_theme_mix($accent, '#000000', 0.18),
        $prefix . 'accent-500' => $accent,
        $prefix . 'accent-400' => kjps_theme_mix($accent, '#ffffff', 0.20),
        $prefix . 'accent-100' => kjps_theme_mix($accent, '#ffffff', 0.87),
        $prefix . 'ink' => kjps_theme_mix($primary, '#07050f', 0.84),
        $prefix . 'ink-soft' => kjps_theme_mix($primary, '#07050f', 0.68),
        $prefix . 'muted' => kjps_theme_mix($primary, '#57536b', 0.84),
        $prefix . 'line' => kjps_theme_mix($primary, '#ffffff', 0.88),
        $prefix . 'line-strong' => kjps_theme_mix($primary, '#ffffff', 0.79),
        $prefix . 'canvas-alt' => kjps_theme_mix($primary, '#ffffff', 0.945),
        $prefix . 'accent-glow' => kjps_theme_rgba($accent, 0.4),
        $prefix . 'scrim-deep' => kjps_theme_rgba(kjps_theme_mix($primary, $dark, 0.78), 0.86),
        $prefix . 'scrim-strong' => kjps_theme_rgba($brand800, 0.78),
        $prefix . 'scrim-soft' => kjps_theme_rgba($brand800, 0.34),
        $prefix . 'scrim-mid' => kjps_theme_rgba($brand800, 0),
    );
}

/** Inline stylesheet text: :root{--brand-900:#…;…} */
function kjps_theme_css($theme = null, $prefix = '--')
{
    $lines = array();
    foreach (kjps_theme_variables($theme, $prefix) as $name => $value) {
        $lines[] = $name . ':' . $value;
    }
    return ':root{' . implode(';', $lines) . '}';
}

/** A single computed token, e.g. the brand colour for <meta name="theme-color">. */
function kjps_theme_value($token, $theme = null)
{
    $vars = kjps_theme_variables($theme);
    return isset($vars['--' . ltrim($token, '-')]) ? $vars['--' . ltrim($token, '-')] : '#1f1550';
}
