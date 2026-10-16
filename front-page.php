<?php
/**
 * Homepage. Matches previews/preview-c.html.
 * All copy comes from the Home page fields defined in inc/page-fields.php.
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
$latest      = array_slice( $all_jobs, 0, 6 );
$total       = count( $all_jobs );

// Salary slider bounds for yearly salaries.
$salary_floor   = 20000;
$salary_ceiling = 100000;

// Facets for the live filter count in assets/js/home.js.
$facets = array_map(
	function ( $job ) {
		return array(
			'text'          => strtolower( $job['title'] . ' ' . $job['company_description'] . ' ' . $job['summary'] ),
			'sector'        => $job['sector']['slug'],
			'location'      => $job['location']['slug'],
			'contract_type' => $job['contract_type']['slug'],
			'work_style'    => $job['work_style']['slug'],
			'min'           => $job['salary_min'],
			'max'           => $job['salary_max'],
			'period'        => $job['salary_period'],
		);
	},
	$all_jobs
);

$count_text = function ( $one, $many, $count ) use ( $f ) {
	$template = 1 === $count && $f( $one ) ? $f( $one ) : $f( $many );
	return str_replace( '{count}', number_format_i18n( $count ), $template );
};

$headline  = $f( 'hero_headline' );
$highlight = $f( 'hero_highlight' );
$hl_pos    = ( $headline && $highlight ) ? strrpos( $headline, $highlight ) : false;

$chip_groups = array(
	'sector'        => 'filters_sector_label',
	'contract_type' => 'filters_contract_label',
	'work_style'    => 'filters_work_style_label',
);
?>

<main id="main">
	<section class="hero has-blobs">
		<svg class="blob blob-pink" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><path fill="#FF7AB6" d="M43.6,-58.9C55.5,-50.9,63.2,-36.4,68.3,-20.6C73.4,-4.8,75.8,12.3,70.1,26.3C64.4,40.3,50.7,51.2,35.6,59.7C20.5,68.2,4,74.4,-13.4,73.6C-30.8,72.7,-49.2,64.8,-60.4,51C-71.6,37.2,-75.6,17.5,-73.1,-0.9C-70.6,-19.3,-61.5,-36.5,-48.2,-44.6C-34.9,-52.7,-17.5,-51.8,-0.3,-51.4C16.8,-51,31.7,-66.9,43.6,-58.9Z" transform="translate(100 100)"/></svg>
		<svg class="blob blob-mint" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="46" fill="#BFF0DC"/></svg>
		<svg class="blob blob-square" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><rect x="10" y="10" width="80" height="80" rx="26" fill="#13665B" transform="rotate(20 50 50)"/></svg>
		<div class="wrap">
			<?php if ( $f( 'hero_chip' ) ) : ?>
				<span class="chip"><span class="em"><?php affinity_recruitment_icon( 'spark' ); ?></span><?php echo esc_html( $f( 'hero_chip' ) ); ?></span>
			<?php endif; ?>

			<?php if ( $headline ) : ?>
				<h1>
					<?php
					if ( false === $hl_pos ) {
						echo esc_html( $headline );
					} else {
						echo esc_html( substr( $headline, 0, $hl_pos ) );
						echo '<span class="hl">' . esc_html( $highlight );
						echo '<svg viewBox="0 0 200 20" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M2 14 Q 50 2 100 12 T 198 8" fill="none" stroke="#BFF0DC" stroke-width="5" stroke-linecap="round"/></svg></span>';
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
				<button class="btn btn-pink" type="submit"><?php echo esc_html( $f( 'search_button' ) ); ?> <?php affinity_recruitment_icon( 'arrow' ); ?></button>
			</form>

			<div class="quick">
				<?php foreach ( affinity_recruitment_filter_terms( 'sector' ) as $term ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'sector', $term->slug, $jobs_url ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
				<?php endforeach; ?>
				<?php if ( $f( 'quick_remote_label' ) ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'work_style', 'remote', $jobs_url ) ); ?>"><?php echo esc_html( $f( 'quick_remote_label' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<svg class="wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 60V20c120 20 240 30 360 20S600 0 720 0s240 30 360 30 240-20 360-20v50Z" fill="#F3F8F4"/></svg>

	<section class="section home-jobs" id="jobs">
		<div class="wrap">
			<div class="section-head">
				<div>
					<?php if ( $f( 'jobs_tagline' ) ) : ?>
						<span class="tagline"><?php echo esc_html( $f( 'jobs_tagline' ) ); ?></span>
					<?php endif; ?>
					<?php if ( $f( 'jobs_heading' ) ) : ?>
						<h2><?php echo esc_html( $f( 'jobs_heading' ) ); ?></h2>
					<?php endif; ?>
				</div>
				<?php if ( $f( 'jobs_link' ) ) : ?>
					<a class="more" href="<?php echo esc_url( $jobs_url ); ?>"><?php echo esc_html( $f( 'jobs_link' ) ); ?> <?php affinity_recruitment_icon( 'arrow' ); ?></a>
				<?php endif; ?>
			</div>

			<div class="jobs-layout">
				<aside aria-label="<?php echo esc_attr( $f( 'filters_title' ) ); ?>">
					<form id="home-filters" action="<?php echo esc_url( $jobs_url ); ?>" method="get" data-floor="<?php echo esc_attr( $salary_floor ); ?>" data-ceiling="<?php echo esc_attr( $salary_ceiling ); ?>">
						<details class="filters" open>
							<summary>
								<span class="f"><?php affinity_recruitment_icon( 'sliders' ); ?><?php echo esc_html( $f( 'filters_title' ) ); ?></span>
								<span class="count" data-one="<?php echo esc_attr( $f( 'filters_count_one' ) ); ?>" data-many="<?php echo esc_attr( $f( 'filters_count' ) ); ?>"><?php echo esc_html( $count_text( 'filters_count_one', 'filters_count', $total ) ); ?></span>
							</summary>

							<div class="fbox">
								<?php if ( $f( 'filters_keyword_label' ) ) : ?>
									<label class="flabel" for="home-kw"><?php echo esc_html( $f( 'filters_keyword_label' ) ); ?></label>
								<?php endif; ?>
								<input id="home-kw" class="kw" type="search" name="q" placeholder="<?php echo esc_attr( $f( 'filters_keyword_placeholder' ) ); ?>">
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
										<?php if ( $f( 'filters_location_label' ) ) : ?>
											<label class="flabel" for="home-loc"><?php echo esc_html( $f( 'filters_location_label' ) ); ?></label>
										<?php endif; ?>
										<select id="home-loc" class="sel" name="location">
											<option value=""><?php echo esc_html( $f( 'filters_location_any' ) ); ?></option>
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
									<?php if ( $f( $chip_groups[ $taxonomy ] ) ) : ?>
										<legend><?php echo esc_html( $f( $chip_groups[ $taxonomy ] ) ); ?></legend>
									<?php endif; ?>
									<div class="inner chips">
										<?php foreach ( $terms as $term ) : ?>
											<label><input type="checkbox" name="<?php echo esc_attr( $taxonomy ); ?>[]" value="<?php echo esc_attr( $term->slug ); ?>"><span><?php echo esc_html( $term->name ); ?></span></label>
										<?php endforeach; ?>
									</div>
								</fieldset>
							<?php endforeach; ?>

							<div class="fbox">
								<?php if ( $f( 'filters_salary_label' ) ) : ?>
									<p class="flabel" id="home-sal"><?php echo esc_html( $f( 'filters_salary_label' ) ); ?></p>
								<?php endif; ?>
								<div class="range" role="group" aria-labelledby="home-sal">
									<span class="track"></span><span class="fill"></span>
									<input type="range" name="salary_min" min="<?php echo esc_attr( $salary_floor ); ?>" max="<?php echo esc_attr( $salary_ceiling ); ?>" step="1000" value="<?php echo esc_attr( $salary_floor ); ?>" aria-label="<?php echo esc_attr( $f( 'filters_salary_min_label' ) ); ?>">
									<input type="range" name="salary_max" min="<?php echo esc_attr( $salary_floor ); ?>" max="<?php echo esc_attr( $salary_ceiling ); ?>" step="1000" value="<?php echo esc_attr( $salary_ceiling ); ?>" aria-label="<?php echo esc_attr( $f( 'filters_salary_max_label' ) ); ?>">
								</div>
								<div class="range-vals"><span data-range-min>£<?php echo esc_html( $salary_floor / 1000 ); ?>k</span><span data-range-max>£<?php echo esc_html( $salary_ceiling / 1000 ); ?>k</span></div>
							</div>

							<button class="btn btn-pink" type="submit" data-one="<?php echo esc_attr( $f( 'filters_button_one' ) ); ?>" data-many="<?php echo esc_attr( $f( 'filters_button' ) ); ?>"><?php echo esc_html( $count_text( 'filters_button_one', 'filters_button', $total ) ); ?></button>
							<?php if ( $f( 'filters_clear' ) ) : ?>
								<button class="clear" type="reset"><?php echo esc_html( $f( 'filters_clear' ) ); ?></button>
							<?php endif; ?>
						</details>
					</form>
					<script type="application/json" id="home-jobs-data"><?php echo wp_json_encode( $facets, JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
				</aside>

				<div>
					<div class="results-bar">
						<?php if ( $f( 'results_text' ) ) : ?>
							<p><?php echo esc_html( str_replace( array( '{shown}', '{total}' ), array( number_format_i18n( count( $latest ) ), number_format_i18n( $total ) ), $f( 'results_text' ) ) ); ?></p>
						<?php endif; ?>
						<label>
							<?php if ( $f( 'sort_label' ) ) : ?><span class="sr-only"><?php echo esc_html( $f( 'sort_label' ) ); ?></span><?php endif; ?>
							<select class="sel" id="home-sort">
								<option value="newest"><?php echo esc_html( $f( 'sort_newest' ) ); ?></option>
								<option value="salary"><?php echo esc_html( $f( 'sort_salary' ) ); ?></option>
							</select>
						</label>
					</div>
					<div class="job-grid">
						<?php
						foreach ( $latest as $index => $job ) {
							get_template_part(
								'template-parts/job-card',
								null,
								array(
									'job'         => $job,
									'index'       => $index,
									'period_year' => $f( 'salary_year_label' ),
									'period_day'  => $f( 'salary_day_label' ),
								)
							);
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section home-paths" id="paths">
		<div class="wrap">
			<div class="paths">
				<?php
				$panels = array(
					array(
						'prefix' => 'candidate',
						'class'  => 'cand',
						'icon'   => 'rocket',
						'button' => 'btn-white',
						'deco'   => '<circle cx="50" cy="50" r="40" fill="none" stroke="#062B26" stroke-width="10" stroke-dasharray="4 14" stroke-linecap="round"/>',
					),
					array(
						'prefix' => 'employer',
						'class'  => 'emp',
						'icon'   => 'team',
						'button' => 'btn-teal',
						'deco'   => '<rect x="15" y="15" width="70" height="70" rx="22" fill="none" stroke="#062B26" stroke-width="10" stroke-dasharray="4 14" stroke-linecap="round"/>',
					),
				);
				foreach ( $panels as $panel ) :
					$p      = $panel['prefix'];
					$points = array_filter( array( $f( $p . '_point_1' ), $f( $p . '_point_2' ) ) );
					if ( ! $f( $p . '_heading' ) && ! $f( $p . '_text' ) && ! $points && ! $f( $p . '_button' ) ) {
						continue;
					}
					?>
					<div class="path <?php echo esc_attr( $panel['class'] ); ?>">
						<span class="ico" aria-hidden="true"><?php affinity_recruitment_icon( $panel['icon'] ); ?></span>
						<?php if ( $f( $p . '_heading' ) ) : ?>
							<h3><?php echo esc_html( $f( $p . '_heading' ) ); ?></h3>
						<?php endif; ?>
						<?php if ( $f( $p . '_text' ) ) : ?>
							<p><?php echo esc_html( $f( $p . '_text' ) ); ?></p>
						<?php endif; ?>
						<?php if ( $points ) : ?>
							<ul>
								<?php foreach ( $points as $point ) : ?>
									<li><span class="tick"><?php affinity_recruitment_icon( 'check' ); ?></span><?php echo esc_html( $point ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( $f( $p . '_button' ) ) : ?>
							<a class="btn <?php echo esc_attr( $panel['button'] ); ?>" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $f( $p . '_button' ) ); ?> <?php affinity_recruitment_icon( 'arrow' ); ?></a>
						<?php endif; ?>
						<svg class="deco" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><?php echo $panel['deco']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG defined above. ?></svg>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php
	$stats = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		if ( $f( "stat_{$i}_figure" ) || $f( "stat_{$i}_label" ) ) {
			$stats[] = array( $f( "stat_{$i}_figure" ), $f( "stat_{$i}_label" ) );
		}
	}
	if ( $stats ) :
		?>
		<section class="stats">
			<div class="wrap stats-grid">
				<?php foreach ( $stats as $stat ) : ?>
					<div class="stat">
						<?php if ( $stat[0] ) : ?><strong><?php echo esc_html( $stat[0] ); ?></strong><?php endif; ?>
						<?php if ( $stat[1] ) : ?><span><?php echo esc_html( $stat[1] ); ?></span><?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="cta">
		<div class="wrap">
			<div class="cta-box">
				<svg class="dots" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><g fill="#13665B"><circle cx="20" cy="20" r="5"/><circle cx="45" cy="20" r="5"/><circle cx="70" cy="20" r="5"/><circle cx="20" cy="45" r="5"/><circle cx="45" cy="45" r="5"/><circle cx="70" cy="45" r="5"/><circle cx="20" cy="70" r="5"/><circle cx="45" cy="70" r="5"/><circle cx="70" cy="70" r="5"/></g></svg>
				<span class="sq" aria-hidden="true"></span>
				<?php if ( $f( 'closing_heading' ) ) : ?>
					<h2><?php echo esc_html( $f( 'closing_heading' ) ); ?></h2>
				<?php endif; ?>
				<?php if ( $f( 'closing_text' ) ) : ?>
					<p><?php echo esc_html( $f( 'closing_text' ) ); ?></p>
				<?php endif; ?>
				<?php if ( $f( 'closing_primary_button' ) || $f( 'closing_secondary_button' ) ) : ?>
					<div class="actions">
						<?php if ( $f( 'closing_primary_button' ) ) : ?>
							<a class="btn btn-pink" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $f( 'closing_primary_button' ) ); ?></a>
						<?php endif; ?>
						<?php if ( $f( 'closing_secondary_button' ) ) : ?>
							<a class="btn btn-white" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $f( 'closing_secondary_button' ) ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
