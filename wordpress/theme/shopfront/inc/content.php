<?php
/**
 * Reads content into the same shapes the Astro site used (see src/data/content/*.json).
 * Values come from post meta in ACF's storage format: a group's sub-field "headline" inside "hero"
 * is stored as "hero_headline"; list item 2 of "steps" inside "process" as "process_steps_2_…".
 * A field never saved keeps its default from data/defaults.
 */
defined('ABSPATH') || exit;

function sf_schema() {
    static $schema;
    return $schema ??= json_decode(file_get_contents(SF_DIR . '/data/schema.json'), true);
}

function sf_defaults($key) {
    static $cache = [];
    if (!isset($cache[$key])) {
        $file = SF_DIR . "/data/defaults/{$key}.json";
        $cache[$key] = is_file($file) ? json_decode(file_get_contents($file), true) : [];
    }
    return $cache[$key];
}

function sf_empty_value($fd) {
    return match ($fd['type']) {
        'lines' => [],
        'bool' => false,
        'number' => 0,
        'rel' => !empty($fd['multiple']) ? [] : '',
        default => '',
    };
}

/** A post's title as typed (WordPress would curl the quotes; the design keeps them as written). */
function sf_title($post) { return (string) get_post_field('post_title', $post); }

function sf_slug_of($id) {
    $id = is_object($id) ? $id->ID : (int) $id;
    return $id ? (string) get_post_field('post_name', $id) : '';
}

/** Read fields from a post's meta. $prefix is the meta name prefix, $defaults the fallback values. */
function sf_read(array $fields, $post_id, $prefix = '', $defaults = []) {
    $defaults = is_array($defaults) ? $defaults : [];
    $out = [];
    foreach ($fields as $fd) {
        $name = $fd['name'];
        $key = $prefix . $name;
        $d = $defaults[$name] ?? null;
        if ($fd['type'] === 'group') {
            $out[$name] = sf_read($fd['fields'], $post_id, $key . '_', $d ?? []);
            continue;
        }
        if ($fd['type'] === 'list') {
            $found = false;
            $items = [];
            for ($i = 1; $i <= $fd['max']; $i++) {
                if (!metadata_exists('post', $post_id, "{$key}_{$i}")) continue;
                $found = true;
                $item = sf_read($fd['fields'], $post_id, "{$key}_{$i}_", []);
                $filled = array_filter($item, fn ($v) => $v !== '' && $v !== [] && $v !== false && $v !== null && $v !== 0);
                if ($filled) $items[] = $item;
            }
            $out[$name] = $found ? $items : ($d ?? []);
            continue;
        }
        if (!$post_id || !metadata_exists('post', $post_id, $key)) {
            $out[$name] = $d ?? sf_empty_value($fd);
            continue;
        }
        $v = get_post_meta($post_id, $key, true);
        switch ($fd['type']) {
            case 'lines':
                $out[$name] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $v))));
                break;
            case 'bool':
                $out[$name] = (bool) $v;
                break;
            case 'number':
                $out[$name] = is_numeric($v) ? $v + 0 : 0;
                break;
            case 'image':
                $out[$name] = (int) $v ?: ($d ?? '');
                break;
            case 'rel':
                $out[$name] = !empty($fd['multiple'])
                    ? array_values(array_filter(array_map('sf_slug_of', (array) $v)))
                    : sf_slug_of(is_array($v) ? reset($v) : $v);
                break;
            default:
                $out[$name] = is_scalar($v) ? (string) $v : '';
        }
    }
    return $out;
}

/** The "Site content" entry for a page section, if imported. */
function sf_section_post($key) {
    static $map;
    if ($map === null) {
        $map = [];
        foreach (get_posts(['post_type' => 'sf_page', 'post_status' => 'publish', 'numberposts' => -1]) as $p) {
            $tpl = get_page_template_slug($p);
            $map[$tpl ? preg_replace('/^sf-/', '', $tpl) : $p->post_name] ??= $p->ID;
        }
    }
    return $map[$key] ?? 0;
}

function sf_page_fields($key) {
    foreach (sf_schema()['pages'] as $pg) if ($pg['key'] === $key) return $pg['fields'];
    return [];
}

/** Page text and settings: sf_page('home'), sf_page('settings'), … */
function sf_page($key) {
    static $cache = [];
    return $cache[$key] ??= sf_read(sf_page_fields($key), sf_section_post($key), '', sf_defaults($key));
}

/** Site settings shortcut. */
function sf_settings() { return sf_page('settings'); }

/** Services, industries, testimonials or plans, in order. Uses the defaults until imported. */
function sf_collection($key) {
    static $cache = [];
    if (isset($cache[$key])) return $cache[$key];
    $def = null;
    foreach (sf_schema()['collections'] as $c) if ($c['key'] === $key) $def = $c;
    $posts = get_posts(['post_type' => $def['postType'], 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => ['menu_order' => 'ASC', 'date' => 'ASC']]);
    if (!$posts) return $cache[$key] = array_map(fn ($i) => $i + ['id' => 0], sf_defaults($key));
    return $cache[$key] = array_map(fn ($p) => ['id' => $p->ID, 'slug' => $p->post_name, $def['titleKey'] => sf_title($p)] + sf_read($def['fields'], $p->ID), $posts);
}

function sf_find($key, $slug) {
    foreach (sf_collection($key) as $item) if ($item['slug'] === $slug) return $item;
    return null;
}

/** Industries with hero lines as the Astro templates expect. */
function sf_industries() {
    return array_map(fn ($i) => $i + ['lines' => [$i['hero']['line1'] ?? '', $i['hero']['line2'] ?? '']], sf_collection('industries'));
}

/* ---------- Case studies ---------- */

function sf_project($post) {
    $post = get_post($post);
    $fields = array_values(array_filter(sf_schema()['caseStudyFields'], fn ($f) => $f['type'] !== 'image'));
    $m = sf_read($fields, $post->ID);
    $results = [];
    for ($i = 1; $i <= 3; $i++) {
        if ($m["result_{$i}_value"] !== '' && $m["result_{$i}_label"] !== '') $results[] = ['value' => $m["result_{$i}_value"], 'label' => $m["result_{$i}_label"]];
    }
    $gallery = [];
    for ($i = 1; $i <= 2; $i++) {
        $id = (int) get_post_meta($post->ID, "gallery_{$i}", true);
        if ($id) $gallery[] = ['src' => $id, 'alt' => (string) get_post_meta($id, '_wp_attachment_image_alt', true)];
    }
    $cover = (int) get_post_thumbnail_id($post);
    return [
        'id' => $post->ID,
        'slug' => $post->post_name,
        'url_page' => get_permalink($post),
        'title' => sf_title($post),
        'order' => (int) ($m['order'] ?: $post->menu_order),
        'sector' => $m['sector'],
        'industry' => $m['industry'],
        'location' => $m['location'],
        'url' => $m['url'],
        'year' => $m['year'],
        'summary' => $m['summary'],
        'services' => $m['services'],
        'client' => $m['client'] ?: sf_title($post),
        'role' => $m['role'],
        'challenge' => $m['challenge'],
        'approach' => $m['approach'],
        'cover' => $cover,
        'coverAlt' => $cover ? (string) get_post_meta($cover, '_wp_attachment_image_alt', true) : '',
        'results' => $results,
        'gallery' => $gallery,
    ];
}

/** All case studies by their Order field. */
function sf_projects() {
    static $all;
    if ($all === null) {
        $all = array_map('sf_project', get_posts(['post_type' => 'case_study', 'post_status' => 'publish', 'numberposts' => -1]));
        usort($all, fn ($a, $b) => $a['order'] <=> $b['order']);
    }
    return $all;
}

/* ---------- Blog posts ---------- */

/** A post's body with ids on its h2/h3 headings, plus the h2 list for the table of contents. */
function sf_post_body($post) {
    $raw = get_post_field('post_content', $post);
    // Content that already has paragraphs (imported or HTML) must not get extra <br> tags.
    $autop = has_filter('the_content', 'wpautop');
    if ($autop !== false && str_contains($raw, '<p')) remove_filter('the_content', 'wpautop', $autop);
    $html = wptexturize(apply_filters('the_content', $raw));
    if ($autop !== false) add_filter('the_content', 'wpautop', $autop);
    $toc = [];
    $used = [];
    $html = preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h\1>/s', function ($m) use (&$toc, &$used) {
        $text = trim(wp_strip_all_tags($m[3]));
        if (preg_match('/\sid="([^"]+)"/', $m[2], $id)) $slug = $id[1];
        else {
            $base = sanitize_title($text) ?: 'section';
            $slug = $base;
            for ($n = 1; isset($used[$slug]); $n++) $slug = "{$base}-{$n}";
            $m[2] .= ' id="' . esc_attr($slug) . '"';
        }
        $used[$slug] = true;
        if ($m[1] === '2') $toc[] = ['slug' => $slug, 'text' => $text];
        return "<h{$m[1]}{$m[2]}>{$m[3]}</h{$m[1]}>";
    }, $html);
    // Open external links in a new tab, as before.
    $html = preg_replace_callback('/<a\s+href="(https?:[^"]+)"(?![^>]*target=)/', function ($m) {
        return str_starts_with($m[1], home_url()) ? $m[0] : $m[0] . ' target="_blank" rel="noopener"';
    }, $html);
    return ['html' => $html, 'toc' => $toc];
}

function sf_post($post) {
    $post = get_post($post);
    $m = sf_read(sf_schema()['postFields'], $post->ID);
    $faqs = [];
    for ($i = 1; $i <= 5; $i++) {
        if ($m["faq_{$i}_question"] !== '' && $m["faq_{$i}_answer"] !== '') $faqs[] = ['question' => $m["faq_{$i}_question"], 'answer' => $m["faq_{$i}_answer"]];
    }
    $lines = fn ($v) => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $v))));
    $cover = (int) get_post_thumbnail_id($post);
    $words = str_word_count(wp_strip_all_tags(get_post_field('post_content', $post)));
    $excerpt = has_excerpt($post) ? wp_strip_all_tags(get_the_excerpt($post)) : '';
    return [
        'id' => $post->ID,
        'slug' => $post->post_name,
        'link' => get_permalink($post),
        'title' => sf_title($post),
        'seoTitle' => $m['seo_title'] ?: sf_title($post),
        'description' => $m['meta_description'] ?: $excerpt,
        'excerpt' => $excerpt,
        'date' => get_post_time('U', true, $post),
        'modified' => get_post_modified_time('U', true, $post),
        'category' => in_array($m['article_type'], ['Guide', 'Article', 'Checklist'], true) ? $m['article_type'] : 'Article',
        'tags' => wp_get_post_tags($post->ID, ['fields' => 'names']),
        'keywords' => $lines($m['keywords']),
        'cover' => $cover,
        'coverAlt' => $cover ? (string) get_post_meta($cover, '_wp_attachment_image_alt', true) : '',
        'industry' => $m['industry'],
        'services' => $m['services'],
        'takeaways' => array_slice($lines($m['takeaways']), 0, 6),
        'faqs' => $faqs,
        'readingTime' => max(1, (int) round($words / 220)) . ' min read',
    ];
}

/** Published posts, newest first. */
function sf_posts($limit = -1) {
    return array_map('sf_post', get_posts(['post_type' => 'post', 'post_status' => 'publish', 'numberposts' => $limit, 'orderby' => 'date', 'order' => 'DESC']));
}

function sf_date($ts) { return wp_date('j F Y', $ts, new DateTimeZone('UTC')); }
