<?php
/**
 * Appearance → Shopfront import: creates every service, industry, testimonial, package, case study,
 * blog post and "Site content" entry from import/import.json, with images, in small batches.
 * Anything whose address (slug) already exists is skipped, so running it again is safe.
 */
defined('ABSPATH') || exit;

const SF_IMPORT_BATCH = 4;

add_action('admin_menu', function () {
    add_theme_page('Shopfront import', 'Shopfront import', 'manage_options', 'shopfront-import', 'sf_import_page');
});

function sf_import_items() {
    return json_decode(file_get_contents(SF_DIR . '/import/import.json'), true)['items'];
}

function sf_import_page() {
    if (!current_user_can('manage_options')) return;
    $items = sf_import_items();
    $total = count($items);
    $start = isset($_POST['sf_import']) && check_admin_referer('sf_import');
    $step = isset($_GET['step'], $_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'sf_import_step');

    echo '<div class="wrap"><h1>Shopfront import</h1>';
    if ($start || $step) {
        @set_time_limit(120);
        $cursor = $start ? 0 : (int) get_option('sf_import_cursor', 0);
        $end = min($total, $cursor + SF_IMPORT_BATCH);
        for ($i = $cursor; $i < $end; $i++) sf_import_item($items[$i]);
        update_option('sf_import_cursor', $end, false);
        if ($end < $total) {
            $next = add_query_arg(['page' => 'shopfront-import', 'step' => 1, '_wpnonce' => wp_create_nonce('sf_import_step')], admin_url('themes.php'));
            printf('<p>Importing… %d of %d done. Keep this page open.</p>', $end, $total);
            printf('<p><a href="%1$s">Continue</a></p><script>location.href=%2$s</script>', esc_url($next), wp_json_encode($next));
            echo '</div>';
            return;
        }
        update_option('permalink_structure', '/blog/%postname%/');
        flush_rewrite_rules();
        update_option('sf_imported', time());
        echo '<div class="notice notice-success"><p>Done. All content is in WordPress. <a href="' . esc_url(home_url('/')) . '">View the site</a>.</p></div>';
    }
    $done = get_option('sf_imported');
    ?>
    <p>Adds the site’s current content to WordPress: <?php echo (int) $total; ?> entries (services, industries, testimonials, packages, case studies, blog posts and the text of every page), with their images.</p>
    <p>Anything that already exists (same address) is left alone, so running it again is safe.</p>
    <?php if ($done) printf('<p><em>Last run: %s.</em></p>', esc_html(wp_date('j F Y, H:i', $done))); ?>
    <form method="post">
        <?php wp_nonce_field('sf_import'); ?>
        <p><button class="button button-primary" name="sf_import" value="1"><?php echo $done ? 'Run the import again' : 'Import content'; ?></button></p>
    </form>
    </div>
    <?php
}

function sf_import_find($type, $slug) {
    $found = get_posts(['post_type' => $type, 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids']);
    return $found ? (int) $found[0] : 0;
}

function sf_import_image($file, $alt = '') {
    // One upload per image and alt text, so each post keeps its own description.
    $map = get_option('sf_import_images', []);
    $key = $file . '|' . $alt;
    if (!empty($map[$key]) && get_post($map[$key])) return (int) $map[$key];
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = wp_tempnam($file);
    copy(SF_DIR . '/assets/images/images/' . $file, $tmp);
    $id = media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], 0, $alt ?: null);
    if (is_wp_error($id)) {
        @unlink($tmp);
        return 0;
    }
    if ($alt) update_post_meta($id, '_wp_attachment_image_alt', $alt);
    $map[$key] = $id;
    update_option('sf_import_images', $map, false);
    return (int) $id;
}

function sf_import_item(array $it) {
    if (sf_import_find($it['type'], $it['slug'])) return;
    $post = [
        'post_type' => $it['type'],
        'post_name' => $it['slug'],
        'post_title' => $it['title'],
        'post_status' => 'publish',
        'menu_order' => $it['menu_order'] ?? 0,
        'post_excerpt' => $it['excerpt'] ?? '',
        'post_content' => $it['content'] ?? '',
    ];
    if (!empty($it['date'])) {
        $gmt = gmdate('Y-m-d H:i:s', strtotime($it['date']));
        $post['post_date_gmt'] = $gmt;
        $post['post_date'] = get_date_from_gmt($gmt);
    }
    $id = wp_insert_post(wp_slash($post), true);
    if (is_wp_error($id)) return;

    if (!empty($it['template'])) update_post_meta($id, '_wp_page_template', $it['template']);
    if (!empty($it['tags'])) wp_set_post_tags($id, $it['tags']);
    if (!empty($it['featured'])) {
        $thumb = sf_import_image($it['featured'], $it['featuredAlt'] ?? '');
        if ($thumb) set_post_thumbnail($id, $thumb);
    }
    foreach ($it['meta'] as $m) {
        if (isset($m['image'])) $value = sf_import_image($m['image'], $m['alt'] ?? '') ?: '';
        elseif (isset($m['rel'])) {
            $ids = array_filter(array_map(fn ($s) => sf_import_find($m['rel']['type'], $s), (array) ($m['rel']['slugs'] ?? $m['rel']['slug'])));
            $value = isset($m['rel']['slugs']) ? array_map('strval', array_values($ids)) : (string) (reset($ids) ?: '');
        } else $value = $m['value'];
        update_post_meta($id, $m['name'], is_array($value) ? $value : wp_slash($value));
        update_post_meta($id, '_' . $m['name'], $m['key']);
    }
}
