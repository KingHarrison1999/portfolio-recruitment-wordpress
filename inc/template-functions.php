<?php
/**
 * Template helpers.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main navigation items. Slugs match the pages in DESIGN.md.
 *
 * @return array<string, string> Slug => label.
 */
function affinity_recruitment_nav_items() {
	return array(
		'jobs'          => __( 'Jobs', 'affinity-recruitment' ),
		'for-employers' => __( 'For Employers', 'affinity-recruitment' ),
		'contact'       => __( 'Contact', 'affinity-recruitment' ),
	);
}

/**
 * URL for a top-level page by slug.
 *
 * @param string $slug Page slug.
 * @return string
 */
function affinity_recruitment_page_url( $slug ) {
	return home_url( '/' . $slug . '/' );
}

/**
 * Whether the current request is for the given top-level slug.
 *
 * @param string $slug Page slug.
 * @return bool
 */
function affinity_recruitment_is_current( $slug ) {
	$path = trim( (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ), '/' );
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path, $home ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}
	return $path === $slug || 0 === strpos( $path, $slug . '/' );
}

/**
 * Inline SVG icon from the sprite in template-parts/icons.php.
 *
 * @param string $name  Icon name without the "i-" prefix.
 * @param string $class Extra classes.
 */
function affinity_recruitment_icon( $name, $class = '' ) {
	printf(
		'<svg class="i%s" aria-hidden="true" focusable="false"><use href="#i-%s"/></svg>',
		$class ? ' ' . esc_attr( $class ) : '',
		esc_attr( $name )
	);
}

/**
 * The two-circle logo mark.
 */
function affinity_recruitment_logo_mark() {
	echo '<svg viewBox="0 0 36 36" aria-hidden="true" focusable="false"><circle cx="13" cy="18" r="11" fill="#FF7AB6"/><circle cx="23" cy="18" r="11" fill="#BFF0DC"/></svg>';
}

/**
 * Use page-employers.php for the For Employers page (slug "for-employers").
 *
 * @param string[] $templates Candidate templates.
 * @return string[]
 */
function affinity_recruitment_page_templates( $templates ) {
	if ( is_page( 'for-employers' ) ) {
		array_unshift( $templates, 'page-employers.php' );
	}
	return $templates;
}
add_filter( 'page_template_hierarchy', 'affinity_recruitment_page_templates' );
