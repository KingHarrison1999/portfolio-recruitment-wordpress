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

/**
 * The minified copy of an asset (built with `npm run build`), unless the source has been
 * edited since, so an unbuilt edit still shows up locally.
 *
 * @param string $path Path relative to the theme root.
 * @return string
 */
function affinity_recruitment_min( $path ) {
	$min = preg_replace( '/\.(css|js)$/', '.min.$1', $path );
	$dir = AFFINITY_RECRUITMENT_DIR . '/';
	return file_exists( $dir . $min ) && filemtime( $dir . $min ) >= filemtime( $dir . $path ) ? $min : $path;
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

	// One render-blocking request: site.min.css bundles the six files above (npm run build).
	// Until it is rebuilt after an edit, the separate files load instead. The bundle takes the layout
	// handle so the page stylesheets below still depend on it.
	$bundle = 'assets/css/site.min.css';
	$dir    = AFFINITY_RECRUITMENT_DIR . '/';
	$fresh  = file_exists( $dir . $bundle );
	foreach ( $styles as $style ) {
		$fresh = $fresh && filemtime( $dir . $bundle ) >= filemtime( $dir . $style[0] );
	}

	if ( $fresh ) {
		wp_enqueue_style( 'affinity-recruitment-layout', AFFINITY_RECRUITMENT_URI . '/' . $bundle, array(), affinity_recruitment_asset_version( $bundle ) );
	} else {
		foreach ( $styles as $handle => $style ) {
			$css = affinity_recruitment_min( $style[0] );
			wp_enqueue_style( $handle, AFFINITY_RECRUITMENT_URI . '/' . $css, $style[1], affinity_recruitment_asset_version( $css ) );
		}
	}

	// Page-specific assets: [ stylesheet, scripts ] keyed by handle suffix, loaded only where needed.
	$pages = array(
		'home'       => array( is_front_page(), 'home.css', array( 'dropdown.js', 'home.js' ) ),
		'jobs'       => array( is_post_type_archive( 'job' ), 'jobs.css', array( 'dropdown.js', 'jobs-filter.js' ) ),
		'single-job' => array( is_singular( 'job' ), 'single-job.css', array( 'demo-form.js', 'single-job.js' ) ),
		'employers'  => array( is_page( 'for-employers' ), 'employers.css', array() ),
		'contact'    => array( is_page( 'contact' ), 'contact.css', array( 'demo-form.js' ) ),
		'404'        => array( is_404(), '404.css', array() ),
	);

	foreach ( $pages as $name => $page ) {
		if ( ! $page[0] ) {
			continue;
		}
		$css = affinity_recruitment_min( 'assets/css/' . $page[1] );
		wp_enqueue_style( 'affinity-recruitment-' . $name, AFFINITY_RECRUITMENT_URI . '/' . $css, array( 'affinity-recruitment-layout' ), affinity_recruitment_asset_version( $css ) );
		foreach ( $page[2] as $script ) {
			$js = affinity_recruitment_min( 'assets/js/' . $script );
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

	// Sitewide scripts: mobile menu, and header, reveal and count-up motion.
	foreach ( array( 'nav', 'motion' ) as $script ) {
		$js = affinity_recruitment_min( 'assets/js/' . $script . '.js' );
		wp_enqueue_script(
			'affinity-recruitment-' . $script,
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
