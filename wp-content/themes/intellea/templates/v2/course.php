<?php
/**
 * Course page (v2).
 *
 * @package Intellea
 */

$slug = substr( intellea_route(), strlen( 'courses/' ) );
$c    = iv2_data( 'courses/' . $slug );
$cat  = iv2_catalog();
$site = iv2_data( 'site' );
$me   = $cat[ $slug ] ?? array( 'branches' => array(), 'title' => $c['title'] );
$next = iv2_next_batch();
$jump = array(
	'overview'      => 'Overview',
	'curriculum'    => 'Curriculum',
	'projects'      => 'Projects',
	'tools'         => 'Tools',
	'certification' => 'Certificate',
	'placement'     => 'Placement',
	'reviews'       => 'Reviews',
	'faq'           => 'FAQ',
);
?>
<section class="hero hero--course">
	<canvas class="hero__scene" data-scene="orb" data-track="<?php echo esc_attr( iv2_track( $c['title'] ) ); ?>" aria-hidden="true"></canvas>
	<div class="hero__grid-bg" aria-hidden="true"></div>
	<div class="wrap course-hero">
		<div class="course-hero__copy">
			<nav class="crumbs reveal" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/courses' ) ); ?>">Courses</a><span>/</span><span><?php iv2_e( $c['title'] ); ?></span></nav>
			<div class="course-hero__pills reveal">
				<span class="pill pill--glow"><?php iv2_e( iv2_track( $c['title'] ) ); ?></span>
				<span class="pill"><?php echo iv2_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php iv2_e( ! empty( $me['branches'] ) ? iv2_branch_name( $me['branches'][0] ) : 'Chennai' ); ?></span>
				<?php if ( ! empty( $me['level'] ) ) : ?><span class="pill"><?php echo iv2_icon( 'trend' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php iv2_e( $me['level'] ); ?></span><?php endif; ?>
			</div>
			<h1 class="h-display h-display--md reveal"><?php echo iv2_rich( $c['h1'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
			<ul class="ticks ticks--lg reveal">
				<?php foreach ( $c['points'] as $p ) : ?><li><?php echo iv2_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo wp_kses( $p, array( 'b' => array(), 'strong' => array(), 'em' => array() ) ); ?></span></li><?php endforeach; ?>
			</ul>
			<div class="hero__proof reveal">
				<?php echo iv2_rating( $c['rating'] ? $c['rating'] : '4.9', $c['reviewsCount'] ? $c['reviewsCount'] : '455 Google reviews' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="faces"><?php foreach ( array_slice( $c['faces'], 0, 6 ) as $f ) : ?><img src="<?php echo esc_url( $f ); ?>" alt="" width="40" height="40" loading="lazy"><?php endforeach; ?><span>500+ trained · 120+ projects built</span></div>
			</div>
			<ul class="chip-list reveal"><?php foreach ( $c['chips'] as $ch ) : ?><li class="glass"><?php echo iv2_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php iv2_e( $ch ); ?></li><?php endforeach; ?></ul>
			<div class="btn-row reveal">
				<?php echo iv2_enquire_btn( 'Enquire Now', $c['title'], 'btn btn--primary btn--lg', 'course-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( $c['brochure'] ) : ?>
					<button type="button" class="btn btn--ghost btn--lg" data-enquire data-course="<?php echo esc_attr( $c['title'] ); ?>" data-source="brochure" data-brochure="<?php echo esc_url( $c['brochure'] ); ?>"><?php echo iv2_icon( 'download' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>Download brochure</span></button>
				<?php endif; ?>
			</div>
		</div>
		<aside class="course-hero__card reveal" id="enquire-card">
			<div class="enquire-card glass">
				<div class="enquire-card__head">
					<span class="status-pill"><span class="live-dot"></span>Free counselling</span>
					<?php if ( $next['label'] ) : ?><span class="enquire-card__batch"><?php echo iv2_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Next batch <b><?php iv2_e( $next['label'] ); ?></b> · <?php iv2_e( $next['left'] ); ?> seats left</span><?php endif; ?>
				</div>
				<h3>Talk to a counsellor about this course</h3>
				<div class="enquire-card__form"><?php iv2_lead_form( 'course-page', $c['title'], 'Enquire Now' ); ?></div>
				<?php if ( $c['whatsapp'] ) : ?><a class="enquire-card__wa" href="<?php echo esc_url( $c['whatsapp'] ); ?>" target="_blank" rel="noopener"><?php echo iv2_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Prefer WhatsApp? Get fees &amp; batch dates instantly</a><?php endif; ?>
			</div>
		</aside>
	</div>
</section>

<nav class="jump" aria-label="On this page"><div class="wrap jump__inner"><?php foreach ( $jump as $id => $label ) : ?><a href="#<?php echo esc_attr( $id ); ?>"><?php iv2_e( $label ); ?></a><?php endforeach; ?></div></nav>

<section class="sec sec--tight">
	<div class="wrap"><?php iv2_head( array( 'eyebrow' => 'Where alumni work', 'title' => 'Intellea <b>alumni</b> work at leading tech companies and growing startups' ) ); ?></div>
	<?php iv2_marquee( $site['alumniRows'] ); ?>
</section>

<section class="sec" id="overview">
	<div class="wrap split split--overview">
		<div class="reveal">
			<?php iv2_head( $c['overview'], 'left' ); ?>
			<div class="prose prose--clamp" data-clamp><?php foreach ( $c['overview']['paras'] as $p ) : ?><p><?php echo wp_kses_post( $p ); ?></p><?php endforeach; ?></div>
			<button type="button" class="link-btn" data-clamp-toggle>Read more</button>
		</div>
		<div class="course-visual reveal">
			<?php foreach ( array_slice( $c['photos'], 0, 3 ) as $i => $p ) : ?>
				<figure class="course-visual__shot course-visual__shot--<?php echo (int) $i + 1; ?> tilt"><img src="<?php echo esc_url( $p['src'] ); ?>" alt="<?php echo esc_attr( $p['alt'] ); ?>" loading="lazy" width="700" height="520"></figure>
			<?php endforeach; ?>
			<?php if ( $c['railTools'] ) : ?>
				<div class="course-visual__tools glass"><small>Tools you’ll use</small><ul><?php foreach ( $c['railTools'] as $t ) : ?><li title="<?php echo esc_attr( $t['name'] ); ?>"><?php echo iv2_tool_svg( $t['svg'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li><?php endforeach; ?></ul></div>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $c['batches'] ); ?>
		<?php iv2_batch_table( $c['title'] ); ?>
	</div>
</section>

<?php $w = $c['who']; ?>
<section class="sec">
	<div class="wrap">
		<?php iv2_head( $w ); ?>
		<div class="card-grid card-grid--4">
			<?php foreach ( $w['cards'] as $i => $card ) : ?>
				<article class="feature-card glass tilt reveal" style="--i:<?php echo (int) $i; ?>"><span class="icon-orb"><?php echo iv2_icon( array( 'spark', 'code', 'rocket', 'heart' )[ $i % 4 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><h3><?php iv2_e( $card['title'] ); ?></h3><p><?php iv2_e( $card['text'] ); ?></p></article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php $cu = $c['curriculum']; ?>
<section class="sec sec--glow" id="curriculum">
	<div class="wrap">
		<?php iv2_head( $cu ); ?>
		<div class="curriculum" data-tabs>
			<div class="curriculum__tabs" role="tablist">
				<?php foreach ( $cu['phases'] as $i => $ph ) : ?>
					<?php $parts = array_map( 'trim', explode( '·', $ph['name'] ) ); ?>
					<button type="button" role="tab" class="curriculum__tab glass<?php echo 0 === $i ? ' is-on' : ''; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-tab="<?php echo (int) $i; ?>">
						<small><?php iv2_e( $parts[0] ? ucwords( strtolower( $parts[0] ) ) : 'Phase ' . ( $i + 1 ) ); ?> · <?php echo count( $ph['modules'] ); ?> modules</small>
						<b><?php iv2_e( isset( $parts[1] ) ? ucwords( strtolower( $parts[1] ) ) : $ph['name'] ); ?></b>
					</button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $cu['phases'] as $i => $ph ) : ?>
				<div class="curriculum__panel" role="tabpanel" data-panel="<?php echo (int) $i; ?>"<?php echo $i ? ' hidden' : ''; ?>>
					<div class="faq" data-accordion>
						<?php foreach ( $ph['modules'] as $k => $mod ) : ?>
							<details class="module glass"<?php echo 0 === $k ? ' open' : ''; ?>>
								<summary>
									<span class="module__no"><?php iv2_e( $mod['no'] ); ?></span>
									<span class="module__head"><b><?php iv2_e( $mod['title'] ); ?></b><small><?php iv2_e( $mod['summary'] ); ?></small></span>
									<span class="faq__icon"><?php echo iv2_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</summary>
								<div class="module__body">
									<ul class="ticks"><?php foreach ( $mod['topics'] as $tp ) : ?><li><?php echo iv2_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php iv2_e( $tp ); ?></span></li><?php endforeach; ?></ul>
									<p class="module__meta"><?php if ( $mod['level'] ) : ?><span class="pill"><?php echo iv2_icon( 'trend' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php iv2_e( $mod['level'] ); ?></span><?php endif; ?><?php if ( $mod['build'] ) : ?><span class="pill pill--glow"><?php echo iv2_icon( 'rocket' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php iv2_e( $mod['build'] ); ?></span><?php endif; ?></p>
								</div>
							</details>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php $pr = $c['projects']; ?>
<?php if ( $pr['items'] ) : ?>
<section class="sec" id="projects">
	<div class="wrap">
		<?php iv2_head( $pr ); ?>
		<div class="card-grid card-grid--3 project-grid">
			<?php foreach ( $pr['items'] as $i => $p ) : ?>
				<article class="project glass tilt reveal" style="--i:<?php echo (int) $i; ?>"><span class="project__tag"><?php iv2_e( $p['tag'] ); ?></span><h3><?php iv2_e( $p['title'] ); ?></h3><p><?php iv2_e( $p['text'] ); ?></p><span class="project__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span></article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php $tl = $c['tools']; ?>
<section class="sec sec--glow" id="tools">
	<div class="wrap">
		<?php iv2_head( $tl ); ?>
		<ul class="tool-grid">
			<?php foreach ( $tl['items'] as $i => $t ) : ?>
				<li class="tool glass tilt reveal" style="--i:<?php echo (int) $i; ?>"><span class="tool__icon"><?php echo iv2_tool_svg( $t['svg'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><b><?php iv2_e( $t['name'] ); ?></b></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php if ( $c['mentors']['items'] ) : ?>
<section class="sec">
	<div class="wrap">
		<?php iv2_head( $c['mentors'] ); ?>
		<?php iv2_mentor_cards( $c['mentors']['items'] ); ?>
	</div>
</section>
<?php endif; ?>

<?php $ce = $c['cert']; ?>
<section class="sec sec--glow" id="certification">
	<div class="wrap split split--cert">
		<div class="cert3d reveal">
			<div class="cert3d__card tilt tilt--strong">
				<?php if ( $ce['image'] ) : ?><img src="<?php echo esc_url( $ce['image'] ); ?>" alt="Sample Intellea certificate" loading="lazy" width="1100" height="780"><?php endif; ?>
				<span class="cert3d__title"><?php iv2_e( $ce['name'] ); ?></span>
				<span class="cert3d__name">Your name here</span>
				<span class="holo-frame__shine"></span>
			</div>
		</div>
		<div class="reveal">
			<?php iv2_head( $ce, 'left' ); ?>
			<ul class="feature-list">
				<?php foreach ( $ce['items'] as $i => $it ) : ?><li class="glass"><span class="icon-orb"><?php echo iv2_icon( array( 'shield', 'globe', 'award' )[ $i % 3 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><div><b><?php iv2_e( $it['title'] ); ?></b><p><?php iv2_e( $it['text'] ); ?></p></div></li><?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<?php $pl = $c['placement']; ?>
<section class="sec" id="placement">
	<div class="wrap">
		<div class="place-panel glass reveal">
			<div class="place-panel__main">
				<p class="eyebrow"><?php iv2_e( $pl['eyebrow'] ); ?></p>
				<h2 class="h-title h-title--sm"><?php iv2_e( $pl['title'] ); ?></h2>
				<p class="h-sub"><?php iv2_e( $pl['sub'] ); ?></p>
				<div class="mini-stats"><?php foreach ( $pl['stats'] as $s ) : ?><span><b><?php iv2_e( $s['value'] ); ?></b><?php iv2_e( $s['label'] ); ?></span><?php endforeach; ?></div>
				<?php echo iv2_enquire_btn( $pl['cta'] ? $pl['cta'] : 'Talk to a placement counsellor', $c['title'], 'btn btn--primary', 'course-placement' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<ol class="road">
				<?php foreach ( $pl['steps'] as $i => $s ) : ?><li><span class="road__n"><?php echo (int) $i + 1; ?></span><div><b><?php iv2_e( $s['title'] ); ?></b><p><?php iv2_e( $s['text'] ); ?></p></div></li><?php endforeach; ?>
				<li class="road__goal"><span class="road__n"><?php echo iv2_icon( 'award' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><div><b>Hired</b></div></li>
			</ol>
		</div>
	</div>
</section>

<?php $sk = $c['skills']; ?>
<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $sk ); ?>
		<ul class="check-grid">
			<?php foreach ( $sk['items'] as $i => $s ) : ?><li class="glass reveal" style="--i:<?php echo (int) $i; ?>"><?php echo iv2_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php iv2_e( $s ); ?></span></li><?php endforeach; ?>
		</ul>
	</div>
</section>

<?php $ro = $c['roles']; ?>
<section class="sec">
	<div class="wrap">
		<?php iv2_head( $ro ); ?>
		<div class="card-grid card-grid--4">
			<?php foreach ( $ro['cards'] as $i => $r ) : ?>
				<article class="feature-card glass tilt reveal" style="--i:<?php echo (int) $i; ?>"><span class="icon-orb"><?php echo iv2_icon( 'briefcase' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><h3><?php iv2_e( $r['title'] ); ?></h3><p><?php iv2_e( $r['text'] ); ?></p></article>
			<?php endforeach; ?>
		</div>
		<?php if ( $ro['table']['rows'] ) : ?>
			<div class="salary glass reveal">
				<table>
					<thead><tr><?php foreach ( $ro['table']['head'] as $th ) : ?><th scope="col"><?php iv2_e( $th ); ?></th><?php endforeach; ?></tr></thead>
					<tbody><?php foreach ( $ro['table']['rows'] as $row ) : ?><tr><?php foreach ( $row as $k => $td ) : ?><td data-label="<?php echo esc_attr( $ro['table']['head'][ $k ] ?? '' ); ?>"><?php echo 0 === $k ? '<b>' . esc_html( $td ) . '</b>' : '<span class="amt">' . esc_html( $td ) . '</span>'; ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="sec sec--glow" id="reviews">
	<div class="wrap">
		<?php iv2_head( $c['videos']['title'] ? $c['videos'] : array( 'eyebrow' => 'Video stories', 'title' => 'Hear it from our learners' ) ); ?>
		<?php iv2_video_cards( $site['videos'] ); ?>
		<?php if ( $c['reviews']['items'] ) : ?>
			<h3 class="rail-title reveal"><?php iv2_e( $c['reviews']['title'] ? wp_strip_all_tags( $c['reviews']['title'] ) : 'In their own words' ); ?></h3>
			<?php iv2_review_cards( $c['reviews']['items'] ); ?>
		<?php endif; ?>
	</div>
</section>

<?php if ( $c['placed']['items'] ) : ?>
<section class="sec">
	<div class="wrap">
		<?php iv2_head( array( 'eyebrow' => 'Proudly placed', 'title' => 'Our learners, now at <b>leading companies</b>', 'sub' => $c['placed']['sub'] ) ); ?>
		<?php iv2_placed( $c['placed']['items'], true ); ?>
	</div>
</section>
<?php endif; ?>

<section class="sec sec--glow" id="faq">
	<div class="wrap">
		<?php iv2_head( $c['faq'] ); ?>
		<div class="narrow"><?php iv2_faq( $c['faq']['items'] ); ?></div>
	</div>
</section>

<?php $more = array_values( array_filter( array_map( function ( $s ) use ( $cat ) { return $cat[ $s ] ?? null; }, $c['more']['slugs'] ) ) ); ?>
<?php if ( $more ) : ?>
<section class="sec">
	<div class="wrap">
		<?php iv2_head( $c['more'] ); ?>
		<div class="course-grid"><?php foreach ( $more as $m ) { iv2_course_card( $m ); } ?></div>
		<p class="center-row"><a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><span><?php iv2_e( $c['more']['all'] ? $c['more']['all'] : 'See all courses' ); ?></span><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></p>
	</div>
</section>
<?php endif; ?>

<?php iv2_final( $c['final'] ); ?>
