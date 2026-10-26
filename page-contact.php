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
		<section class="hero hero-small">
			<div class="wrap">
				<?php if ( $f( 'hero_headline' ) ) : ?>
					<h1><?php echo esc_html( $f( 'hero_headline' ) ); ?></h1>
				<?php endif; ?>
				<?php if ( $f( 'hero_subline' ) ) : ?>
					<p class="lede"><?php echo esc_html( $f( 'hero_subline' ) ); ?></p>
				<?php endif; ?>
			</div>
		</section>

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
							<?php get_template_part( 'template-parts/office-map' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $phone ) : ?>
						<div class="detail">
							<?php if ( $f( 'phone_heading' ) ) : ?>
								<h2><?php affinity_recruitment_icon( 'phone' ); ?><?php echo esc_html( $f( 'phone_heading' ) ); ?></h2>
							<?php endif; ?>
							<?php // Plain text, not tel: or mailto: links: the details are fictional and a click could reach a real business. ?>
							<span class="detail-value"><?php echo esc_html( $phone ); ?></span>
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
										<span class="detail-value"><?php echo esc_html( $email[1] ); ?></span>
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
