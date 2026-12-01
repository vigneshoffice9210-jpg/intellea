<?php
/**
 * Blog post (v2): article with author card, top articles, share buttons,
 * related posts and the counselling form.
 *
 * @package Intellea
 */

get_header();

while ( have_posts() ) :
	the_post();
	$id     = get_the_ID();
	$avatar = get_post_meta( $id, 'intellea_author_avatar', true );
	$role   = get_post_meta( $id, 'intellea_author_role', true );
	$cats   = wp_get_post_categories( $id );
	$rel    = $cats ? intellea_post_ids( array( 'category__in' => $cats, 'post__not_in' => array( $id ), 'posts_per_page' => 3 ) ) : array();
	$url    = rawurlencode( get_permalink() );
	$title  = rawurlencode( get_the_title() );
	?>
	<div class="read-bar" aria-hidden="true"><span></span></div>
	<section class="hero hero--post">
		<canvas class="hero__scene" data-scene="grid" aria-hidden="true"></canvas>
		<div class="hero__grid-bg" aria-hidden="true"></div>
		<div class="wrap narrow-wide">
			<nav class="crumbs reveal" aria-label="Breadcrumb"><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Blog</a><span>/</span><span><?php echo esc_html( intellea_post_topic( $id ) ); ?></span></nav>
			<h1 class="h-display h-display--md reveal"><?php the_title(); ?></h1>
			<div class="post-byline reveal">
				<?php if ( $avatar ) : ?><img src="<?php echo esc_url( intellea_fill( $avatar ) ); ?>" alt="" width="48" height="48"><?php endif; ?>
				<span><b><?php echo esc_html( intellea_post_author_name( $id ) ); ?></b><small><?php echo esc_html( trim( $role . ' · ' . get_the_date( 'd M Y' ) . ' · ' . number_format_i18n( intellea_reads( $id ) ) . ' reads', ' ·' ) ); ?></small></span>
				<span class="share">
					<a class="round-btn" target="_blank" rel="noopener" aria-label="Share on LinkedIn" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr( $url ); ?>"><?php echo iv2_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="round-btn" target="_blank" rel="noopener" aria-label="Share on X" href="https://twitter.com/intent/tweet?url=<?php echo esc_attr( $url ); ?>&amp;text=<?php echo esc_attr( $title ); ?>"><?php echo iv2_icon( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="round-btn" target="_blank" rel="noopener" aria-label="Share on WhatsApp" href="https://api.whatsapp.com/send?text=<?php echo esc_attr( $title . '%20' . $url ); ?>"><?php echo iv2_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<button type="button" class="round-btn" aria-label="Copy link" data-copy="<?php echo esc_url( get_permalink() ); ?>"><?php echo iv2_icon( 'layers' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</span>
			</div>
		</div>
	</section>

	<section class="sec sec--flush-top">
		<div class="wrap article-layout">
			<article class="article">
				<?php if ( has_post_thumbnail() ) : ?><figure class="article__hero tilt tilt--soft"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'alt' => '' ) ); ?></figure><?php endif; ?>
				<div class="prose prose--article"><?php the_content(); ?></div>
				<?php if ( $rel ) : ?>
					<div class="article__related">
						<h2 class="h-title h-title--sm">Related <span class="hl">articles</span></h2>
						<div class="post-grid post-grid--3"><?php foreach ( $rel as $r ) { iv2_post_card( $r ); } ?></div>
					</div>
				<?php endif; ?>
				<p><a class="btn btn--ghost" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php echo iv2_icon( 'arrow', 'flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>All posts</span></a></p>
			</article>
			<aside class="article-side">
				<div class="glass side-box">
					<h3 class="side-box__title">Top articles</h3>
					<ol class="side-list">
						<?php foreach ( intellea_post_ids( array( 'post__not_in' => array( $id ), 'posts_per_page' => 4 ) ) as $t ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $t ) ); ?>"><?php echo get_the_post_thumbnail( $t, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); ?><span><?php echo esc_html( get_the_title( $t ) ); ?></span></a></li>
						<?php endforeach; ?>
					</ol>
				</div>
				<div class="glass side-box side-box--form">
					<p class="eyebrow">Free counselling</p>
					<h3 class="side-box__title">Talk to a mentor</h3>
					<?php iv2_lead_form( 'blog-enquiry', '', 'Book free session' ); ?>
				</div>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_footer();
