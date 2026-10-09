<?php
/**
 * Maison Vivienne theme functions.
 *
 * @package Maison_Vivienne
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function maison_vivienne_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'maison_vivienne_setup' );
