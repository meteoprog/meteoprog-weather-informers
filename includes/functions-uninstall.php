<?php
/**
 * Uninstall & Data Removal Logic for Meteoprog Weather Informers.
 *
 * Handles plugin uninstallation and full data deletion:
 * - Registers hidden Tools submenu for data removal confirmation
 * - Provides admin page for manual data deletion
 * - Cleans up transients during plugin uninstall
 *
 * Compatible with PHP 5.6+ and WordPress 4.9+.
 *
 * @package    MeteoprogWeatherInformers
 * @subpackage Core
 * @since      1.0.0
 * @author     meteoprog
 * @license    GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hides the "Remove Meteoprog Plugin Data" submenu item from the Tools menu.
 *
 * The page remains accessible via direct URL, but it won't appear in the Tools submenu.
 * This avoids cluttering the admin menu while still providing a secure way
 * to access the removal page when needed.
 */
function meteoprog_hide_remove_data_page() {
	remove_submenu_page( 'tools.php', 'meteoprog-remove-data' );
}

/**
 * Render the data removal confirmation page.
 * This page can only be accessed by administrators via a direct URL.
 */
function meteoprog_render_remove_data_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Insufficient permissions.', 'meteoprog-weather-informers' ), '', array( 'response' => 403 ) );
	}

	if ( isset( $_POST['meteoprog_confirm_remove'], $_POST['meteoprog_remove_data_nonce'] ) ) {
		$nonce = sanitize_text_field( wp_unslash( $_POST['meteoprog_remove_data_nonce'] ) );

		if ( wp_verify_nonce( $nonce, 'meteoprog_remove_data_action' ) ) {
			meteoprog_delete_all_plugin_data();
			?>
			<div class="wrap">
				<h1><?php esc_html_e( 'Meteoprog Plugin Data Removed', 'meteoprog-weather-informers' ); ?></h1>
				<p><?php esc_html_e( 'All plugin settings and cached data have been successfully deleted.', 'meteoprog-weather-informers' ); ?></p>
				<p>
					<a href="<?php echo esc_url( admin_url( 'plugins.php' ) ); ?>" class="button">
						<?php esc_html_e( 'Back to Plugins', 'meteoprog-weather-informers' ); ?>
					</a>
				</p>
			</div>
			<?php
			return;
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Remove Meteoprog Plugin Data', 'meteoprog-weather-informers' ); ?></h1>
		<p><?php esc_html_e( 'Do you really want to delete all plugin settings and cached data? This action cannot be undone.', 'meteoprog-weather-informers' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'meteoprog_remove_data_action', 'meteoprog_remove_data_nonce' ); ?>
			<p>
				<input type="submit" name="meteoprog_confirm_remove" class="button button-primary" value="<?php echo esc_attr__( 'Yes, delete everything', 'meteoprog-weather-informers' ); ?>">
				<a href="<?php echo esc_url( admin_url( 'plugins.php' ) ); ?>" class="button">
					<?php esc_html_e( 'Cancel', 'meteoprog-weather-informers' ); ?>
				</a>
			</p>
		</form>
	</div>
	<?php
}

/**
 * Run when the plugin is uninstalled via WordPress.
 * Deletes only the cached transients, preserving API key and settings.
 *
 * @return void
 */
function meteoprog_informers_on_uninstall() {
	// Delete only transients related to informers cache.
	meteoprog_delete_cache_transients();
}

/**
 * Delete all informer cache transients (values and timeouts) from the options table.
 *
 * Cache keys contain an md5 hash of the API key, so they cannot be listed in advance
 * and are removed by prefix. The prefix is escaped with $wpdb->esc_like(), so "_" is
 * matched literally rather than as a LIKE wildcard.
 *
 * @since 1.0.5
 *
 * @return void
 */
function meteoprog_delete_cache_transients() {
	global $wpdb;

	$value_prefix   = $wpdb->esc_like( '_transient_meteoprog_informers_cache_' ) . '%';
	$timeout_prefix = $wpdb->esc_like( '_transient_timeout_meteoprog_informers_cache_' ) . '%';

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$value_prefix,
			$timeout_prefix
		)
	);
}

/**
 * Permanently delete all plugin data: options and transients.
 *
 * This is triggered from the manual data removal page.
 *
 * @return void
 */
function meteoprog_delete_all_plugin_data() {
	// Delete plugin options.
	delete_option( 'meteoprog_api_key' );
	delete_option( 'meteoprog_default_informer_id' );

	// Delete plugin transients.
	meteoprog_delete_cache_transients();
}
