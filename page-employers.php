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

	$areas     = $collect( 'area', 5, array( 'name', 'roles' ) );
	$steps     = $collect( 'step', 4, array( 'title', 'text' ) );
	$different = $collect( 'different', 5, array( 'title', 'text' ) );
	$fees      = $collect( 'fee', 4, array( 'title', 'text' ) );
	$avatars   = array( 'a1', 'a2', 'a3' );
	?>

	<main id="main" class="employers-page">
		<section class="hero hero-small has-blobs">
			<svg class="blob blob-pink" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><path fill="#FF7AB6" d="M43.6,-58.9C55.5,-50.9,63.2,-36.4,68.3,-20.6C73.4,-4.8,75.8,12.3,70.1,26.3C64.4,40.3,50.7,51.2,35.6,59.7C20.5,68.2,4,74.4,-13.4,73.6C-30.8,72.7,-49.2,64.8,-60.4,51C-71.6,37.2,-75.6,17.5,-73.1,-0.9C-70.6,-19.3,-61.5,-36.5,-48.2,-44.6C-34.9,-52.7,-17.5,-51.8,-0.3,-51.4C16.8,-51,31.7,-66.9,43.6,-58.9Z" transform="translate(100 100)"/></svg>
			<svg class="blob blob-mint" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="46" fill="#BFF0DC"/></svg>
			<svg class="blob blob-square" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><rect x="10" y="10" width="80" height="80" rx="26" fill="#13665B" transform="rotate(20 50 50)"/></svg>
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
		<svg class="wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 60V20c120 20 240 30 360 20S600 0 720 0s240 30 360 30 240-20 360-20v50Z" fill="#F3F8F4"/></svg>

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
									<span class="avatar <?php echo esc_attr( $avatars[ $i % 3 ] ); ?>" aria-hidden="true"><?php affinity_recruitment_icon( affinity_recruitment_sector_icon( sanitize_title( $area['name'] ) ) ); ?></span>
									<?php if ( $area['name'] ) : ?>
										<h3><?php echo esc_html( $area['name'] ); ?></h3>
									<?php endif; ?>
									<?php if ( $area['roles'] ) : ?>
										<p><?php echo esc_html( $area['roles'] ); ?></p>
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
						<ol class="steps">
							<?php foreach ( $steps as $step ) : ?>
								<li class="step">
									<?php if ( $step['title'] ) : ?>
										<h3><?php echo esc_html( $step['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( $step['text'] ) : ?>
										<p><?php echo esc_html( $step['text'] ); ?></p>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
				</div>
			</section>
			<svg class="wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 60V20c120 20 240 30 360 20S600 0 720 0s240 30 360 30 240-20 360-20v50Z" fill="#F3F8F4"/></svg>
		<?php endif; ?>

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
							<svg class="deco" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="40" fill="none" stroke="#062B26" stroke-width="10" stroke-dasharray="4 14" stroke-linecap="round"/></svg>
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
							<svg class="deco" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><rect x="15" y="15" width="70" height="70" rx="22" fill="none" stroke="#062B26" stroke-width="10" stroke-dasharray="4 14" stroke-linecap="round"/></svg>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $f( 'cta_heading' ) || $f( 'cta_text' ) || $f( 'cta_button' ) ) : ?>
			<section class="cta">
				<div class="wrap">
					<div class="cta-box">
						<svg class="dots" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><g fill="#13665B"><circle cx="20" cy="20" r="5"/><circle cx="45" cy="20" r="5"/><circle cx="70" cy="20" r="5"/><circle cx="20" cy="45" r="5"/><circle cx="45" cy="45" r="5"/><circle cx="70" cy="45" r="5"/><circle cx="20" cy="70" r="5"/><circle cx="45" cy="70" r="5"/><circle cx="70" cy="70" r="5"/></g></svg>
						<span class="sq" aria-hidden="true"></span>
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
