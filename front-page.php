<?php
/**
 * Temporary front page for checking the header and footer shell.
 * Replace with the real homepage build.
 *
 * @package Affinity_Talent
 */

get_header();
?>

<main id="main">
	<section class="section">
		<div class="wrap">
			<span class="tagline"><?php esc_html_e( 'Theme shell', 'affinity-recruitment' ); ?></span>
			<h1 style="font-size:var(--fs-h2);font-weight:700">Marketing, creative and digital people, placed properly.</h1>
		</div>
	</section>
</main>

<?php
get_footer();
