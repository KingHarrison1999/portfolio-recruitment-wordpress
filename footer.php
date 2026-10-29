<?php
/**
 * Site footer.
 *
 * @package Affinity_Talent
 */
?>
<?php // One footer landmark: the site footer and the shared copyright bar inside it. ?>
<footer>
<div class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div class="brand">
				<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php affinity_recruitment_logo_mark(); ?>
					Affinity Talent
				</a>
				<p><?php esc_html_e( 'Marketing, creative and digital recruitment from London, for teams across the UK.', 'affinity-recruitment' ); ?></p>
				<?php
				$contact_page = get_page_by_path( 'contact' );
				$address      = $contact_page ? affinity_recruitment_lines( affinity_recruitment_text( 'office_address', $contact_page->ID ) ) : array();
				// The first address line is the company name, already shown by the logo.
				$address = array_slice( $address, 1 );
				?>
				<?php if ( $address ) : ?>
					<address><?php echo implode( '<br>', array_map( 'esc_html', $address ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each line escaped. ?></address>
				<?php endif; ?>
			</div>
			<div>
				<h2><?php esc_html_e( 'Candidates', 'affinity-recruitment' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( affinity_recruitment_page_url( 'jobs' ) ); ?>"><?php esc_html_e( 'Browse jobs', 'affinity-recruitment' ); ?></a></li>
					<li><a href="<?php echo esc_url( affinity_recruitment_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Register with us', 'affinity-recruitment' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h2><?php esc_html_e( 'Employers', 'affinity-recruitment' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( affinity_recruitment_page_url( 'for-employers' ) ); ?>"><?php esc_html_e( 'Hire with us', 'affinity-recruitment' ); ?></a></li>
					<li><a href="<?php echo esc_url( affinity_recruitment_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Start a brief', 'affinity-recruitment' ); ?></a></li>
				</ul>
			</div>
			<div class="footer-contact">
				<h2><?php esc_html_e( 'Contact', 'affinity-recruitment' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( affinity_recruitment_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact us', 'affinity-recruitment' ); ?></a></li>
					<?php // Plain text, not mailto: or tel: links: the details are fictional and a click could reach a real business. ?>
					<li class="footer-detail">hello@affinitytalent.co.uk</li>
					<li class="footer-detail">+44 20 7946 0321</li>
				</ul>
			</div>
		</div>
		<p class="footer-base"><?php esc_html_e( 'Portfolio demo: fictional agency, jobs and stats', 'affinity-recruitment' ); ?></p>
	</div>
</div>
<div class="hk-footer">
	<?php // The whole bar is one link, filling its full width and height. ?>
	<a class="hk-footer-link" href="https://progress-dev.com" target="_blank" rel="noopener"><div class="copyright">
		<?php // The © is Font Awesome 6 Free's solid "copyright" icon (CC BY 4.0), inlined because the CSP blocks the FA kit. ?>
		<p><span class="hk-footer-year"><?php echo esc_html( wp_date( 'Y' ) ); ?></span> <svg class="hk-copy" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM199.4 312.6c31.2 31.2 81.9 31.2 113.1 0c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9c-50 50-131 50-181 0s-50-131 0-181s131-50 181 0c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0c-31.2-31.2-81.9-31.2-113.1 0s-31.2 81.9 0 113.1z"/></svg> Copyright Affinity Talent - All Rights Reserved. Built by <span class="hk-name">Harrison King</span>.<span class="sr-only"> (opens in a new tab)</span></p>
	</div></a>
</div>
</footer>
<script>
	// Keeps the year current automatically, including on the static export.
	document.querySelectorAll('.hk-footer-year').forEach(function (el) {
		el.textContent = new Date().getFullYear();
	});
</script>
<?php wp_footer(); ?>
</body>
</html>
