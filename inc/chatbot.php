<?php
/**
 * Chatbot support: the static jobs.json the Worker reads, and the chat widget.
 *
 * jobs.json is written to wp-content/uploads/affinity-talent/jobs.json whenever a job changes,
 * and linked from <head> so Simply Static exports it. Nothing here runs at request time on the
 * exported site: the widget talks straight to the Cloudflare Worker in /chatbot-worker.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Chat Worker endpoint. Set after `wrangler deploy`; an empty value hides the widget.
 */
const AFFINITY_RECRUITMENT_CHAT_ENDPOINT = 'https://affinity-talent-chat.kingharrison1999.workers.dev/chat';

/**
 * Path and URL of the exported jobs file.
 *
 * @return array{path: string, url: string}
 */
function affinity_recruitment_jobs_json_location() {
	$uploads = wp_upload_dir( null, false );
	return array(
		'path' => trailingslashit( $uploads['basedir'] ) . 'affinity-talent/jobs.json',
		// The uploads URL keeps the stored scheme, so match the current request like other assets.
		'url'  => set_url_scheme( trailingslashit( $uploads['baseurl'] ) . 'affinity-talent/jobs.json' ),
	);
}

/**
 * Job data for the chatbot. URLs are relative so they survive the move to another domain.
 *
 * @return array
 */
function affinity_recruitment_jobs_json_data() {
	$jobs = array();
	foreach ( affinity_recruitment_get_jobs() as $job ) {
		$period = 'day' === $job['salary_period'] ? affinity_recruitment_copy( 'job_per_day' ) : affinity_recruitment_copy( 'job_per_year' );
		$salary = affinity_recruitment_format_salary( $job['salary_min'], $job['salary_max'] );

		$jobs[] = array(
			'title'         => $job['title'],
			'reference'     => $job['reference'],
			'url'           => wp_make_link_relative( $job['url'] ),
			'salary'        => array(
				'min'    => $job['salary_min'],
				'max'    => $job['salary_max'],
				'period' => $job['salary_period'],
				'text'   => trim( $salary . ' ' . $period ),
			),
			'sector'        => $job['sector']['name'],
			'location'      => $job['location']['name'],
			'contract_type' => $job['contract_type']['name'],
			'work_style'    => $job['work_style']['name'],
			'company'       => $job['company_description'],
			'summary'       => $job['summary'],
			'closing_date'  => $job['closing_date'],
			'closing_text'  => affinity_recruitment_format_closing( $job['closing_date'] ),
		);
	}

	return array(
		'generated' => gmdate( 'c' ),
		'count'     => count( $jobs ),
		'jobs'      => $jobs,
	);
}

/**
 * Write jobs.json.
 *
 * @return bool
 */
function affinity_recruitment_export_jobs_json() {
	$location = affinity_recruitment_jobs_json_location();
	if ( ! wp_mkdir_p( dirname( $location['path'] ) ) ) {
		return false;
	}
	$json = wp_json_encode( affinity_recruitment_jobs_json_data(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	return false !== file_put_contents( $location['path'], $json ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
}

/*
 * Mark jobs.json as stale when a job, its terms or its ACF fields change, then rebuild once at
 * the end of the request (after ACF and the block editor have saved everything).
 */
function affinity_recruitment_jobs_json_stale( $post_id = 0 ) {
	if ( $post_id && 'job' !== get_post_type( $post_id ) ) {
		return;
	}
	$GLOBALS['affinity_recruitment_jobs_json_stale'] = true;
}
add_action( 'save_post_job', 'affinity_recruitment_jobs_json_stale' );
add_action( 'acf/save_post', 'affinity_recruitment_jobs_json_stale', 20 );
add_action( 'set_object_terms', 'affinity_recruitment_jobs_json_stale' );
add_action( 'trashed_post', 'affinity_recruitment_jobs_json_stale' );
add_action( 'untrashed_post', 'affinity_recruitment_jobs_json_stale' );
add_action( 'deleted_post', 'affinity_recruitment_jobs_json_stale' );

function affinity_recruitment_jobs_json_maybe_rebuild() {
	if ( ! empty( $GLOBALS['affinity_recruitment_jobs_json_stale'] ) ) {
		affinity_recruitment_export_jobs_json();
	}
}
add_action( 'shutdown', 'affinity_recruitment_jobs_json_maybe_rebuild' );

// Create the file the first time an admin page loads, if it is missing.
function affinity_recruitment_jobs_json_ensure() {
	$location = affinity_recruitment_jobs_json_location();
	if ( ! file_exists( $location['path'] ) ) {
		affinity_recruitment_export_jobs_json();
	}
}
add_action( 'admin_init', 'affinity_recruitment_jobs_json_ensure' );

// Rebuild it as a Simply Static export starts, so the export always ships current jobs.
add_action( 'ss_archive_creation_job_before_start', 'affinity_recruitment_export_jobs_json', 10, 0 );

// Link the file so Simply Static's crawler exports it.
function affinity_recruitment_jobs_json_link() {
	$location = affinity_recruitment_jobs_json_location();
	if ( file_exists( $location['path'] ) ) {
		printf( '<link rel="alternate" type="application/json" title="Jobs data" href="%s">' . "\n", esc_url( $location['url'] ) );
	}
}
add_action( 'wp_head', 'affinity_recruitment_jobs_json_link', 2 );

/*
 * Chat widget: styles and script on every page, copy and endpoint printed as JSON.
 */
function affinity_recruitment_chat_enqueue() {
	if ( ! AFFINITY_RECRUITMENT_CHAT_ENDPOINT ) {
		return;
	}
	wp_enqueue_style( 'affinity-recruitment-chat', AFFINITY_RECRUITMENT_URI . '/assets/css/chat-widget.css', array( 'affinity-recruitment-layout' ), affinity_recruitment_asset_version( 'assets/css/chat-widget.css' ) );
	wp_enqueue_script(
		'affinity-recruitment-chat',
		AFFINITY_RECRUITMENT_URI . '/assets/js/chat-widget.js',
		array(),
		affinity_recruitment_asset_version( 'assets/js/chat-widget.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'affinity_recruitment_chat_enqueue', 20 );

function affinity_recruitment_chat_config() {
	if ( ! AFFINITY_RECRUITMENT_CHAT_ENDPOINT ) {
		return;
	}
	$config = array(
		'endpoint'    => AFFINITY_RECRUITMENT_CHAT_ENDPOINT,
		'buttonLabel' => affinity_recruitment_copy( 'chat_button_label' ),
		'title'       => affinity_recruitment_copy( 'chat_title' ),
		'greeting'    => affinity_recruitment_copy( 'chat_greeting' ),
		'starters'    => affinity_recruitment_lines( affinity_recruitment_copy( 'chat_starters' ) ),
		'inputLabel'  => affinity_recruitment_copy( 'chat_input_label' ),
		'placeholder' => affinity_recruitment_copy( 'chat_placeholder' ),
		'send'        => affinity_recruitment_copy( 'chat_send' ),
		'close'       => affinity_recruitment_copy( 'chat_close' ),
		'typing'      => affinity_recruitment_copy( 'chat_typing' ),
		'note'        => affinity_recruitment_copy( 'chat_note' ),
		'error'       => affinity_recruitment_copy( 'chat_error' ),
	);
	printf(
		'<script type="application/json" id="chat-config">%s</script>' . "\n",
		wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}
add_action( 'wp_footer', 'affinity_recruitment_chat_config', 5 );
