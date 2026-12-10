<?php
defined('ABSPATH') || exit;

/** Set this page's title, description, image, noindex and JSON-LD before get_header(). */
function sf_meta(array $meta = null) {
    static $current = [];
    if ($meta !== null) $current = $meta;
    return $current;
}

function sf_json_ld($data) {
    echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

function sf_head_meta() {
    $s = sf_settings()['general'];
    $m = sf_meta();
    $name = $s['siteName'];
    $title = !empty($m['title']) ? "{$m['title']} | {$name}" : $s['seoTitle'];
    $description = $m['description'] ?? '' ?: $s['seoDescription'];
    $canonical = $m['canonical'] ?? home_url(strtok($_SERVER['REQUEST_URI'] ?? '/', '?'));
    $image = $m['image'] ?? '' ?: sf_asset('icons/og-image.jpg');
    $icons = fn ($f) => esc_url(sf_asset("icons/{$f}"));
    ?>
    <title><?php sf_e($title); ?></title>
    <meta name="description" content="<?php sf_a($description); ?>">
    <link rel="canonical" href="<?php echo esc_url($canonical); ?>">
    <meta name="robots" content="<?php echo !empty($m['noindex']) ? 'noindex, follow' : 'index, follow'; ?>">
    <link rel="icon" type="image/png" href="<?php echo $icons('favicon-96x96.png'); ?>" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="<?php echo $icons('favicon.svg'); ?>">
    <link rel="shortcut icon" href="<?php echo $icons('favicon.ico'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $icons('apple-touch-icon.png'); ?>">
    <meta name="apple-mobile-web-app-title" content="<?php sf_a($name); ?>">
    <meta name="theme-color" content="#f6f6f6">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php sf_a($name); ?>">
    <meta property="og:url" content="<?php echo esc_url($canonical); ?>">
    <meta property="og:title" content="<?php sf_a($title); ?>">
    <meta property="og:description" content="<?php sf_a($description); ?>">
    <meta property="og:image" content="<?php echo esc_url($image); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php sf_a($title); ?>">
    <meta name="twitter:description" content="<?php sf_a($description); ?>">
    <meta name="twitter:image" content="<?php echo esc_url($image); ?>">
    <?php
    sf_json_ld([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $name,
        'url' => home_url('/'),
        'logo' => sf_asset('icons/web-app-manifest-512x512.png'),
        'email' => $s['email'],
        'sameAs' => array_values(array_map(fn ($l) => $l['url'], sf_settings()['socials'])),
    ]);
    if (!empty($m['schema'])) sf_json_ld($m['schema']);
}
