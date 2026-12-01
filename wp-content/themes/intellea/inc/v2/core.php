<?php
/**
 * Intellea v2 design: data loading, icons, batches and shared UI components.
 *
 * Page content lives in content/data/*.json (extracted from the original site)
 * and is rendered by templates/v2/*.php with these components.
 *
 * @package Intellea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ */
/* Data                                                                */
/* ------------------------------------------------------------------ */

/**
 * Load content/data/<name>.json (URL tokens filled).
 *
 * @param string $name File name without extension, e.g. "home" or "courses/<slug>".
 * @return array
 */
function iv2_data( $name ) {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$raw            = intellea_part( 'content/data/' . $name . '.json' );
		$data           = $raw ? json_decode( $raw, true ) : null;
		$cache[ $name ] = is_array( $data ) ? $data : array();
	}
	return $cache[ $name ];
}

/**
 * Course catalogue keyed by slug.
 *
 * @return array
 */
function iv2_catalog() {
	static $by = null;
	if ( null === $by ) {
		$by = array();
		foreach ( iv2_data( 'catalog' ) as $c ) {
			$by[ $c['slug'] ] = $c;
		}
	}
	return $by;
}

/**
 * Courses shown on the catalogue (in their original order).
 *
 * @return array
 */
function iv2_listed_courses() {
	return array_values( array_filter( iv2_catalog(), function ( $c ) { return ! isset( $c['listed'] ) || $c['listed']; } ) );
}

/**
 * URL of a course page.
 *
 * @param string $slug Slug.
 * @return string
 */
function iv2_course_url( $slug ) {
	return home_url( '/courses/' . $slug );
}

/**
 * Branch label for a branch key.
 *
 * @param string $key perungudi|anna-nagar|sholinganallur.
 * @return string
 */
function iv2_branch_name( $key ) {
	$names = array( 'perungudi' => 'Perungudi', 'anna-nagar' => 'Anna Nagar', 'sholinganallur' => 'Sholinganallur' );
	return isset( $names[ $key ] ) ? $names[ $key ] : 'Chennai';
}

/**
 * Track (category) of a course, from its title.
 *
 * @param string $title Course title.
 * @return string
 */
function iv2_track( $title ) {
	$map = array(
		'Data & Analytics' => '/data|snowflake|fabric|etl/i',
		'AI & ML'          => '/\bai\b|generative|mlops|machine/i',
		'Cloud & DevOps'   => '/aws|devops|cloud/i',
		'Development'      => '/full stack|python|servicenow|salesforce/i',
		'Testing'          => '/selenium|playwright|testing/i',
		'Security'         => '/cyber|security/i',
		'Marketing'        => '/marketing/i',
	);
	foreach ( array( 'Marketing', 'Security', 'Testing', 'AI & ML', 'Cloud & DevOps', 'Data & Analytics', 'Development' ) as $t ) {
		if ( preg_match( $map[ $t ], $title ) ) {
			return $t;
		}
	}
	return 'Development';
}

/* ------------------------------------------------------------------ */
/* Escaping helpers                                                    */
/* ------------------------------------------------------------------ */

/**
 * Echo escaped text.
 *
 * @param string $s Text.
 */
function iv2_e( $s ) {
	echo esc_html( (string) $s );
}

/**
 * Inline rich text (headings): b/strong/em become gradient highlights.
 *
 * @param string $html HTML.
 * @return string
 */
function iv2_rich( $html ) {
	$html = wp_kses( (string) $html, array( 'b' => array(), 'strong' => array(), 'em' => array(), 'br' => array() ) );
	return preg_replace( '#<(b|strong|em)>#', '<span class="hl">', preg_replace( '#</(b|strong|em)>#', '</span>', $html ) );
}

/**
 * Paragraph-level HTML from the content files (links, lists, bold allowed).
 *
 * @param string $html HTML.
 * @return string
 */
function iv2_html( $html ) {
	return wp_kses_post( (string) $html );
}

/* ------------------------------------------------------------------ */
/* Icons (24px stroke icons)                                           */
/* ------------------------------------------------------------------ */

/**
 * Inline SVG icon.
 *
 * @param string $name  Icon name.
 * @param string $class Extra class.
 * @return string
 */
function iv2_icon( $name, $class = '' ) {
	$p = array(
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-up'  => '<path d="M7 17 17 7M8 7h9v9"/>',
		'check'     => '<path d="M20 6 9 17l-5-5"/>',
		'chevron'   => '<path d="m6 9 6 6 6-6"/>',
		'close'     => '<path d="M18 6 6 18M6 6l12 12"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'play'      => '<path d="M7 4.5v15l12-7.5z" fill="currentColor"/>',
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'whatsapp'  => '<path d="M3 21l1.7-5A8.5 8.5 0 1 1 8 19.4z"/><path d="M9 9.5c.3 1.6 1.9 3.8 4 4.6l1.2-1.2 1.8.8c-.2 1-1.1 1.8-2.2 1.6-3.2-.6-5.6-3-6.2-6.2-.2-1.1.6-2 1.6-2.2l.8 1.8z"/>',
		'pin'       => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'calendar'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'users'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/>',
		'spark'     => '<path d="M12 3l2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2z"/>',
		'code'      => '<path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/>',
		'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"/>',
		'award'     => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14.5-1.5 7 5-3 5 3-1.5-7"/>',
		'chat'      => '<path d="M4 5h16v11H9l-5 4z"/>',
		'shield'    => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'book'      => '<path d="M4 4h6a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H4zM20 4h-6a3 3 0 0 0-3 3"/><path d="M20 4v14h-7"/>',
		'rocket'    => '<path d="M5 15c-1.5 1.5-2 5-2 5s3.5-.5 5-2M14 4c3-1 6 0 6 0s1 3 0 6l-6 6-6-6z"/><circle cx="15" cy="9" r="1.5"/><path d="M8 10 5 10l2-4h4M14 16v3l-4 2v-4"/>',
		'layers'    => '<path d="m12 3 9 5-9 5-9-5z"/><path d="m3 13 9 5 9-5"/>',
		'target'    => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
		'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'quote'     => '<path d="M9 7H5v6h4l-2 4M19 7h-4v6h4l-2 4"/>',
		'download'  => '<path d="M12 4v11M7 10l5 5 5-5M5 20h14"/>',
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'cap'       => '<path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c3 2.5 9 2.5 12 0v-5M22 9v6"/>',
		'trend'     => '<path d="m3 17 6-6 4 4 8-8M15 7h6v6"/>',
		'star'      => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z" fill="currentColor"/>',
		'cpu'       => '<rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/><rect x="9.5" y="9.5" width="5" height="5"/>',
		'heart'     => '<path d="M12 20s-8-4.6-8-10.5A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 8 2.5C20 15.4 12 20 12 20z"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>',
		'facebook'  => '<path d="M14 21v-8h3l.5-3.5H14V7.8c0-1 .3-1.8 1.8-1.8h1.8V3a24 24 0 0 0-2.6-.1c-2.6 0-4.4 1.6-4.4 4.5v2.1H7.7V13h2.9v8"/>',
		'linkedin'  => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/>',
		'youtube'   => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3z" fill="currentColor"/>',
		'x'         => '<path d="M4 4l16 16M20 4 4 20"/>',
	);
	$body = isset( $p[ $name ] ) ? $p[ $name ] : $p['spark'];
	return '<svg class="ic ' . esc_attr( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

/* ------------------------------------------------------------------ */
/* Contact details and batches                                         */
/* ------------------------------------------------------------------ */

/**
 * Site contact details.
 *
 * @return array
 */
function iv2_contact() {
	return array(
		'phone'    => '+91 74488 48481',
		'tel'      => 'tel:+917448848481',
		'wa'       => 'https://wa.me/917448848481',
		'email'    => 'info@intelleatech.com',
		'hours'    => 'Mon–Sat, 9am–7pm IST',
		'branches' => iv2_data( 'contact' )['visit']['branches'] ?? array(),
		'social'   => array(
			'instagram' => 'https://www.instagram.com/intelleaofficial/',
			'facebook'  => 'https://www.facebook.com/people/Intellea/61590995575870/',
			'linkedin'  => 'https://www.linkedin.com/company/intelleaofficial/',
			'youtube'   => 'https://www.youtube.com/@intellea',
			'x'         => 'https://x.com/Intellea_',
		),
	);
}

/**
 * Upcoming batch slots with seats (same rules as the seats endpoint).
 *
 * @return array[] Each: date (Y-m-d), label (Nov 30), day, name, time, total, filled, left.
 */
function iv2_batches() {
	static $out = null;
	if ( null !== $out ) {
		return $out;
	}
	$opts   = intellea_options();
	$config = json_decode( intellea_part( 'content/config.json' ), true );
	$slots  = isset( $config['batches']['slots'] ) ? $config['batches']['slots'] : array();
	$today  = new DateTimeImmutable( 'now', wp_timezone() );
	$monday = 1 === (int) $today->format( 'N' ) ? $today : $today->modify( 'next monday' );
	$total  = max( 1, (int) $opts['seats_total'] );
	$out    = array();
	foreach ( $slots as $slot ) {
		$d      = $monday->modify( '+' . ( 7 * ( max( 1, (int) $slot['from'] ) - 1 ) ) . ' days' );
		$filled = isset( $opts['seats_filled'][ $slot['name'] ] ) ? min( $total, max( 0, (int) $opts['seats_filled'][ $slot['name'] ] ) ) : 0;
		$out[]  = array(
			'date'   => $d->format( 'Y-m-d' ),
			'label'  => $d->format( 'M j' ),
			'day'    => $d->format( 'l' ),
			'name'   => $slot['name'],
			'time'   => $slot['time'],
			'total'  => $total,
			'filled' => $filled,
			'left'   => $total - $filled,
		);
	}
	usort( $out, function ( $a, $b ) { return strcmp( $a['date'], $b['date'] ) ?: strcmp( $a['time'], $b['time'] ); } );
	return $out;
}

/**
 * The next batch: date label and seats left in its fullest-open slot.
 *
 * @return array{label:string,left:int}
 */
function iv2_next_batch() {
	$b = iv2_batches();
	if ( ! $b ) {
		return array( 'label' => '', 'left' => 0 );
	}
	$first = array_filter( $b, function ( $x ) use ( $b ) { return $x['date'] === $b[0]['date']; } );
	return array( 'label' => $b[0]['label'], 'left' => min( wp_list_pluck( $first, 'left' ) ) );
}

/* ------------------------------------------------------------------ */
/* UI components                                                       */
/* ------------------------------------------------------------------ */

/**
 * Section heading.
 *
 * @param array  $h     eyebrow/title/sub.
 * @param string $align center|left.
 * @param string $tag   h1|h2.
 */
function iv2_head( $h, $align = 'center', $tag = 'h2' ) {
	if ( empty( $h['title'] ) && empty( $h['eyebrow'] ) ) {
		return;
	}
	echo '<header class="sec-head sec-head--' . esc_attr( $align ) . ' reveal">';
	if ( ! empty( $h['eyebrow'] ) ) {
		echo '<p class="eyebrow">' . esc_html( $h['eyebrow'] ) . '</p>';
	}
	if ( ! empty( $h['title'] ) ) {
		echo '<' . $tag . ' class="h-title">' . iv2_rich( $h['title'] ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( ! empty( $h['sub'] ) ) {
		echo '<p class="h-sub">' . esc_html( $h['sub'] ) . '</p>';
	}
	echo '</header>';
}

/**
 * Button that opens the counselling form.
 *
 * @param string $label  Label.
 * @param string $course Course to preselect.
 * @param string $class  Extra classes.
 * @param string $source Lead source.
 * @return string
 */
function iv2_enquire_btn( $label = 'Book a free counselling session', $course = '', $class = 'btn btn--primary', $source = 'website-enquiry' ) {
	return '<button type="button" class="' . esc_attr( $class ) . '" data-enquire data-course="' . esc_attr( $course ) . '" data-source="' . esc_attr( $source ) . '"><span>' . esc_html( $label ) . '</span>' . iv2_icon( 'arrow' ) . '</button>';
}

/**
 * Infinite logo marquee rows.
 *
 * @param array $rows Rows of {src,name}.
 */
function iv2_marquee( $rows ) {
	echo '<div class="marquee-stack">';
	foreach ( $rows as $i => $row ) {
		if ( ! $row ) {
			continue;
		}
		echo '<div class="marquee' . ( $i % 2 ? ' marquee--rev' : '' ) . '"><div class="marquee-track">';
		for ( $k = 0; $k < 2; $k++ ) {
			foreach ( $row as $l ) {
				echo '<span class="logo-chip"' . ( $k ? ' aria-hidden="true"' : '' ) . '><img src="' . esc_url( $l['src'] ) . '" alt="" loading="lazy" decoding="async"><span>' . esc_html( $l['name'] ) . '</span></span>';
			}
		}
		echo '</div></div>';
	}
	echo '</div>';
}

/**
 * Course card.
 *
 * @param array $c Catalogue entry.
 */
function iv2_course_card( $c ) {
	$url    = iv2_course_url( $c['slug'] );
	$branch = ! empty( $c['branches'] ) ? iv2_branch_name( $c['branches'][0] ) : 'Chennai';
	?>
	<article class="course-card tilt reveal" data-branch="<?php echo esc_attr( implode( ' ', (array) $c['branches'] ) ); ?>" data-track="<?php echo esc_attr( iv2_track( $c['title'] ) ); ?>" data-title="<?php echo esc_attr( strtolower( $c['title'] . ' ' . implode( ' ', (array) $c['tags'] ) ) ); ?>">
		<a class="course-card__media" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( ! empty( $c['image'] ) ) : ?>
				<img src="<?php echo esc_url( $c['image'] ); ?>" alt="" loading="lazy" decoding="async" width="1000" height="563">
			<?php endif; ?>
			<span class="course-card__glare"></span>
		</a>
		<div class="course-card__body">
			<div class="course-card__meta">
				<span class="pill pill--glow"><?php echo esc_html( iv2_track( $c['title'] ) ); ?></span>
				<span class="pill"><?php echo iv2_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $branch ); ?></span>
			</div>
			<h3 class="course-card__title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $c['title'] ); ?></a></h3>
			<p class="course-card__text"><?php echo esc_html( $c['teaser'] ); ?></p>
			<?php if ( ! empty( $c['tags'] ) ) : ?>
				<ul class="tags"><?php foreach ( array_slice( $c['tags'], 0, 5 ) as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
			<?php endif; ?>
			<div class="course-card__foot">
				<span class="course-card__level"><?php echo iv2_icon( 'trend' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $c['level'] ); ?></span>
				<a class="link-arrow" href="<?php echo esc_url( $url ); ?>">Details <?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</div>
	</article>
	<?php
}

/**
 * Text review cards (Google reviews / learner notes).
 *
 * @param array $items Items: name, course, initials, text.
 */
function iv2_review_cards( $items ) {
	echo '<div class="rail" data-rail><div class="rail__track">';
	foreach ( $items as $r ) {
		?>
		<figure class="review glass tilt">
			<div class="review__stars" aria-label="5 out of 5 stars"><?php echo str_repeat( iv2_icon( 'star' ), 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<blockquote><?php echo esc_html( $r['text'] ); ?></blockquote>
			<figcaption>
				<span class="avatar"><?php echo esc_html( $r['initials'] ? $r['initials'] : mb_substr( $r['name'], 0, 1 ) ); ?></span>
				<span><b><?php echo esc_html( $r['name'] ? $r['name'] : 'Google review' ); ?></b><small><?php echo esc_html( ! empty( $r['course'] ) ? $r['course'] : 'Google review' ); ?></small></span>
			</figcaption>
		</figure>
		<?php
	}
	echo '</div>';
	iv2_rail_controls();
	echo '</div>';
}

/**
 * Prev/next buttons for a horizontal rail.
 */
function iv2_rail_controls() {
	echo '<div class="rail__nav"><button type="button" class="round-btn" data-rail-prev aria-label="Previous">' . iv2_icon( 'arrow', 'flip' ) . '</button><button type="button" class="round-btn" data-rail-next aria-label="Next">' . iv2_icon( 'arrow' ) . '</button></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Video story cards (YouTube, opened in a lightbox).
 *
 * @param array $items Items: yt, name, line.
 */
function iv2_video_cards( $items ) {
	echo '<div class="rail" data-rail><div class="rail__track rail__track--videos">';
	foreach ( $items as $v ) {
		?>
		<button type="button" class="video-card tilt" data-yt="<?php echo esc_attr( $v['yt'] ); ?>" aria-label="<?php echo esc_attr( 'Play ' . $v['name'] . '’s story' ); ?>">
			<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $v['yt'] ); ?>/hqdefault.jpg" alt="" loading="lazy" decoding="async">
			<span class="video-card__play"><?php echo iv2_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="video-card__cap"><b><?php echo esc_html( $v['name'] ); ?></b><small><?php echo esc_html( $v['line'] ); ?></small></span>
		</button>
		<?php
	}
	echo '</div>';
	iv2_rail_controls();
	echo '</div>';
}

/**
 * Placed learner posters.
 *
 * @param array $items Items: src, alt, name, role, company, package.
 * @param bool  $grid  Grid (true) or marquee (false).
 */
function iv2_placed( $items, $grid = false ) {
	if ( ! $items ) {
		return;
	}
	echo $grid ? '<ul class="placed-grid">' : '<div class="marquee marquee--slow placed-marquee"><div class="marquee-track">';
	$loops = $grid ? 1 : 2;
	for ( $k = 0; $k < $loops; $k++ ) {
		foreach ( $items as $p ) {
			$tag = $grid ? 'li' : 'span';
			echo '<' . $tag . ' class="placed-card tilt' . ( $grid ? ' reveal' : '' ) . '"' . ( $k ? ' aria-hidden="true"' : '' ) . '>';
			echo '<img src="' . esc_url( $p['src'] ) . '" alt="' . esc_attr( $p['alt'] ) . '" loading="lazy" decoding="async" width="640" height="800">';
			if ( $p['company'] ) {
				echo '<span class="placed-card__info"><b>' . esc_html( $p['name'] ) . '</b><small>' . esc_html( $p['role'] . ' · ' . $p['company'] ) . '</small><em>' . esc_html( $p['package'] ) . '</em></span>';
			}
			echo '</' . $tag . '>';
		}
	}
	echo $grid ? '</ul>' : '</div></div>';
}

/**
 * FAQ accordion (one open at a time).
 *
 * @param array $items Items: q, a (HTML).
 */
function iv2_faq( $items ) {
	echo '<div class="faq" data-accordion>';
	foreach ( $items as $i => $f ) {
		echo '<details class="faq__item glass"' . ( 0 === $i ? ' open' : '' ) . '><summary><span>' . esc_html( $f['q'] ) . '</span><span class="faq__icon">' . iv2_icon( 'chevron' ) . '</span></summary><div class="faq__a">' . iv2_html( str_replace( 'contact our course advisor at ,', 'contact our course advisor at ' . iv2_contact()['phone'] . ',', $f['a'] ) ) . '</div></details>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}

/**
 * Stats counters.
 *
 * @param array $items Items: value, suffix, label.
 */
function iv2_stats( $items ) {
	echo '<div class="stats">';
	foreach ( $items as $s ) {
		$v = (string) $s['value'];
		echo '<div class="stat glass tilt reveal"><div class="stat__num"><span data-count="' . esc_attr( $v ) . '">' . esc_html( $v ) . '</span><i>' . esc_html( $s['suffix'] ) . '</i></div><div class="stat__label">' . esc_html( $s['label'] ) . '</div></div>';
	}
	echo '</div>';
}

/**
 * Closing call-to-action band.
 *
 * @param array $f title, text, button.
 */
function iv2_final( $f ) {
	if ( empty( $f['title'] ) ) {
		return;
	}
	?>
	<section class="sec final">
		<div class="wrap">
			<div class="final__card reveal">
				<canvas class="final__fx" data-scene="ring" aria-hidden="true"></canvas>
				<img class="final__mascot float" src="<?php echo esc_url( INTELLEA_URI . '/assets/mascot/celebrating-300.webp' ); ?>" alt="" width="300" height="300" loading="lazy">
				<p class="eyebrow">Let’s talk</p>
				<h2 class="h-title"><?php echo iv2_rich( $f['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php if ( ! empty( $f['text'] ) ) : ?><p class="h-sub"><?php iv2_e( $f['text'] ); ?></p><?php endif; ?>
				<div class="btn-row">
					<?php echo iv2_enquire_btn( $f['button'] ? $f['button'] : 'Book a free counselling session' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<a class="btn btn--ghost" href="<?php echo esc_url( iv2_contact()['wa'] ); ?>" target="_blank" rel="noopener"><?php echo iv2_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>WhatsApp us</span></a>
				</div>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Page hero for inner pages: copy on the left, 3D scene + photo on the right.
 *
 * @param array  $h      eyebrow/title/sub.
 * @param array  $opts   photo, actions (html), extra (html), scene.
 */
function iv2_page_hero( $h, $opts = array() ) {
	$opts = wp_parse_args( $opts, array( 'photo' => null, 'actions' => '', 'extra' => '', 'scene' => 'orb' ) );
	?>
	<section class="hero hero--page">
		<canvas class="hero__scene" data-scene="<?php echo esc_attr( $opts['scene'] ); ?>" aria-hidden="true"></canvas>
		<div class="hero__grid-bg" aria-hidden="true"></div>
		<div class="wrap hero__inner">
			<div class="hero__copy">
				<?php if ( ! empty( $h['eyebrow'] ) ) : ?><p class="eyebrow reveal"><?php iv2_e( $h['eyebrow'] ); ?></p><?php endif; ?>
				<h1 class="h-display reveal"><?php echo iv2_rich( $h['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
				<?php if ( ! empty( $h['sub'] ) ) : ?><p class="lede reveal"><?php iv2_e( $h['sub'] ); ?></p><?php endif; ?>
				<?php if ( $opts['actions'] ) : ?><div class="btn-row reveal"><?php echo $opts['actions']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><?php endif; ?>
				<?php echo $opts['extra']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<?php if ( $opts['photo'] ) : ?>
				<div class="hero__visual reveal">
					<div class="holo-frame tilt tilt--strong">
						<img src="<?php echo esc_url( $opts['photo']['src'] ); ?>" alt="<?php echo esc_attr( $opts['photo']['alt'] ); ?>" width="900" height="700" decoding="async">
						<span class="holo-frame__shine"></span>
					</div>
					<span class="orbit orbit--1" aria-hidden="true"></span>
					<span class="orbit orbit--2" aria-hidden="true"></span>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Google rating badge.
 *
 * @param string $score   e.g. 4.9.
 * @param string $reviews e.g. "455 Google reviews".
 * @return string
 */
function iv2_rating( $score = '4.9', $reviews = '455 Google reviews' ) {
	return '<div class="rating glass"><span class="rating__g">G</span><b>' . esc_html( $score ) . '</b><span class="rating__stars">' . str_repeat( iv2_icon( 'star' ), 5 ) . '</span><small>' . esc_html( $reviews ) . '</small></div>';
}

/**
 * Lead (counselling) form.
 *
 * @param string $source Lead source.
 * @param string $course Preselected course title.
 * @param string $submit Submit label.
 */
function iv2_lead_form( $source = 'website-enquiry', $course = '', $submit = 'Book my free counselling session' ) {
	$courses = wp_list_pluck( iv2_listed_courses(), 'title' );
	$uid     = 'lf' . wp_rand( 100, 99999 );
	?>
	<form class="lead-form" data-lead-form novalidate>
		<div class="field">
			<label for="<?php echo esc_attr( $uid ); ?>-name">Full name <i>*</i></label>
			<input id="<?php echo esc_attr( $uid ); ?>-name" type="text" name="name" autocomplete="name" placeholder="Your full name" required>
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $uid ); ?>-mobile">Mobile number <i>*</i></label>
			<div class="field__phone"><span>+91</span><input id="<?php echo esc_attr( $uid ); ?>-mobile" type="tel" name="mobile" inputmode="numeric" autocomplete="tel-national" placeholder="10-digit mobile" pattern="[6-9][0-9]{9}" maxlength="14" required></div>
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $uid ); ?>-email">Email <i>*</i></label>
			<input id="<?php echo esc_attr( $uid ); ?>-email" type="email" name="email" autocomplete="email" placeholder="you@email.com" required>
		</div>
		<div class="field-row">
			<div class="field">
				<label for="<?php echo esc_attr( $uid ); ?>-place">City / area</label>
				<input id="<?php echo esc_attr( $uid ); ?>-place" type="text" name="place" placeholder="e.g. Velachery">
			</div>
			<div class="field">
				<label for="<?php echo esc_attr( $uid ); ?>-status">Current status</label>
				<select id="<?php echo esc_attr( $uid ); ?>-status" name="status">
					<option value="">Select</option>
					<option>Fresher / Student</option>
					<option>Working Professional</option>
					<option>Career Switcher</option>
				</select>
			</div>
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $uid ); ?>-course">Interested program</label>
			<select id="<?php echo esc_attr( $uid ); ?>-course" name="course">
				<option value="">Select a program</option>
				<?php foreach ( $courses as $t ) : ?>
					<option<?php selected( $t, $course ); ?>><?php echo esc_html( $t ); ?></option>
				<?php endforeach; ?>
				<?php if ( $course && ! in_array( $course, $courses, true ) ) : ?>
					<option selected><?php echo esc_html( $course ); ?></option>
				<?php endif; ?>
			</select>
		</div>
		<input type="hidden" name="source" value="<?php echo esc_attr( $source ); ?>">
		<button type="submit" class="btn btn--primary btn--block"><span><?php echo esc_html( $submit ); ?></span><?php echo iv2_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<p class="form-note" data-form-note>No spam. A counsellor calls you within 24 hours.</p>
	</form>
	<div class="lead-done" hidden>
		<img src="<?php echo esc_url( INTELLEA_URI . '/assets/mascot/love.webp' ); ?>" alt="" width="120" height="120" loading="lazy">
		<h3>You’re in! 🎉</h3>
		<p data-done-text>Our counsellor will reach out within 24 hours. Check your WhatsApp too.</p>
	</div>
	<?php
}

/**
 * Mentor cards.
 *
 * @param array $items Items: photo, name, role, bio, tags.
 */
function iv2_mentor_cards( $items ) {
	echo '<div class="mentor-grid">';
	foreach ( $items as $i => $m ) {
		?>
		<article class="mentor glass tilt reveal" style="--i:<?php echo (int) $i; ?>">
			<div class="mentor__photo"><img src="<?php echo esc_url( $m['photo'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?>" loading="lazy" width="300" height="300"><span class="mentor__ring" aria-hidden="true"></span></div>
			<h3><?php iv2_e( $m['name'] ); ?></h3>
			<p class="mentor__role"><?php iv2_e( $m['role'] ); ?></p>
			<p class="mentor__bio"><?php iv2_e( $m['bio'] ); ?></p>
			<ul class="tags"><?php foreach ( array_slice( $m['tags'], 0, 6 ) as $t ) : ?><li><?php iv2_e( $t ); ?></li><?php endforeach; ?></ul>
		</article>
		<?php
	}
	echo '</div>';
}

/**
 * Upcoming batch timetable with live seats.
 *
 * @param string $course Course title for the reserve buttons ("" = any).
 */
function iv2_batch_table( $course = '' ) {
	$rows = iv2_batches();
	if ( ! $rows ) {
		return;
	}
	echo '<div class="batches reveal">';
	foreach ( $rows as $b ) {
		$pct    = $b['total'] ? round( 100 * $b['filled'] / $b['total'] ) : 0;
		$status = $b['left'] <= 0 ? 'Batch full' : ( $pct >= 40 ? 'Filling fast' : 'Enrolment open' );
		?>
		<div class="batch glass tilt">
			<div class="batch__date"><b><?php iv2_e( $b['label'] ); ?></b><small><?php iv2_e( $b['day'] ); ?></small></div>
			<div class="batch__slot"><span class="icon-orb icon-orb--sm"><?php echo iv2_icon( false !== stripos( $b['name'], 'evening' ) ? 'clock' : 'spark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span><b><?php iv2_e( $b['name'] ); ?></b><small><?php iv2_e( $b['time'] ); ?></small></span></div>
			<div class="batch__seats"><span class="meter" style="--v:<?php echo (int) $pct; ?>%"><i></i></span><small><?php echo esc_html( $b['filled'] . ' of ' . $b['total'] . ' filled · ' ); ?><b><?php echo esc_html( $b['left'] . ' left' ); ?></b></small></div>
			<span class="batch__status<?php echo 'Filling fast' === $status ? ' is-hot' : ''; ?>"><?php iv2_e( $status ); ?></span>
			<?php echo iv2_enquire_btn( 'Reserve seat', $course, 'btn btn--primary btn--sm', 'batch-' . sanitize_title( $b['name'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<?php
	}
	echo '</div>';
}

/**
 * Brand icon SVG from the content files (sanitised).
 *
 * @param string $svg SVG markup.
 * @return string
 */
function iv2_tool_svg( $svg ) {
	$attrs = array( 'viewbox' => true, 'viewBox' => true, 'fill' => true, 'xmlns' => true, 'role' => true, 'aria-hidden' => true, 'width' => true, 'height' => true, 'class' => true, 'stroke' => true, 'stroke-width' => true, 'd' => true, 'fill-rule' => true, 'clip-rule' => true, 'cx' => true, 'cy' => true, 'r' => true, 'x' => true, 'y' => true, 'rx' => true, 'points' => true, 'transform' => true, 'opacity' => true );
	return wp_kses( $svg, array( 'svg' => $attrs, 'path' => $attrs, 'g' => $attrs, 'circle' => $attrs, 'rect' => $attrs, 'polygon' => $attrs, 'title' => array() ) );
}

/**
 * Template file for a route.
 *
 * @param string|null $route Route key ("" = home, null = a page that isn't ported).
 * @return string Absolute path.
 */
function iv2_template_for( $route ) {
	$dir   = INTELLEA_DIR . '/templates/v2/';
	$fixed = array( '' => 'home', 'why-intellea' => 'why', 'placements' => 'placements', 'testimonials' => 'testimonials', 'contact' => 'contact', 'courses' => 'courses', 'courses/anna-nagar' => 'courses', 'courses/sholinganallur' => 'courses' );
	if ( null !== $route && isset( $fixed[ $route ] ) ) {
		return $dir . $fixed[ $route ] . '.php';
	}
	if ( null !== $route && 0 === strpos( $route, 'courses/' ) && is_readable( INTELLEA_DIR . '/content/data/' . $route . '.json' ) ) {
		return $dir . 'course.php';
	}
	return $dir . 'legal.php';
}

/* ------------------------------------------------------------------ */
/* Blog                                                                */
/* ------------------------------------------------------------------ */

/**
 * Slim blog hero with search and category chips.
 *
 * @param string $title Heading.
 * @param string $sub   Intro.
 */
function iv2_blog_hero( $title, $sub = '' ) {
	?>
	<section class="hero hero--slim">
		<canvas class="hero__scene" data-scene="grid" aria-hidden="true"></canvas>
		<div class="hero__grid-bg" aria-hidden="true"></div>
		<div class="wrap">
			<p class="eyebrow reveal">Blog</p>
			<h1 class="h-display h-display--md reveal"><?php iv2_e( $title ); ?></h1>
			<?php if ( $sub ) : ?><p class="lede reveal"><?php iv2_e( $sub ); ?></p><?php endif; ?>
			<div class="blog-tools reveal">
				<form class="search search--lg" role="search" method="get" action="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">
					<?php echo iv2_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search articles" aria-label="Search articles">
				</form>
				<div class="filter-bar">
					<a class="chip<?php echo is_home() ? ' is-on' : ''; ?>" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">All</a>
					<?php foreach ( get_categories( array( 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) ) as $cat ) : ?>
						<a class="chip<?php echo is_category( $cat->term_id ) ? ' is-on' : ''; ?>" href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Author · date · reads line.
 *
 * @param int $id Post ID.
 * @return string
 */
function iv2_post_meta( $id ) {
	return '<span class="post-meta"><span>' . esc_html( intellea_post_author_name( $id ) ) . '</span><span>' . esc_html( get_the_date( 'd M Y', $id ) ) . '</span><span>' . esc_html( number_format_i18n( intellea_reads( $id ) ) . ' reads' ) . '</span></span>';
}

/**
 * Blog post card.
 *
 * @param int $id Post ID.
 */
function iv2_post_card( $id ) {
	$url = get_permalink( $id );
	?>
	<article class="post-card glass tilt reveal">
		<a class="post-card__media" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail( $id, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) ); ?></a>
		<div class="post-card__body">
			<span class="pill pill--glow"><?php echo esc_html( intellea_post_topic( $id ) ); ?></span>
			<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
			<p><?php echo esc_html( get_the_excerpt( $id ) ); ?></p>
			<?php echo iv2_post_meta( $id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</article>
	<?php
}
