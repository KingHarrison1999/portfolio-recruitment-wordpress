<?php
/**
 * Job post type and its taxonomies.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function affinity_recruitment_register_job_post_type() {
	register_post_type(
		'job',
		array(
			'labels'       => array(
				'name'               => __( 'Jobs', 'affinity-recruitment' ),
				'singular_name'      => __( 'Job', 'affinity-recruitment' ),
				'add_new_item'       => __( 'Add new job', 'affinity-recruitment' ),
				'edit_item'          => __( 'Edit job', 'affinity-recruitment' ),
				'new_item'           => __( 'New job', 'affinity-recruitment' ),
				'view_item'          => __( 'View job', 'affinity-recruitment' ),
				'search_items'       => __( 'Search jobs', 'affinity-recruitment' ),
				'not_found'          => __( 'No jobs found', 'affinity-recruitment' ),
				'not_found_in_trash' => __( 'No jobs found in bin', 'affinity-recruitment' ),
				'all_items'          => __( 'All jobs', 'affinity-recruitment' ),
				'menu_name'          => __( 'Jobs', 'affinity-recruitment' ),
			),
			'public'       => true,
			'has_archive'  => 'jobs',
			'rewrite'      => array(
				'slug'       => 'jobs',
				'with_front' => false,
			),
			'supports'     => array( 'title', 'editor' ),
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-id-alt',
		)
	);
}
add_action( 'init', 'affinity_recruitment_register_job_post_type' );

/**
 * Taxonomy slugs and labels, also used by the seed script.
 *
 * @return array<string, array{0: string, 1: string}> Taxonomy => [plural, singular].
 */
function affinity_recruitment_job_taxonomies() {
	return array(
		'sector'        => array( __( 'Sectors', 'affinity-recruitment' ), __( 'Sector', 'affinity-recruitment' ) ),
		'location'      => array( __( 'Locations', 'affinity-recruitment' ), __( 'Location', 'affinity-recruitment' ) ),
		'contract_type' => array( __( 'Contract types', 'affinity-recruitment' ), __( 'Contract type', 'affinity-recruitment' ) ),
		'work_style'    => array( __( 'Work styles', 'affinity-recruitment' ), __( 'Work style', 'affinity-recruitment' ) ),
	);
}

function affinity_recruitment_register_job_taxonomies() {
	foreach ( affinity_recruitment_job_taxonomies() as $taxonomy => $names ) {
		register_taxonomy(
			$taxonomy,
			'job',
			array(
				'labels'             => array(
					'name'          => $names[0],
					'singular_name' => $names[1],
					'all_items'     => $names[0],
					'edit_item'     => $names[1],
					'add_new_item'  => $names[1],
				),
				'public'             => true,
				'publicly_queryable' => false, // No archive pages.
				'rewrite'            => false,
				'query_var'          => false,
				'hierarchical'       => true,  // Checkbox UI in the editor.
				'show_ui'            => true,
				'show_admin_column'  => true,
				'show_in_rest'       => true,
			)
		);
	}
}
add_action( 'init', 'affinity_recruitment_register_job_taxonomies' );
