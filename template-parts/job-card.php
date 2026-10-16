<?php
/**
 * Job card.
 *
 * Args:
 * - job:          array from affinity_recruitment_get_job()
 * - index:        position in the grid, used to cycle avatar colours
 * - period_year:  label after a yearly salary, for example "a year"
 * - period_day:   label after a daily rate, for example "a day"
 *
 * @package Affinity_Talent
 */

$job = $args['job'];

// Same colour sequence as the preview: pink, mint, peach, mint, pink, peach.
$avatars = array( 'a1', 'a2', 'a3', 'a2', 'a1', 'a3' );
$avatar  = $avatars[ (int) ( $args['index'] ?? 0 ) % count( $avatars ) ];
$salary  = affinity_recruitment_format_salary( $job['salary_min'], $job['salary_max'] );
$period  = 'day' === $job['salary_period'] ? ( $args['period_day'] ?? '' ) : ( $args['period_year'] ?? '' );
?>
<article class="job" data-date="<?php echo esc_attr( $job['date'] ); ?>" data-salary="<?php echo esc_attr( $job['salary_max'] ); ?>" data-period="<?php echo esc_attr( $job['salary_period'] ); ?>">
	<div class="job-top">
		<span class="avatar <?php echo esc_attr( $avatar ); ?>" aria-hidden="true"><?php affinity_recruitment_icon( affinity_recruitment_sector_icon( $job['sector']['slug'] ) ); ?></span>
	</div>
	<div>
		<h3><a href="<?php echo esc_url( $job['url'] ); ?>"><?php echo esc_html( $job['title'] ); ?></a></h3>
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
</article>
