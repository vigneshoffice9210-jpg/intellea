<?php
/**
 * Blog page (/blog), v2 design: featured post, latest articles and a section per category.
 *
 * @package Intellea
 */

get_header();

$feature = intellea_feature_post();
$latest  = intellea_post_ids( array( 'post__not_in' => array( $feature ), 'posts_per_page' => 6 ) );
iv2_blog_hero( 'The Intellea Blog', 'Career advice, AI-era skills and real stories from our classrooms in Chennai.' );
?>
<section class="sec sec--flush-top">
	<div class="wrap">
		<?php if ( $feature ) : ?>
			<div class="blog-top">
				<a class="post-feature glass tilt tilt--soft reveal" href="<?php echo esc_url( get_permalink( $feature ) ); ?>">
					<span class="post-feature__media"><?php echo get_the_post_thumbnail( $feature, 'large', array( 'loading' => 'eager', 'alt' => '' ) ); ?></span>
					<span class="post-feature__body">
						<span class="pill pill--glow"><?php echo esc_html( intellea_post_topic( $feature ) ); ?></span>
						<b class="post-feature__title"><?php echo esc_html( get_the_title( $feature ) ); ?></b>
						<span class="post-feature__excerpt"><?php echo esc_html( get_the_excerpt( $feature ) ); ?></span>
						<?php echo iv2_post_meta( $feature ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				</a>
				<aside class="blog-side glass reveal">
					<h2 class="blog-side__title">Featured posts</h2>
					<ol>
						<?php foreach ( $latest as $i => $id ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><span class="blog-side__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><span><b><?php echo esc_html( get_the_title( $id ) ); ?></b><small><?php echo esc_html( intellea_post_author_name( $id ) . ' · ' . get_the_date( 'd M Y', $id ) ); ?></small></span></a></li>
						<?php endforeach; ?>
					</ol>
				</aside>
			</div>
		<?php endif; ?>

		<?php if ( $latest ) : ?>
			<?php iv2_head( array( 'eyebrow' => 'Fresh reads', 'title' => 'Latest <b>articles</b>' ), 'left' ); ?>
			<div class="post-grid"><?php foreach ( $latest as $id ) { iv2_post_card( $id ); } ?></div>
		<?php endif; ?>

		<?php
		foreach ( get_categories( array( 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) ) as $cat ) :
			$ids = intellea_post_ids( array( 'cat' => $cat->term_id, 'posts_per_page' => 3 ) );
			if ( ! $ids ) {
				continue;
			}
			?>
			<div class="blog-cat">
				<div class="blog-cat__head reveal">
					<h2 class="h-title h-title--sm"><?php echo esc_html( $cat->name ); ?></h2>
					<a class="link-arrow" href="<?php echo esc_url( get_category_link( $cat ) ); ?>">See all <?php echo esc_html( $cat->name ); ?> articles <?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
				<div class="post-grid"><?php foreach ( $ids as $id ) { iv2_post_card( $id ); } ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php
iv2_final( array( 'title' => 'Ready to <b>build</b> your career?', 'text' => 'Talk to a counsellor about the right course, batch timings and placement support.', 'button' => 'Book a free counselling session' ) );
get_footer();
