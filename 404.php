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
	<section class="hero hero-small has-blobs">
		<svg class="blob blob-pink" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><path fill="#FF7AB6" d="M43.6,-58.9C55.5,-50.9,63.2,-36.4,68.3,-20.6C73.4,-4.8,75.8,12.3,70.1,26.3C64.4,40.3,50.7,51.2,35.6,59.7C20.5,68.2,4,74.4,-13.4,73.6C-30.8,72.7,-49.2,64.8,-60.4,51C-71.6,37.2,-75.6,17.5,-73.1,-0.9C-70.6,-19.3,-61.5,-36.5,-48.2,-44.6C-34.9,-52.7,-17.5,-51.8,-0.3,-51.4C16.8,-51,31.7,-66.9,43.6,-58.9Z" transform="translate(100 100)"/></svg>
		<svg class="blob blob-mint" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="46" fill="#BFF0DC"/></svg>
		<div class="wrap">
			<span class="chip"><span class="em"><?php affinity_recruitment_icon( 'search' ); ?></span><?php esc_html_e( 'Error 404', 'affinity-recruitment' ); ?></span>
			<h1><?php esc_html_e( "We can't find that page", 'affinity-recruitment' ); ?></h1>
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
	<svg class="wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 60V20c120 20 240 30 360 20S600 0 720 0s240 30 360 30 240-20 360-20v50Z" fill="#F3F8F4"/></svg>
</main>

<?php
get_footer();
