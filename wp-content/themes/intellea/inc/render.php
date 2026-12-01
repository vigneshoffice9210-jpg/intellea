<?php
/**
 * Renders the ported intelleatech.com pages.
 *
 * Each page's main content lives in content/routes/<path>.html. Its title, meta
 * tags, body classes and CSS bundle are listed in content/manifest.json. URLs in
 * those files are stored as tokens ({{home}}, {{theme}}, {{uploads}} ...) and
 * filled in at render time, so the site works at any address.
 *
 * @package Intellea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Token => value map used to fill stored HTML.
 *
 * @return array
 */
function intellea_tokens() {
	static $tokens = null;
	if ( null === $tokens ) {
		$home    = untrailingslashit( home_url() );
		$theme   = INTELLEA_URI;
		$uploads = content_url( 'uploads' );
		$tokens  = array(
			'{{home}}'        => $home,
			'{{theme}}'       => $theme,
			'{{uploads}}'     => $uploads,
			'{{home_esc}}'    => str_replace( '/', '\/', $home ),
			'{{theme_esc}}'   => str_replace( '/', '\/', $theme ),
			'{{uploads_esc}}' => str_replace( '/', '\/', $uploads ),
			'{{home_enc}}'    => rawurlencode( $home ),
			'{{manifest}}'    => esc_url( add_query_arg( 'intellea-manifest', '1', home_url( '/' ) ) ),
		);
	}
	return $tokens;
}

/**
 * Replace URL tokens in stored HTML.
 *
 * @param string $html HTML.
 * @return string
 */
function intellea_fill( $html ) {
	return strtr( $html, intellea_tokens() );
}

/**
 * Read a theme file (relative to the theme root), with tokens filled.
 *
 * @param string $rel Relative path.
 * @return string
 */
function intellea_part( $rel ) {
	$file = INTELLEA_DIR . '/' . ltrim( $rel, '/' );
	return is_readable( $file ) ? intellea_fill( file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
}

/**
 * Decoded content/manifest.json.
 *
 * @return array
 */
function intellea_manifest() {
	static $manifest = null;
	if ( null === $manifest ) {
		$raw      = file_get_contents( INTELLEA_DIR . '/content/manifest.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$manifest = json_decode( $raw, true );
		if ( ! is_array( $manifest ) ) {
			$manifest = array( 'routes' => array(), 'templates' => array() );
		}
	}
	return $manifest;
}

/**
 * Route key ("" for home, "courses/anna-nagar" ...) for the current page.
 *
 * @return string|null Null when the request isn't a ported page.
 */
function intellea_route() {
	static $route = false;
	if ( false !== $route ) {
		return $route;
	}
	$route = null;
	if ( is_front_page() ) {
		$route = '';
	} elseif ( is_page() ) {
		$route = trim( get_page_uri( get_queried_object_id() ), '/' );
	}
	$routes = intellea_manifest()['routes'];
	if ( null !== $route && ! isset( $routes[ $route ] ) ) {
		$route = null;
	}
	return $route;
}


/**
 * Is the current view part of the blog?
 *
 * @return bool
 */
function intellea_is_blog_view() {
	return is_home() || is_singular( 'post' ) || is_category() || is_search() || is_tag() || is_author() || is_date();
}


/**
 * Body classes: the original page's classes for ported routes.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		$route = intellea_route();
		if ( null !== $route ) {
			$keep = array_filter( $classes, function ( $c ) { return in_array( $c, array( 'logged-in', 'admin-bar', 'customize-support' ), true ); } );
			return array_merge( explode( ' ', intellea_manifest()['routes'][ $route ]['bodyClass'] ), $keep );
		}
		$classes[] = 'wp-theme-intellea';
		$classes[] = 'has-topbar';
		$classes[] = is_singular( 'post' ) ? 'route-blog-post' : ( intellea_is_blog_view() ? 'route-blog' : 'route-404' );
		return $classes;
	}
);


/**
 * Main content of a ported route.
 *
 * @param string $route Route key.
 * @return string
 */
function intellea_route_html( $route ) {
	$html = intellea_part( 'content/routes/' . ( '' === $route ? 'home' : $route ) . '.html' );
	/**
	 * Filters a ported page's main content before output.
	 *
	 * @param string $html  Page markup.
	 * @param string $route Route key ("" for home).
	 */
	return apply_filters( 'intellea_route_html', $html, $route );
}


/**
 * Web app manifest (the original lives at the site root; ours is generated).
 */
add_action(
	'template_redirect',
	function () {
		if ( empty( $_GET['intellea-manifest'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$assets = INTELLEA_URI . '/assets/';
		wp_send_json(
			array(
				'name'             => 'Intellea',
				'short_name'       => 'Intellea',
				'description'      => 'The Work & Learn school for cloud, data engineering and AI — build real projects, learn job-ready skills, and get placement support.',
				'start_url'        => home_url( '/?utm_source=pwa' ),
				'scope'            => home_url( '/' ),
				'display'          => 'standalone',
				'background_color' => '#ffffff',
				'theme_color'      => '#6d28d9',
				'lang'             => 'en-IN',
				'categories'       => array( 'education', 'business', 'productivity' ),
				'icons'            => array(
					array( 'src' => $assets . 'icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any' ),
					array( 'src' => $assets . 'favicon.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any' ),
					array( 'src' => $assets . 'favicon.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable' ),
				),
			)
		);
	}
);
