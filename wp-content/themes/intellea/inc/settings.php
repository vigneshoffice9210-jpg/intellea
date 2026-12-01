<?php
/**
 * Settings → Intellea: enquiry email, tracking, batch seats and the popup.
 *
 * @package Intellea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Saved options merged with defaults.
 *
 * @return array
 */
function intellea_options() {
	$defaults = array(
		'notify_email' => get_option( 'admin_email' ),
		'tracking'     => 0,
		'seats_total'  => 50,
		'seats_filled' => array(),
		'batch_start'  => '2026-10-05',
		'popup_auto'   => 1,
	);
	$saved = get_option( 'intellea_options', array() );
	return array_merge( $defaults, is_array( $saved ) ? $saved : array() );
}

/**
 * Batch slot names from the site config.
 *
 * @return string[]
 */
function intellea_slot_names() {
	$config = json_decode( intellea_part( 'content/config.json' ), true );
	return isset( $config['batches']['slots'] ) ? wp_list_pluck( $config['batches']['slots'], 'name' ) : array();
}

add_action(
	'admin_menu',
	function () {
		add_options_page( __( 'Intellea settings', 'intellea' ), __( 'Intellea', 'intellea' ), 'manage_options', 'intellea', 'intellea_settings_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'intellea',
			'intellea_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $in ) {
					$in     = (array) $in;
					$filled = array();
					foreach ( intellea_slot_names() as $name ) {
						$filled[ $name ] = isset( $in['seats_filled'][ $name ] ) ? absint( $in['seats_filled'][ $name ] ) : 0;
					}
					$start = isset( $in['batch_start'] ) ? sanitize_text_field( $in['batch_start'] ) : '';
					return array(
						'notify_email' => isset( $in['notify_email'] ) ? sanitize_email( $in['notify_email'] ) : '',
						'tracking'     => empty( $in['tracking'] ) ? 0 : 1,
						'seats_total'  => isset( $in['seats_total'] ) ? max( 1, absint( $in['seats_total'] ) ) : 50,
						'seats_filled' => $filled,
						'batch_start'  => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $start ) ? $start : '2026-10-05',
						'popup_auto'   => empty( $in['popup_auto'] ) ? 0 : 1,
					);
				},
			)
		);
	}
);

/**
 * Render the settings page.
 */
function intellea_settings_page() {
	$o = intellea_options();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Intellea settings', 'intellea' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'intellea' ); ?>
			<h2><?php esc_html_e( 'Enquiries', 'intellea' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="intellea-email"><?php esc_html_e( 'Send new enquiries to', 'intellea' ); ?></label></th>
					<td><input id="intellea-email" type="email" class="regular-text" name="intellea_options[notify_email]" value="<?php echo esc_attr( $o['notify_email'] ); ?>">
					<p class="description"><?php esc_html_e( 'Every enquiry is also saved under Enquiries in the dashboard.', 'intellea' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Counselling popup', 'intellea' ); ?></th>
					<td><label><input type="checkbox" name="intellea_options[popup_auto]" value="1" <?php checked( $o['popup_auto'] ); ?>> <?php esc_html_e( 'Open the counselling popup automatically after 15 seconds', 'intellea' ); ?></label></td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Batches & seats', 'intellea' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="intellea-start"><?php esc_html_e( 'Batch cycle start date', 'intellea' ); ?></label></th>
					<td><input id="intellea-start" type="date" name="intellea_options[batch_start]" value="<?php echo esc_attr( $o['batch_start'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="intellea-seats"><?php esc_html_e( 'Seats per batch', 'intellea' ); ?></label></th>
					<td><input id="intellea-seats" type="number" min="1" class="small-text" name="intellea_options[seats_total]" value="<?php echo esc_attr( $o['seats_total'] ); ?>"></td>
				</tr>
				<?php foreach ( intellea_slot_names() as $name ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( sprintf( /* translators: %s: slot name */ __( 'Seats filled – %s', 'intellea' ), $name ) ); ?></th>
						<td><input type="number" min="0" class="small-text" name="intellea_options[seats_filled][<?php echo esc_attr( $name ); ?>]" value="<?php echo esc_attr( isset( $o['seats_filled'][ $name ] ) ? $o['seats_filled'][ $name ] : 0 ); ?>"></td>
					</tr>
				<?php endforeach; ?>
			</table>

			<h2><?php esc_html_e( 'Tracking', 'intellea' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Analytics & ads', 'intellea' ); ?></th>
					<td><label><input type="checkbox" name="intellea_options[tracking]" value="1" <?php checked( $o['tracking'] ); ?>> <?php esc_html_e( 'Load Google Tag Manager (GTM-N2T8GPBX), Meta Pixel and Google Ads conversion tracking', 'intellea' ); ?></label>
					<p class="description"><?php esc_html_e( 'Switch on only on the live site, so test visits don\'t count in Intellea\'s analytics.', 'intellea' ); ?></p></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

// Tracking scripts (off by default).
add_action(
	'wp_head',
	function () {
		if ( intellea_options()['tracking'] ) {
			echo intellea_part( 'parts/tracking-head.html' ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	},
	2
);
add_action(
	'wp_body_open',
	function () {
		if ( intellea_options()['tracking'] ) {
			echo intellea_part( 'parts/tracking-body.html' ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
);
