<?php
/**
 * Contact (v2).
 *
 * @package Intellea
 */

$d = iv2_data( 'contact' );
$c = iv2_contact();
$h = $d['hero'];

iv2_page_hero(
	$h,
	array(
		'photo'   => $h['photo'],
		'scene'   => 'orb',
		'actions' => iv2_enquire_btn( 'Enquire Now', '', 'btn btn--primary btn--lg', 'contact-hero' ) . '<a class="btn btn--ghost btn--lg" href="' . esc_url( $c['tel'] ) . '">' . iv2_icon( 'phone' ) . '<span>' . esc_html( $c['phone'] ) . '</span></a>',
	)
);
$t = $d['talk'];
?>
<section class="sec">
	<div class="wrap">
		<?php iv2_head( $t ); ?>
		<div class="bento">
			<div class="bento__call reveal">
				<canvas class="bento__fx" data-scene="ring" aria-hidden="true"></canvas>
				<p class="status-pill"><span class="live-dot"></span>Open now</p>
				<p class="eyebrow"><?php iv2_e( $t['kicker'] ); ?></p>
				<a class="bento__number" href="<?php echo esc_url( $c['tel'] ); ?>"><?php iv2_e( $c['phone'] ); ?></a>
				<p class="bento__hours"><?php iv2_e( $t['hours'] ); ?></p>
				<ul class="tags"><?php foreach ( $t['langs'] as $l ) : ?><li><?php iv2_e( $l ); ?></li><?php endforeach; ?></ul>
				<div class="btn-row">
					<a class="btn btn--light" href="<?php echo esc_url( $c['tel'] ); ?>"><?php echo iv2_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>Call now</span></a>
					<a class="btn btn--ghost" href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener"><?php echo iv2_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>WhatsApp us</span></a>
				</div>
			</div>
			<?php foreach ( $t['tiles'] as $i => $tile ) : ?>
				<?php if ( $tile['href'] ) : ?>
					<a class="bento__tile glass tilt reveal" href="<?php echo esc_url( $tile['href'] ); ?>">
				<?php else : ?>
					<button type="button" class="bento__tile glass tilt reveal" data-enquire data-source="contact-tile">
				<?php endif; ?>
					<span class="icon-orb"><?php echo iv2_icon( $tile['href'] ? 'mail' : 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<small><?php iv2_e( $tile['label'] ); ?></small>
					<b><?php iv2_e( $tile['title'] ); ?></b>
					<span><?php iv2_e( $tile['sub'] ); ?></span>
					<span class="bento__go"><?php echo iv2_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php echo $tile['href'] ? '</a>' : '</button>'; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $d['next'] ); ?>
		<ol class="timeline3d timeline3d--3">
			<?php foreach ( $d['next']['steps'] as $i => $s ) : ?>
				<li class="timeline3d__step reveal" style="--i:<?php echo (int) $i; ?>"><span class="timeline3d__node"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><div class="timeline3d__card glass tilt"><h3><?php iv2_e( $s['title'] ); ?></h3><p><?php iv2_e( $s['text'] ); ?></p></div></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<?php iv2_head( $d['visit'] ); ?>
		<div class="card-grid card-grid--3">
			<?php foreach ( $d['visit']['branches'] as $i => $b ) : ?>
				<article class="branch-card glass tilt reveal">
					<span class="branch-card__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<span class="icon-orb"><?php echo iv2_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php iv2_e( $b['name'] ); ?></h3>
					<p><?php iv2_e( $b['address'] ); ?></p>
					<a class="link-arrow" href="<?php echo esc_url( $b['maps'] ? $b['maps'] : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $b['name'] . ', ' . $b['address'] ) ); ?>" target="_blank" rel="noopener">Get directions <?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php $tm = $d['times']; ?>
<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $tm ); ?>
		<?php iv2_batch_table( '' ); ?>
	</div>
</section>

<?php $f = $d['faq']; ?>
<section class="sec">
	<div class="wrap split split--faq">
		<div class="reveal">
			<?php iv2_head( $f, 'left' ); ?>
			<div class="ask glass">
				<img src="<?php echo esc_url( INTELLEA_URI . '/assets/mascot/curious.webp' ); ?>" alt="" width="90" height="90" loading="lazy">
				<div><b><?php iv2_e( $f['moreTitle'] ); ?></b><p><?php iv2_e( $f['moreText'] ); ?></p><?php echo iv2_enquire_btn( 'Talk to us', '', 'btn btn--primary btn--sm', 'contact-faq' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</div>
		</div>
		<?php iv2_faq( $f['items'] ); ?>
	</div>
</section>
