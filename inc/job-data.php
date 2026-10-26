<?php
/**
 * Job data helpers. One shape for templates, client-side filtering and the later JSON export.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a field through ACF when available, falling back to raw post meta.
 *
 * @param string $name    Field name.
 * @param int    $post_id Post ID.
 * @return mixed
 */
function affinity_recruitment_field( $name, $post_id ) {
	if ( function_exists( 'get_field' ) ) {
		return get_field( $name, $post_id );
	}
	return get_post_meta( $post_id, $name, true );
}

/**
 * A trimmed text field, or an empty string.
 *
 * @param string $name    Field name.
 * @param int    $post_id Post ID.
 * @return string
 */
function affinity_recruitment_text( $name, $post_id ) {
	$value = affinity_recruitment_field( $name, $post_id );
	return is_scalar( $value ) ? trim( (string) $value ) : '';
}

/**
 * Split a one-item-per-line textarea into a list.
 *
 * @param string $value Raw textarea value.
 * @return string[]
 */
function affinity_recruitment_lines( $value ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $value ) ) ) );
}

/**
 * First term of a job in a taxonomy.
 *
 * @param int    $post_id  Job ID.
 * @param string $taxonomy Taxonomy.
 * @return array{name: string, slug: string}
 */
function affinity_recruitment_job_term( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array(
			'name' => '',
			'slug' => '',
		);
	}
	return array(
		'name' => $terms[0]->name,
		'slug' => $terms[0]->slug,
	);
}

/**
 * Everything about a job in one array.
 *
 * @param int|WP_Post $post Job.
 * @return array
 */
function affinity_recruitment_get_job( $post ) {
	$post = get_post( $post );
	$id   = $post->ID;

	$job = array(
		'id'                  => $id,
		'title'               => get_the_title( $id ),
		'url'                 => get_permalink( $id ),
		'date'                => get_post_time( 'U', true, $id ),
		'reference'           => affinity_recruitment_text( 'reference', $id ),
		'company_description' => affinity_recruitment_text( 'company_description', $id ),
		'summary'             => affinity_recruitment_text( 'summary', $id ),
		'salary_min'          => (int) affinity_recruitment_field( 'salary_min', $id ),
		'salary_max'          => (int) affinity_recruitment_field( 'salary_max', $id ),
		'salary_period'       => 'day' === affinity_recruitment_field( 'salary_period', $id ) ? 'day' : 'year',
		'responsibilities'    => affinity_recruitment_lines( affinity_recruitment_field( 'responsibilities', $id ) ),
		'requirements'        => affinity_recruitment_lines( affinity_recruitment_field( 'requirements', $id ) ),
		'benefits'            => affinity_recruitment_lines( affinity_recruitment_field( 'benefits', $id ) ),
		'closing_date'        => affinity_recruitment_text( 'closing_date', $id ),
	);

	foreach ( array_keys( affinity_recruitment_job_taxonomies() ) as $taxonomy ) {
		$job[ $taxonomy ] = affinity_recruitment_job_term( $id, $taxonomy );
	}

	return $job;
}

/**
 * Published jobs, newest first.
 *
 * @param int $limit Number of jobs, -1 for all.
 * @return array[]
 */
function affinity_recruitment_get_jobs( $limit = -1 ) {
	$posts = get_posts(
		array(
			'post_type'      => 'job',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	return array_map( 'affinity_recruitment_get_job', $posts );
}

/**
 * Format a salary range, for example "£55,000 to £65,000".
 *
 * @param int $min Minimum.
 * @param int $max Maximum.
 * @return string
 */
function affinity_recruitment_format_salary( $min, $max ) {
	$fmt = function ( $n ) {
		return '£' . number_format_i18n( $n );
	};
	if ( $min && $max && $min !== $max ) {
		/* translators: 1: minimum salary, 2: maximum salary */
		return sprintf( __( '%1$s to %2$s', 'affinity-recruitment' ), $fmt( $min ), $fmt( $max ) );
	}
	$single = $min ? $min : $max;
	return $single ? $fmt( $single ) : '';
}

/**
 * Icon for a sector slug.
 *
 * @param string $sector Sector slug.
 * @return string
 */
function affinity_recruitment_sector_icon( $sector ) {
	$icons = array(
		'marketing' => 'megaphone',
		'creative'  => 'pen',
		'content'   => 'type',
		'digital'   => 'cursor',
		'data'      => 'chart',
	);
	return isset( $icons[ $sector ] ) ? $icons[ $sector ] : 'spark';
}

/**
 * Terms of a job taxonomy that have published jobs, in the order they were created.
 * Locations are alphabetical instead, with Remote last.
 *
 * @param string $taxonomy Taxonomy.
 * @return WP_Term[]
 */
function affinity_recruitment_filter_terms( $taxonomy ) {
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
			'orderby'    => 'location' === $taxonomy ? 'name' : 'term_id',
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	if ( 'location' === $taxonomy ) {
		usort(
			$terms,
			function ( $a, $b ) {
				return ( 'remote' === $a->slug ) - ( 'remote' === $b->slug ) ?: strcasecmp( $a->name, $b->name );
			}
		);
	}
	return $terms;
}

/**
 * Approximate yearly figure for filtering and sorting only. Cards always show the original salary.
 *
 * @param int    $amount Salary or rate.
 * @param string $period year, day or hour.
 * @return int
 */
function affinity_recruitment_annualise( $amount, $period ) {
	$multipliers = array(
		'year' => 1,
		'day'  => 220,
		'hour' => 1650,
	);
	return (int) $amount * ( isset( $multipliers[ $period ] ) ? $multipliers[ $period ] : 1 );
}

/**
 * Closing date for display, for example "4 December 2026".
 *
 * @param string $date Date in Y-m-d or Ymd.
 * @return string
 */
function affinity_recruitment_format_closing( $date ) {
	$timestamp = $date ? strtotime( $date ) : false;
	return $timestamp ? date_i18n( 'j F Y', $timestamp ) : '';
}

/**
 * Site copy shared across templates, stored on the Home page fields.
 *
 * @param string $name Field name.
 * @return string
 */
function affinity_recruitment_copy( $name ) {
	return affinity_recruitment_text( $name, (int) get_option( 'page_on_front' ) );
}

/**
 * The five consultants from the Home page fields, keyed by sector slug, each with the live
 * number of published jobs in their sector and a link to those jobs.
 *
 * @return array<string, array{name: string, sector: string, slug: string, specialism: string, ext: string, count: int, jobs_url: string, anchor: string}>
 */
function affinity_recruitment_consultants() {
	static $consultants = null;
	if ( null !== $consultants ) {
		return $consultants;
	}

	$counts = array();
	foreach ( affinity_recruitment_filter_terms( 'sector' ) as $term ) {
		$counts[ $term->slug ] = (int) $term->count;
	}

	$consultants = array();
	for ( $i = 1; $i <= 5; $i++ ) {
		$name   = affinity_recruitment_copy( "consultant_{$i}_name" );
		$sector = affinity_recruitment_copy( "consultant_{$i}_sector" );
		if ( ! $name || ! $sector ) {
			continue;
		}
		$slug                 = sanitize_title( $sector );
		$consultants[ $slug ] = array(
			'name'       => $name,
			'sector'     => $sector,
			'slug'       => $slug,
			'specialism' => affinity_recruitment_copy( "consultant_{$i}_specialism" ),
			'ext'        => affinity_recruitment_copy( "consultant_{$i}_ext" ),
			'count'      => $counts[ $slug ] ?? 0,
			'jobs_url'   => add_query_arg( 'sector', $slug, get_post_type_archive_link( 'job' ) ),
			'anchor'     => 'consultant-' . $slug,
		);
	}
	return $consultants;
}

/**
 * "6 live roles" for a count, from the Home page fields.
 *
 * @param int $count Number of jobs.
 * @return string
 */
function affinity_recruitment_live_roles_text( $count ) {
	$one      = affinity_recruitment_copy( 'team_live_label_one' );
	$template = 1 === $count && $one ? $one : affinity_recruitment_copy( 'team_live_label' );
	return str_replace( '{count}', number_format_i18n( $count ), $template );
}

/**
 * Location, contract type and work style as one line, for example "London · Permanent · Hybrid".
 * A remote job shows "Remote" once.
 *
 * @param array $job Job from affinity_recruitment_get_job().
 * @return string
 */
function affinity_recruitment_job_meta( $job ) {
	$parts = array( $job['location']['name'], $job['contract_type']['name'] );
	if ( $job['work_style']['name'] !== $job['location']['name'] ) {
		$parts[] = $job['work_style']['name'];
	}
	return implode( ' · ', array_filter( $parts ) );
}

/**
 * Up to $limit other jobs in the same sector, topped up with the newest other jobs.
 *
 * @param array $job   Job from affinity_recruitment_get_job().
 * @param int   $limit Number of jobs.
 * @return array[]
 */
function affinity_recruitment_related_jobs( $job, $limit = 3 ) {
	$args = array(
		'post_type'      => 'job',
		'post_status'    => 'publish',
		'posts_per_page' => $limit,
		'post__not_in'   => array( $job['id'] ),
		'orderby'        => 'date',
		'order'          => 'DESC',
		'fields'         => 'ids',
	);

	$ids = array();
	if ( $job['sector']['slug'] ) {
		$ids = get_posts(
			$args + array(
				'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_tax_query
					array(
						'taxonomy' => 'sector',
						'field'    => 'slug',
						'terms'    => $job['sector']['slug'],
					),
				),
			)
		);
	}

	if ( count( $ids ) < $limit ) {
		$args['posts_per_page'] = $limit - count( $ids );
		$args['post__not_in']   = array_merge( array( $job['id'] ), $ids );
		$ids                    = array_merge( $ids, get_posts( $args ) );
	}

	return array_map( 'affinity_recruitment_get_job', $ids );
}
