<?php
/**
 * Category pages, search results and other post archives (v2).
 *
 * @package Intellea
 */

get_header();

if ( is_search() ) {
	/* translators: %s: search terms */
	$heading = sprintf( __( 'Results for “%s”', 'intellea' ), get_search_query() );
	$sub     = '';
} elseif ( is_category() ) {
	$heading = single_cat_title( '', false );
	$sub     = wp_strip_all_tags( category_description() );
	$sub     = $sub ? $sub : sprintf( 'Articles on %s from the Intellea team.', $heading );
} else {
	$heading = wp_strip_all_tags( get_the_archive_title() );
	$sub     = '';
}
iv2_blog_hero( $heading, $sub );
?>
<section class="sec sec--flush-top">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) {
					the_post();
					iv2_post_card( get_the_ID() );
				}
				?>
			</div>
		<?php else : ?>
			<div class="empty-state glass">
				<p>No articles found. Try another search, or browse all posts.</p>
				<a class="btn btn--ghost" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><span>All posts</span><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
