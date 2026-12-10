<?php
defined('ABSPATH') || exit;

/** Echo escaped text. */
function sf_e($text) { echo esc_html((string) $text); }

/** Echo an escaped attribute value. */
function sf_a($text) { echo esc_attr((string) $text); }

/** Site URL for a root-relative path, e.g. sf_url('/contact'). Leaves other links alone. */
function sf_url($path) {
    $path = (string) $path;
    if ($path === '' || $path[0] !== '/' || str_starts_with($path, '//')) return $path;
    return home_url($path);
}

/** Two-digit counter: 1 → "01". */
function sf_pad($n) { return str_pad((string) $n, 2, '0', STR_PAD_LEFT); }

/** Join class names, skipping empty ones. */
function sf_cls(...$classes) { return implode(' ', array_filter($classes, fn ($c) => $c !== null && $c !== false && $c !== '')); }

/** Replace {name}-style placeholders. */
function sf_fill($text, array $vars) {
    return preg_replace_callback('/\{(\w+)\}/', fn ($m) => array_key_exists($m[1], $vars) ? $vars[$m[1]] : $m[0], (string) $text);
}

/** Include a template part with variables: sf_part('button', ['label' => 'Hi']). */
function sf_part($name, array $args = []) {
    extract($args, EXTR_SKIP);
    include SF_DIR . "/parts/{$name}.php";
}

/** Theme asset URL. */
function sf_asset($path) { return SF_URI . '/assets/' . ltrim($path, '/'); }

/**
 * An <img> for an attachment ID (WordPress adds srcset) or a default image path under assets/images.
 * $attrs: class, sizes, loading, plus any data-* attributes.
 */
function sf_img($src, $alt, array $attrs = []) {
    $attrs = array_merge(['loading' => 'lazy', 'decoding' => 'async'], $attrs, ['alt' => (string) $alt]);
    if (is_numeric($src) && (int) $src > 0) {
        if (empty($attrs['sizes'])) unset($attrs['sizes']);
        foreach ($attrs as $k => $v) if ($v === true) $attrs[$k] = str_starts_with($k, 'data-astro-cid') ? '' : 'true';
        return wp_get_attachment_image((int) $src, 'full', false, $attrs);
    }
    if (!$src) return '';
    $file = SF_DIR . '/assets/images/' . $src;
    $size = is_file($file) ? @getimagesize($file) : false;
    unset($attrs['sizes']);
    $html = '<img src="' . esc_url(sf_asset('images/' . $src)) . '"';
    if ($size) $html .= ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
    foreach ($attrs as $k => $v) $html .= ' ' . $k . ($v === true && str_starts_with($k, 'data-astro-cid') ? '' : '="' . esc_attr($v === true ? 'true' : $v) . '"');
    return $html . '>';
}

/** URL of an image (attachment ID or default path), for previews and og:image. */
function sf_img_url($src, $size = 'large') {
    if (is_numeric($src) && (int) $src > 0) return wp_get_attachment_image_url((int) $src, $size) ?: '';
    return $src ? sf_asset('images/' . $src) : '';
}
