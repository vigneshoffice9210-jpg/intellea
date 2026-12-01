<?php
/**
 * Intellea v2 layout: header, footer, modals and assets.
 *
 * @package Intellea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main navigation items: label => path.
 *
 * @return array
 */
function iv2_nav_items() {
	return array(
		'Home'         => '',
		'Why Intellea' => 'why-intellea',
		'Courses'      => 'courses',
		'Placements'   => 'placements',
		'Testimonials' => 'testimonials',
		'Blog'         => 'blog',
		'Contact'      => 'contact',
	);
}

/**
 * Is a nav item the current section?
 *
 * @param string $path Nav path.
 * @return bool
 */
function iv2_nav_active( $path ) {
	$route = intellea_route();
	if ( 'blog' === $path ) {
		return intellea_is_blog_view();
	}
	if ( null === $route ) {
		return false;
	}
	return '' === $path ? '' === $route : ( $route === $path || 0 === strpos( $route, $path . '/' ) );
}

/**
 * Site header (top bar + navigation).
 */
function iv2_header() {
	$c    = iv2_contact();
	$next = iv2_next_batch();
	?>
	<div class="scroll-bar" aria-hidden="true"><span></span></div>
	<div class="topbar" id="topbar">
		<div class="wrap topbar__inner">
			<p class="topbar__msg">
				<span class="live-dot"></span>
				<?php if ( $next['label'] ) : ?>
					<span>Next batch: <b><?php iv2_e( $next['label'] ); ?></b></span><span class="sep">•</span><span><b><?php iv2_e( $next['left'] ); ?></b> seats left</span><span class="sep">•</span>
				<?php endif; ?>
				<span class="topbar__branches">Perungudi | Anna Nagar | Sholinganallur</span>
			</p>
			<div class="topbar__social">
				<?php foreach ( $c['social'] as $net => $url ) : ?>
					<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( 'Intellea on ' . ucfirst( $net ) ); ?>"><?php echo iv2_icon( $net ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<header class="nav" id="nav">
		<div class="wrap nav__inner">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Intellea home">
				<img src="<?php echo esc_url( INTELLEA_URI . '/assets/v2/logo-light.png' ); ?>" srcset="<?php echo esc_url( INTELLEA_URI . '/assets/v2/logo-light.png' ); ?> 1x, <?php echo esc_url( INTELLEA_URI . '/assets/v2/logo-light-2x.png' ); ?> 2x" alt="Intellea" width="132" height="40">
			</a>
			<nav class="nav__links" aria-label="Main">
				<?php foreach ( iv2_nav_items() as $label => $path ) : ?>
					<a href="<?php echo esc_url( home_url( '/' . $path ) ); ?>"<?php echo iv2_nav_active( $path ) ? ' class="is-active" aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>
			<div class="nav__cta">
				<a class="nav__phone" href="<?php echo esc_url( $c['tel'] ); ?>"><?php echo iv2_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php iv2_e( $c['phone'] ); ?></span></a>
				<?php echo iv2_enquire_btn( 'Enquire', '', 'btn btn--primary btn--sm', 'nav' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<button type="button" class="nav__toggle" aria-label="Open menu" aria-expanded="false" aria-controls="drawer" data-drawer-open><?php echo iv2_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
		</div>
	</header>
	<div class="drawer" id="drawer" hidden>
		<div class="drawer__panel glass">
			<button type="button" class="round-btn drawer__close" aria-label="Close menu" data-drawer-close><?php echo iv2_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<nav aria-label="Mobile">
				<?php foreach ( iv2_nav_items() as $label => $path ) : ?>
					<a href="<?php echo esc_url( home_url( '/' . $path ) ); ?>"<?php echo iv2_nav_active( $path ) ? ' class="is-active"' : ''; ?>><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php echo iv2_enquire_btn( 'Book a free counselling session', '', 'btn btn--primary btn--block', 'drawer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<a class="btn btn--ghost btn--block" href="<?php echo esc_url( $c['tel'] ); ?>"><?php echo iv2_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php iv2_e( $c['phone'] ); ?></span></a>
		</div>
	</div>
	<?php
}

/**
 * Site footer, modals and the floating contact dock.
 */
function iv2_footer() {
	$c = iv2_contact();
	?>
	<footer class="footer">
		<div class="footer__glow" aria-hidden="true"></div>
		<div class="wrap">
			<div class="footer__top">
				<div class="footer__brand">
					<img src="<?php echo esc_url( INTELLEA_URI . '/assets/v2/logo-light.png' ); ?>" srcset="<?php echo esc_url( INTELLEA_URI . '/assets/v2/logo-light.png' ); ?> 1x, <?php echo esc_url( INTELLEA_URI . '/assets/v2/logo-light-2x.png' ); ?> 2x" alt="Intellea" width="160" height="48" loading="lazy">
					<p>The Work &amp; Learn school in Chennai. Build real cloud, data, AI and full-stack projects, learn from people who ship for a living, and get placed.</p>
					<div class="footer__social">
						<?php foreach ( $c['social'] as $net => $url ) : ?>
							<a class="round-btn" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $net ) ); ?>"><?php echo iv2_icon( $net ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="footer__col">
					<h5>Company</h5>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
					<a href="<?php echo esc_url( home_url( '/why-intellea' ) ); ?>">Why Intellea</a>
					<a href="<?php echo esc_url( home_url( '/testimonials' ) ); ?>">Testimonials</a>
					<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a>
				</div>
				<div class="footer__col">
					<h5>Programs</h5>
					<a href="<?php echo esc_url( home_url( '/courses' ) ); ?>">All courses</a>
					<a href="<?php echo esc_url( home_url( '/placements' ) ); ?>">Placement support</a>
					<a href="<?php echo esc_url( home_url( '/blog' ) ); ?>">Blog</a>
					<a href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener">Talk to us on WhatsApp</a>
				</div>
				<div class="footer__col">
					<h5>Contact</h5>
					<a href="<?php echo esc_url( $c['tel'] ); ?>"><?php iv2_e( $c['phone'] ); ?></a>
					<a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php iv2_e( $c['email'] ); ?></a>
					<span><?php iv2_e( $c['hours'] ); ?></span>
				</div>
			</div>
			<div class="footer__branches">
				<?php foreach ( $c['branches'] as $b ) : ?>
					<a class="branch-chip glass" href="<?php echo esc_url( $b['maps'] ? $b['maps'] : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $b['name'] . ', ' . $b['address'] ) ); ?>" target="_blank" rel="noopener">
						<?php echo iv2_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><b><?php iv2_e( $b['name'] ); ?></b><small><?php iv2_e( $b['address'] ); ?></small></span>
					</a>
				<?php endforeach; ?>
			</div>
			<div class="footer__bottom">
				<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Intellea. All rights reserved.</span>
				<span class="footer__legal"><a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">Privacy Policy</a><a href="<?php echo esc_url( home_url( '/terms-and-conditions' ) ); ?>">Terms &amp; Conditions</a></span>
			</div>
		</div>
		<div class="footer__wordmark" aria-hidden="true">intellea</div>
	</footer>

	<div class="dock" aria-label="Contact Intellea">
		<a class="dock__btn dock__btn--wa" href="<?php echo esc_url( $c['wa'] . '?text=' . rawurlencode( 'Hi Intellea! I would like to know more about your courses.' ) ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp Intellea"><?php echo iv2_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<a class="dock__btn" href="<?php echo esc_url( $c['tel'] ); ?>" aria-label="Call Intellea"><?php echo iv2_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<button type="button" class="dock__btn dock__btn--top" data-to-top aria-label="Back to top"><?php echo iv2_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>

	<div class="modal" id="enquire" role="dialog" aria-modal="true" aria-labelledby="enquire-title" hidden>
		<div class="modal__backdrop" data-modal-close></div>
		<div class="modal__panel glass">
			<button type="button" class="round-btn modal__close" aria-label="Close" data-modal-close><?php echo iv2_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<div class="modal__side">
				<canvas class="modal__fx" data-scene="orb" aria-hidden="true"></canvas>
				<p class="eyebrow">Free counselling</p>
				<h3 id="enquire-title">Start your career journey today</h3>
				<ul class="ticks">
					<li><?php echo iv2_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Real industry projects from day one</li>
					<li><?php echo iv2_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Expert mentors who work in the field</li>
					<li><?php echo iv2_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Flexible batches: weekday &amp; weekend</li>
				</ul>
				<div class="mini-stats"><span><b>500+</b>Students trained</span><span><b>100%</b>Placement support</span><span><b>120+</b>Projects built</span></div>
			</div>
			<div class="modal__form">
				<h4>Get started, it’s free</h4>
				<?php iv2_lead_form( 'website-enquiry' ); ?>
				<div class="modal__quick">
					<a href="<?php echo esc_url( $c['tel'] ); ?>"><?php echo iv2_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Call us</a>
					<a href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener"><?php echo iv2_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>WhatsApp</a>
				</div>
			</div>
		</div>
	</div>

	<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Video" hidden>
		<div class="modal__backdrop" data-lightbox-close></div>
		<div class="lightbox__frame"><button type="button" class="round-btn lightbox__close" aria-label="Close video" data-lightbox-close><?php echo iv2_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><div class="lightbox__player"></div></div>
	</div>
	<?php
}

/**
 * Front-end config for assets/v2/site.js.
 *
 * @return array
 */
function iv2_js_config() {
	$opts = intellea_options();
	return array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'intellea_lead' ),
		'popup'   => (bool) $opts['popup_auto'],
		'three'   => INTELLEA_URI . '/assets/v2/three.module.min.js',
		'ads'     => $opts['tracking'] ? array( 'id' => 'AW-18377777382', 'label' => '8RNbCIq8qOMcEObBmrtE' ) : null,
	);
}

/**
 * Head assets: fonts, stylesheet.
 */
function iv2_head_assets() {
	echo '<script>document.documentElement.classList.add("js")</script>' . "\n";
	$css = INTELLEA_DIR . '/assets/v2/site.css';
	echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( INTELLEA_URI . '/assets/fonts/inter-latin.woff2' ) . '" crossorigin>' . "\n";
	echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( INTELLEA_URI . '/assets/fonts/poppins-700-latin.woff2' ) . '" crossorigin>' . "\n";
	echo '<link rel="icon" href="' . esc_url( INTELLEA_URI . '/assets/favicon-48.png' ) . '" sizes="48x48">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( INTELLEA_URI . '/assets/apple-touch-icon.png' ) . '">' . "\n";
	echo '<link rel="manifest" href="' . esc_url( add_query_arg( 'intellea-manifest', '1', home_url( '/' ) ) ) . '">' . "\n";
	echo '<meta name="theme-color" content="#07051a">' . "\n";
	echo '<link rel="stylesheet" href="' . esc_url( INTELLEA_URI . '/assets/v2/site.css?ver=' . filemtime( $css ) ) . '">' . "\n";
	echo '<style>@font-face{font-family:Inter;font-style:normal;font-weight:100 900;font-display:swap;src:url(' . esc_url( INTELLEA_URI . '/assets/fonts/inter-latin.woff2' ) . ') format("woff2")}'
		. '@font-face{font-family:Poppins;font-weight:500;font-display:swap;src:url(' . esc_url( INTELLEA_URI . '/assets/fonts/poppins-500-latin.woff2' ) . ') format("woff2")}'
		. '@font-face{font-family:Poppins;font-weight:600;font-display:swap;src:url(' . esc_url( INTELLEA_URI . '/assets/fonts/poppins-600-latin.woff2' ) . ') format("woff2")}'
		. '@font-face{font-family:Poppins;font-weight:700;font-display:swap;src:url(' . esc_url( INTELLEA_URI . '/assets/fonts/poppins-700-latin.woff2' ) . ') format("woff2")}</style>' . "\n";
}

/**
 * Footer scripts: site behaviour and the 3D scenes.
 */
function iv2_foot_assets() {
	$js    = INTELLEA_DIR . '/assets/v2/site.js';
	$scene = INTELLEA_DIR . '/assets/v2/scene.js';
	echo '<script>window.INTELLEA=' . wp_json_encode( iv2_js_config() ) . ';</script>' . "\n";
	echo '<script defer src="' . esc_url( INTELLEA_URI . '/assets/v2/site.js?ver=' . filemtime( $js ) ) . '"></script>' . "\n";
	echo '<script type="module" src="' . esc_url( INTELLEA_URI . '/assets/v2/scene.js?ver=' . filemtime( $scene ) ) . '"></script>' . "\n";
}
