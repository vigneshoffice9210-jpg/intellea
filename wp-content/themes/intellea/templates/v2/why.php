<?php
/**
 * Why Intellea (v2).
 *
 * @package Intellea
 */

$d    = iv2_data( 'why' );
$site = iv2_data( 'site' );
$h    = $d['hero'];

iv2_page_hero(
	$h,
	array(
		'photo'   => $h['photo'],
		'scene'   => 'orb',
		'actions' => iv2_enquire_btn( 'Enquire Now', '', 'btn btn--primary btn--lg', 'why-hero' ) . '<a class="btn btn--ghost btn--lg" href="' . esc_url( home_url( '/courses' ) ) . '"><span>' . esc_html( $h['secondary'] ? $h['secondary'] : 'Explore programs' ) . '</span>' . iv2_icon( 'arrow' ) . '</a>',
		'extra'   => '<div class="hero__proof reveal">' . iv2_rating( $h['rating'], $h['reviews'] ) . '<p class="hero__trust">' . esc_html( '500+ trained · 100% placement support · 120+ projects built' ) . '</p></div>',
	)
);
?>
<section class="sec">
	<div class="wrap">
		<?php iv2_head( $d['points'] ); ?>
		<div class="card-grid card-grid--3">
			<?php foreach ( $d['points']['cards'] as $i => $c ) : ?>
				<article class="feature-card glass tilt reveal" style="--i:<?php echo (int) $i; ?>">
					<span class="icon-orb"><?php echo iv2_icon( array( 'users', 'code', 'briefcase', 'cpu', 'calendar', 'chat' )[ $i % 6 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php iv2_e( $c['title'] ); ?></h3>
					<p><?php iv2_e( $c['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $d['approach'] ); ?>
		<div class="zigzag">
			<?php foreach ( $d['approach']['rows'] as $i => $r ) : ?>
				<article class="zigzag__row<?php echo $i % 2 ? ' is-rev' : ''; ?> reveal">
					<?php if ( $r['image'] ) : ?><figure class="holo-frame tilt"><img src="<?php echo esc_url( $r['image']['src'] ); ?>" alt="<?php echo esc_attr( $r['image']['alt'] ); ?>" loading="lazy" width="900" height="650"><span class="holo-frame__shine"></span></figure><?php endif; ?>
					<div class="zigzag__text">
						<span class="zigzag__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<p class="eyebrow"><?php iv2_e( $r['eyebrow'] ); ?></p>
						<h3 class="h-title h-title--sm"><?php iv2_e( $r['title'] ); ?></h3>
						<p class="h-sub"><?php iv2_e( $r['text'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<?php iv2_head( $d['path'] ); ?>
		<ol class="timeline3d timeline3d--5">
			<?php foreach ( $d['path']['steps'] as $i => $s ) : ?>
				<li class="timeline3d__step reveal" style="--i:<?php echo (int) $i; ?>">
					<span class="timeline3d__node"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<div class="timeline3d__card glass tilt"><h3><?php iv2_e( $s['title'] ); ?></h3><p><?php iv2_e( $s['text'] ); ?></p></div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $d['mentors'] ); ?>
		<?php iv2_mentor_cards( $site['mentors'] ); ?>
	</div>
</section>

<?php $n = $d['note']; ?>
<section class="sec">
	<div class="wrap">
		<article class="note glass reveal">
			<span class="note__mark" aria-hidden="true">“</span>
			<p class="eyebrow"><?php iv2_e( $n['lead'] ); ?></p>
			<?php foreach ( $n['paras'] as $p ) : ?><p class="note__p"><?php iv2_e( $p ); ?></p><?php endforeach; ?>
			<footer class="note__sign"><img src="<?php echo esc_url( INTELLEA_URI . '/assets/mascot/happy.webp' ); ?>" alt="" width="64" height="64" loading="lazy"><span><b><?php iv2_e( $n['sign'] ); ?></b><small><?php iv2_e( $n['place'] ); ?></small></span></footer>
		</article>
	</div>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $d['stats'] ); ?>
		<?php iv2_stats( $d['stats']['items'] ); ?>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<?php iv2_head( $d['reviews'] ); ?>
		<?php iv2_review_cards( array_map( function ( $r ) { return array( 'name' => $r['name'], 'course' => 'Google review', 'initials' => $r['initials'], 'text' => $r['text'] ); }, $d['reviews']['items'] ) ); ?>
		<p class="center-row"><a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/testimonials' ) ); ?>"><span>Read more learner stories</span><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></p>
	</div>
</section>

<?php iv2_final( $d['final'] ); ?>
