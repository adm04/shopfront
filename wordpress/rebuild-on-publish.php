<?php
/**
 * Rebuilds the Shopfront site on GitHub when a post or case study is published, updated or unpublished.
 * Paste into the Code Snippets plugin (run everywhere), then fill in the token below.
 * Token: GitHub → Settings → Developer settings → Fine-grained tokens,
 * repository adm04/shopfront only, permission "Actions: Read and write".
 */
const SHOPFRONT_GITHUB_TOKEN = 'paste-token-here';
const SHOPFRONT_REPO = 'adm04/shopfront';

add_action('transition_post_status', function ($new, $old, $post) {
    if (!in_array($post->post_type, ['post', 'case_study'], true)) return;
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
