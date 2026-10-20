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
		'affinity-recruitment-footer-bar' => array( 'assets/css/footer-bar.css', array( 'affinity-recruitment-layout' ) ),
	);

	foreach ( $styles as $handle => $style ) {
		wp_enqueue_style( $handle, AFFINITY_RECRUITMENT_URI . '/' . $style[0], $style[1], affinity_recruitment_asset_version( $style[0] ) );
	}

	// Page-specific assets: [ stylesheet, scripts ] keyed by handle suffix, loaded only where needed.
	$pages = array(
		'home'       => array( is_front_page(), 'home.css', array( 'home.js' ) ),
		'jobs'       => array( is_post_type_archive( 'job' ), 'jobs.css', array( 'jobs-filter.js' ) ),
		'single-job' => array( is_singular( 'job' ), 'single-job.css', array( 'demo-form.js', 'single-job.js' ) ),
		'employers'  => array( is_page( 'for-employers' ), 'employers.css', array() ),
		'contact'    => array( is_page( 'contact' ), 'contact.css', array( 'demo-form.js' ) ),
		'404'        => array( is_404(), '404.css', array() ),
	);

	foreach ( $pages as $name => $page ) {
		if ( ! $page[0] ) {
			continue;
		}
		$css = 'assets/css/' . $page[1];
		wp_enqueue_style( 'affinity-recruitment-' . $name, AFFINITY_RECRUITMENT_URI . '/' . $css, array( 'affinity-recruitment-layout' ), affinity_recruitment_asset_version( $css ) );
		foreach ( $page[2] as $script ) {
			$js = 'assets/js/' . $script;
			wp_enqueue_script(
				'affinity-recruitment-' . basename( $script, '.js' ),
				AFFINITY_RECRUITMENT_URI . '/' . $js,
				array(),
				affinity_recruitment_asset_version( $js ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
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
