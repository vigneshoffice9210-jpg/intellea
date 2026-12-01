<?php
/**
 * Placements (v2).
 *
 * @package Intellea
 */

$d    = iv2_data( 'placements' );
$site = iv2_data( 'site' );
$h    = $d['hero'];

iv2_page_hero(
	$h,
	array(
		'photo'   => $h['photo'],
		'scene'   => 'orb',
		'actions' => iv2_enquire_btn( 'Enquire Now', '', 'btn btn--primary btn--lg', 'placements-hero' ) . '<a class="btn btn--ghost btn--lg" href="' . esc_url( home_url( '/testimonials' ) ) . '"><span>' . esc_html( $h['secondary'] ? $h['secondary'] : 'Read success stories' ) . '</span>' . iv2_icon( 'arrow' ) . '</a>',
	)
);
?>
<section class="sec sec--tight">
	<div class="wrap"><?php iv2_head( $d['alumni'] ); ?></div>
	<?php iv2_marquee( $site['placementLogoRows'] ); ?>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $d['stats'] ); ?>
		<?php iv2_stats( $d['stats']['items'] ); ?>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<?php iv2_head( $d['offers'] ); ?>
		<ul class="polaroids">
			<?php foreach ( $site['offers'] as $i => $o ) : ?>
				<li class="polaroid tilt reveal" style="--r:<?php echo esc_attr( array( -3, 2, -1.5, 2.5, -2, 1.5 )[ $i % 6 ] ); ?>deg"><img src="<?php echo esc_url( $o['src'] ); ?>" alt="<?php echo esc_attr( $o['title'] . ', ' . $o['place'] ); ?>" loading="lazy" width="1280" height="853"><span><b><?php iv2_e( $o['title'] ); ?></b><small><?php iv2_e( $o['place'] ); ?></small></span></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $d['wall'] ); ?>
		<?php iv2_placed( $d['placedAll'] ? $d['placedAll'] : $site['placed'], true ); ?>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<?php iv2_head( $d['journey'] ); ?>
		<ol class="timeline3d">
			<?php foreach ( $d['journey']['steps'] as $i => $s ) : ?>
				<li class="timeline3d__step reveal" style="--i:<?php echo (int) $i; ?>">
					<span class="timeline3d__node"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<div class="timeline3d__card glass tilt"><h3><?php iv2_e( $s['title'] ); ?></h3><p><?php iv2_e( $s['text'] ); ?></p></div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php iv2_final( $d['final'] ); ?>
