<?php
/**
 * Titles, meta tags and structured data.
 *
 * Ported pages reuse the original site's SEO tags (from content/manifest.json).
 * Blog posts get tags built from the post. If an SEO plugin (Yoast, Rank Math,
 * AIOSEO) is active, the theme leaves the tags to it.
 *
 * @package Intellea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

remove_action( 'wp_head', 'wp_generator' );

/**
 * Is an SEO plugin handling meta tags?
 *
 * @return bool
 */
function intellea_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( intellea_seo_plugin_active() ) {
			return $title;
		}
		$route = intellea_route();
		if ( null !== $route ) {
			return wp_specialchars_decode( intellea_fill( intellea_manifest()['routes'][ $route ]['title'] ), ENT_QUOTES );
		}
		if ( is_home() ) {
			return wp_specialchars_decode( intellea_fill( intellea_manifest()['templates']['blog']['meta']['title'] ), ENT_QUOTES );
		}
		if ( is_singular( 'post' ) ) {
			$seo = get_post_meta( get_queried_object_id(), 'intellea_seo_title', true );
			return $seo ? $seo : single_post_title( '', false ) . ' | Intellea';
		}
		return $title;
	}
);

add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

add_action(
	'wp_head',
	function () {
		if ( intellea_seo_plugin_active() ) {
			return;
		}
		$route = intellea_route();
		if ( null !== $route ) {
			$entry = intellea_manifest()['routes'][ $route ];
			echo intellea_fill( $entry['meta'] ) . "\n" . intellea_fill( $entry['jsonld'] ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}
		if ( is_home() ) {
			$meta = intellea_manifest()['templates']['blog']['meta'];
			echo intellea_fill( $meta['meta'] ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}
		if ( is_singular( 'post' ) ) {
			$id    = get_queried_object_id();
			$desc  = get_post_meta( $id, 'intellea_seo_description', true );
			$desc  = $desc ? $desc : wp_strip_all_tags( get_the_excerpt( $id ) );
			$image = get_the_post_thumbnail_url( $id, 'full' );
			$title = wp_get_document_title();
			printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $desc ) );
			printf( '<meta property="og:type" content="article" />' . "\n" );
			printf( '<meta property="og:site_name" content="Intellea" />' . "\n" );
			printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $title ) );
			printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $desc ) );
			printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( get_permalink( $id ) ) );
			if ( $image ) {
				printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image ) );
			}
			printf( '<meta name="twitter:card" content="summary_large_image" />' . "\n" );
			printf( '<meta property="article:published_time" content="%s" />' . "\n", esc_attr( get_the_date( 'c', $id ) ) );
			$schema = array(
				'@context'      => 'https://schema.org',
				'@type'         => 'BlogPosting',
				'headline'      => get_the_title( $id ),
				'description'   => $desc,
				'datePublished' => get_the_date( 'c', $id ),
				'dateModified'  => get_the_modified_date( 'c', $id ),
				'author'        => array( '@type' => 'Person', 'name' => intellea_post_author_name( $id ) ),
				'publisher'     => array( '@type' => 'Organization', 'name' => 'Intellea', 'url' => home_url( '/' ) ),
				'mainEntityOfPage' => get_permalink( $id ),
			);
			if ( $image ) {
				$schema['image'] = $image;
			}
			echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
		}
	},
	1
);
