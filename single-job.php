<?php
/**
 * Single job. Copy comes from the "Single job page" tab of the Home page fields.
 * The apply form never posts anywhere: assets/js/apply-form.js validates it and shows a demo notice.
 *
 * @package Affinity_Talent
 */

get_header();

$c = 'affinity_recruitment_copy';

while ( have_posts() ) :
	the_post();

	$job      = affinity_recruitment_get_job( get_the_ID() );
	$jobs_url = get_post_type_archive_link( 'job' );
	$salary   = affinity_recruitment_format_salary( $job['salary_min'], $job['salary_max'] );
	$period   = 'day' === $job['salary_period'] ? $c( 'job_per_day' ) : $c( 'job_per_year' );
	$closing  = affinity_recruitment_format_closing( $job['closing_date'] );
	$related  = affinity_recruitment_related_jobs( $job, 3 );

	$lists = array(
		'responsibilities' => 'job_responsibilities_heading',
		'requirements'     => 'job_requirements_heading',
		'benefits'         => 'job_benefits_heading',
	);

	$fields = array(
		'name'    => array(
			'label'        => $c( 'job_apply_name_label' ),
			'type'         => 'text',
			'autocomplete' => 'name',
			'required'     => true,
			'messages'     => array( 'required' => $c( 'job_error_name' ) ),
		),
		'email'   => array(
			'label'        => $c( 'job_apply_email_label' ),
			'type'         => 'email',
			'autocomplete' => 'email',
			'required'     => true,
			'messages'     => array(
				'required' => $c( 'job_error_email' ),
				'invalid'  => $c( 'job_error_email_invalid' ),
			),
		),
		'cv'      => array(
			'label'    => $c( 'job_apply_cv_label' ),
			'type'     => 'file',
			'hint'     => $c( 'job_apply_cv_hint' ),
			'required' => true,
			'messages' => array(
				'required'   => $c( 'job_error_cv' ),
				'error-type' => $c( 'job_error_cv_type' ),
				'error-size' => $c( 'job_error_cv_size' ),
			),
		),
		'message' => array(
			'label'    => $c( 'job_apply_message_label' ),
			'type'     => 'textarea',
			'hint'     => $c( 'job_apply_message_hint' ),
			'required' => false,
		),
	);
	?>

	<main id="main" class="job-page">
		<section class="hero hero-small hero-job">
			<div class="wrap">
				<?php if ( $c( 'job_back_link' ) ) : ?>
					<a class="back-link" href="<?php echo esc_url( $jobs_url ); ?>"><?php affinity_recruitment_icon( 'arrow', 'flip' ); ?><?php echo esc_html( $c( 'job_back_link' ) ); ?></a>
				<?php endif; ?>
				<h1>
					<?php $ref_line = implode( ' · ', array_filter( array( $job['reference'], $job['sector']['name'] ) ) ); ?>
					<?php if ( $ref_line ) : ?>
						<span class="small"><?php echo esc_html( $ref_line ); ?></span>
					<?php endif; ?>
					<?php echo esc_html( $job['title'] ); ?>
				</h1>
				<?php if ( $job['company_description'] ) : ?>
					<p class="lede"><?php echo esc_html( $job['company_description'] ); ?></p>
				<?php endif; ?>
				<?php if ( $salary ) : ?>
					<p class="pay pay-lg"><?php echo esc_html( $salary ); ?><?php if ( $period ) : ?> <small><?php echo esc_html( $period ); ?></small><?php endif; ?></p>
				<?php endif; ?>
			</div>
		</section>

		<div class="section job-body">
			<div class="wrap job-layout">
				<article class="job-main">
					<ul class="facts">
						<?php if ( $job['sector']['name'] ) : ?>
							<li><?php affinity_recruitment_icon( affinity_recruitment_sector_icon( $job['sector']['slug'] ) ); ?><?php echo esc_html( $job['sector']['name'] ); ?></li>
						<?php endif; ?>
						<?php if ( $job['location']['name'] ) : ?>
							<li><?php affinity_recruitment_icon( 'pin' ); ?><?php echo esc_html( $job['location']['name'] ); ?></li>
						<?php endif; ?>
						<?php if ( $job['contract_type']['name'] ) : ?>
							<li><?php echo esc_html( $job['contract_type']['name'] ); ?></li>
						<?php endif; ?>
						<?php if ( $job['work_style']['name'] && $job['work_style']['name'] !== $job['location']['name'] ) : ?>
							<li><?php echo esc_html( $job['work_style']['name'] ); ?></li>
						<?php endif; ?>
						<?php if ( $closing && $c( 'job_closing_label' ) ) : ?>
							<li><?php affinity_recruitment_icon( 'calendar' ); ?><?php echo esc_html( str_replace( '{date}', $closing, $c( 'job_closing_label' ) ) ); ?></li>
						<?php endif; ?>
						<?php if ( $job['reference'] && $c( 'job_reference_label' ) ) : ?>
							<li><?php echo esc_html( str_replace( '{ref}', $job['reference'], $c( 'job_reference_label' ) ) ); ?></li>
						<?php endif; ?>
					</ul>

					<?php if ( $job['summary'] ) : ?>
						<section class="job-section">
							<?php if ( $c( 'job_summary_heading' ) ) : ?>
								<h2><?php echo esc_html( $c( 'job_summary_heading' ) ); ?></h2>
							<?php endif; ?>
							<p class="job-summary"><?php echo esc_html( $job['summary'] ); ?></p>
						</section>
					<?php endif; ?>

					<?php
					foreach ( $lists as $key => $heading ) :
						if ( ! $job[ $key ] ) {
							continue;
						}
						?>
						<section class="job-section">
							<?php if ( $c( $heading ) ) : ?>
								<h2><?php echo esc_html( $c( $heading ) ); ?></h2>
							<?php endif; ?>
							<ul class="tick-list">
								<?php foreach ( $job[ $key ] as $item ) : ?>
									<li><span class="tick" aria-hidden="true"><?php affinity_recruitment_icon( 'check' ); ?></span><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endforeach; ?>

					<?php $consultant = affinity_recruitment_consultants()[ $job['sector']['slug'] ] ?? null; ?>
					<?php if ( $consultant ) : ?>
						<section class="consultant" aria-labelledby="consultant-heading">
							<?php affinity_recruitment_portrait( $consultant['slug'] ); ?>
							<div>
								<h2 id="consultant-heading"><?php echo esc_html( $c( 'consultant_job_heading' ) ); ?></h2>
								<p class="consultant-name"><a href="<?php echo esc_url( home_url( '/#' . $consultant['anchor'] ) ); ?>"><?php echo esc_html( $consultant['name'] ); ?></a></p>
								<p>
									<?php echo esc_html( $consultant['sector'] ); ?>
									<?php if ( $consultant['ext'] && $c( 'team_ext_label' ) ) : ?>
										· <?php echo esc_html( str_replace( '{ext}', $consultant['ext'], $c( 'team_ext_label' ) ) ); ?>
									<?php endif; ?>
								</p>
								<a class="live" href="<?php echo esc_url( $consultant['jobs_url'] ); ?>"><?php echo esc_html( affinity_recruitment_live_roles_text( $consultant['count'] ) ); ?><span class="sr-only"> (<?php echo esc_html( $consultant['sector'] ); ?>)</span></a>
							</div>
						</section>
					<?php endif; ?>

					<section class="apply-card form-card" id="apply" aria-labelledby="apply-heading">
						<h2 id="apply-heading"><?php echo esc_html( $c( 'job_apply_heading' ) ); ?></h2>
						<?php if ( $c( 'job_apply_intro' ) ) : ?>
							<p class="form-intro"><?php echo esc_html( $c( 'job_apply_intro' ) ); ?></p>
						<?php endif; ?>

						<?php if ( $c( 'job_nojs_notice' ) ) : ?>
							<noscript><p class="form-notice is-static"><?php echo esc_html( $c( 'job_nojs_notice' ) ); ?></p></noscript>
						<?php endif; ?>

						<form class="apply-form demo-form" id="apply-form" data-notice="apply-notice" novalidate>
							<input type="hidden" name="reference" value="<?php echo esc_attr( $job['reference'] ); ?>">
							<?php
							foreach ( $fields as $name => $field ) :
								$id        = 'apply-' . $name;
								$described = array();
								if ( ! empty( $field['hint'] ) ) {
									$described[] = $id . '-hint';
								}
								$described[] = $id . '-error';

								$data = '';
								foreach ( $field['messages'] ?? array() as $key => $message ) {
									$data .= sprintf( ' data-%s="%s"', esc_attr( $key ), esc_attr( $message ) );
								}
								?>
								<div class="form-row">
									<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?><?php if ( $field['required'] ) : ?> <span class="req" aria-hidden="true">*</span><?php endif; ?></label>
									<?php if ( ! empty( $field['hint'] ) ) : ?>
										<p class="hint" id="<?php echo esc_attr( $id ); ?>-hint"><?php echo esc_html( $field['hint'] ); ?></p>
									<?php endif; ?>
									<?php if ( 'textarea' === $field['type'] ) : ?>
										<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="5" aria-describedby="<?php echo esc_attr( implode( ' ', $described ) ); ?>"></textarea>
									<?php elseif ( 'file' === $field['type'] ) : ?>
										<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="file"<?php echo $data; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?> accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required aria-describedby="<?php echo esc_attr( implode( ' ', $described ) ); ?>">
									<?php else : ?>
										<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="<?php echo esc_attr( $field['type'] ); ?>" autocomplete="<?php echo esc_attr( $field['autocomplete'] ); ?>"<?php echo $field['required'] ? ' required' : ''; ?><?php echo $data; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?> aria-describedby="<?php echo esc_attr( implode( ' ', $described ) ); ?>">
									<?php endif; ?>
									<p class="field-error" id="<?php echo esc_attr( $id ); ?>-error" hidden></p>
								</div>
							<?php endforeach; ?>
							<button class="btn btn-pink" type="submit" disabled><?php echo esc_html( $c( 'job_apply_submit' ) ); ?> <?php affinity_recruitment_icon( 'arrow' ); ?></button>
						</form>

						<div class="form-notice" id="apply-notice" role="status" tabindex="-1" hidden>
							<span class="notice-icon" aria-hidden="true"><?php affinity_recruitment_icon( 'check' ); ?></span>
							<div>
								<p class="notice-heading"><?php echo esc_html( $c( 'job_demo_heading' ) ); ?></p>
								<?php if ( $c( 'job_demo_text' ) ) : ?>
									<p><?php echo esc_html( $c( 'job_demo_text' ) ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					</section>
				</article>

				<aside class="job-side">
					<div class="side-card note-card">
						<p class="side-title"><?php echo esc_html( $job['title'] ); ?></p>
						<?php if ( $salary ) : ?>
							<p class="pay"><?php echo esc_html( $salary ); ?><?php if ( $period ) : ?> <small><?php echo esc_html( $period ); ?></small><?php endif; ?></p>
						<?php endif; ?>
						<?php if ( $closing && $c( 'job_closing_label' ) ) : ?>
							<p class="side-closing"><?php affinity_recruitment_icon( 'calendar' ); ?><?php echo esc_html( str_replace( '{date}', $closing, $c( 'job_closing_label' ) ) ); ?></p>
						<?php endif; ?>
						<?php if ( $c( 'job_apply_button' ) ) : ?>
							<a class="btn btn-pink" href="#apply"><?php echo esc_html( $c( 'job_apply_button' ) ); ?> <?php affinity_recruitment_icon( 'arrow' ); ?></a>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		</div>

		<?php if ( $c( 'job_apply_button' ) ) : ?>
			<div class="apply-bar">
				<?php if ( $salary ) : ?>
					<p class="apply-bar-salary"><?php echo esc_html( $salary ); ?><?php if ( $period ) : ?> <small><?php echo esc_html( $period ); ?></small><?php endif; ?></p>
				<?php endif; ?>
				<a class="btn btn-pink" href="#apply"><?php echo esc_html( $c( 'job_apply_button' ) ); ?></a>
			</div>
		<?php endif; ?>

		<?php if ( $related ) : ?>
			<section class="section related-jobs"<?php echo $c( 'job_related_heading' ) ? ' aria-labelledby="related-heading"' : ''; ?>>
				<div class="wrap">
					<?php if ( $c( 'job_related_heading' ) ) : ?>
						<div class="section-head">
							<h2 id="related-heading"><?php echo esc_html( $c( 'job_related_heading' ) ); ?></h2>
						</div>
					<?php endif; ?>
					<div class="job-grid related-grid">
						<?php
						foreach ( $related as $index => $related_job ) {
							get_template_part(
								'template-parts/job-card',
								null,
								array(
									'job'           => $related_job,
									'period_year'   => $c( 'salary_year_label' ),
									'period_day'    => $c( 'salary_day_label' ),
									'closing_label' => $c( 'jobs_closing_label' ),
									'heading'       => 'h3',
								)
							);
						}
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>

	<?php
endwhile;

get_footer();
