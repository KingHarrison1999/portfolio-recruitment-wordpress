<?php
/**
 * One-time seed. Runs only when a logged-in admin visits /wp-admin/?at_seed=1.
 * Safe to run again: pages, terms and jobs are matched and updated, never duplicated.
 *
 * Seeds the first eleven jobs from content/jobs.md. The rest were added by hand or by a one-off script.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const AFFINITY_RECRUITMENT_SEED_JOB_COUNT = 11;

function affinity_recruitment_maybe_seed() {
	if ( ! isset( $_GET['at_seed'] ) || '1' !== $_GET['at_seed'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$log = affinity_recruitment_run_seed();

	add_action(
		'admin_notices',
		function () use ( $log ) {
			echo '<div class="notice notice-success"><p><strong>Affinity Talent seed finished.</strong></p><ul style="list-style:disc;padding-left:20px">';
			foreach ( $log as $line ) {
				echo '<li>' . esc_html( $line ) . '</li>';
			}
			echo '</ul></div>';
		}
	);
}
add_action( 'admin_init', 'affinity_recruitment_maybe_seed' );

/**
 * Run every seed step.
 *
 * @return string[] Log lines.
 */
function affinity_recruitment_run_seed() {
	if ( ! function_exists( 'update_field' ) ) {
		return array( 'Advanced Custom Fields is not active. Nothing was seeded.' );
	}

	$log = array();

	// Pages.
	$page_ids = array();
	foreach ( affinity_recruitment_page_fields() as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
			$log[]             = sprintf( 'Page "%s" already exists (ID %d).', $page['title'], $existing->ID );
		} else {
			$page_ids[ $slug ] = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $page['title'],
					'post_name'   => $slug,
				)
			);
			$log[] = sprintf( 'Created page "%s" (ID %d).', $page['title'], $page_ids[ $slug ] );
		}
	}

	// Static front page.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_ids['home'] );
	$log[] = 'Set Home as the static front page.';

	// Page copy. Written as ACF stores text and textarea values: the value plus a reference to the field key.
	// Only fields that have never been saved are filled, so edits made in the admin survive a re-run.
	$count   = 0;
	$skipped = 0;
	foreach ( affinity_recruitment_page_fields() as $slug => $page ) {
		foreach ( $page['tabs'] as $fields ) {
			foreach ( $fields as $field ) {
				if ( metadata_exists( 'post', $page_ids[ $slug ], $field[0] ) ) {
					++$skipped;
					continue;
				}
				update_post_meta( $page_ids[ $slug ], $field[0], wp_slash( $field[3] ) );
				update_post_meta( $page_ids[ $slug ], '_' . $field[0], affinity_recruitment_page_field_key( $slug, $field[0] ) );
				++$count;
			}
		}
	}
	$log[] = sprintf( 'Filled %d page fields (%d already set, left as they are).', $count, $skipped );

	// Terms.
	$terms = array(
		'sector'        => array( 'Marketing', 'Creative', 'Content', 'Digital', 'Data' ),
		'location'      => array( 'London', 'Manchester', 'Leeds', 'Bristol', 'Edinburgh', 'Remote', 'Birmingham' ),
		'contract_type' => array( 'Permanent', 'Contract', 'Freelance' ),
		'work_style'    => array( 'Remote', 'Hybrid', 'Office' ),
	);
	$term_ids = array();
	$created  = 0;
	foreach ( $terms as $taxonomy => $names ) {
		foreach ( $names as $name ) {
			$found = term_exists( $name, $taxonomy );
			if ( ! $found ) {
				$found = wp_insert_term( $name, $taxonomy );
				++$created;
			}
			if ( is_wp_error( $found ) ) {
				$log[] = sprintf( 'Could not create term "%s" in %s: %s', $name, $taxonomy, $found->get_error_message() );
				continue;
			}
			$term_ids[ $taxonomy ][ $name ] = (int) $found['term_id'];
		}
	}
	$log[] = sprintf( 'Terms ready (%d created).', $created );

	// Jobs.
	$jobs = affinity_recruitment_parse_jobs( AFFINITY_RECRUITMENT_DIR . '/content/jobs.md' );
	$jobs = array_slice( $jobs, 0, AFFINITY_RECRUITMENT_SEED_JOB_COUNT );
	$now  = current_time( 'timestamp' );

	foreach ( $jobs as $index => $job ) {
		$existing = get_posts(
			array(
				'post_type'   => 'job',
				'post_status' => 'any',
				'meta_key'    => 'reference', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key
				'meta_value'  => $job['reference'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value
				'fields'      => 'ids',
				'numberposts' => 1,
			)
		);

		$postarr = array(
			'post_type'   => 'job',
			'post_status' => 'publish',
			'post_title'  => $job['title'],
			'post_name'   => sanitize_title( $job['title'] ),
		);

		if ( $existing ) {
			$postarr['ID'] = $existing[0];
			$job_id        = wp_update_post( $postarr );
			$action        = 'Updated';
		} else {
			// Earlier jobs in the file are newer, so the first six lead the "latest jobs" list.
			$postarr['post_date'] = gmdate( 'Y-m-d H:i:s', $now - $index * HOUR_IN_SECONDS );
			$job_id               = wp_insert_post( $postarr );
			$action               = 'Created';
		}

		if ( ! $job_id || is_wp_error( $job_id ) ) {
			$log[] = sprintf( 'Could not save job %s.', $job['reference'] );
			continue;
		}

		foreach ( array( 'salary_min', 'salary_max', 'salary_period', 'company_description', 'summary', 'responsibilities', 'requirements', 'benefits', 'closing_date', 'reference' ) as $name ) {
			update_field( affinity_recruitment_job_field_key( $name ), $job[ $name ], $job_id );
		}

		foreach ( array( 'sector', 'location', 'contract_type', 'work_style' ) as $taxonomy ) {
			$term = $job[ $taxonomy ];
			if ( isset( $term_ids[ $taxonomy ][ $term ] ) ) {
				wp_set_object_terms( $job_id, array( $term_ids[ $taxonomy ][ $term ] ), $taxonomy );
			} else {
				$log[] = sprintf( 'Job %s: unknown %s "%s".', $job['reference'], $taxonomy, $term );
			}
		}

		$log[] = sprintf( '%s job %s: %s (ID %d).', $action, $job['reference'], $job['title'], $job_id );
	}

	// Permalinks.
	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );
	flush_rewrite_rules();
	$log[] = 'Permalinks set to post name and rewrite rules flushed.';

	update_option( 'affinity_recruitment_seeded', current_time( 'mysql' ) );

	return $log;
}

/**
 * Parse content/jobs.md into job arrays keyed by field and taxonomy name.
 *
 * @param string $file Path to jobs.md.
 * @return array[]
 */
function affinity_recruitment_parse_jobs( $file ) {
	if ( ! is_readable( $file ) ) {
		return array();
	}

	$text   = str_replace( "\r\n", "\n", (string) file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$blocks = preg_split( '/^---$/m', $text );
	$jobs   = array();

	$meta_map = array(
		'Reference'       => 'reference',
		'Sector'          => 'sector',
		'Location'        => 'location',
		'Contract type'   => 'contract_type',
		'Work style'      => 'work_style',
		'Salary minimum'  => 'salary_min',
		'Salary maximum'  => 'salary_max',
		'Salary period'   => 'salary_period',
		'Closing date'    => 'closing_date',
		'Hiring company'  => 'company_description',
	);

	foreach ( $blocks as $block ) {
		if ( ! preg_match( '/^## (.+)$/m', $block, $title ) ) {
			continue;
		}

		$job = array( 'title' => trim( $title[1] ) );

		$parts = preg_split( '/^### (.+)$/m', $block, -1, PREG_SPLIT_DELIM_CAPTURE );

		// Meta list sits before the first ### heading.
		preg_match_all( '/^- ([^:\n]+): (.+)$/m', $parts[0], $meta, PREG_SET_ORDER );
		foreach ( $meta as $row ) {
			$key = trim( $row[1] );
			if ( isset( $meta_map[ $key ] ) ) {
				$job[ $meta_map[ $key ] ] = trim( $row[2] );
			}
		}

		for ( $i = 1; $i < count( $parts ); $i += 2 ) {
			$section = strtolower( trim( $parts[ $i ] ) );
			$body    = trim( $parts[ $i + 1 ] );
			if ( 'summary' === $section ) {
				$job['summary'] = $body;
			} else {
				$items          = preg_replace( '/^- /m', '', $body );
				$job[ $section ] = trim( $items );
			}
		}

		if ( empty( $job['reference'] ) ) {
			continue;
		}

		$job['salary_min']    = (int) $job['salary_min'];
		$job['salary_max']    = (int) $job['salary_max'];
		$job['salary_period'] = false !== strpos( $job['salary_period'], 'day' ) ? 'day' : 'year';
		$job['closing_date']  = str_replace( '-', '', $job['closing_date'] ); // ACF stores dates as Ymd.

		$jobs[] = $job;
	}

	return $jobs;
}
