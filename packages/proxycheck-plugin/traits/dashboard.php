<?php
/**
 * ProxyCheck.io Base Response Class
 *
 * @package     shotcowboystyle/ProxyCheck
 * @copyright   Copyright (c) 2024, Shotcowboystyle Limited
 * @license     GPL2+
 * @version     1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\ProxyCheck;

/**
 * Trait DashboardAdmin
 *
 * Handles the admin interface for ProxyCheck.io Dashboard features
 */
trait Dashboard {

	/**
	 * Initialize dashboard admin hooks
	 */
	private function init_dashboard_admin() {
		add_action( 'admin_menu', [ $this, 'add_dashboard_menu' ] );

	}

	/**
	 * Add dashboard submenu page
	 */
	public function add_dashboard_menu() {
		add_submenu_page(
			'tools.php',
			esc_html__( 'ProxyCheck Dashboard', 'shotcowboystyle-proxycheck' ),
			esc_html__( 'ProxyCheck Dashboard', 'shotcowboystyle-proxycheck' ),
			'manage_options',
			'proxycheck-dashboard',
			[ $this, 'render_dashboard_page' ]
		);
	}

	/**
	 * Render the dashboard page
	 */
	public function render_dashboard_page() {
		if ( ! $this->client ) {
			echo '<div class="wrap"><div class="notice notice-error"><p>' .
			     esc_html__( 'Please configure your API key in the ProxyCheck Tester settings.', 'shotcowboystyle-proxycheck' ) .
			     '</p></div></div>';

			return;
		}

		?>
        <div class="wrap">
            <h1><?php esc_html_e( 'ProxyCheck Dashboard', 'shotcowboystyle-proxycheck' ); ?></h1>

			<?php
			// Handle form submissions
			if ( isset( $_POST['action'] ) && check_admin_referer( 'proxycheck_dashboard_action' ) ) {
				$this->handle_dashboard_actions();
			}

			// Display account information
			$this->render_account_info();

			// Display historical stats
			$this->render_historical_stats();

			// Display recent detections
			$this->render_recent_detections();

			// Display custom lists management
			$this->render_lists_management();

			// Display CORS management
			$this->render_cors_management();
			?>
        </div>
		<?php
	}

	/**
	 * Render account information section
	 */
	private function render_account_info() {
		$usage   = $this->client->get_formatted_usage();
		$queries = $this->client->get_formatted_queries();

		if ( ! $usage || ! $queries ) {
			echo '<div class="notice notice-error"><p>' .
			     esc_html__( 'Error fetching account information.', 'shotcowboystyle-proxycheck' ) .
			     '</p></div>';

			return;
		}

		?>
        <div class="card">
            <h2><?php esc_html_e( 'Account Information', 'shotcowboystyle-proxycheck' ); ?></h2>
            <table class="widefat striped">
                <tbody>
                <tr>
                    <th><?php esc_html_e( 'Plan Tier', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td><?php echo esc_html( $usage['plan'] ?? 'Unknown' ); ?></td>
                </tr>
                <tr>
                    <th><?php esc_html_e( 'Daily Usage', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
						<?php
						echo esc_html( sprintf(
							'%s / %s queries (%s%% used)',
							number_format( $usage['used'] ),
							number_format( $usage['limit'] ),
							number_format( $usage['percentage'], 1 )
						) );

						// Show remaining queries
						if ( $usage['remaining'] > 0 ) {
							echo ' - ';
							echo esc_html( sprintf(
								__( '%s queries remaining', 'shotcowboystyle-proxycheck' ),
								number_format( $usage['remaining'] )
							) );
						}
						?>
                    </td>
                </tr>
                <tr>
                    <th><?php esc_html_e( 'Total Queries', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td><?php echo esc_html( number_format( $usage['total'] ) ); ?></td>
                </tr>
                <tr>
                    <th><?php esc_html_e( 'Burst Tokens', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
						<?php
						echo esc_html( sprintf(
							'%s / %s available',
							number_format( $usage['burst_available'] ),
							number_format( $usage['burst_limit'] )
						) );
						?>
                    </td>
                </tr>
                </tbody>
            </table>

			<?php if ( isset( $queries['today'] ) ): ?>
                <h3><?php esc_html_e( 'Today\'s Detection Statistics', 'shotcowboystyle-proxycheck' ); ?></h3>
                <table class="widefat striped">
                    <tbody>
                    <tr>
                        <th><?php esc_html_e( 'Proxies Detected', 'shotcowboystyle-proxycheck' ); ?></th>
                        <td><?php echo esc_html( number_format( $queries['today']['proxies'] ) ); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e( 'VPNs Detected', 'shotcowboystyle-proxycheck' ); ?></th>
                        <td><?php echo esc_html( number_format( $queries['today']['vpns'] ) ); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e( 'Clean IPs', 'shotcowboystyle-proxycheck' ); ?></th>
                        <td><?php echo esc_html( number_format( $queries['today']['undetected'] ) ); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e( 'Refused Queries', 'shotcowboystyle-proxycheck' ); ?></th>
                        <td><?php echo esc_html( number_format( $queries['today']['refused_queries'] ) ); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e( 'Total Checks', 'shotcowboystyle-proxycheck' ); ?></th>
                        <td><?php echo esc_html( number_format( $queries['today']['total_queries'] ) ); ?></td>
                    </tr>
                    </tbody>
                </table>
			<?php endif; ?>
        </div>
		<?php
	}

	/**
	 * Render historical stats section
	 */
	private function render_historical_stats() {
		$queries = $this->client->export_queries();

		if ( is_wp_error( $queries ) ) {
			return;
		}

		// Get the formatted data that's already properly structured
		$formatted_data = $queries->format();
		?>
        <div class="card historical-stats">
            <div id="proxycheck-stats-chart"></div>
        </div>

        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function () {
                const statsData = <?php echo wp_json_encode( $formatted_data ); ?>;
                const chartContainer = document.getElementById('proxycheck-stats-chart');

                if (chartContainer) {
                    const chart = window.ProxyCheckStatsChart({data: statsData});
                    chartContainer.appendChild(chart);
                }
            });
        </script>
		<?php
	}

	/**
	 * Render recent detections section
	 */
	/**
	 * Render recent detections section
	 */
	private function render_recent_detections() {
		$detections = $this->client->get_formatted_detections( 25 ); // Get last 25 detections

		if ( empty( $detections ) ) {
			echo '<div class="notice notice-error"><p>' .
			     esc_html__( 'Error fetching recent detections.', 'shotcowboystyle-proxycheck' ) .
			     '</p></div>';

			return;
		}
		?>
        <div class="card" style="margin-top: 20px; max-width: none;">
            <h2><?php esc_html_e( 'Recent Detections', 'shotcowboystyle-proxycheck' ); ?></h2>

            <table class="widefat striped">
                <thead>
                <tr>
                    <th><?php esc_html_e( 'Time', 'shotcowboystyle-proxycheck' ); ?></th>
                    <th><?php esc_html_e( 'IP Address', 'shotcowboystyle-proxycheck' ); ?></th>
                    <th><?php esc_html_e( 'Country', 'shotcowboystyle-proxycheck' ); ?></th>
                    <th><?php esc_html_e( 'Type', 'shotcowboystyle-proxycheck' ); ?></th>
                    <th><?php esc_html_e( 'Tag', 'shotcowboystyle-proxycheck' ); ?></th>
                </tr>
                </thead>
                <tbody>
				<?php
				if ( ! empty( $detections ) ) {
					foreach ( $detections as $detection ) {
						?>
                        <tr>
                            <td><?php echo esc_html( $detection['time'] ); ?></td>
                            <td>
								<?php
								echo esc_html( $detection['address'] );
								if ( ! empty( $detection['port'] ) ) {
									echo ':' . esc_html( $detection['port'] );
								}
								?>
                            </td>
                            <td><?php echo esc_html( $detection['country'] ?? '-' ); ?></td>
                            <td>
								<?php
								$type  = strtoupper( $detection['type'] ?? '' );
								$class = strtolower( $type ) === 'vpn' ? 'vpn' : 'proxy';
								?>
                                <span class="detection-type <?php echo esc_attr( $class ); ?>">
                                <?php echo esc_html( $type ); ?>
                            </span>
                            </td>
                            <td><?php echo esc_html( $detection['tag'] ?? '-' ); ?></td>
                        </tr>
						<?php
					}
				} else {
					?>
                    <tr>
                        <td colspan="5" style="text-align: center;">
							<?php esc_html_e( 'No recent detections found.', 'shotcowboystyle-proxycheck' ); ?>
                        </td>
                    </tr>
					<?php
				}
				?>
                </tbody>
            </table>
        </div>
		<?php
	}

	/**
	 * Render lists management section
	 */
	private function render_lists_management() {
		// Get current lists
		$whitelist_response = $this->client->get_whitelist();
		$blacklist_response = $this->client->get_blacklist();

		// Process whitelist
		$whitelist_content = '';
		if ( ! is_wp_error( $whitelist_response ) ) {
			$whitelist_content = (string) $whitelist_response;
		}

		// Process blacklist
		$blacklist_content = '';
		if ( ! is_wp_error( $blacklist_response ) ) {
			$blacklist_content = (string) $blacklist_response;
		}
		?>
        <div class="card" style="max-width: 800px; margin-top: 20px;">
            <h2><?php esc_html_e( 'Custom Lists Management', 'shotcowboystyle-proxycheck' ); ?></h2>

            <!-- Whitelist Section -->
            <div style="margin-bottom: 20px;">
                <h3><?php esc_html_e( 'Whitelist', 'shotcowboystyle-proxycheck' ); ?></h3>
                <form method="post">
					<?php wp_nonce_field( 'proxycheck_dashboard_action' ); ?>
                    <input type="hidden" name="action" value="set_whitelist">
                    <textarea name="whitelist_ips" rows="4" class="large-text"
                              placeholder="<?php esc_attr_e( 'Enter IP addresses, one per line', 'shotcowboystyle-proxycheck' ); ?>"
                    ><?php echo esc_textarea( $whitelist_content ); ?></textarea>
                    <p>
                        <button type="submit" class="button-primary">
							<?php esc_html_e( 'Update Whitelist', 'shotcowboystyle-proxycheck' ); ?>
                        </button>
                        <button type="submit" name="action" value="clear_whitelist" class="button">
							<?php esc_html_e( 'Clear Whitelist', 'shotcowboystyle-proxycheck' ); ?>
                        </button>
                    </p>
                </form>
            </div>

            <!-- Blacklist Section -->
            <div>
                <h3><?php esc_html_e( 'Blacklist', 'shotcowboystyle-proxycheck' ); ?></h3>
                <form method="post">
					<?php wp_nonce_field( 'proxycheck_dashboard_action' ); ?>
                    <input type="hidden" name="action" value="set_blacklist">
                    <textarea name="blacklist_ips" rows="4" class="large-text"
                              placeholder="<?php esc_attr_e( 'Enter IP addresses, one per line', 'shotcowboystyle-proxycheck' ); ?>"
                    ><?php echo esc_textarea( $blacklist_content ); ?></textarea>
                    <p>
                        <button type="submit" class="button-primary">
							<?php esc_html_e( 'Update Blacklist', 'shotcowboystyle-proxycheck' ); ?>
                        </button>
                        <button type="submit" name="action" value="clear_blacklist" class="button">
							<?php esc_html_e( 'Clear Blacklist', 'shotcowboystyle-proxycheck' ); ?>
                        </button>
                    </p>
                </form>
            </div>
        </div>
		<?php
	}

	/**
	 * Render CORS management section
	 */
	private function render_cors_management() {
		// Get current CORS list
		$cors_response = $this->client->get_cors_origins();
		$cors_content  = '';

		if ( ! is_wp_error( $cors_response ) ) {
			$cors_content = (string) $cors_response;
		}
		?>
        <div class="card" style="max-width: 800px; margin-top: 20px;">
            <h2><?php esc_html_e( 'CORS Origins Management', 'shotcowboystyle-proxycheck' ); ?></h2>
            <form method="post">
				<?php wp_nonce_field( 'proxycheck_dashboard_action' ); ?>
                <input type="hidden" name="action" value="set_cors">
                <textarea name="cors_origins" rows="4" class="large-text"
                          placeholder="<?php esc_attr_e( 'Enter origins, one per line (e.g., https://example.com)', 'shotcowboystyle-proxycheck' ); ?>"
                ><?php echo esc_textarea( $cors_content ); ?></textarea>
                <p>
                    <button type="submit" class="button-primary">
						<?php esc_html_e( 'Update CORS Origins', 'shotcowboystyle-proxycheck' ); ?>
                    </button>
                    <button type="submit" name="action" value="clear_cors" class="button">
						<?php esc_html_e( 'Clear CORS Origins', 'shotcowboystyle-proxycheck' ); ?>
                    </button>
                </p>
            </form>
        </div>
		<?php
	}

	/**
	 * Handle dashboard form actions
	 */
	private function handle_dashboard_actions() {
		$action = sanitize_text_field( $_POST['action'] );

		switch ( $action ) {
			case 'set_whitelist':
				$ips    = sanitize_textarea_field( $_POST['whitelist_ips'] ?? '' );
				$result = $this->client->set_whitelist( $ips );
				$this->show_action_result( $result, 'Whitelist updated' );
				break;

			case 'clear_whitelist':
				$result = $this->client->clear_whitelist();
				$this->show_action_result( $result, 'Whitelist cleared' );
				break;

			case 'set_blacklist':
				$ips    = sanitize_textarea_field( $_POST['blacklist_ips'] ?? '' );
				$result = $this->client->set_blacklist( $ips );
				$this->show_action_result( $result, 'Blacklist updated' );
				break;

			case 'clear_blacklist':
				$result = $this->client->clear_blacklist();
				$this->show_action_result( $result, 'Blacklist cleared' );
				break;

			case 'set_cors':
				$origins = sanitize_textarea_field( $_POST['cors_origins'] ?? '' );
				$result  = $this->client->set_cors_origins( $origins );
				$this->show_action_result( $result, 'CORS origins updated' );
				break;

			case 'clear_cors':
				$result = $this->client->clear_cors_origins();
				$this->show_action_result( $result, 'CORS origins cleared' );
				break;
		}
	}

	/**
	 * Show action result message
	 */
	private function show_action_result( $result, $success_message ) {
		if ( is_wp_error( $result ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $result->get_error_message() ) . '</p></div>';
		} else {
			echo '<div class="notice notice-success"><p>' . esc_html( $success_message ) . '</p></div>';
		}
	}

}
