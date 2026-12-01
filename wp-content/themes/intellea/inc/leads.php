<?php
/**
 * Counselling / enquiry forms and live batch seats.
 *
 * Every form on the site posts to admin-ajax.php?action=intellea_lead (see
 * assets/v2/site.js). Each enquiry is saved under Dashboard → Enquiries and
 * emailed to the address set in Settings → Intellea.
 *
 * @package Intellea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		register_post_type(
			'intellea_lead',
			array(
				'labels'          => array(
					'name'          => __( 'Enquiries', 'intellea' ),
					'singular_name' => __( 'Enquiry', 'intellea' ),
					'all_items'     => __( 'All enquiries', 'intellea' ),
					'edit_item'     => __( 'Enquiry', 'intellea' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 26,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Field => label for an enquiry.
 *
 * @return array
 */
function intellea_lead_fields() {
	return array(
		'name'   => __( 'Name', 'intellea' ),
		'mobile' => __( 'Mobile', 'intellea' ),
		'email'  => __( 'Email', 'intellea' ),
		'place'  => __( 'City / area', 'intellea' ),
		'course' => __( 'Program', 'intellea' ),
		'status' => __( 'Current status', 'intellea' ),
		'source' => __( 'Form', 'intellea' ),
		'page'   => __( 'Page', 'intellea' ),
	);
}

/**
 * Handle a form submission.
 */
function intellea_handle_lead() {
	if ( ! check_ajax_referer( 'intellea_lead', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => __( 'Your session expired. Please refresh the page and try again.', 'intellea' ) ), 403 );
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified above.
	$data = array();
	foreach ( array_keys( intellea_lead_fields() ) as $key ) {
		$data[ $key ] = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
	}
	// phpcs:enable
	$data['email']  = sanitize_email( $data['email'] );
	$data['mobile'] = substr( preg_replace( '/\D/', '', preg_replace( '/^\+?91/', '', $data['mobile'] ) ), -10 );
	if ( '' === $data['page'] ) {
		$data['page'] = wp_get_referer() ? wp_get_referer() : '';
	}

	if ( '' === $data['name'] || ! preg_match( '/^[6-9]\d{9}$/', $data['mobile'] ) || ( '' !== $data['email'] && ! is_email( $data['email'] ) ) ) {
		wp_send_json_error( array( 'message' => __( 'Please check your name, a 10-digit mobile number and your email.', 'intellea' ) ), 400 );
	}

	// Same person within 30 days: don't save or email again.
	$repeat = get_posts(
		array(
			'post_type'      => 'intellea_lead',
			'post_status'    => 'private',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'date_query'     => array( array( 'after' => '30 days ago' ) ),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				'relation' => 'OR',
				array( 'key' => 'mobile', 'value' => $data['mobile'] ),
				array( 'key' => 'email', 'value' => $data['email'] ? $data['email'] : '-' ),
			),
		)
	);
	if ( $repeat ) {
		wp_send_json_success( array( 'repeat' => true, 'lead' => $repeat[0] ) );
	}

	$lines = array();
	foreach ( intellea_lead_fields() as $key => $label ) {
		if ( '' !== $data[ $key ] ) {
			$lines[] = $label . ': ' . $data[ $key ];
		}
	}
	$body = implode( "\n", $lines );

	$id = wp_insert_post(
		array(
			'post_type'    => 'intellea_lead',
			'post_status'  => 'private',
			'post_title'   => $data['name'] . ( $data['course'] ? ' – ' . $data['course'] : '' ),
			'post_content' => $body,
			'meta_input'   => $data,
		)
	);

	$to = intellea_options()['notify_email'];
	if ( is_email( $to ) ) {
		$headers = $data['email'] ? array( 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' ) : array();
		/* translators: 1: name, 2: program */
		$subject = sprintf( __( 'New enquiry: %1$s – %2$s', 'intellea' ), $data['name'], $data['course'] ? $data['course'] : __( 'General', 'intellea' ) );
		wp_mail( $to, $subject, $body . "\n\n" . admin_url( 'edit.php?post_type=intellea_lead' ), $headers );
	}

	wp_send_json_success( array( 'lead' => (int) $id ) );
}
add_action( 'wp_ajax_intellea_lead', 'intellea_handle_lead' );
add_action( 'wp_ajax_nopriv_intellea_lead', 'intellea_handle_lead' );

/**
 * Seats left per batch slot, keyed "YYYY-MM-DD|Slot name".
 * Batches start on Mondays; a slot with "from": 2 starts a week after "from": 1.
 */
function intellea_handle_seats() {
	$opts    = intellea_options();
	$config  = json_decode( intellea_part( 'content/config.json' ), true );
	$slots   = isset( $config['batches']['slots'] ) ? $config['batches']['slots'] : array();
	$today   = new DateTimeImmutable( 'now', wp_timezone() );
	$monday  = (int) $today->format( 'N' ) === 1 ? $today : $today->modify( 'next monday' );
	$total   = max( 1, (int) $opts['seats_total'] );
	$left    = array();
	$filled  = array();
	foreach ( $slots as $slot ) {
		$date  = $monday->modify( '+' . ( 7 * ( max( 1, (int) $slot['from'] ) - 1 ) ) . ' days' )->format( 'Y-m-d' );
		$key   = $date . '|' . $slot['name'];
		$taken = isset( $opts['seats_filled'][ $slot['name'] ] ) ? min( $total, max( 0, (int) $opts['seats_filled'][ $slot['name'] ] ) ) : 0;
		$filled[ $key ] = $taken;
		$left[ $key ]   = $total - $taken;
	}
	nocache_headers();
	wp_send_json_success( array( 'seats' => $total, 'left' => $left, 'filled' => $filled ) );
}
add_action( 'wp_ajax_intellea_seats', 'intellea_handle_seats' );
add_action( 'wp_ajax_nopriv_intellea_seats', 'intellea_handle_seats' );

/* ---------- Enquiries list in the dashboard ---------- */
add_filter(
	'manage_intellea_lead_posts_columns',
	function () {
		return array(
			'cb'     => '<input type="checkbox" />',
			'title'  => __( 'Name & program', 'intellea' ),
			'mobile' => __( 'Mobile', 'intellea' ),
			'email'  => __( 'Email', 'intellea' ),
			'place'  => __( 'City', 'intellea' ),
			'status' => __( 'Status', 'intellea' ),
			'source' => __( 'Form', 'intellea' ),
			'date'   => __( 'Received', 'intellea' ),
		);
	}
);
add_action(
	'manage_intellea_lead_posts_custom_column',
	function ( $col, $id ) {
		$v = get_post_meta( $id, $col, true );
		if ( 'mobile' === $col && $v ) {
			echo '<a href="tel:+91' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
		} elseif ( 'email' === $col && $v ) {
			echo '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
		} else {
			echo esc_html( $v );
		}
	},
	10,
	2
);
