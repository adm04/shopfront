<?php
/**
 * Shopfront: everything WordPress needs for the website.
 * Paste into a new Code Snippets snippet ("Run snippet everywhere"), fill in the token, activate.
 *
 * - Adds the content types: Services, Industries, Testimonials, Packages, Case Studies, Site content
 * - Adds the "Site content" templates the ACF fields hang on (Home page, About page, …)
 * - Rebuilds the website on GitHub when anything is published, updated or unpublished
 *
 * Token: GitHub → Settings → Developer settings → Fine-grained tokens,
 * repository adm04/shopfront only, permission "Actions: Read and write".
 */
const SHOPFRONT_GITHUB_TOKEN = 'paste-token-here';
const SHOPFRONT_REPO = 'adm04/shopfront';

add_action('init', function () {
    $types = [
        'service'     => ['Services', 'Service', 'dashicons-hammer'],
        'industry'    => ['Industries', 'Industry', 'dashicons-store'],
        'case_study'  => ['Case Studies', 'Case Study', 'dashicons-portfolio'],
        'testimonial' => ['Testimonials', 'Testimonial', 'dashicons-format-quote'],
        'plan'        => ['Packages', 'Package', 'dashicons-tag'],
        'sf_page'     => ['Site content', 'Site content', 'dashicons-admin-site-alt3'],
    ];
    $position = 21;
    foreach ($types as $key => [$plural, $singular, $icon]) {
        $supports = ['title', 'page-attributes', 'revisions'];
        if ($key === 'case_study') $supports[] = 'thumbnail'; // the case study cover
        register_post_type($key, [
            'labels'              => ['name' => $plural, 'singular_name' => $singular, 'add_new_item' => "Add $singular", 'edit_item' => "Edit $singular"],
            'public'              => true,
            'publicly_queryable'  => false, // the website is Astro; WordPress only stores content
            'exclude_from_search' => true,
            'has_archive'         => false,
            'rewrite'             => false,
            'show_in_rest'        => true,
            'rest_base'           => $key,
            'menu_icon'           => $icon,
            'menu_position'       => $position++,
            'supports'            => $supports,
        ]);
    }
});

// Each "Site content" entry picks a template; the template decides which ACF fields show.
add_filter('theme_sf_page_templates', function ($templates) {
    return array_merge($templates, [
        'sf-settings'        => 'Site settings',
        'sf-home'            => 'Home page',
        'sf-about'           => 'About page',
        'sf-services-page'   => 'Services page',
        'sf-industries-page' => 'Industry pages',
        'sf-work-page'       => 'Work page',
        'sf-pricing-page'    => 'Pricing page',
        'sf-blog-page'       => 'Blog page',
        'sf-contact-page'    => 'Contact page',
        'sf-privacy-page'    => 'Privacy page',
    ]);
});

// Sort the lists by their "Order" number in the admin.
add_action('pre_get_posts', function ($q) {
    if (is_admin() && $q->is_main_query() && in_array($q->get('post_type'), ['service', 'industry', 'case_study', 'testimonial', 'plan', 'sf_page'], true) && !$q->get('orderby')) {
        $q->set('orderby', 'menu_order');
        $q->set('order', 'ASC');
    }
});

add_action('transition_post_status', function ($new, $old, $post) {
    if (!in_array($post->post_type, ['post', 'service', 'industry', 'case_study', 'testimonial', 'plan', 'sf_page'], true)) return;
    if ($new !== 'publish' && $old !== 'publish') return;
    if (wp_is_post_revision($post) || wp_is_post_autosave($post)) return;
    // Several saves within a minute trigger one rebuild.
    if (get_transient('shopfront_rebuild_queued')) return;
    set_transient('shopfront_rebuild_queued', 1, MINUTE_IN_SECONDS);

    wp_remote_post('https://api.github.com/repos/' . SHOPFRONT_REPO . '/actions/workflows/deploy.yml/dispatches', [
        'blocking' => false,
        'headers'  => [
            'Authorization' => 'Bearer ' . SHOPFRONT_GITHUB_TOKEN,
            'Accept'        => 'application/vnd.github+json',
            'Content-Type'  => 'application/json',
        ],
        'body'     => wp_json_encode(['ref' => 'main']),
    ]);
}, 10, 3);
