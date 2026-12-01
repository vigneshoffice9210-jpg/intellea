<?php
/**
 * Legal pages and any other text page (v2).
 *
 * Ported legal pages keep their stored text (content/routes/<path>.html);
 * other WordPress pages show their editor content.
 *
 * @package Intellea
 */

$route   = intellea_route();
$title   = '';
$updated = '';
$body    = '';
if ( null !== $route ) {
	$html = intellea_route_html( $route );
	if ( preg_match( '#<h1>(.*?)</h1>#s', $html, $m ) ) {
		$title = wp_strip_all_tags( $m[1] );
	}
	if ( preg_match( '#<p class="legal-updated">(.*?)</p>#s', $html, $m ) ) {
		$updated = wp_strip_all_tags( $m[1] );
	}
	if ( preg_match( '#<article class="legal-doc">(.*)</article>#s', $html, $m ) ) {
		$body = preg_replace( '#<header class="legal-head">.*?</header>#s', '', $m[1] );
	}
} else {
	$title = single_post_title( '', false );
}
?>
<section class="hero hero--slim">
	<canvas class="hero__scene" data-scene="grid" aria-hidden="true"></canvas>
	<div class="hero__grid-bg" aria-hidden="true"></div>
	<div class="wrap">
		<p class="eyebrow reveal">Intellea</p>
		<h1 class="h-display h-display--md reveal"><?php iv2_e( $title ); ?></h1>
		<?php if ( $updated ) : ?><p class="lede reveal"><?php iv2_e( $updated ); ?></p><?php endif; ?>
	</div>
</section>
<section class="sec sec--flush-top">
	<div class="wrap">
		<article class="prose prose--doc glass">
			<?php
			if ( null !== $route ) {
				echo wp_kses_post( $body );
			} else {
				while ( have_posts() ) {
					the_post();
					the_content();
				}
			}
			?>
		</article>
	</div>
</section>
