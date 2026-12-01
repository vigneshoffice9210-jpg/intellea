<?php
/**
 * Blog helpers: author box, read counts and card markup matching intelleatech.com.
 *
 * Each post stores its byline in custom fields (editable under "Custom Fields"
 * in the post editor): intellea_author, intellea_author_role,
 * intellea_author_avatar (image URL) and intellea_reads.
 *
 * @package Intellea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Category archives live at /category/<slug>, as on the original site, even though posts live under /blog/.
add_filter(
	'register_taxonomy_args',
	function ( $args, $taxonomy ) {
		if ( 'category' === $taxonomy ) {
			$args['rewrite'] = array( 'slug' => 'category', 'with_front' => false, 'hierarchical' => true );
		}
		return $args;
	},
	10,
	2
);

// Show every post on the blog page (the original lists them all on one page).
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && ( $q->is_home() || $q->is_category() || $q->is_search() ) ) {
			$q->set( 'posts_per_page', 60 );
			$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
			if ( $q->is_search() ) {
				$q->set( 'post_type', 'post' );
			}
		}
	}
);

// Posts imported from intelleatech.com already contain finished HTML: don't add <p>/<br> to them.
add_filter(
	'the_content',
	function ( $content ) {
		if ( is_singular( 'post' ) && get_post_meta( get_the_ID(), 'intellea_imported', true ) && has_filter( 'the_content', 'wpautop' ) ) {
			remove_filter( 'the_content', 'wpautop' );
			add_filter( 'the_content', function ( $c ) { add_filter( 'the_content', 'wpautop' ); return $c; }, 99 );
		}
		return $content;
	},
	1
);

/**
 * Byline name for a post.
 *
 * @param int $id Post ID.
 * @return string
 */
function intellea_post_author_name( $id ) {
	$name = get_post_meta( $id, 'intellea_author', true );
	return $name ? $name : get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $id ) );
}

/**
 * Read count for a post.
 *
 * @param int $id Post ID.
 * @return int
 */
function intellea_reads( $id ) {
	return (int) get_post_meta( $id, 'intellea_reads', true );
}

// Count a read when a visitor (not a logged-in user) opens a post.
add_action(
	'template_redirect',
	function () {
		if ( is_singular( 'post' ) && ! is_user_logged_in() && ! is_preview() ) {
			$id = get_queried_object_id();
			update_post_meta( $id, 'intellea_reads', intellea_reads( $id ) + 1 );
		}
	}
);

/**
 * First category name of a post.
 *
 * @param int $id Post ID.
 * @return string
 */
function intellea_post_topic( $id ) {
	$cats = get_the_category( $id );
	return $cats ? $cats[0]->name : '';
}

/**
 * Meta row: author, date, reads.
 *
 * @param int  $id         Post ID.
 * @param bool $reads_word Append " reads" to the number.
 * @return string
 */
function intellea_blog_meta( $id, $reads_word = true ) {
	$reads = number_format_i18n( intellea_reads( $id ) );
	return '<div class="blog-meta">'
		. '<span class="blog-author">' . esc_html( intellea_post_author_name( $id ) ) . '</span>'
		. '<span class="blog-date">' . esc_html( get_the_date( 'd/m/Y', $id ) ) . '</span>'
		. '<span class="blog-reads">' . esc_html( $reads . ( $reads_word ? ' reads' : '' ) ) . '</span>'
		. '</div>';
}

/**
 * A blog card (grid item).
 *
 * @param int $id Post ID.
 * @return string
 */
function intellea_blog_card( $id ) {
	$url = esc_url( get_permalink( $id ) );
	return '<article class="blog-card">'
		. '<a href="' . $url . '" class="blog-card-media">' . get_the_post_thumbnail( $id, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) ) . '</a>'
		. '<div class="blog-card-body">'
		. '<span class="blog-topic">' . esc_html( intellea_post_topic( $id ) ) . '</span>'
		. '<h3><a href="' . $url . '">' . esc_html( get_the_title( $id ) ) . '</a></h3>'
		. '<p>' . esc_html( get_the_excerpt( $id ) ) . '</p>'
		. intellea_blog_meta( $id )
		. '</div></article>';
}

/**
 * Post IDs, newest first.
 *
 * @param array $args Extra WP_Query args.
 * @return int[]
 */
function intellea_post_ids( $args = array() ) {
	return get_posts(
		array_merge(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			),
			$args
		)
	);
}

/**
 * The featured post on the blog page: the newest sticky post, else the first post.
 *
 * Posts are listed by "Order" then newest first. Imported posts keep the order of
 * intelleatech.com (1, 2, 3 ...); new posts have order 0, so they come first.
 *
 * @return int
 */
function intellea_feature_post() {
	$sticky = get_option( 'sticky_posts' );
	if ( $sticky ) {
		$ids = intellea_post_ids( array( 'post__in' => $sticky ) );
		if ( $ids ) {
			return $ids[0];
		}
	}
	$ids = intellea_post_ids( array( 'posts_per_page' => 1 ) );
	return $ids ? $ids[0] : 0;
}
