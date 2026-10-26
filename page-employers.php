<?php
/**
 * For Employers page (slug "for-employers", routed in inc/template-functions.php).
 * All copy comes from the For Employers page fields in inc/page-fields.php.
 *
 * @package Affinity_Talent
 */

get_header();

while ( have_posts() ) :
	the_post();

	$page_id = get_the_ID();
	$f       = function ( $name ) use ( $page_id ) {
		return affinity_recruitment_text( $name, $page_id );
	};

	$contact_url = affinity_recruitment_page_url( 'contact' );

	// Numbered groups, skipping any item whose fields are all empty.
	$collect = function ( $prefix, $count, $parts ) use ( $f ) {
		$items = array();
		for ( $i = 1; $i <= $count; $i++ ) {
			$item = array();
			foreach ( $parts as $part ) {
				$item[ $part ] = $f( "{$prefix}_{$i}_{$part}" );
			}
			if ( array_filter( $item ) ) {
				$items[] = $item;
			}
		}
		return $items;
	};

	$stats     = $collect( 'stat', 4, array( 'figure', 'label' ) );
	$areas     = $collect( 'area', 5, array( 'name', 'roles' ) );
	$steps     = $collect( 'step', 4, array( 'title', 'text' ) );
	$different = $collect( 'different', 5, array( 'title', 'text' ) );
	$fees      = $collect( 'fee', 4, array( 'title', 'text' ) );
	$accents   = array( 'pink', 'mint', 'peach' );
	?>

	<main id="main" class="employers-page">
		<section class="hero hero-small">
			<div class="wrap">
				<?php if ( $f( 'hero_headline' ) ) : ?>
					<h1><?php echo esc_html( $f( 'hero_headline' ) ); ?></h1>
				<?php endif; ?>
				<?php if ( $f( 'hero_subline' ) ) : ?>
					<p class="lede"><?php echo esc_html( $f( 'hero_subline' ) ); ?></p>
				<?php endif; ?>
				<?php if ( $f( 'cta_button' ) ) : ?>
					<a class="btn btn-pink hero-cta" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $f( 'cta_button' ) ); ?> <?php affinity_recruitment_icon( 'arrow' ); ?></a>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( $stats ) : ?>
			<section class="fact-strip" aria-label="<?php esc_attr_e( 'Affinity Talent in numbers', 'affinity-recruitment' ); ?>">
				<ul class="wrap fact-list">
					<?php foreach ( $stats as $stat ) : ?>
						<li class="fact">
							<?php if ( $stat['figure'] ) : ?>
								<strong><?php echo esc_html( $stat['figure'] ); ?></strong>
							<?php endif; ?>
							<?php if ( $stat['label'] ) : ?>
								<span><?php echo esc_html( $stat['label'] ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php if ( $f( 'who_heading' ) || $f( 'who_intro' ) || $areas ) : ?>
			<section class="section who">
				<div class="wrap">
					<div class="who-head">
						<?php if ( $f( 'who_heading' ) ) : ?>
							<h2><?php echo esc_html( $f( 'who_heading' ) ); ?></h2>
						<?php endif; ?>
						<div>
							<?php if ( $f( 'who_intro' ) ) : ?>
								<p class="who-intro"><?php echo esc_html( $f( 'who_intro' ) ); ?></p>
							<?php endif; ?>
							<?php if ( $f( 'who_levels' ) ) : ?>
								<p class="who-levels"><?php echo esc_html( $f( 'who_levels' ) ); ?></p>
							<?php endif; ?>
						</div>
					</div>
					<?php if ( $areas ) : ?>
						<ul class="area-grid">
							<?php foreach ( $areas as $i => $area ) : ?>
								<li class="area-card">
									<?php affinity_recruitment_area_icon( sanitize_title( $area['name'] ), 'accent-' . $accents[ $i % 3 ] ); ?>
									<?php if ( $area['name'] ) : ?>
										<h3><?php echo esc_html( $area['name'] ); ?></h3>
									<?php endif; ?>
									<?php if ( $area['roles'] ) : ?>
										<p><?php echo esc_html( $area['roles'] ); ?></p>
									<?php endif; ?>
									<?php $consultant = affinity_recruitment_consultants()[ sanitize_title( $area['name'] ) ] ?? null; ?>
									<?php if ( $consultant ) : ?>
										<p class="area-person">
											<?php affinity_recruitment_portrait( $consultant['slug'] ); ?>
											<span><a href="<?php echo esc_url( home_url( '/#' . $consultant['anchor'] ) ); ?>"><?php echo esc_html( $consultant['name'] ); ?></a><?php if ( $consultant['ext'] && affinity_recruitment_copy( 'team_ext_label' ) ) : ?><br><?php echo esc_html( str_replace( '{ext}', $consultant['ext'], affinity_recruitment_copy( 'team_ext_label' ) ) ); ?><?php endif; ?></span>
										</p>
										<a class="live" href="<?php echo esc_url( $consultant['jobs_url'] ); ?>"><?php echo esc_html( affinity_recruitment_live_roles_text( $consultant['count'] ) ); ?><span class="sr-only"> (<?php echo esc_html( $consultant['sector'] ); ?>)</span></a>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $f( 'process_heading' ) || $steps ) : ?>
			<section class="process-band">
				<div class="wrap">
					<?php if ( $f( 'process_heading' ) ) : ?>
						<h2><?php echo esc_html( $f( 'process_heading' ) ); ?></h2>
					<?php endif; ?>
					<?php if ( $steps ) : ?>
						<?php // role="list" keeps list semantics in Safari, which drops them with list-style: none. ?>
						<ol class="timeline" role="list">
							<?php foreach ( $steps as $i => $step ) : ?>
								<li class="timeline-step">
									<span class="timeline-marker" aria-hidden="true"><?php echo esc_html( $i + 1 ); ?></span>
									<div class="timeline-content">
										<?php if ( $step['title'] ) : ?>
											<h3><?php echo esc_html( $step['title'] ); ?></h3>
										<?php endif; ?>
										<?php if ( $step['text'] ) : ?>
											<p><?php echo esc_html( $step['text'] ); ?></p>
										<?php endif; ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/testimonial', null, array( 'heading_id' => 'testimonial-heading' ) ); ?>

		<?php if ( $different || $fees || $f( 'different_heading' ) || $f( 'fees_heading' ) ) : ?>
			<section class="section panels-section">
				<div class="wrap panels">
					<?php if ( $f( 'different_heading' ) || $different ) : ?>
						<div class="panel panel-pink">
							<span class="ico" aria-hidden="true"><?php affinity_recruitment_icon( 'spark' ); ?></span>
							<?php if ( $f( 'different_heading' ) ) : ?>
								<h2><?php echo esc_html( $f( 'different_heading' ) ); ?></h2>
							<?php endif; ?>
							<?php if ( $different ) : ?>
								<ul class="tick-list">
									<?php foreach ( $different as $point ) : ?>
										<li>
											<span class="tick" aria-hidden="true"><?php affinity_recruitment_icon( 'check' ); ?></span>
											<span>
												<?php if ( $point['title'] ) : ?>
													<strong><?php echo esc_html( $point['title'] ); ?></strong>
												<?php endif; ?>
												<?php echo esc_html( $point['text'] ); ?>
											</span>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $f( 'fees_heading' ) || $fees ) : ?>
						<div class="panel panel-mint">
							<span class="ico" aria-hidden="true"><?php affinity_recruitment_icon( 'chart' ); ?></span>
							<?php if ( $f( 'fees_heading' ) ) : ?>
								<h2><?php echo esc_html( $f( 'fees_heading' ) ); ?></h2>
							<?php endif; ?>
							<?php if ( $f( 'fees_intro' ) ) : ?>
								<p class="panel-intro"><?php echo esc_html( $f( 'fees_intro' ) ); ?></p>
							<?php endif; ?>
							<?php if ( $fees ) : ?>
								<dl class="fee-list">
									<?php foreach ( $fees as $fee ) : ?>
										<div class="fee">
											<?php if ( $fee['title'] ) : ?>
												<dt><?php echo esc_html( $fee['title'] ); ?></dt>
											<?php endif; ?>
											<?php if ( $fee['text'] ) : ?>
												<dd><?php echo esc_html( $fee['text'] ); ?></dd>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</dl>
							<?php endif; ?>
							<?php if ( $f( 'fees_note' ) ) : ?>
								<p class="fees-note"><?php affinity_recruitment_icon( 'check' ); ?><?php echo esc_html( $f( 'fees_note' ) ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $f( 'cta_heading' ) || $f( 'cta_text' ) || $f( 'cta_button' ) ) : ?>
			<section class="cta">
				<div class="wrap">
					<div class="cta-box">
						<?php if ( $f( 'cta_heading' ) ) : ?>
							<h2><?php echo esc_html( $f( 'cta_heading' ) ); ?></h2>
						<?php endif; ?>
						<?php if ( $f( 'cta_text' ) ) : ?>
							<p><?php echo esc_html( $f( 'cta_text' ) ); ?></p>
						<?php endif; ?>
						<?php if ( $f( 'cta_button' ) ) : ?>
							<div class="actions">
								<a class="btn btn-pink" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $f( 'cta_button' ) ); ?> <?php affinity_recruitment_icon( 'arrow' ); ?></a>
							</div>
						<?php endif; ?>
						<?php if ( $f( 'cta_secondary' ) ) : ?>
							<p class="cta-secondary"><?php echo esc_html( $f( 'cta_secondary' ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>

	<?php
endwhile;

get_footer();
