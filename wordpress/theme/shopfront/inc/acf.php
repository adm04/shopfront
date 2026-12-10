<?php
/** Editing screens: registers the field groups from data/acf-fields.json when ACF is active. */
defined('ABSPATH') || exit;

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) return;
    foreach (json_decode(file_get_contents(SF_DIR . '/data/acf-fields.json'), true) as $group) acf_add_local_field_group($group);
});

// Without ACF the site works, but there is nothing to edit the fields with.
add_action('admin_notices', function () {
    if (function_exists('acf_add_local_field_group') || !current_user_can('install_plugins')) return;
    echo '<div class="notice notice-warning"><p><strong>Shopfront:</strong> install and activate the free <em>Advanced Custom Fields</em> plugin to edit the site’s text and lists.</p></div>';
});
