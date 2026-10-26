<?php
/**
 * Files written to the root of a Simply Static Local Directory export:
 * _headers (Cloudflare Pages cache and security headers), robots.txt and sitemap.xml.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Write the export's root files. Runs after Simply Static has copied every page,
 * including 404.html (priority 10), so the CSP can hash the inline scripts it finds.
 *
 * @param string $destination_dir Export folder.
 */
function affinity_recruitment_export_root_files( $destination_dir ) {
	$dir = trailingslashit( $destination_dir );
	file_put_contents( $dir . '_headers', affinity_recruitment_export_headers( $dir ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	file_put_contents( $dir . 'robots.txt', affinity_recruitment_export_robots() ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	file_put_contents( $dir . 'sitemap.xml', affinity_recruitment_export_sitemap() ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
}
add_action( 'ss_before_finish_transferring_files_locally', 'affinity_recruitment_export_root_files', 20 );

/**
 * The theme's _headers file with the CSP placeholders filled in:
 * {script-hashes} with a hash of every inline script in the exported pages, and
 * {chat-origin} with the chat Worker's origin.
 *
 * @param string $dir Export folder, with a trailing slash.
 * @return string
 */
function affinity_recruitment_export_headers( $dir ) {
	$hashes = array();
	$files  = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ) );
	foreach ( $files as $file ) {
		if ( 'html' !== $file->getExtension() ) {
			continue;
		}
		preg_match_all( '#<script\b([^>]*)>(.*?)</script>#s', (string) file_get_contents( $file->getPathname() ), $scripts, PREG_SET_ORDER ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		foreach ( $scripts as $script ) {
			// Only inline JavaScript runs: skip external scripts and JSON data blocks.
			if ( preg_match( '/\ssrc=|\stype="(?!text\/javascript|module)/', $script[1] ) || '' === trim( $script[2] ) ) {
				continue;
			}
			$hashes[ "'sha256-" . base64_encode( hash( 'sha256', $script[2], true ) ) . "'" ] = true; // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
		}
	}

	$chat = wp_parse_url( AFFINITY_RECRUITMENT_CHAT_ENDPOINT );
	$chat = $chat ? $chat['scheme'] . '://' . $chat['host'] : '';

	return strtr(
		(string) file_get_contents( AFFINITY_RECRUITMENT_DIR . '/_headers' ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		array(
			'{script-hashes}' => implode( ' ', array_keys( $hashes ) ),
			'{chat-origin}'   => $chat,
		)
	);
}

/**
 * @return string
 */
function affinity_recruitment_export_robots() {
	return "User-agent: *\nAllow: /\n\nSitemap: " . AFFINITY_RECRUITMENT_LIVE_URL . "/sitemap.xml\n";
}

/**
 * Every exported page except the 404, on the live domain.
 *
 * @return string
 */
function affinity_recruitment_export_sitemap() {
	$front = (int) get_option( 'page_on_front' );
	$jobs  = get_posts(
		array(
			'post_type'      => 'job',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	$job_urls = array();
	foreach ( $jobs as $job ) {
		$job_urls[ get_permalink( $job ) ] = get_post_modified_time( 'Y-m-d', true, $job );
	}

	$urls = array(
		home_url( '/' )                         => get_post_modified_time( 'Y-m-d', true, $front ),
		// The listing changes whenever a job does.
		affinity_recruitment_page_url( 'jobs' ) => $job_urls ? max( $job_urls ) : '',
	);
	foreach ( array( 'for-employers', 'contact' ) as $slug ) {
		$page                                           = get_page_by_path( $slug );
		$urls[ affinity_recruitment_page_url( $slug ) ] = $page ? get_post_modified_time( 'Y-m-d', true, $page ) : '';
	}
	$urls += $job_urls;

	$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
	foreach ( $urls as $url => $modified ) {
		$xml .= "\t<url><loc>" . esc_xml( affinity_recruitment_live_url( $url ) ) . '</loc>' . ( $modified ? '<lastmod>' . esc_xml( $modified ) . '</lastmod>' : '' ) . "</url>\n";
	}
	return $xml . "</urlset>\n";
}
