<?php
/**
 * Styles, scripts and font preloads.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version an asset by its modified time so edits bust the cache.
 *
 * @param string $path Path relative to the theme root.
 * @return string
 */
function affinity_recruitment_asset_version( $path ) {
	$file = AFFINITY_RECRUITMENT_DIR . '/' . $path;
	return file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

function affinity_recruitment_enqueue_assets() {
	$styles = array(
		'affinity-recruitment-fonts'      => array( 'assets/css/fonts.css', array() ),
		'affinity-recruitment-tokens'     => array( 'assets/css/tokens.css', array() ),
		'affinity-recruitment-base'       => array( 'assets/css/base.css', array( 'affinity-recruitment-fonts', 'affinity-recruitment-tokens' ) ),
		'affinity-recruitment-components' => array( 'assets/css/components.css', array( 'affinity-recruitment-base' ) ),
		'affinity-recruitment-layout'     => array( 'assets/css/layout.css', array( 'affinity-recruitment-components' ) ),
	);

	foreach ( $styles as $handle => $style ) {
		wp_enqueue_style( $handle, AFFINITY_RECRUITMENT_URI . '/' . $style[0], $style[1], affinity_recruitment_asset_version( $style[0] ) );
	}

	if ( is_front_page() ) {
		wp_enqueue_style( 'affinity-recruitment-home', AFFINITY_RECRUITMENT_URI . '/assets/css/home.css', array( 'affinity-recruitment-layout' ), affinity_recruitment_asset_version( 'assets/css/home.css' ) );
		wp_enqueue_script(
			'affinity-recruitment-home',
			AFFINITY_RECRUITMENT_URI . '/assets/js/home.js',
			array(),
			affinity_recruitment_asset_version( 'assets/js/home.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	if ( is_post_type_archive( 'job' ) ) {
		wp_enqueue_style( 'affinity-recruitment-jobs', AFFINITY_RECRUITMENT_URI . '/assets/css/jobs.css', array( 'affinity-recruitment-layout' ), affinity_recruitment_asset_version( 'assets/css/jobs.css' ) );
		wp_enqueue_script(
			'affinity-recruitment-jobs-filter',
			AFFINITY_RECRUITMENT_URI . '/assets/js/jobs-filter.js',
			array(),
			affinity_recruitment_asset_version( 'assets/js/jobs-filter.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	if ( is_singular( 'job' ) ) {
		wp_enqueue_style( 'affinity-recruitment-single-job', AFFINITY_RECRUITMENT_URI . '/assets/css/single-job.css', array( 'affinity-recruitment-layout' ), affinity_recruitment_asset_version( 'assets/css/single-job.css' ) );
		wp_enqueue_script(
			'affinity-recruitment-apply-form',
			AFFINITY_RECRUITMENT_URI . '/assets/js/apply-form.js',
			array(),
			affinity_recruitment_asset_version( 'assets/js/apply-form.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	wp_enqueue_script(
		'affinity-recruitment-nav',
		AFFINITY_RECRUITMENT_URI . '/assets/js/nav.js',
		array(),
		affinity_recruitment_asset_version( 'assets/js/nav.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'affinity_recruitment_enqueue_assets' );

/**
 * Preload the Latin font files and flag JS support before first paint.
 */
function affinity_recruitment_head_early() {
	$fonts = array( 'fredoka-latin.woff2', 'nunito-sans-latin.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( AFFINITY_RECRUITMENT_URI . '/assets/fonts/' . $font )
		);
	}
	echo "<script>document.documentElement.classList.add('js');</script>\n";
}
add_action( 'wp_head', 'affinity_recruitment_head_early', 1 );
