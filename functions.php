<?php
/**
 * Affinity Talent theme functions.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AFFINITY_RECRUITMENT_DIR', get_template_directory() );
define( 'AFFINITY_RECRUITMENT_URI', get_template_directory_uri() );

/*
 * Address of the live static site, no trailing slash. Used for canonical and Open Graph URLs,
 * sitemap.xml and robots.txt. Keep it in step with ALLOWED_ORIGINS in chatbot-worker/wrangler.jsonc.
 */
define( 'AFFINITY_RECRUITMENT_LIVE_URL', 'https://affinity-talent.pages.dev' );

require AFFINITY_RECRUITMENT_DIR . '/inc/enqueue.php';
require AFFINITY_RECRUITMENT_DIR . '/inc/head.php';
require AFFINITY_RECRUITMENT_DIR . '/inc/template-functions.php';
require AFFINITY_RECRUITMENT_DIR . '/inc/post-types.php';
require AFFINITY_RECRUITMENT_DIR . '/inc/job-data.php';
require AFFINITY_RECRUITMENT_DIR . '/inc/page-fields.php';
require AFFINITY_RECRUITMENT_DIR . '/inc/acf-fields.php';
require AFFINITY_RECRUITMENT_DIR . '/inc/seed.php';
require AFFINITY_RECRUITMENT_DIR . '/inc/chatbot.php';
require AFFINITY_RECRUITMENT_DIR . '/inc/export.php';

function affinity_recruitment_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'affinity_recruitment_setup' );

/**
 * Use a pipe in page titles rather than WordPress's default dash.
 */
function affinity_recruitment_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'affinity_recruitment_title_separator' );
