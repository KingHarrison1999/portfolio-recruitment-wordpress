<?php
/**
 * Client testimonial with a drawn portrait. Copy comes from the Testimonial tab of the
 * For Employers page fields, so the homepage and For Employers page always match.
 *
 * Args:
 * - heading_id: optional id for a screen-reader heading, so the section can be labelled
 *
 * @package Affinity_Talent
 */

$page = get_page_by_path( 'for-employers' );
if ( ! $page ) {
	return;
}
$f = function ( $name ) use ( $page ) {
	return affinity_recruitment_text( $name, $page->ID );
};
if ( ! $f( 'testimonial_quote' ) ) {
	return;
}

$placed = $f( 'testimonial_placed_by' ) && $f( 'testimonial_placed_label' ) ? str_replace( '{name}', $f( 'testimonial_placed_by' ), $f( 'testimonial_placed_label' ) ) : '';
$id     = $args['heading_id'] ?? '';
?>
<section class="quote"<?php echo $id && $f( 'testimonial_heading' ) ? ' aria-labelledby="' . esc_attr( $id ) . '"' : ''; ?>>
	<?php if ( $id && $f( 'testimonial_heading' ) ) : ?>
		<h2 id="<?php echo esc_attr( $id ); ?>" class="sr-only"><?php echo esc_html( $f( 'testimonial_heading' ) ); ?></h2>
	<?php endif; ?>
	<figure class="wrap">
		<?php affinity_recruitment_portrait( 'client' ); ?>
		<div>
			<blockquote><p><?php echo esc_html( $f( 'testimonial_quote' ) ); ?></p></blockquote>
			<figcaption>
				<?php if ( $f( 'testimonial_name' ) ) : ?><b><?php echo esc_html( $f( 'testimonial_name' ) ); ?></b><?php endif; ?><?php echo $f( 'testimonial_role' ) ? ', ' . esc_html( $f( 'testimonial_role' ) ) . '.' : ''; ?>
				<?php echo esc_html( $placed ); ?>
			</figcaption>
		</div>
	</figure>
</section>
