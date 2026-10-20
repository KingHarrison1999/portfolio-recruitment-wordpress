<?php
/**
 * Document head: meta descriptions, and removal of WordPress head output that only
 * works with PHP running (REST, oEmbed, XML-RPC, feeds, shortlinks, emoji loader),
 * so the static export has no dead links.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function affinity_recruitment_clean_head() {
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
	remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
}
add_action( 'after_setup_theme', 'affinity_recruitment_clean_head' );

// No speculative prefetch rules: they list /wp-admin/ and wp-login.php patterns that don't exist on the static site.
add_filter( 'wp_speculation_rules_configuration', '__return_null' );

/**
 * Shorten text to a meta description length at a word boundary.
 *
 * @param string $text Text.
 * @param int    $max  Maximum characters.
 * @return string
 */
function affinity_recruitment_trim_description( $text, $max = 160 ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $max - 1 );
	$cut = mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) );
	return rtrim( $cut, ' ,.;:' ) . '…';
}

/**
 * Meta description for the current page, from the same fields the page shows.
 *
 * @return string
 */
function affinity_recruitment_meta_description() {
	if ( is_front_page() ) {
		return affinity_recruitment_copy( 'hero_subline' );
	}
	if ( is_post_type_archive( 'job' ) ) {
		return affinity_recruitment_copy( 'jobs_page_intro' );
	}
	if ( is_singular( 'job' ) ) {
		return affinity_recruitment_text( 'summary', get_queried_object_id() );
	}
	if ( is_page() ) {
		return affinity_recruitment_text( 'hero_subline', get_queried_object_id() );
	}
	if ( is_404() ) {
		return __( 'The link might be out of date, or the page may have moved. Search our live roles or head back to the homepage.', 'affinity-recruitment' );
	}
	return get_bloginfo( 'description' );
}

function affinity_recruitment_print_meta_description() {
	$description = affinity_recruitment_trim_description( affinity_recruitment_meta_description() );
	if ( '' === $description ) {
		$description = get_bloginfo( 'description' );
	}
	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
}
add_action( 'wp_head', 'affinity_recruitment_print_meta_description', 1 );

/**
 * Favicon: the two-circle logo mark as an inline SVG, so the static site needs no icon file
 * and browsers don't request a missing /favicon.ico.
 */
function affinity_recruitment_print_favicon() {
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 36"><circle cx="13" cy="18" r="11" fill="#FF7AB6"/><circle cx="23" cy="18" r="11" fill="#BFF0DC"/></svg>';
	printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_attr( 'data:image/svg+xml,' . rawurlencode( $svg ) ) );
}
add_action( 'wp_head', 'affinity_recruitment_print_favicon', 1 );
