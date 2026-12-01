<?php
/**
 * Home page (v2).
 *
 * @package Intellea
 */

$d    = iv2_data( 'home' );
$site = iv2_data( 'site' );
$cat  = iv2_catalog();
$h    = $d['hero'];
?>
<section class="hero hero--home">
	<canvas class="hero__scene" data-scene="logo" aria-hidden="true"></canvas>
	<div class="hero__grid-bg" aria-hidden="true"></div>
	<div class="wrap hero__inner">
		<div class="hero__copy">
			<p class="eyebrow reveal"><?php echo iv2_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( implode( ' · ', $h['where'] ) ); ?></p>
			<h1 class="h-display reveal">
				<?php echo esc_html( $h['lines'][0] ?? '' ); ?><br>
				<span class="hl"><?php echo esc_html( $h['lines'][1] ?? '' ); ?></span>
			</h1>
			<p class="lede reveal"><?php iv2_e( $h['lede'] ); ?></p>
			<div class="btn-row reveal">
				<?php echo iv2_enquire_btn( $h['button'], '', 'btn btn--primary btn--lg', 'home-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><span>Explore courses</span><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
			<div class="hero__proof reveal">
				<?php echo iv2_rating(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<ul class="hero__stats">
					<?php foreach ( $h['stats'] as $s ) : ?>
						<li><b><span data-count="<?php echo esc_attr( $s['value'] ); ?>"><?php iv2_e( $s['value'] ); ?></span><?php iv2_e( $s['suffix'] ); ?></b><small><?php iv2_e( $s['word'] . ' · ' . $s['label'] ); ?></small></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<div class="hero__stage" aria-hidden="true">
			<?php foreach ( array_slice( $h['photos'], 0, 3 ) as $i => $p ) : ?>
				<figure class="float-card float-card--<?php echo (int) $i + 1; ?>" data-depth="<?php echo esc_attr( 0.4 + $i * 0.3 ); ?>">
					<img src="<?php echo esc_url( $p['src'] ); ?>" alt="" decoding="async" width="600" height="450">
				</figure>
			<?php endforeach; ?>
			<div class="float-badge float-badge--a" data-depth="1.2"><?php echo iv2_icon( 'cap' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><b>Learn.</b> Build. Grow.</span></div>
			<div class="float-badge float-badge--b" data-depth="0.9"><?php echo iv2_icon( 'briefcase' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><b>Placement</b> support</span></div>
		</div>
	</div>
	<div class="hero__band">
		<div class="marquee marquee--band"><div class="marquee-track">
			<?php for ( $k = 0; $k < 3; $k++ ) : foreach ( $d['band'] as $b ) : ?>
				<span class="band-item"<?php echo $k ? ' aria-hidden="true"' : ''; ?>><?php echo iv2_icon( 'spark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php iv2_e( $b ); ?></span>
			<?php endforeach; endfor; ?>
		</div></div>
	</div>
</section>

<section class="sec sec--tight">
	<div class="wrap"><?php iv2_head( $d['alumni'] ); ?></div>
	<?php iv2_marquee( $site['alumniRows'] ); ?>
</section>

<section class="sec" id="featured-courses">
	<div class="wrap">
		<?php iv2_head( $d['courses'] ); ?>
		<?php
		$featured = array_slice( array_values( array_filter( array_map( function ( $s ) use ( $cat ) { return $cat[ $s ] ?? null; }, $d["courses"]["slugs"] ) ) ), 0, 9 );
		$tracks   = array_values( array_unique( array_map( function ( $c ) { return iv2_track( $c['title'] ); }, $featured ) ) );
		?>
		<div class="filter-bar reveal" data-filter-group="home">
			<button type="button" class="chip is-on" data-filter="all">All tracks</button>
			<?php foreach ( $tracks as $t ) : ?><button type="button" class="chip" data-filter="<?php echo esc_attr( $t ); ?>"><?php iv2_e( $t ); ?></button><?php endforeach; ?>
		</div>
		<div class="course-grid" data-filter-target="home">
			<?php foreach ( $featured as $c ) { iv2_course_card( $c ); } ?>
		</div>
		<p class="center-row"><a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><span>See all courses</span><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></p>
	</div>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $d['method'] ); ?>
		<ol class="timeline3d">
			<?php foreach ( $d['method']['steps'] as $i => $s ) : ?>
				<li class="timeline3d__step reveal" style="--i:<?php echo (int) $i; ?>">
					<span class="timeline3d__node"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<div class="timeline3d__card glass tilt">
						<h3><?php iv2_e( $s['title'] ); ?></h3>
						<p><?php iv2_e( $s['text'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<p class="timeline3d__ends"><span><?php iv2_e( $d['method']['ends'][0] ?? '' ); ?></span><span><?php iv2_e( $d['method']['ends'][1] ?? '' ); ?></span></p>
	</div>
</section>

<section class="sec">
	<div class="wrap split split--why">
		<div class="split__intro reveal">
			<p class="eyebrow"><?php iv2_e( $d['why']['eyebrow'] ); ?></p>
			<h2 class="h-title"><?php echo iv2_rich( $d['why']['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<p class="h-sub"><?php iv2_e( $d['why']['sub'] ); ?></p>
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/why-intellea' ) ); ?>"><span><?php iv2_e( $d['why']['link'] ); ?></span><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
		<ul class="flip-grid">
			<?php foreach ( $d['why']['cards'] as $i => $c ) : ?>
				<li class="flip reveal" style="--i:<?php echo (int) $i; ?>">
					<button type="button" class="flip__inner" aria-label="<?php echo esc_attr( $c['title'] . ' – turn the card' ); ?>">
						<span class="flip__face flip__front glass">
							<span class="icon-orb"><?php echo iv2_icon( array( 'code', 'users', 'target', 'rocket' )[ $i % 4 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<b class="flip__title"><?php iv2_e( $c['title'] ); ?></b>
							<span class="flip__text"><?php iv2_e( $c['text'] ); ?></span>
							<span class="flip__list"><?php foreach ( $c['list'] as $l ) : ?><span><?php echo iv2_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php iv2_e( $l ); ?></span><?php endforeach; ?></span>
							<span class="flip__hint">Turn the card ↻</span>
						</span>
						<span class="flip__face flip__back">
							<?php if ( $c['image'] ) : ?><img src="<?php echo esc_url( $c['image']['src'] ); ?>" alt="<?php echo esc_attr( $c['image']['alt'] ); ?>" loading="lazy" width="800" height="800"><?php endif; ?>
							<span class="flip__back-cap"><?php iv2_e( $c['title'] ); ?></span>
						</span>
					</button>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php $e = $d["experience"]; ?>
<section class="sec sec--glow" id="experience">
	<div class="wrap">
		<?php iv2_head( array( 'eyebrow' => $e['eyebrow'], 'title' => $e['title'] ) ); ?>
		<div class="split split--exp">
			<div class="exp-stage reveal">
				<?php if ( $e['photo'] ) : ?>
					<figure class="exp-photo tilt"><img src="<?php echo esc_url( $e['photo']['src'] ); ?>" alt="<?php echo esc_attr( $e['photo']['alt'] ); ?>" loading="lazy" width="576" height="1024"><figcaption><?php iv2_e( $e['label'] ); ?></figcaption></figure>
				<?php endif; ?>
				<div class="code-window glass" data-depth="1">
					<div class="code-window__bar"><i></i><i></i><i></i><span>intellea_project.py</span></div>
					<pre><code><?php echo wp_kses( $e['code'], array( 'span' => array( 'class' => array() ) ) ); ?></code></pre>
					<p class="code-window__status"><span class="live-dot"></span>Practical application in progress</p>
				</div>
				<ul class="skill-pills"><?php foreach ( $e['skills'] as $s ) : ?><li class="pill pill--glow"><?php iv2_e( $s ); ?></li><?php endforeach; ?></ul>
			</div>
			<div class="exp-body reveal">
				<p class="eyebrow"><?php iv2_e( $e['kicker'] ); ?></p>
				<h3 class="h-title h-title--sm"><?php iv2_e( $e['heading'] ); ?></h3>
				<p class="h-sub"><?php iv2_e( $e['text'] ); ?></p>
				<ol class="num-list">
					<?php foreach ( $e['points'] as $i => $p ) : ?>
						<li class="glass"><span class="num-list__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><div><small><?php iv2_e( $p['stage'] ); ?></small><b><?php iv2_e( $p['title'] ); ?></b><p><?php iv2_e( $p['text'] ); ?></p></div></li>
					<?php endforeach; ?>
				</ol>
				<a class="btn btn--primary" href="#featured-courses"><span><?php iv2_e( $e['cta'] ); ?></span><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</div>
	</div>
</section>

<?php $l = $d["lms"]; ?>
<section class="sec" id="lms">
	<div class="wrap">
		<?php iv2_head( $l ); ?>
		<div class="lms reveal" data-lms>
			<div class="lms__screen tilt tilt--soft">
				<div class="lms__bar"><i></i><i></i><i></i><span>Intellea LMS · Product tour</span></div>
				<div class="lms__frame">
					<video muted playsinline loop preload="metadata" poster="<?php echo esc_url( $l['poster'] ); ?>" width="1280" height="720" aria-label="A short tour of the Intellea learning platform">
						<?php foreach ( $l['sources'] as $s ) : ?><source src="<?php echo esc_url( $s['src'] ); ?>" type="video/mp4"<?php echo $s['media'] ? ' media="' . esc_attr( $s['media'] ) . '"' : ''; ?>><?php endforeach; ?>
					</video>
					<button type="button" class="lms__play" data-lms-play aria-label="Play the tour"><?php echo iv2_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</div>
			</div>
			<ol class="lms__chapters">
				<?php foreach ( $l['chapters'] as $i => $ch ) : ?>
					<li><button type="button" class="lms__ch glass" data-seek="<?php echo esc_attr( $ch['at'] ); ?>"><span class="lms__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><b><?php iv2_e( $ch['name'] ); ?></b><small><?php iv2_e( $ch['time'] ); ?></small></button></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<?php $m = $d['mentors']; ?>
<section class="sec sec--glow">
	<div class="wrap split split--mentor">
		<?php if ( $m['photo'] ) : ?>
			<figure class="mentor-photo reveal">
				<div class="holo-frame tilt tilt--strong"><img src="<?php echo esc_url( $m['photo']['src'] ); ?>" alt="<?php echo esc_attr( $m['photo']['alt'] ); ?>" loading="lazy" width="800" height="900"><span class="holo-frame__shine"></span></div>
				<span class="orbit orbit--1" aria-hidden="true"></span>
				<figcaption class="float-badge" data-depth="1"><?php echo iv2_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><b>Not just lessons.</b> People in your corner.</span></figcaption>
			</figure>
		<?php endif; ?>
		<div class="reveal">
			<?php iv2_head( $m, 'left' ); ?>
			<ul class="feature-list">
				<?php foreach ( $m['points'] as $i => $p ) : ?>
					<li class="glass tilt"><span class="icon-orb"><?php echo iv2_icon( array( 'briefcase', 'chat', 'cpu' )[ $i % 3 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><div><b><?php iv2_e( $p['title'] ); ?></b><p><?php iv2_e( $p['text'] ); ?></p></div></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<?php iv2_head( $d['success'] ); ?>
		<div class="offers reveal">
			<div class="offers__intro">
				<p class="eyebrow">Offer letter days</p>
				<h3 class="h-title h-title--sm"><?php echo iv2_rich( $d['success']['offerTitle'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
				<?php echo iv2_enquire_btn( $d['success']['offerCta'] ? $d['success']['offerCta'] : 'Your day could be next', '', 'btn btn--primary', 'home-offers' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="coverflow" data-coverflow>
				<?php foreach ( $site['offers'] as $i => $o ) : ?>
					<figure class="coverflow__item" data-i="<?php echo (int) $i; ?>"><img src="<?php echo esc_url( $o['src'] ); ?>" alt="<?php echo esc_attr( $o['title'] . ', ' . $o['place'] ); ?>" loading="lazy" width="1280" height="853"><figcaption><b><?php iv2_e( $o['title'] ); ?></b><small><?php iv2_e( $o['place'] ); ?></small></figcaption></figure>
				<?php endforeach; ?>
				<div class="coverflow__nav"><button type="button" class="round-btn" data-cf-prev aria-label="Previous photo"><?php echo iv2_icon( 'arrow', 'flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><button type="button" class="round-btn" data-cf-next aria-label="Next photo"><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></div>
			</div>
		</div>
		<h3 class="rail-title reveal">From our Google reviews</h3>
		<?php iv2_review_cards( $site['reviews'] ); ?>
		<h3 class="rail-title reveal">In their own words</h3>
		<?php iv2_video_cards( $site['videos'] ); ?>
	</div>
</section>

<section class="sec sec--tight">
	<div class="wrap"><?php iv2_head( $d['placed'] ); ?></div>
	<?php iv2_placed( $site['placed'] ); ?>
</section>

<?php $f = $d['faq']; ?>
<section class="sec">
	<div class="wrap split split--faq">
		<div class="reveal">
			<p class="eyebrow"><?php iv2_e( $f['eyebrow'] ); ?></p>
			<h2 class="h-title"><?php echo iv2_rich( $f['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<p class="h-sub"><?php iv2_e( $f['sub'] ); ?></p>
			<?php echo iv2_enquire_btn( $f['ask'] ? $f['ask'] : 'Ask us anything', '', 'btn btn--ghost', 'home-faq' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<?php iv2_faq( $f['items'] ); ?>
	</div>
</section>

<?php iv2_final( $d['final'] ); ?>
