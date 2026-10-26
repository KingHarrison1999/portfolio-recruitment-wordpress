<?php
/**
 * Job ticket, as pinned on the noticeboard in previews/preview-c.html. Carries every value
 * the client-side filters need as data attributes.
 *
 * Args:
 * - job:           array from affinity_recruitment_get_job()
 * - class:         optional extra classes, for example the homepage board slot "t1"
 * - note:          optional hand-written note in the corner, for example "closes 4 December"
 * - period_year:   label after a yearly salary, for example "a year"
 * - period_day:    label after a daily rate, for example "a day"
 * - closing_label: optional, for example "Closes {date}". Shows the closing date when set.
 * - heading:       optional heading tag, default h3
 *
 * @package Affinity_Talent
 */

$job     = $args['job'];
$salary  = affinity_recruitment_format_salary( $job['salary_min'], $job['salary_max'] );
$period  = 'day' === $job['salary_period'] ? ( $args['period_day'] ?? '' ) : ( $args['period_year'] ?? '' );
$heading = in_array( $args['heading'] ?? 'h3', array( 'h2', 'h3' ), true ) ? $args['heading'] ?? 'h3' : 'h3';
$closing = affinity_recruitment_format_closing( $job['closing_date'] );
$label   = $args['closing_label'] ?? '';
$note    = $args['note'] ?? '';
$ref     = implode( ' · ', array_filter( array( $job['reference'], $job['sector']['name'] ) ) );

// Day rates get a dashed edge, the job closing soonest a pink fill.
$classes = trim( 'job ticket ' . ( 'day' === $job['salary_period'] ? 'day ' : '' ) . ( $note ? 'hot ' : '' ) . ( $args['class'] ?? '' ) );

$data = array(
	'date'          => $job['date'],
	'salary'        => $job['salary_max'],
	'period'        => $job['salary_period'],
	'annual-min'    => affinity_recruitment_annualise( $job['salary_min'], $job['salary_period'] ),
	'annual-max'    => affinity_recruitment_annualise( $job['salary_max'] ? $job['salary_max'] : $job['salary_min'], $job['salary_period'] ),
	'closing'       => $job['closing_date'] ? gmdate( 'Ymd', strtotime( $job['closing_date'] ) ) : '',
	'sector'        => $job['sector']['slug'],
	'location'      => $job['location']['slug'],
	'contract-type' => $job['contract_type']['slug'],
	'work-style'    => $job['work_style']['slug'],
	'text'          => strtolower( $job['title'] . ' ' . $job['summary'] . ' ' . $job['company_description'] ),
);
?>
<article class="<?php echo esc_attr( $classes ); ?>"<?php foreach ( $data as $key => $value ) { printf( ' data-%s="%s"', esc_attr( $key ), esc_attr( $value ) ); } ?>>
	<?php if ( $ref ) : ?>
		<p class="ref"><?php echo esc_html( $ref ); ?></p>
	<?php endif; ?>
	<?php if ( $note ) : ?>
		<p class="note"><?php echo esc_html( $note ); ?></p>
	<?php endif; ?>
	<<?php echo esc_html( $heading ); ?> class="job-title"><a href="<?php echo esc_url( $job['url'] ); ?>"><?php echo esc_html( $job['title'] ); ?></a></<?php echo esc_html( $heading ); ?>>
	<?php if ( $job['company_description'] ) : ?>
		<p class="co"><?php echo esc_html( $job['company_description'] ); ?></p>
	<?php endif; ?>
	<?php if ( $salary ) : ?>
		<p class="pay"><?php echo esc_html( $salary ); ?><?php if ( $period ) : ?> <small><?php echo esc_html( $period ); ?></small><?php endif; ?></p>
	<?php endif; ?>
	<p class="meta"><?php echo esc_html( affinity_recruitment_job_meta( $job ) ); ?></p>
	<?php if ( $label && $closing ) : ?>
		<p class="closes"><?php echo esc_html( str_replace( '{date}', $closing, $label ) ); ?></p>
	<?php endif; ?>
</article>
