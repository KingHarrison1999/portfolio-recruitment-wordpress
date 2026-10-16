<?php
/**
 * ACF field groups, registered in PHP. Free ACF features only.
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Key for a job field. Shared with the seed script.
 *
 * @param string $name Field name.
 * @return string
 */
function affinity_recruitment_job_field_key( $name ) {
	return 'field_at_job_' . $name;
}

/**
 * Key for a page field. Shared with the seed script.
 *
 * @param string $page Page slug.
 * @param string $name Field name.
 * @return string
 */
function affinity_recruitment_page_field_key( $page, $name ) {
	return 'field_at_' . str_replace( '-', '_', $page ) . '_' . $name;
}

function affinity_recruitment_register_job_fields() {
	$list = __( 'One item per line.', 'affinity-recruitment' );

	$fields = array(
		array(
			'name'     => 'salary_min',
			'label'    => __( 'Salary minimum (GBP)', 'affinity-recruitment' ),
			'type'     => 'number',
			'required' => 1,
			'min'      => 0,
			'wrapper'  => array( 'width' => '33' ),
		),
		array(
			'name'     => 'salary_max',
			'label'    => __( 'Salary maximum (GBP)', 'affinity-recruitment' ),
			'type'     => 'number',
			'required' => 1,
			'min'      => 0,
			'wrapper'  => array( 'width' => '33' ),
		),
		array(
			'name'          => 'salary_period',
			'label'         => __( 'Salary period', 'affinity-recruitment' ),
			'type'          => 'select',
			'required'      => 1,
			'choices'       => array(
				'year' => __( 'Per year', 'affinity-recruitment' ),
				'day'  => __( 'Per day', 'affinity-recruitment' ),
			),
			'default_value' => 'year',
			'return_format' => 'value',
			'wrapper'       => array( 'width' => '34' ),
		),
		array(
			'name'         => 'company_description',
			'label'        => __( 'Company description', 'affinity-recruitment' ),
			'type'         => 'text',
			'instructions' => __( 'Anonymous, for example "A fast-growing London fintech". Never a real company name.', 'affinity-recruitment' ),
		),
		array(
			'name'     => 'summary',
			'label'    => __( 'Summary', 'affinity-recruitment' ),
			'type'     => 'textarea',
			'rows'     => 3,
			'required' => 1,
		),
		array(
			'name'         => 'responsibilities',
			'label'        => __( 'Responsibilities', 'affinity-recruitment' ),
			'type'         => 'textarea',
			'instructions' => $list,
			'rows'         => 6,
			'new_lines'    => '',
		),
		array(
			'name'         => 'requirements',
			'label'        => __( 'Requirements', 'affinity-recruitment' ),
			'type'         => 'textarea',
			'instructions' => $list,
			'rows'         => 6,
			'new_lines'    => '',
		),
		array(
			'name'         => 'benefits',
			'label'        => __( 'Benefits', 'affinity-recruitment' ),
			'type'         => 'textarea',
			'instructions' => $list,
			'rows'         => 5,
			'new_lines'    => '',
		),
		array(
			'name'           => 'closing_date',
			'label'          => __( 'Closing date', 'affinity-recruitment' ),
			'type'           => 'date_picker',
			'display_format' => 'j F Y',
			'return_format'  => 'Y-m-d',
			'first_day'      => 1,
			'wrapper'        => array( 'width' => '50' ),
		),
		array(
			'name'         => 'reference',
			'label'        => __( 'Reference number', 'affinity-recruitment' ),
			'type'         => 'text',
			'instructions' => __( 'For example AT-1042.', 'affinity-recruitment' ),
			'required'     => 1,
			'wrapper'      => array( 'width' => '50' ),
		),
	);

	foreach ( $fields as &$field ) {
		$field['key'] = affinity_recruitment_job_field_key( $field['name'] );
	}
	unset( $field );

	acf_add_local_field_group(
		array(
			'key'        => 'group_at_job',
			'title'      => __( 'Job details', 'affinity-recruitment' ),
			'fields'     => $fields,
			'location'   => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'job',
					),
				),
			),
			'position'   => 'acf_after_title',
			'menu_order' => 0,
		)
	);
}

function affinity_recruitment_register_page_fields() {
	foreach ( affinity_recruitment_page_fields() as $slug => $page ) {
		$post = get_page_by_path( $slug );
		if ( ! $post ) {
			continue; // Created by the seed script; the group appears once the page exists.
		}

		$fields = array();
		foreach ( $page['tabs'] as $tab => $tab_fields ) {
			$fields[] = array(
				'key'   => affinity_recruitment_page_field_key( $slug, 'tab_' . sanitize_key( $tab ) ),
				'label' => $tab,
				'name'  => '',
				'type'  => 'tab',
			);
			foreach ( $tab_fields as $field ) {
				$fields[] = array(
					'key'       => affinity_recruitment_page_field_key( $slug, $field[0] ),
					'name'      => $field[0],
					'label'     => $field[1],
					'type'      => $field[2],
					'rows'      => 'textarea' === $field[2] ? 3 : null,
					'new_lines' => '',
				);
			}
		}

		acf_add_local_field_group(
			array(
				'key'            => 'group_at_page_' . str_replace( '-', '_', $slug ),
				/* translators: %s: page title */
				'title'          => sprintf( __( '%s page copy', 'affinity-recruitment' ), $page['title'] ),
				'fields'         => $fields,
				'location'       => array(
					array(
						array(
							'param'    => 'page',
							'operator' => '==',
							'value'    => (string) $post->ID,
						),
					),
				),
				'hide_on_screen' => array( 'the_content' ),
			)
		);
	}
}

add_action(
	'acf/init',
	function () {
		affinity_recruitment_register_job_fields();
		affinity_recruitment_register_page_fields();
	}
);
