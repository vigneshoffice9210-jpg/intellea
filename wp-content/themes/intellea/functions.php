<?php
/**
 * Intellea theme bootstrap.
 *
 * @package Intellea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INTELLEA_VERSION', '1.0.0' );
define( 'INTELLEA_DIR', get_template_directory() );
define( 'INTELLEA_URI', get_template_directory_uri() );

require_once INTELLEA_DIR . '/inc/render.php';
require_once INTELLEA_DIR . '/inc/seo.php';
require_once INTELLEA_DIR . '/inc/blog.php';
require_once INTELLEA_DIR . '/inc/leads.php';
require_once INTELLEA_DIR . '/inc/settings.php';
require_once INTELLEA_DIR . '/inc/v2/core.php';
require_once INTELLEA_DIR . '/inc/v2/layout.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		// Lets editors set a post's position in the blog (Post → Order).
		add_post_type_support( 'post', 'page-attributes' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	}
);

// The ported pages bring their own styles, so drop WordPress's front-end block styles.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_singular( 'post' ) ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	},
	100
);
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
