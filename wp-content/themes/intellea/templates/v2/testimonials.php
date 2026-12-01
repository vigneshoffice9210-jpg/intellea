<?php
/**
 * Testimonials (v2).
 *
 * @package Intellea
 */

$d    = iv2_data( 'testimonials' );
$site = iv2_data( 'site' );
$h    = $d['hero'];

iv2_page_hero(
	$h,
	array(
		'photo'   => $h['photo'],
		'scene'   => 'orb',
		'actions' => iv2_enquire_btn( 'Enquire Now', '', 'btn btn--primary btn--lg', 'testimonials-hero' ) . '<a class="btn btn--ghost btn--lg" href="' . esc_url( home_url( '/courses' ) ) . '"><span>' . esc_html( $h['secondary'] ? $h['secondary'] : 'Explore courses' ) . '</span>' . iv2_icon( 'arrow' ) . '</a>',
		'extra'   => '<div class="hero__proof reveal">' . iv2_rating() . '</div>',
	)
);
?>
<section class="sec">
	<div class="wrap">
		<?php iv2_head( $d['notes'] ); ?>
		<?php iv2_review_cards( $d['notes']['items'] ); ?>
	</div>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $d['videos'] ); ?>
		<?php iv2_video_cards( $d['videos']['items'] ? $d['videos']['items'] : $site['videos'] ); ?>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<?php iv2_head( $d['quotes'] ); ?>
		<div class="quote-grid">
			<?php foreach ( $d['quotes']['items'] as $i => $q ) : ?>
				<figure class="quote glass tilt reveal" style="--i:<?php echo (int) $i; ?>">
					<span class="quote__mark" aria-hidden="true">“</span>
					<blockquote><?php iv2_e( $q['text'] ); ?></blockquote>
					<figcaption><span class="review__stars"><?php echo str_repeat( iv2_icon( 'star' ), 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><b><?php iv2_e( $q['name'] ); ?></b><small><?php iv2_e( $q['course'] ); ?></small></figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec sec--tight">
	<div class="wrap"><?php iv2_head( $d['alumni'] ); ?></div>
	<?php iv2_marquee( $site['alumniRows'] ); ?>
</section>

<section class="sec sec--tight">
	<div class="wrap"><?php iv2_head( array( 'eyebrow' => 'Proudly placed', 'title' => 'Our learners, now at <b>leading companies</b>' ) ); ?></div>
	<?php iv2_placed( $site['placed'] ); ?>
</section>

<?php iv2_final( $d['final'] ); ?>
