<?php
/**
 * Homepage. Matches previews/preview-c.html, with the consultants, testimonial, process and
 * visit sections described in DESIGN.md. Copy comes from the Home page fields in inc/page-fields.php;
 * job counts, the board and the pinned job come from the live jobs.
 *
 * @package Affinity_Talent
 */

get_header();

$home_id = (int) get_queried_object_id();
if ( ! $home_id ) {
	$home_id = (int) get_option( 'page_on_front' );
}

$f = function ( $name ) use ( $home_id ) {
	return affinity_recruitment_text( $name, $home_id );
};

$jobs_url    = get_post_type_archive_link( 'job' );
$contact_url = affinity_recruitment_page_url( 'contact' );
$all_jobs    = affinity_recruitment_get_jobs();
$total       = count( $all_jobs );

// Pinned job: the reference named in the fields, or the newest job. The board shows the next six.
$pinned = null;
foreach ( $all_jobs as $job ) {
	if ( $job['reference'] === $f( 'pinned_reference' ) ) {
		$pinned = $job;
	}
}
$pinned = $pinned ? $pinned : ( $all_jobs[0] ?? null );
$board  = array_slice(
	array_values(
		array_filter(
			$all_jobs,
			function ( $job ) use ( $pinned ) {
				return ! $pinned || $job['id'] !== $pinned['id'];
			}
		)
	),
	0,
	6
);

// The board job closing soonest gets the pink ticket and a hand-written closing date.
$soonest = null;
foreach ( $board as $job ) {
	if ( $job['closing_date'] && ( ! $soonest || strtotime( $job['closing_date'] ) < strtotime( $soonest['closing_date'] ) ) ) {
		$soonest = $job;
	}
}

// "£95k to £110k" for yearly salaries, "£350 to £425 a day" for day rates.
$short_salary = function ( $job ) use ( $f ) {
	if ( 'day' === $job['salary_period'] ) {
		return trim( affinity_recruitment_format_salary( $job['salary_min'], $job['salary_max'] ) . ' ' . $f( 'salary_day_label' ) );
	}
	$k = function ( $n ) {
		return '£' . round( $n / 1000 ) . 'k';
	};
	return $job['salary_min'] && $job['salary_max'] && $job['salary_min'] !== $job['salary_max']
		/* translators: 1: minimum salary, 2: maximum salary */
		? sprintf( __( '%1$s to %2$s', 'affinity-recruitment' ), $k( $job['salary_min'] ), $k( $job['salary_max'] ) )
		: $k( $job['salary_min'] ? $job['salary_min'] : $job['salary_max'] );
};

$headline  = $f( 'hero_headline' );
$highlight = $f( 'hero_highlight' );
$hl_pos    = ( $headline && $highlight ) ? strrpos( $headline, $highlight ) : false;

$figures = array();
for ( $i = 2; $i <= 4; $i++ ) {
	if ( $f( "stat_{$i}_figure" ) || $f( "stat_{$i}_label" ) ) {
		$figures[] = array( $f( "stat_{$i}_figure" ), $f( "stat_{$i}_label" ) );
	}
}

$steps = array();
for ( $i = 1; $i <= 4; $i++ ) {
	if ( $f( "process_{$i}_title" ) || $f( "process_{$i}_text" ) ) {
		$steps[] = array( $f( "process_{$i}_when" ), $f( "process_{$i}_title" ), $f( "process_{$i}_text" ) );
	}
}

$contact_page = get_page_by_path( 'contact' );
$contact      = function ( $name ) use ( $contact_page ) {
	return $contact_page ? affinity_recruitment_text( $name, $contact_page->ID ) : '';
};
?>

<main id="main">
	<section class="hero hero-home">
		<div class="wrap">
			<div>
				<?php if ( $headline ) : ?>
					<h1>
						<?php if ( $f( 'hero_kicker' ) ) : ?>
							<span class="small"><?php echo esc_html( $f( 'hero_kicker' ) ); ?></span>
						<?php endif; ?>
						<?php
						if ( false === $hl_pos ) {
							echo esc_html( $headline );
						} else {
							echo esc_html( substr( $headline, 0, $hl_pos ) );
							echo '<span class="pink">' . esc_html( $highlight ) . '</span>';
							echo esc_html( substr( $headline, $hl_pos + strlen( $highlight ) ) );
						}
						?>
					</h1>
				<?php endif; ?>

				<?php if ( $f( 'hero_subline' ) ) : ?>
					<p class="lede"><?php echo esc_html( $f( 'hero_subline' ) ); ?></p>
				<?php endif; ?>

				<form class="search" role="search" action="<?php echo esc_url( $jobs_url ); ?>" method="get">
					<label class="field">
						<?php affinity_recruitment_icon( 'search' ); ?>
						<?php if ( $f( 'search_keyword_label' ) ) : ?><span class="sr-only"><?php echo esc_html( $f( 'search_keyword_label' ) ); ?></span><?php endif; ?>
						<input type="search" name="q" placeholder="<?php echo esc_attr( $f( 'search_keyword_placeholder' ) ); ?>">
					</label>
					<label class="field">
						<?php affinity_recruitment_icon( 'pin' ); ?>
						<?php if ( $f( 'search_location_label' ) ) : ?><span class="sr-only"><?php echo esc_html( $f( 'search_location_label' ) ); ?></span><?php endif; ?>
						<input type="text" name="where" placeholder="<?php echo esc_attr( $f( 'search_location_placeholder' ) ); ?>">
					</label>
					<button class="btn btn-pink" type="submit"><?php echo esc_html( $f( 'search_button' ) ); ?></button>
				</form>

				<p class="quick">
					<?php foreach ( affinity_recruitment_filter_terms( 'sector' ) as $term ) : ?>
						<a href="<?php echo esc_url( add_query_arg( 'sector', $term->slug, $jobs_url ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
					<?php endforeach; ?>
					<?php if ( $f( 'quick_remote_label' ) ) : ?>
						<a href="<?php echo esc_url( add_query_arg( 'work_style', 'remote', $jobs_url ) ); ?>"><?php echo esc_html( $f( 'quick_remote_label' ) ); ?></a>
					<?php endif; ?>
				</p>
			</div>

			<?php if ( $pinned ) : ?>
				<aside class="pinned"<?php echo $f( 'pinned_heading' ) ? ' aria-labelledby="pinned-heading"' : ''; ?>>
					<?php if ( $f( 'pinned_annotation' ) ) : ?>
						<span class="anno" aria-hidden="true"><?php echo esc_html( $f( 'pinned_annotation' ) ); ?><svg viewBox="0 0 70 40" fill="none" focusable="false"><path d="M4 6c18 2 40 10 58 28m0 0-12-2m12 2-2-12" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
					<?php endif; ?>
					<?php if ( $f( 'pinned_heading' ) ) : ?>
						<h2 id="pinned-heading"><?php echo esc_html( $f( 'pinned_heading' ) ); ?></h2>
					<?php endif; ?>
					<p class="big"><?php echo esc_html( $pinned['title'] . ', ' . $short_salary( $pinned ) ); ?></p>
					<p>
						<?php
						$place = trim( $pinned['location']['name'] . ( $pinned['work_style']['name'] && $pinned['work_style']['name'] !== $pinned['location']['name'] ? ', ' . strtolower( $pinned['work_style']['name'] ) : '' ) );
						echo esc_html( implode( '. ', array_filter( array( $pinned['company_description'], $place ) ) ) . '.' );
						if ( $pinned['reference'] && affinity_recruitment_copy( 'job_reference_label' ) ) {
							echo ' <span class="nowrap">' . esc_html( str_replace( '{ref}', $pinned['reference'], affinity_recruitment_copy( 'job_reference_label' ) ) ) . '.</span>';
						}
						?>
					</p>
					<?php if ( $f( 'pinned_link' ) ) : ?>
						<p class="read"><a href="<?php echo esc_url( $pinned['url'] ); ?>"><?php echo esc_html( $f( 'pinned_link' ) ); ?><span class="sr-only">: <?php echo esc_html( $pinned['title'] ); ?></span></a></p>
					<?php endif; ?>
				</aside>
			<?php endif; ?>
		</div>
	</section>

	<section class="board" aria-labelledby="board-heading">
		<div class="wrap">
			<div class="board-head">
				<h2 id="board-heading"><?php echo esc_html( $f( 'jobs_heading' ) ); ?><svg viewBox="0 0 40 40" fill="none" aria-hidden="true" focusable="false"><path d="M20 4v8M20 28v8M4 20h8M28 20h8M9 9l5 5M26 26l5 5M31 9l-5 5M14 26l-5 5" stroke="#FF7AB6" stroke-width="3.5" stroke-linecap="round"/></svg></h2>
				<?php if ( $f( 'jobs_link' ) ) : ?>
					<a href="<?php echo esc_url( $jobs_url ); ?>"><?php echo esc_html( str_replace( '{count}', number_format_i18n( $total ), $f( 'jobs_link' ) ) ); ?></a>
				<?php endif; ?>
			</div>
			<div class="tickets">
				<?php
				foreach ( $board as $index => $job ) {
					$note = $soonest && $job['id'] === $soonest['id'] && $f( 'board_closing_label' )
						? str_replace( '{date}', date_i18n( 'j F', strtotime( $job['closing_date'] ) ), $f( 'board_closing_label' ) )
						: '';
					get_template_part(
						'template-parts/job-card',
						null,
						array(
							'job'         => $job,
							'class'       => 't' . ( $index + 1 ),
							'note'        => $note,
							'period_year' => $f( 'salary_year_label' ),
							'period_day'  => $f( 'salary_day_label' ),
						)
					);
				}
				?>
			</div>
		</div>
	</section>

	<?php if ( $f( 'stat_1_figure' ) || $figures ) : ?>
		<section class="proof" aria-label="<?php echo esc_attr( $f( 'proof_label' ) ); ?>">
			<div class="wrap">
				<div>
					<?php if ( $f( 'stat_1_figure' ) ) : ?>
						<p class="huge count"><?php echo esc_html( $f( 'stat_1_figure' ) ); ?></p>
					<?php endif; ?>
					<?php if ( $f( 'stat_1_label' ) ) : ?>
						<p><?php echo esc_html( $f( 'stat_1_label' ) ); ?></p>
					<?php endif; ?>
				</div>
				<div>
					<?php if ( $figures ) : ?>
						<ul>
							<?php foreach ( $figures as $figure ) : ?>
								<li><b class="count"><?php echo esc_html( $figure[0] ); ?></b><span><?php echo esc_html( $figure[1] ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( $f( 'proof_quote' ) ) : ?>
						<blockquote><p>"<?php echo esc_html( $f( 'proof_quote' ) ); ?>"</p><?php if ( $f( 'proof_cite' ) ) : ?><cite><?php echo esc_html( $f( 'proof_cite' ) ); ?></cite><?php endif; ?></blockquote>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $consultants = affinity_recruitment_consultants(); ?>
	<?php if ( $consultants ) : ?>
		<section class="team" id="team" aria-labelledby="team-heading">
			<div class="wrap">
				<div class="team-head">
					<div>
						<?php if ( $f( 'team_eyebrow' ) ) : ?>
							<p class="eyebrow"><?php echo esc_html( $f( 'team_eyebrow' ) ); ?></p>
						<?php endif; ?>
						<h2 id="team-heading"><?php echo esc_html( $f( 'team_heading' ) ); ?></h2>
					</div>
					<div>
						<?php if ( $f( 'team_intro' ) ) : ?>
							<p><?php echo esc_html( $f( 'team_intro' ) ); ?></p>
						<?php endif; ?>
						<?php if ( $f( 'founder_name' ) ) : ?>
							<p class="sig">
								<svg viewBox="0 0 120 40" fill="none" aria-hidden="true" focusable="false"><path d="M4 28c8-14 14-22 18-18s-8 18-2 18 10-16 16-14-2 12 4 12 8-10 14-10 2 8 8 8 10-6 16-8 14 2 34-4" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
								<span><b><?php echo esc_html( $f( 'founder_name' ) ); ?></b><?php if ( $f( 'founder_role' ) ) : ?><br><?php echo esc_html( $f( 'founder_role' ) ); ?><?php endif; ?></span>
							</p>
						<?php endif; ?>
					</div>
				</div>
				<ul class="people">
					<?php foreach ( $consultants as $person ) : ?>
						<li id="<?php echo esc_attr( $person['anchor'] ); ?>">
							<?php affinity_recruitment_portrait( $person['slug'] ); ?>
							<span class="area"><?php echo esc_html( $person['sector'] ); ?></span>
							<h3><?php echo esc_html( $person['name'] ); ?></h3>
							<p><?php echo esc_html( $person['specialism'] ); ?><?php if ( $person['ext'] && $f( 'team_ext_label' ) ) : ?> <span class="nowrap"><?php echo esc_html( str_replace( '{ext}', $person['ext'], $f( 'team_ext_label' ) ) ); ?></span><?php endif; ?></p>
							<a class="live" href="<?php echo esc_url( $person['jobs_url'] ); ?>"><?php echo esc_html( affinity_recruitment_live_roles_text( $person['count'] ) ); ?><span class="sr-only"> (<?php echo esc_html( $person['sector'] ); ?>)</span></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/testimonial', null, array( 'heading_id' => 'quote-heading' ) ); ?>

	<?php if ( $steps ) : ?>
		<section class="week" aria-labelledby="week-heading">
			<div class="wrap">
				<?php if ( $f( 'process_eyebrow' ) ) : ?>
					<p class="eyebrow"><?php echo esc_html( $f( 'process_eyebrow' ) ); ?></p>
				<?php endif; ?>
				<h2 id="week-heading"><?php echo esc_html( $f( 'process_heading' ) ); ?></h2>
				<?php if ( $f( 'process_intro' ) ) : ?>
					<p class="week-intro"><?php echo esc_html( $f( 'process_intro' ) ); ?></p>
				<?php endif; ?>
				<?php // role="list" keeps list semantics in Safari, which drops them with list-style: none. ?>
				<ol class="days" role="list">
					<?php foreach ( $steps as $step ) : ?>
						<li>
							<?php if ( $step[0] ) : ?><span class="when"><?php echo esc_html( $step[0] ); ?></span><?php endif; ?>
							<h3><?php echo esc_html( $step[1] ); ?></h3>
							<p><?php echo esc_html( $step[2] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $f( 'visit_heading' ) ) : ?>
		<section class="visit" aria-labelledby="visit-heading">
			<div class="wrap">
				<div>
					<?php if ( $f( 'visit_eyebrow' ) ) : ?>
						<p class="eyebrow"><?php echo esc_html( $f( 'visit_eyebrow' ) ); ?></p>
					<?php endif; ?>
					<h2 id="visit-heading"><?php echo esc_html( $f( 'visit_heading' ) ); ?></h2>
					<?php $address = affinity_recruitment_lines( $contact( 'office_address' ) ); ?>
					<?php if ( $address ) : ?>
						<address><?php echo implode( '<br>', array_map( 'esc_html', $address ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each line escaped. ?></address>
					<?php endif; ?>
					<?php if ( $contact( 'office_directions' ) ) : ?>
						<p><?php echo esc_html( $contact( 'office_directions' ) ); ?></p>
					<?php endif; ?>
					<?php $hours = affinity_recruitment_lines( $contact( 'hours' ) ); ?>
					<?php if ( $hours ) : ?>
						<ul class="hours">
							<?php foreach ( $hours as $line ) : ?>
								<li><?php echo esc_html( $line ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<?php get_template_part( 'template-parts/office-map' ); ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="two">
		<div class="wrap">
			<div>
				<h2><?php echo esc_html( $f( 'candidate_heading' ) ); ?></h2>
				<p><?php echo esc_html( $f( 'candidate_text' ) ); ?></p>
				<?php if ( $f( 'candidate_button' ) ) : ?>
					<a class="btn btn-pink" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $f( 'candidate_button' ) ); ?></a>
				<?php endif; ?>
			</div>
			<div class="rule" aria-hidden="true"></div>
			<div>
				<h2><?php echo esc_html( $f( 'employer_heading' ) ); ?></h2>
				<p><?php echo esc_html( $f( 'employer_text' ) ); ?></p>
				<?php if ( $f( 'employer_button' ) ) : ?>
					<a class="btn btn-teal" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $f( 'employer_button' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
