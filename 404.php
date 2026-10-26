<?php
/**
 * 404 page. There is no 404 page in WP Admin, so the copy lives here.
 * The search sends "q" to /jobs/, the same keyword parameter the jobs filters read.
 *
 * @package Affinity_Talent
 */

get_header();

$jobs_url = get_post_type_archive_link( 'job' );
?>

<main id="main" class="notfound-page">
	<section class="hero hero-small">
		<div class="wrap">
			<h1><span class="small"><?php esc_html_e( 'Error 404', 'affinity-recruitment' ); ?></span><?php esc_html_e( "We can't find that page", 'affinity-recruitment' ); ?></h1>
			<p class="lede"><?php esc_html_e( 'The link might be out of date, or the page may have moved. Search our live roles or head back to the homepage.', 'affinity-recruitment' ); ?></p>

			<form class="search search-single" role="search" action="<?php echo esc_url( $jobs_url ); ?>" method="get">
				<label class="field">
					<?php affinity_recruitment_icon( 'search' ); ?>
					<span class="sr-only"><?php esc_html_e( 'Search jobs by keyword', 'affinity-recruitment' ); ?></span>
					<input type="search" name="q" placeholder="<?php esc_attr_e( 'Job title, skill or keyword', 'affinity-recruitment' ); ?>">
				</label>
				<button class="btn btn-pink" type="submit"><?php esc_html_e( 'Search jobs', 'affinity-recruitment' ); ?> <?php affinity_recruitment_icon( 'arrow' ); ?></button>
			</form>

			<div class="notfound-links">
				<a class="btn btn-mint" href="<?php echo esc_url( $jobs_url ); ?>"><?php esc_html_e( 'Browse all jobs', 'affinity-recruitment' ); ?></a>
				<a class="btn btn-white" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'affinity-recruitment' ); ?></a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
