<?php
/**
 * Shopfront theme.
 *
 * Content lives in WordPress post meta, in the format ACF uses, so ACF provides the editing screens
 * but the site still renders without it. Field definitions: data/schema.json (generated from
 * scripts/wp-schema.mjs). Defaults: data/defaults/*.json, used until the import has run.
 */
defined('ABSPATH') || exit;

define('SF_DIR', __DIR__);
define('SF_URI', get_template_directory_uri());
define('SF_VERSION', '1.0.0');

require SF_DIR . '/inc/helpers.php';
require SF_DIR . '/inc/content.php';
require SF_DIR . '/inc/setup.php';
require SF_DIR . '/inc/seo.php';
require SF_DIR . '/inc/acf.php';
require SF_DIR . '/inc/import.php';
