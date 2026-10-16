<?php
/**
 * Job card. Carries every value the client-side filters need as data attributes.
 *
 * Args:
 * - job:           array from affinity_recruitment_get_job()
 * - index:         position in the grid, used to cycle avatar colours
 * - period_year:   label after a yearly salary, for example "a year"
 * - period_day:    label after a daily rate, for example "a day"
 * - closing_label: optional, for example "Closes {date}". Shows the closing date when set.
 * - heading:       optional heading tag, default h3
 *
 * @package Affinity_Talent
 */

$job = $args['job'];

// Same colour sequence as the preview: pink, mint, peach, mint, pink, peach.
$avatars = array( 'a1', 'a2', 'a3', 'a2', 'a1', 'a3' );
$avatar  = $avatars[ (int) ( $args['index'] ?? 0 ) % count( $avatars ) ];
$salary  = affinity_recruitment_format_salary( $job['salary_min'], $job['salary_max'] );
$period  = 'day' === $job['salary_period'] ? ( $args['period_day'] ?? '' ) : ( $args['period_year'] ?? '' );
$heading = in_array( $args['heading'] ?? 'h3', array( 'h2', 'h3' ), true ) ? $args['heading'] ?? 'h3' : 'h3';
$closing = affinity_recruitment_format_closing( $job['closing_date'] );
$label   = $args['closing_label'] ?? '';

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
<article class="job"<?php foreach ( $data as $key => $value ) { printf( ' data-%s="%s"', esc_attr( $key ), esc_attr( $value ) ); } ?>>
	<div class="job-top">
		<span class="avatar <?php echo esc_attr( $avatar ); ?>" aria-hidden="true"><?php affinity_recruitment_icon( affinity_recruitment_sector_icon( $job['sector']['slug'] ) ); ?></span>
	</div>
	<div>
		<<?php echo esc_html( $heading ); ?> class="job-title"><a href="<?php echo esc_url( $job['url'] ); ?>"><?php echo esc_html( $job['title'] ); ?></a></<?php echo esc_html( $heading ); ?>>
		<?php if ( $job['company_description'] ) : ?>
			<p class="company"><?php echo esc_html( $job['company_description'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( $salary ) : ?>
		<p class="salary"><?php echo esc_html( $salary ); ?><?php if ( $period ) : ?> <small><?php echo esc_html( $period ); ?></small><?php endif; ?></p>
	<?php endif; ?>
	<div class="pills">
		<?php if ( $job['location']['name'] ) : ?>
			<span class="pill loc"><?php affinity_recruitment_icon( 'pin' ); ?><?php echo esc_html( $job['location']['name'] ); ?></span>
		<?php endif; ?>
		<?php if ( $job['contract_type']['name'] ) : ?>
			<span class="pill ct"><?php echo esc_html( $job['contract_type']['name'] ); ?></span>
		<?php endif; ?>
		<?php if ( $job['work_style']['name'] ) : ?>
			<span class="pill ws"><?php echo esc_html( $job['work_style']['name'] ); ?></span>
		<?php endif; ?>
	</div>
	<?php if ( $label && $closing ) : ?>
		<p class="closing"><?php affinity_recruitment_icon( 'calendar' ); ?><?php echo esc_html( str_replace( '{date}', $closing, $label ) ); ?></p>
	<?php endif; ?>
</article>
