<?php
/**
 * Affinity theme functions.
 *
 * @package Affinity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function affinity_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'affinity_setup' );
