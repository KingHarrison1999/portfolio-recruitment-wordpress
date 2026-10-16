<?php
/**
 * Contact page. All copy comes from the Contact page fields in inc/page-fields.php.
 * The form never posts anywhere: assets/js/demo-form.js validates it and shows a demo notice.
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

	$phone      = $f( 'phone' );
	$phone_href = preg_replace( '/[^0-9+]/', '', $phone );
	$address    = affinity_recruitment_lines( $f( 'office_address' ) );
	$hours      = affinity_recruitment_lines( $f( 'hours' ) );
	$emails     = array_filter(
		array(
			array( $f( 'email_general_label' ), sanitize_email( $f( 'email_general' ) ) ),
			array( $f( 'email_employers_label' ), sanitize_email( $f( 'email_employers' ) ) ),
		),
		function ( $email ) {
			return (bool) $email[1];
		}
	);

	$roles = array_filter(
		array(
			'candidate' => $f( 'contact_role_candidate' ),
			'employer'  => $f( 'contact_role_employer' ),
		)
	);
	?>

	<main id="main" class="contact-page">
		<section class="hero hero-small has-blobs">
			<svg class="blob blob-pink" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><path fill="#FF7AB6" d="M43.6,-58.9C55.5,-50.9,63.2,-36.4,68.3,-20.6C73.4,-4.8,75.8,12.3,70.1,26.3C64.4,40.3,50.7,51.2,35.6,59.7C20.5,68.2,4,74.4,-13.4,73.6C-30.8,72.7,-49.2,64.8,-60.4,51C-71.6,37.2,-75.6,17.5,-73.1,-0.9C-70.6,-19.3,-61.5,-36.5,-48.2,-44.6C-34.9,-52.7,-17.5,-51.8,-0.3,-51.4C16.8,-51,31.7,-66.9,43.6,-58.9Z" transform="translate(100 100)"/></svg>
			<svg class="blob blob-square" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><rect x="10" y="10" width="80" height="80" rx="26" fill="#13665B" transform="rotate(20 50 50)"/></svg>
			<div class="wrap">
				<?php if ( $f( 'hero_headline' ) ) : ?>
					<h1><?php echo esc_html( $f( 'hero_headline' ) ); ?></h1>
				<?php endif; ?>
				<?php if ( $f( 'hero_subline' ) ) : ?>
					<p class="lede"><?php echo esc_html( $f( 'hero_subline' ) ); ?></p>
				<?php endif; ?>
			</div>
		</section>
		<svg class="wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 60V20c120 20 240 30 360 20S600 0 720 0s240 30 360 30 240-20 360-20v50Z" fill="#F3F8F4"/></svg>

		<div class="section contact-body">
			<div class="wrap contact-layout">
				<section class="form-card" id="contact-form-card"<?php echo $f( 'contact_form_heading' ) ? ' aria-labelledby="contact-heading"' : ''; ?>>
					<?php if ( $f( 'contact_form_heading' ) ) : ?>
						<h2 id="contact-heading"><?php echo esc_html( $f( 'contact_form_heading' ) ); ?></h2>
					<?php endif; ?>
					<?php if ( $f( 'contact_form_intro' ) ) : ?>
						<p class="form-intro"><?php echo esc_html( $f( 'contact_form_intro' ) ); ?></p>
					<?php endif; ?>

					<?php if ( $f( 'contact_nojs_notice' ) ) : ?>
						<noscript><p class="form-notice is-static"><?php echo esc_html( $f( 'contact_nojs_notice' ) ); ?></p></noscript>
					<?php endif; ?>

					<form class="demo-form" id="contact-form" data-notice="contact-notice" novalidate>
						<div class="form-row">
							<label for="contact-name"><?php echo esc_html( $f( 'general_form_name_label' ) ); ?> <span class="req" aria-hidden="true">*</span></label>
							<input id="contact-name" name="name" type="text" autocomplete="name" required placeholder="<?php echo esc_attr( $f( 'general_form_name_placeholder' ) ); ?>" aria-describedby="contact-name-error" data-required="<?php echo esc_attr( $f( 'contact_error_name' ) ); ?>">
							<p class="field-error" id="contact-name-error" hidden></p>
						</div>

						<div class="form-row">
							<label for="contact-email"><?php echo esc_html( $f( 'general_form_email_label' ) ); ?> <span class="req" aria-hidden="true">*</span></label>
							<input id="contact-email" name="email" type="email" autocomplete="email" required placeholder="<?php echo esc_attr( $f( 'general_form_email_placeholder' ) ); ?>" aria-describedby="contact-email-error" data-required="<?php echo esc_attr( $f( 'contact_error_email' ) ); ?>" data-invalid="<?php echo esc_attr( $f( 'email_validation_message' ) ); ?>">
							<p class="field-error" id="contact-email-error" hidden></p>
						</div>

						<?php if ( $roles ) : ?>
							<fieldset class="choices" id="contact-role" aria-describedby="contact-role-error" data-required="<?php echo esc_attr( $f( 'contact_error_role' ) ); ?>">
								<legend><?php echo esc_html( $f( 'contact_role_label' ) ); ?> <span class="req" aria-hidden="true">*</span></legend>
								<div class="choice-list">
									<?php foreach ( $roles as $value => $label ) : ?>
										<label class="choice"><input type="radio" name="role" value="<?php echo esc_attr( $value ); ?>" required><span><?php echo esc_html( $label ); ?></span></label>
									<?php endforeach; ?>
								</div>
								<p class="field-error" id="contact-role-error" hidden></p>
							</fieldset>
						<?php endif; ?>

						<div class="form-row">
							<label for="contact-message"><?php echo esc_html( $f( 'general_form_message_label' ) ); ?> <span class="req" aria-hidden="true">*</span></label>
							<textarea id="contact-message" name="message" rows="6" required placeholder="<?php echo esc_attr( $f( 'general_form_message_placeholder' ) ); ?>" aria-describedby="contact-message-error" data-required="<?php echo esc_attr( $f( 'contact_error_message' ) ); ?>"></textarea>
							<p class="field-error" id="contact-message-error" hidden></p>
						</div>

						<button class="btn btn-pink" type="submit" disabled><?php echo esc_html( $f( 'general_form_button' ) ); ?> <?php affinity_recruitment_icon( 'arrow' ); ?></button>
					</form>

					<div class="form-notice" id="contact-notice" role="status" tabindex="-1" hidden>
						<span class="notice-icon" aria-hidden="true"><?php affinity_recruitment_icon( 'check' ); ?></span>
						<div>
							<p class="notice-heading"><?php echo esc_html( $f( 'contact_demo_heading' ) ); ?></p>
							<?php if ( $f( 'demo_notice' ) ) : ?>
								<p><?php echo esc_html( $f( 'demo_notice' ) ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				</section>

				<aside class="contact-details">
					<?php if ( $address ) : ?>
						<div class="detail">
							<?php if ( $f( 'office_heading' ) ) : ?>
								<h2><?php affinity_recruitment_icon( 'pin' ); ?><?php echo esc_html( $f( 'office_heading' ) ); ?></h2>
							<?php endif; ?>
							<address>
								<?php foreach ( $address as $line ) : ?>
									<?php echo esc_html( $line ); ?><br>
								<?php endforeach; ?>
							</address>
							<?php if ( $f( 'office_directions' ) ) : ?>
								<p class="detail-note"><?php echo esc_html( $f( 'office_directions' ) ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $phone ) : ?>
						<div class="detail">
							<?php if ( $f( 'phone_heading' ) ) : ?>
								<h2><?php affinity_recruitment_icon( 'phone' ); ?><?php echo esc_html( $f( 'phone_heading' ) ); ?></h2>
							<?php endif; ?>
							<a class="detail-link" href="tel:<?php echo esc_attr( $phone_href ); ?>"><?php echo esc_html( $phone ); ?></a>
						</div>
					<?php endif; ?>

					<?php if ( $emails ) : ?>
						<div class="detail">
							<?php if ( $f( 'email_heading' ) ) : ?>
								<h2><?php affinity_recruitment_icon( 'mail' ); ?><?php echo esc_html( $f( 'email_heading' ) ); ?></h2>
							<?php endif; ?>
							<ul class="detail-list">
								<?php foreach ( $emails as $email ) : ?>
									<li>
										<?php if ( $email[0] ) : ?>
											<span class="detail-label"><?php echo esc_html( $email[0] ); ?></span>
										<?php endif; ?>
										<a class="detail-link" href="mailto:<?php echo esc_attr( $email[1] ); ?>"><?php echo esc_html( $email[1] ); ?></a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php if ( $hours ) : ?>
						<div class="detail">
							<?php if ( $f( 'hours_heading' ) ) : ?>
								<h2><?php affinity_recruitment_icon( 'calendar' ); ?><?php echo esc_html( $f( 'hours_heading' ) ); ?></h2>
							<?php endif; ?>
							<ul class="detail-list">
								<?php foreach ( $hours as $line ) : ?>
									<li><?php echo esc_html( $line ); ?></li>
								<?php endforeach; ?>
							</ul>
							<?php if ( $f( 'hours_note' ) ) : ?>
								<p class="detail-note"><?php echo esc_html( $f( 'hours_note' ) ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</aside>
			</div>
		</div>
	</main>

	<?php
endwhile;

get_footer();
