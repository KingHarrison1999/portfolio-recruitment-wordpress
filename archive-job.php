<?php
/**
 * Jobs listing at /jobs/. Every job is rendered here so the page works as a static export;
 * assets/js/jobs-filter.js filters and sorts the cards in the browser.
 * Copy comes from the "Jobs page" and "Job filters" tabs of the Home page fields.
 *
 * @package Affinity_Talent
 */

get_header();

$c = 'affinity_recruitment_copy';

$jobs        = affinity_recruitment_get_jobs();
$total       = count( $jobs );
$contact_url = affinity_recruitment_page_url( 'contact' );

// Salary slider bounds in yearly pounds, the same as the homepage filter panel.
$salary_floor   = 20000;
$salary_ceiling = 100000;

$results_text = str_replace( array( '{shown}', '{total}' ), array( number_format_i18n( $total ), number_format_i18n( $total ) ), $c( 'results_text' ) );

$count_text = function ( $one, $many, $count ) use ( $c ) {
	$template = 1 === $count && $c( $one ) ? $c( $one ) : $c( $many );
	return str_replace( '{count}', number_format_i18n( $count ), $template );
};

$chip_groups = array(
	'sector'        => 'filters_sector_label',
	'contract_type' => 'filters_contract_label',
	'work_style'    => 'filters_work_style_label',
);
?>

<main id="main" class="jobs-page">
	<section class="hero hero-small">
		<div class="wrap">
			<?php if ( $c( 'jobs_page_heading' ) ) : ?>
				<h1>
					<?php if ( $c( 'jobs_page_tagline' ) ) : ?>
						<span class="small"><?php echo esc_html( $c( 'jobs_page_tagline' ) ); ?></span>
					<?php endif; ?>
					<?php echo esc_html( $c( 'jobs_page_heading' ) ); ?>
				</h1>
			<?php endif; ?>
			<?php if ( $c( 'jobs_page_intro' ) ) : ?>
				<p class="lede"><?php echo esc_html( $c( 'jobs_page_intro' ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section jobs-listing">
		<div class="wrap">
			<div class="jobs-layout">
				<aside class="jobs-aside" aria-label="<?php echo esc_attr( $c( 'filters_title' ) ); ?>">
					<button class="filters-toggle" type="button" aria-expanded="false" aria-controls="jobs-filters">
						<span class="f"><?php affinity_recruitment_icon( 'sliders' ); ?><?php echo esc_html( $c( 'filters_title' ) ); ?></span>
						<span class="count" data-one="<?php echo esc_attr( $c( 'filters_count_one' ) ); ?>" data-many="<?php echo esc_attr( $c( 'filters_count' ) ); ?>"><?php echo esc_html( $count_text( 'filters_count_one', 'filters_count', $total ) ); ?></span>
					</button>

					<div class="filters jobs-filters" id="jobs-filters">
						<form id="jobs-filter-form" role="search" data-floor="<?php echo esc_attr( $salary_floor ); ?>" data-ceiling="<?php echo esc_attr( $salary_ceiling ); ?>">
							<div class="filters-head">
								<h2 class="f"><?php affinity_recruitment_icon( 'sliders' ); ?><?php echo esc_html( $c( 'filters_title' ) ); ?></h2>
								<span class="count" data-one="<?php echo esc_attr( $c( 'filters_count_one' ) ); ?>" data-many="<?php echo esc_attr( $c( 'filters_count' ) ); ?>"><?php echo esc_html( $count_text( 'filters_count_one', 'filters_count', $total ) ); ?></span>
							</div>

							<div class="fbox">
								<?php if ( $c( 'filters_keyword_label' ) ) : ?>
									<label class="flabel" for="jobs-kw"><?php echo esc_html( $c( 'filters_keyword_label' ) ); ?></label>
								<?php endif; ?>
								<input id="jobs-kw" class="kw" type="search" name="q" placeholder="<?php echo esc_attr( $c( 'filters_keyword_placeholder' ) ); ?>">
							</div>

							<?php
							foreach ( array( 'sector', 'location', 'contract_type', 'work_style' ) as $taxonomy ) :
								$terms = affinity_recruitment_filter_terms( $taxonomy );
								if ( ! $terms ) {
									continue;
								}

								if ( 'location' === $taxonomy ) :
									?>
									<div class="fbox">
										<?php if ( $c( 'filters_location_label' ) ) : ?>
											<label class="flabel" for="jobs-loc"><?php echo esc_html( $c( 'filters_location_label' ) ); ?></label>
										<?php endif; ?>
										<select id="jobs-loc" class="sel" name="location">
											<option value=""><?php echo esc_html( $c( 'filters_location_any' ) ); ?></option>
											<?php foreach ( $terms as $term ) : ?>
												<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<?php
									continue;
								endif;
								?>
								<fieldset class="fbox">
									<?php if ( $c( $chip_groups[ $taxonomy ] ) ) : ?>
										<legend><?php echo esc_html( $c( $chip_groups[ $taxonomy ] ) ); ?></legend>
									<?php endif; ?>
									<div class="inner chips">
										<?php foreach ( $terms as $term ) : ?>
											<label><input type="checkbox" name="<?php echo esc_attr( $taxonomy ); ?>[]" value="<?php echo esc_attr( $term->slug ); ?>"><span><?php echo esc_html( $term->name ); ?></span></label>
										<?php endforeach; ?>
									</div>
								</fieldset>
							<?php endforeach; ?>

							<div class="fbox">
								<?php if ( $c( 'filters_salary_label' ) ) : ?>
									<p class="flabel" id="jobs-sal"><?php echo esc_html( $c( 'filters_salary_label' ) ); ?></p>
								<?php endif; ?>
								<div class="range" role="group" aria-labelledby="jobs-sal">
									<span class="track"></span><span class="fill"></span>
									<input type="range" name="salary_min" min="<?php echo esc_attr( $salary_floor ); ?>" max="<?php echo esc_attr( $salary_ceiling ); ?>" step="1000" value="<?php echo esc_attr( $salary_floor ); ?>" aria-label="<?php echo esc_attr( $c( 'filters_salary_min_label' ) ); ?>">
									<input type="range" name="salary_max" min="<?php echo esc_attr( $salary_floor ); ?>" max="<?php echo esc_attr( $salary_ceiling ); ?>" step="1000" value="<?php echo esc_attr( $salary_ceiling ); ?>" aria-label="<?php echo esc_attr( $c( 'filters_salary_max_label' ) ); ?>">
								</div>
								<div class="range-vals"><span data-range-min>£<?php echo esc_html( $salary_floor / 1000 ); ?>k</span><span data-range-max>£<?php echo esc_html( $salary_ceiling / 1000 ); ?>k</span></div>
								<?php if ( $c( 'jobs_salary_note' ) ) : ?>
									<p class="range-note"><?php echo esc_html( $c( 'jobs_salary_note' ) ); ?></p>
								<?php endif; ?>
							</div>

							<button class="btn btn-pink filters-done" type="button" data-one="<?php echo esc_attr( $c( 'filters_button_one' ) ); ?>" data-many="<?php echo esc_attr( $c( 'filters_button' ) ); ?>"><?php echo esc_html( $count_text( 'filters_button_one', 'filters_button', $total ) ); ?></button>
							<?php if ( $c( 'jobs_clear' ) ) : ?>
								<button class="clear" type="button" data-clear><?php echo esc_html( $c( 'jobs_clear' ) ); ?></button>
							<?php endif; ?>
						</form>
					</div>
				</aside>

				<div class="jobs-results">
					<div class="results-bar">
						<p id="jobs-count" role="status" aria-live="polite" tabindex="-1" data-template="<?php echo esc_attr( $c( 'results_text' ) ); ?>"><?php echo esc_html( $results_text ); ?></p>
						<label class="js-only">
							<?php if ( $c( 'sort_label' ) ) : ?><span class="sr-only"><?php echo esc_html( $c( 'sort_label' ) ); ?></span><?php endif; ?>
							<select class="sel" id="jobs-sort" name="sort">
								<option value="newest"><?php echo esc_html( $c( 'sort_newest' ) ); ?></option>
								<option value="salary_desc"><?php echo esc_html( $c( 'sort_salary' ) ); ?></option>
								<option value="salary_asc"><?php echo esc_html( $c( 'jobs_sort_salary_low' ) ); ?></option>
								<option value="closing"><?php echo esc_html( $c( 'jobs_sort_closing' ) ); ?></option>
							</select>
						</label>
					</div>

					<div class="job-grid" id="jobs-grid">
						<?php
						foreach ( $jobs as $index => $job ) {
							get_template_part(
								'template-parts/job-card',
								null,
								array(
									'job'           => $job,
									'period_year'   => $c( 'salary_year_label' ),
									'period_day'    => $c( 'salary_day_label' ),
									'closing_label' => $c( 'jobs_closing_label' ),
									'heading'       => 'h2',
								)
							);
						}
						?>
					</div>

					<div class="jobs-empty" id="jobs-empty" hidden>
						<span class="ico" aria-hidden="true"><?php affinity_recruitment_icon( 'search' ); ?></span>
						<?php if ( $c( 'jobs_empty_heading' ) ) : ?>
							<h2><?php echo esc_html( $c( 'jobs_empty_heading' ) ); ?></h2>
						<?php endif; ?>
						<?php if ( $c( 'jobs_empty_text' ) ) : ?>
							<p><?php echo esc_html( $c( 'jobs_empty_text' ) ); ?></p>
						<?php endif; ?>
						<div class="actions">
							<?php if ( $c( 'jobs_clear' ) ) : ?>
								<button class="btn btn-pink" type="button" data-clear><?php echo esc_html( $c( 'jobs_clear' ) ); ?></button>
							<?php endif; ?>
							<?php if ( $c( 'jobs_empty_link' ) ) : ?>
								<a class="btn btn-white" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $c( 'jobs_empty_link' ) ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
