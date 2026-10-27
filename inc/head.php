<?php
/**
 * Document head: meta descriptions, canonical and Open Graph tags, and removal of WordPress head output that only
 * works with PHP running (REST, oEmbed, XML-RPC, feeds, shortlinks, emoji loader),
 * so the static export has no dead links, and core CSS the theme doesn't use.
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
	remove_action( 'wp_head', 'wp_generator' );
	// Core block and theme.json CSS: the theme uses no blocks, images or presets on the front end.
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	remove_action( 'wp_head', 'wp_enqueue_img_auto_sizes_contain_css_fix', 0 );
	remove_action( 'wp_head', 'wp_print_auto_sizes_contain_css_fix', 1 );
	// Replaced by affinity_recruitment_print_social_meta(), which points at the live site.
	remove_action( 'wp_head', 'rel_canonical' );
}
add_action( 'after_setup_theme', 'affinity_recruitment_clean_head' );

function affinity_recruitment_dequeue_core_assets() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_script( 'jquery' );
}
add_action( 'wp_enqueue_scripts', 'affinity_recruitment_dequeue_core_assets', 100 );

// No speculative prefetch rules: they list /wp-admin/ and wp-login.php patterns that don't exist on the static site.
add_filter( 'wp_speculation_rules_configuration', '__return_null' );

// No core sitemaps (their users sitemap lists the WordPress username). inc/export.php writes sitemap.xml.
add_filter( 'wp_sitemaps_enabled', '__return_false' );

/**
 * The same address on the live static site.
 *
 * @param string $url URL on this WordPress site.
 * @return string
 */
function affinity_recruitment_live_url( $url ) {
	$home = untrailingslashit( home_url() );
	$home = preg_replace( '#^https?:#', '', $home );
	return AFFINITY_RECRUITMENT_LIVE_URL . substr( preg_replace( '#^https?:#', '', $url ), strlen( $home ) );
}

/**
 * Canonical URL of the current page on the live site, or '' (404s have none).
 *
 * @return string
 */
function affinity_recruitment_canonical_url() {
	if ( is_front_page() ) {
		return affinity_recruitment_live_url( home_url( '/' ) );
	}
	if ( is_post_type_archive( 'job' ) ) {
		return affinity_recruitment_live_url( get_post_type_archive_link( 'job' ) );
	}
	if ( is_singular() ) {
		return affinity_recruitment_live_url( get_permalink( get_queried_object_id() ) );
	}
	return '';
}

/**
 * Canonical link, Open Graph and Twitter card tags. URLs are absolute and on the live domain,
 * as crawlers and link previews need, so Simply Static leaves them alone.
 */
function affinity_recruitment_print_social_meta() {
	$url = affinity_recruitment_canonical_url();
	if ( '' === $url ) {
		return;
	}
	$tags = array(
		'og:type'          => 'website',
		'og:site_name'     => 'Affinity Talent',
		'og:locale'        => 'en_GB',
		'og:title'         => wp_get_document_title(),
		'og:description'   => affinity_recruitment_trim_description( affinity_recruitment_meta_description() ),
		'og:url'           => $url,
		'og:image'         => AFFINITY_RECRUITMENT_LIVE_URL . wp_make_link_relative( AFFINITY_RECRUITMENT_URI ) . '/assets/images/og-image.png',
		'og:image:width'   => '1200',
		'og:image:height'  => '630',
		'og:image:alt'     => __( 'Affinity Talent: marketing, creative and digital recruitment', 'affinity-recruitment' ),
	);
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	foreach ( $tags as $property => $content ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'affinity_recruitment_print_social_meta', 1 );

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
 * Favicon: the logo mark as an inline SVG, so the static site needs no icon file
 * and browsers don't request a missing /favicon.ico.
 */
function affinity_recruitment_print_favicon() {
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 38.5 36"><path d="M1 33 12.5 3 24 33h-6.5L13 25.5 8.5 33z" fill="#FF7AB6"/><path d="M20.5 4h17l-1.6 6.5h-5L26.1 33h-6.8l4.8-22.5h-5z" fill="#BFF0DC" stroke="#062B26" stroke-width="1.6" stroke-linejoin="round" paint-order="stroke"/></svg>';
	printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_attr( 'data:image/svg+xml,' . rawurlencode( $svg ) ) );
	// iOS ignores SVG icons, so the home screen needs a PNG.
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( AFFINITY_RECRUITMENT_URI . '/assets/images/apple-touch-icon.png' ) );
}
add_action( 'wp_head', 'affinity_recruitment_print_favicon', 1 );
