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
 * Phosphor duotone icon for a sector, used on the For Employers "Who we recruit for" cards.
 * Paths from @phosphor-icons/core 2.1.1 (MIT licence, phosphoricons.com). The first path is
 * the duotone layer (".duo", filled with the card accent), the second the outline (currentColor).
 *
 * @param string $sector Sector slug.
 * @param string $class  Extra classes.
 */
function affinity_recruitment_area_icon( $sector, $class = '' ) {
	$icons = array(
		// Megaphone.
		'marketing' => array(
			'M240,120a40,40,0,0,1-40,40H160V80h40A40,40,0,0,1,240,120Z',
			'M248,120a48.05,48.05,0,0,0-48-48H160.2c-2.91-.17-53.62-3.74-101.91-44.24A16,16,0,0,0,32,40V200a16,16,0,0,0,26.29,12.25c37.77-31.68,77-40.76,93.71-43.3v31.72A16,16,0,0,0,159.12,214l11,7.33A16,16,0,0,0,194.5,212l11.77-44.36A48.07,48.07,0,0,0,248,120ZM48,199.93V40h0c42.81,35.91,86.63,45,104,47.24v65.48C134.65,155,90.84,164.07,48,199.93Zm131,8,0,.11-11-7.33V168h21.6ZM200,152H168V88h32a32,32,0,1,1,0,64Z',
		),
		// PaintBrushBroad.
		'creative'  => array(
			'M216,112v24a16,16,0,0,1-16,16H152a8,8,0,0,0-7.92,9.13L152,208a24,24,0,0,1-48,0l7.92-46.87A8,8,0,0,0,104,152H56a16,16,0,0,1-16-16V112Z',
			'M216,24H72A40,40,0,0,0,32,64v72a24,24,0,0,0,24,24h48l-7.89,46.67A8.42,8.42,0,0,0,96,208a32,32,0,0,0,64,0,8.42,8.42,0,0,0-.11-1.33L152,160h48a24,24,0,0,0,24-24V32A8,8,0,0,0,216,24ZM72,40H176V80a8,8,0,0,0,16,0V40h16v64H48V64A24,24,0,0,1,72,40ZM200,144H152a16,16,0,0,0-15.84,18.26l0,.2L144,208.6a16,16,0,0,1-32,0l7.8-46.14,0-.2A16,16,0,0,0,104,144H56a8,8,0,0,1-8-8V120H208v16A8,8,0,0,1,200,144Z',
		),
		// PenNib.
		'content'   => array(
			'M128,48,68.32,70.38a8,8,0,0,0-5.08,6.17L40,216l139.45-23.24a8,8,0,0,0,6.17-5.08L208,128Zm-4,104a20,20,0,1,1,20-20A20,20,0,0,1,124,152Z',
			'M248,92.68a15.86,15.86,0,0,0-4.69-11.31L174.63,12.68a16,16,0,0,0-22.63,0L123.57,41.11l-58,21.77A16.06,16.06,0,0,0,55.35,75.23L32.11,214.68A8,8,0,0,0,40,224a8.4,8.4,0,0,0,1.32-.11l139.44-23.24a16,16,0,0,0,12.35-10.17l21.77-58L243.31,104A15.87,15.87,0,0,0,248,92.68Zm-69.87,92.19L63.32,204l47.37-47.37a28,28,0,1,0-11.32-11.32L52,192.7,71.13,77.86,126,57.29,198.7,130ZM112,132a12,12,0,1,1,12,12A12,12,0,0,1,112,132Zm96-15.32L139.31,48l24-24L232,92.68Z',
		),
		// Cursor.
		'digital'   => array(
			'M213.66,201,201,213.66a8,8,0,0,1-11.31,0l-51.31-51.31a8,8,0,0,0-13,2.46l-17.82,46.41a8,8,0,0,1-14.85-.71L40.41,50.44a8,8,0,0,1,10-10L210.51,92.68a8,8,0,0,1,.71,14.85l-46.41,17.82a8,8,0,0,0-2.46,13l51.31,51.31A8,8,0,0,1,213.66,201Z',
			'M168,132.69,214.08,115l.33-.13A16,16,0,0,0,213,85.07L52.92,32.8A15.95,15.95,0,0,0,32.8,52.92L85.07,213a15.82,15.82,0,0,0,14.41,11l.78,0a15.84,15.84,0,0,0,14.61-9.59l.13-.33L132.69,168,184,219.31a16,16,0,0,0,22.63,0l12.68-12.68a16,16,0,0,0,0-22.63ZM195.31,208,144,156.69a16,16,0,0,0-26,4.93c0,.11-.09.22-.13.32l-17.65,46L48,48l159.85,52.2-45.95,17.64-.32.13a16,16,0,0,0-4.93,26h0L208,195.31Z',
		),
		// ChartBar.
		'data'      => array(
			'M208,40V208H152V40Z',
			'M224,200h-8V40a8,8,0,0,0-8-8H152a8,8,0,0,0-8,8V80H96a8,8,0,0,0-8,8v40H48a8,8,0,0,0-8,8v64H32a8,8,0,0,0,0,16H224a8,8,0,0,0,0-16ZM160,48h40V200H160ZM104,96h40V200H104ZM56,144H88v56H56Z',
		),
	);
	if ( ! isset( $icons[ $sector ] ) ) {
		return;
	}
	printf(
		'<svg class="%s" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true" focusable="false"><path class="duo" d="%s"/><path d="%s"/></svg>',
		esc_attr( trim( 'area-icon ' . $class ) ),
		esc_attr( $icons[ $sector ][0] ),
		esc_attr( $icons[ $sector ][1] )
	);
}

/**
 * Flat drawn portrait (no photography): background, shoulders, face and hair.
 * Keys are the consultants' sector slugs, plus "client" for the testimonial.
 *
 * @param string $key   Sector slug or "client".
 * @param string $class Extra classes.
 */
function affinity_recruitment_portrait( $key, $class = '' ) {
	$portraits = array(
		'marketing' => '<rect width="120" height="120" fill="#FF7AB6"/><path d="M14 130c4-30 24-44 46-44s42 14 46 44z" fill="#0E4D45"/><ellipse cx="60" cy="56" rx="23" ry="27" fill="#8D5524"/><path d="M34 54c-6-30 12-40 26-40s34 8 28 40c-4-12-12-20-28-20S38 42 34 54z" fill="#1E1410"/>',
		'creative'  => '<rect width="120" height="120" fill="#BFF0DC"/><path d="M30 62c-2-30 12-42 30-42s32 12 30 42c0 22 6 36 10 72H20c4-36 10-50 10-72z" fill="#6B3E1F"/><path d="M14 130c4-30 24-44 46-44s42 14 46 44z" fill="#FFD3B8"/><ellipse cx="60" cy="56" rx="22" ry="26" fill="#F1C27D"/><path d="M38 50c4-18 16-24 30-22 10 2 16 10 16 20-14-2-30-6-46 2z" fill="#6B3E1F"/>',
		'content'   => '<rect width="120" height="120" fill="#FFD3B8"/><circle cx="60" cy="48" r="36" fill="#2A1B12"/><path d="M14 130c4-30 24-44 46-44s42 14 46 44z" fill="#FF7AB6"/><ellipse cx="60" cy="58" rx="22" ry="26" fill="#5C3A21"/><rect x="40" y="49" width="16" height="11" rx="4" fill="none" stroke="#062B26" stroke-width="2.5"/><rect x="64" y="49" width="16" height="11" rx="4" fill="none" stroke="#062B26" stroke-width="2.5"/>',
		'digital'   => '<rect width="120" height="120" fill="#0E4D45"/><path d="M14 130c4-30 24-44 46-44s42 14 46 44z" fill="#BFF0DC"/><ellipse cx="60" cy="56" rx="23" ry="27" fill="#E0AC69"/><path d="M40 66c4 18 12 24 20 24s16-6 20-24c-6 6-12 8-20 8s-14-2-20-8z" fill="#7A4A23"/><path d="M37 48c2-16 12-22 23-22s21 6 23 22c-8-6-14-8-23-8s-15 2-23 8z" fill="#7A4A23"/>',
		'data'      => '<rect width="120" height="120" fill="#FFE1EE"/><circle cx="60" cy="18" r="12" fill="#C9A227"/><path d="M14 130c4-30 24-44 46-44s42 14 46 44z" fill="#13665B"/><ellipse cx="60" cy="56" rx="22" ry="26" fill="#C68642"/><path d="M38 50c0-16 10-24 22-24s22 8 22 24c-6-8-14-11-22-11s-16 3-22 11z" fill="#C9A227"/>',
		'client'    => '<rect width="120" height="120" fill="#BFF0DC"/><path d="M28 62c-2-32 14-44 32-44s34 12 32 44c0 20 4 34 8 60H20c4-26 8-40 8-60z" fill="#3B2314"/><path d="M14 130c4-30 24-44 46-44s42 14 46 44z" fill="#0E4D45"/><ellipse cx="60" cy="56" rx="22" ry="26" fill="#B5764A"/><path d="M38 50c6-14 14-20 26-20 10 0 18 8 18 18-12-4-30-6-44 2z" fill="#3B2314"/>',
	);
	if ( ! isset( $portraits[ $key ] ) ) {
		return;
	}
	printf(
		'<svg class="%s" viewBox="0 0 120 120" aria-hidden="true" focusable="false">%s</svg>',
		esc_attr( trim( 'portrait ' . $class ) ),
		$portraits[ $key ] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG defined above.
	);
}

/**
 * The logo mark: a pink "A" with a mint italic "T" leaning on it. The T's dark outline keeps it visible on light backgrounds.
 */
function affinity_recruitment_logo_mark() {
	echo '<svg viewBox="0 0 38.5 36" aria-hidden="true" focusable="false"><path d="M1 33 12.5 3 24 33h-6.5L13 25.5 8.5 33z" fill="#FF7AB6"/><path d="M20.5 4h17l-1.6 6.5h-5L26.1 33h-6.8l4.8-22.5h-5z" fill="#BFF0DC" stroke="#062B26" stroke-width="1.6" stroke-linejoin="round" paint-order="stroke"/></svg>';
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
