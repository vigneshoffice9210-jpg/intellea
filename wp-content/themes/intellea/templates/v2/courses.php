<?php
/**
 * Course catalogue (v2): /courses, /courses/anna-nagar, /courses/sholinganallur.
 *
 * @package Intellea
 */

$d       = iv2_data( 'courses' );
$route   = intellea_route();
$branch  = 'courses' === $route ? 'perungudi' : substr( $route, strlen( 'courses/' ) );
$courses = iv2_listed_courses();
$tracks  = array_values( array_unique( array_map( function ( $c ) { return iv2_track( $c['title'] ); }, $courses ) ) );
sort( $tracks );
$counts  = array();
foreach ( $courses as $c ) {
	foreach ( $c['branches'] as $b ) {
		$counts[ $b ] = ( $counts[ $b ] ?? 0 ) + 1;
	}
}
?>
<section class="hero hero--catalog">
	<canvas class="hero__scene" data-scene="grid" aria-hidden="true"></canvas>
	<div class="hero__grid-bg" aria-hidden="true"></div>
	<div class="wrap">
		<?php iv2_head( $d['hero'], 'center', 'h1' ); ?>
		<div class="catalog-controls glass reveal" data-catalog data-branch="<?php echo esc_attr( $branch ); ?>">
			<div class="catalog-controls__row">
				<span class="catalog-controls__label"><?php echo iv2_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Branch</span>
				<div class="seg" role="tablist" aria-label="Branch">
					<?php foreach ( array( 'perungudi', 'anna-nagar', 'sholinganallur' ) as $b ) : ?>
						<a role="tab" class="seg__btn<?php echo $b === $branch ? ' is-on' : ''; ?>" aria-selected="<?php echo $b === $branch ? 'true' : 'false'; ?>" data-branch-btn="<?php echo esc_attr( $b ); ?>" href="<?php echo esc_url( home_url( 'perungudi' === $b ? '/courses' : '/courses/' . $b ) ); ?>"><?php iv2_e( iv2_branch_name( $b ) ); ?> <small><?php echo (int) ( $counts[ $b ] ?? 0 ); ?></small></a>
					<?php endforeach; ?>
				</div>
				<label class="search"><?php echo iv2_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input type="search" placeholder="Search courses or tools" data-catalog-search aria-label="Search courses"></label>
			</div>
			<div class="filter-bar" data-filter-group="catalog">
				<button type="button" class="chip is-on" data-filter="all">All tracks</button>
				<?php foreach ( $tracks as $t ) : ?><button type="button" class="chip" data-filter="<?php echo esc_attr( $t ); ?>"><?php iv2_e( $t ); ?></button><?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section class="sec sec--flush-top">
	<div class="wrap">
		<div class="course-grid" data-filter-target="catalog">
			<?php foreach ( $courses as $c ) { iv2_course_card( $c ); } ?>
		</div>
		<p class="empty-state" data-catalog-empty hidden>No courses match. Try another track or search, or <button type="button" class="link-btn" data-enquire>ask a counsellor</button>.</p>
	</div>
</section>

<section class="sec sec--glow">
	<div class="wrap">
		<?php iv2_head( $d['includes'] ); ?>
		<div class="card-grid card-grid--3">
			<?php foreach ( $d['includes']['items'] as $i => $c ) : ?>
				<article class="feature-card glass tilt reveal" style="--i:<?php echo (int) $i; ?>">
					<span class="feature-card__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<span class="icon-orb"><?php echo iv2_icon( array( 'users', 'code', 'chat', 'briefcase', 'award', 'calendar' )[ $i % 6 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php iv2_e( $c['title'] ); ?></h3>
					<p><?php iv2_e( $c['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
		<?php $next = iv2_next_batch(); ?>
		<div class="info-strip glass reveal">
			<div><?php echo iv2_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><small>Next batch</small><b><?php iv2_e( $next['label'] ); ?></b></span></div>
			<div><?php echo iv2_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><small>Class hours</small><b>9:30 AM to 8:00 PM</b></span></div>
			<div><?php echo iv2_icon( 'layers' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><small>Batches</small><b>Weekday and weekend</b></span></div>
			<div><?php echo iv2_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><small>Where</small><b>In the classroom, Chennai</b></span></div>
		</div>
	</div>
</section>

<?php iv2_final( $d['final'] ); ?>
