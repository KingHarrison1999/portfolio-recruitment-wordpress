<?php
/**
 * Site footer.
 *
 * @package Affinity_Talent
 */
?>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div class="brand">
				<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php affinity_recruitment_logo_mark(); ?>
					Affinity Talent
				</a>
				<p><?php esc_html_e( 'Marketing, creative and digital recruitment from London, for teams across the UK.', 'affinity-recruitment' ); ?></p>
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
					<li><a href="mailto:hello@affinitytalent.example">hello@affinitytalent.example</a></li>
					<li><a href="tel:+442000000000">+44 20 0000 0000</a></li>
				</ul>
			</div>
		</div>
	</div>
</footer>
<footer class="hk-footer">
	<div class="copyright">
		<p><span class="hk-footer-year"><?php echo esc_html( wp_date( 'Y' ) ); ?></span> &copy; Copyright Affinity Talent - All Rights Reserved. Built by Harrison King.</p>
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
