<?php
defined('ABSPATH') || exit;

/** Pages with fixed addresses, each rendered by templates/{name}.php. */
const SF_ROUTES = ['about', 'services', 'work', 'pricing', 'blog', 'contact', 'privacy'];

add_action('init', function () {
    $types = [
        // key => [plural, singular, icon, public address]
        'service'     => ['Services', 'Service', 'dashicons-hammer', 'services'],
        'industry'    => ['Industries', 'Industry', 'dashicons-store', 'industries'],
        'case_study'  => ['Case Studies', 'Case Study', 'dashicons-portfolio', 'work'],
        'testimonial' => ['Testimonials', 'Testimonial', 'dashicons-format-quote', null],
        'plan'        => ['Packages', 'Package', 'dashicons-tag', null],
        'sf_page'     => ['Site content', 'Site content', 'dashicons-admin-site-alt3', null],
    ];
    $position = 21;
    foreach ($types as $key => [$plural, $singular, $icon, $slug]) {
        register_post_type($key, [
            'labels'              => ['name' => $plural, 'singular_name' => $singular, 'add_new_item' => "Add $singular", 'edit_item' => "Edit $singular", 'all_items' => "All $plural"],
            'public'              => (bool) $slug,
            'show_ui'             => true,
            'show_in_rest'        => true,
            'rest_base'           => $key,
            'exclude_from_search' => true,
            'has_archive'         => false,
            'rewrite'             => $slug ? ['slug' => $slug, 'with_front' => false] : false,
            'menu_icon'           => $icon,
            'menu_position'       => $position++,
            'supports'            => array_merge(['title', 'page-attributes', 'revisions'], $key === 'case_study' ? ['thumbnail'] : []),
        ]);
    }

    foreach (SF_ROUTES as $route) add_rewrite_rule("^{$route}/?$", "index.php?sf_route={$route}", 'top');
});

add_filter('query_vars', fn ($vars) => array_merge($vars, ['sf_route']));

// A fixed-address page is never a 404 or the blog home.
add_action('parse_query', function ($q) {
    if ($q->is_main_query() && $q->get('sf_route')) {
        $q->is_home = false;
        $q->is_404 = false;
    }
});
add_filter('template_include', function ($template) {
    $route = get_query_var('sf_route');
    if ($route && in_array($route, SF_ROUTES, true)) {
        status_header(200);
        return SF_DIR . "/templates/{$route}.php";
    }
    return $template;
});

// "Site content" entries pick a template; the template decides which fields show.
add_filter('theme_sf_page_templates', function ($templates) {
    foreach (sf_schema()['pages'] as $pg) $templates['sf-' . $pg['key']] = $pg['title'];
    return $templates;
});

// Lists sort by their Order number in the admin.
add_action('pre_get_posts', function ($q) {
    if (is_admin() && $q->is_main_query() && in_array($q->get('post_type'), ['service', 'industry', 'case_study', 'testimonial', 'plan', 'sf_page'], true) && !$q->get('orderby')) {
        $q->set('orderby', 'menu_order');
        $q->set('order', 'ASC');
    }
});

add_action('after_setup_theme', function () {
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['script', 'style']);
});

// Blog posts live at /blog/{slug}/.
add_action('after_switch_theme', function () {
    update_option('permalink_structure', '/blog/%postname%/');
    flush_rewrite_rules();
});

// The site's own CSS only: WordPress block styles would change the design.
add_action('wp_enqueue_scripts', function () {
    foreach (['wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles'] as $h) wp_dequeue_style($h);
    wp_enqueue_style('shopfront', sf_asset('css/site.css'), [], SF_VERSION);
}, 20);
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rel_canonical');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', '_wp_render_title_tag', 1);
remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');
add_filter('wp_img_tag_add_auto_sizes', '__return_false');

add_action('wp_footer', function () {
    echo '<script type="module" src="' . esc_url(sf_asset('js/main.js')) . '?ver=' . SF_VERSION . '"></script>' . "\n";
    echo '<script type="module" src="' . esc_url(sf_asset('js/inline.js')) . '?ver=' . SF_VERSION . '"></script>' . "\n";
}, 100);
