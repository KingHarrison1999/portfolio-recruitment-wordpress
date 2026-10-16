<?php
/**
 * Site header.
 *
 * @package Affinity_Talent
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php get_template_part( 'template-parts/icons' ); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'affinity-recruitment' ); ?></a>

<header class="site-header">
	<div class="wrap">
		<div class="bar">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php affinity_recruitment_logo_mark(); ?>
				Affinity Talent
			</a>

			<nav class="nav" id="site-nav" aria-label="<?php esc_attr_e( 'Main', 'affinity-recruitment' ); ?>">
				<ul>
					<?php foreach ( affinity_recruitment_nav_items() as $slug => $label ) : ?>
						<li><a href="<?php echo esc_url( affinity_recruitment_page_url( $slug ) ); ?>"<?php echo affinity_recruitment_is_current( $slug ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="bar-actions">
				<a class="btn btn-pink btn-flat" href="<?php echo esc_url( affinity_recruitment_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Sign up', 'affinity-recruitment' ); ?></a>
				<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
					<span class="sr-only"><?php esc_html_e( 'Menu', 'affinity-recruitment' ); ?></span>
					<?php affinity_recruitment_icon( 'menu', 'i-open' ); ?>
					<?php affinity_recruitment_icon( 'close', 'i-close' ); ?>
				</button>
			</div>
		</div>
	</div>
</header>
