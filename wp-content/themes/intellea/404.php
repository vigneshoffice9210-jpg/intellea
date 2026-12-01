<?php
/**
 * Page not found (v2).
 *
 * @package Intellea
 */

status_header( 404 );
get_header();
?>
<section class="hero hero--404">
	<canvas class="hero__scene" data-scene="logo" aria-hidden="true"></canvas>
	<div class="hero__grid-bg" aria-hidden="true"></div>
	<div class="wrap">
		<p class="big-404 reveal" aria-hidden="true">404</p>
		<h1 class="h-display h-display--md reveal">This page drifted into <span class="hl">orbit</span></h1>
		<p class="lede reveal">The page you were looking for has moved or no longer exists.</p>
		<div class="btn-row reveal">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span>Go to the home page</span><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><span>Explore courses</span></a>
			<?php echo iv2_enquire_btn( 'Talk to a counsellor', '', 'btn btn--ghost btn--lg', '404' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>
<?php
get_footer();
