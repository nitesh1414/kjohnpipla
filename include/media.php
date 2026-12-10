<?php
/**
 * Image helpers.
 *
 * Photos uploaded over the years are large (some are 6 MB). img_variant()
 * generates a right-sized WebP into /cache/img on first use and returns its
 * URL, so pages stay fast without asking the school to re-upload anything.
 * When GD or WebP is unavailable the original file is returned unchanged.
 */

if (defined('KJPS_MEDIA_LOADED')) {
    return;
}
define('KJPS_MEDIA_LOADED', true);

function img_cache_dir()
{
    return KJPS_ROOT . '/cache/img';
}

/**
 * @param string $path Relative path inside the site (e.g. home_slider/a.jpg)
 * @param int    $width Target width in pixels
 * @param string $format webp|jpg
 * @return string URL relative to the site root
 */
function img_variant($path, $width = 800, $format = 'webp')
{
    $path = ltrim((string) $path, '/');
    if ($path === '' || preg_match('~^https?://~i', $path)) {
        return $path;
    }
    $source = KJPS_ROOT . '/' . $path;
    if (!is_file($source)) {
        return $path;
    }
    $info = @getimagesize($source);
    $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION));
    if (!$info || !in_array($ext, array('jpg', 'jpeg', 'png', 'webp'), true)) {
        return $path;
    }
    if (!function_exists('imagecreatetruecolor')) {
        return $path;
    }
    if ($format === 'webp' && !function_exists('imagewebp')) {
        $format = 'jpg';
    }

    $width = max(120, min(2400, (int) $width));
    $stamp = filemtime($source) . '-' . filesize($source);
    $name = substr(md5($path . '|' . $width . '|' . $stamp), 0, 16) . '-' . $width . '.' . $format;
    $target = img_cache_dir() . '/' . $name;
    $url = 'cache/img/' . $name;

    if (is_file($target) && filesize($target) > 0) {
        return $url;
    }

    if (!is_dir(img_cache_dir()) && !@mkdir(img_cache_dir(), 0775, true) && !is_dir(img_cache_dir())) {
        return $path;
    }

    $srcW = $info[0];
    $srcH = $info[1];
    if ($srcW <= $width && $format === 'jpg') {
        return $path;
    }
    $ratio = min(1, $width / max(1, $srcW));
    $dstW = max(1, (int) round($srcW * $ratio));
    $dstH = max(1, (int) round($srcH * $ratio));

    $image = null;
    if ($ext === 'jpg' || $ext === 'jpeg') {
        $image = @imagecreatefromjpeg($source);
    } elseif ($ext === 'png') {
        $image = @imagecreatefrompng($source);
    } elseif ($ext === 'webp') {
        $image = @imagecreatefromwebp($source);
    }
    if (!$image) {
        return $path;
    }

    $canvas = imagecreatetruecolor($dstW, $dstH);
    // Keep transparency for PNG logos.
    imagealphablending($canvas, false);
    imagesavealpha($canvas, true);
    $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
    imagefilledrectangle($canvas, 0, 0, $dstW, $dstH, $transparent);
    imagecopyresampled($canvas, $image, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);
    imagedestroy($image);

    $ok = false;
    if ($format === 'webp') {
        $ok = @imagewebp($canvas, $target, 78);
    } else {
        $ok = @imagejpeg($canvas, $target, 82);
    }
    imagedestroy($canvas);

    if (!$ok || !is_file($target)) {
        return $path;
    }
    return $url;
}

/** Responsive <img> for CMS photos. */
function img_tag($path, $alt = '', $class = '', $width = 900, $lazy = true, $sizes = '100vw')
{
    $path = ltrim((string) $path, '/');
    $source = KJPS_ROOT . '/' . $path;
    if ($path === '' || !is_file($source)) {
        return '';
    }
    $src = img_variant($path, $width);
    $srcset = array();
    foreach (array(480, 900, 1400) as $w) {
        $v = img_variant($path, $w);
        if ($v !== $path || $w === $width) {
            $srcset[] = $v . ' ' . $w . 'w';
        }
    }
    $out = '<img src="' . e($src) . '"';
    if ($srcset) {
        $out .= ' srcset="' . e(implode(', ', $srcset)) . '" sizes="' . e($sizes) . '"';
    }
    $out .= ' alt="' . e($alt) . '"';
    if ($class !== '') {
        $out .= ' class="' . e($class) . '"';
    }
    if ($lazy) {
        $out .= ' loading="lazy" decoding="async"';
    }
    $out .= '>';
    return $out;
}

/** Background-image CSS URL for hero slides. */
function bg_image($path, $width = 1800)
{
    $path = ltrim((string) $path, '/');
    if ($path === '') {
        return '';
    }
    return img_variant($path, $width);
}
