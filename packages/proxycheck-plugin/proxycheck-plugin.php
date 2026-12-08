<?php
/**
 * Plugin Name:         Shotcowboystyle - ProxyCheck Tester
 * Plugin URI:          https://github.com/shotcowboystyle/proxycheck-plugin
 * Description:         A plugin to test and demonstrate the ProxyCheck.io API integration.
 * Author:              Shotcowboystyle
 * Author URI:          https://shotcowboystyle.github.io
 * License:             GNU General Public License v2 or later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:         shotcowboystyle-proxycheck
 * Domain Path:         /languages/
 * Requires PHP:        8.3
 * Requires at least:   6.7.1
 * Version:             1.0.0
 */

namespace Shotcowboystyle\ProxyCheck;

use Shotcowboystyle\ProxyCheck\Response\Client\DisposableEmail;
use Shotcowboystyle\ProxyCheck\Response\Client\IP;

defined( 'ABSPATH' ) || exit;

/**
 * Include required files and initialize the Plugin class if available.
 */
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/traits/dashboard.php';

/**
 * Plugin class to handle all the functionality
 */
class Plugin {
	use Dashboard;

	/**
	 * Instance of ProxyCheck Client
	 *
	 * @var Client|null
	 */
	private ?Client $client = null;

	/**
	 * Initialize the plugin
	 */
	/**
	 * Initialize the plugin
	 *
	 * Sets up the client with saved settings and initializes WordPress hooks.
	 */
	public function __construct() {

		// Load translations
		add_action( 'init', [ $this, 'load_plugin_textdomain' ] );

		$key      = get_option( 'proxycheck_api_key' );
		$settings = get_option( 'proxycheck_settings', [] );

		if ( $key ) {
			$this->client = new Client( $key );

			// Apply saved settings to client
			if ( ! empty( $settings ) ) {
				$this->apply_saved_settings( $settings );
			}
		}

		// Hook into WordPress
		add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_styles' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_dashboard_scripts' ] );

		// Initialize dashboard admin
		$this->init_dashboard_admin();
	}

	/**
	 * Load plugin translations
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'shotcowboystyle-proxycheck',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages/'
		);
	}

	/**
	 * Apply saved settings to client
	 *
	 * Applies the stored settings to the ProxyCheck client instance.
	 *
	 * @param array $settings Array of saved settings
	 */
	private function apply_saved_settings( array $settings ) {
		if ( ! $this->client ) {
			return;
		}

		// Apply each setting using the new setters
		if ( isset( $settings['vpn'] ) ) {
			$this->client->set_vpn( $settings['vpn'] );
		}
		if ( isset( $settings['asn'] ) ) {
			$this->client->set_asn( $settings['asn'] );
		}
		if ( isset( $settings['node'] ) ) {
			$this->client->set_node( $settings['node'] );
		}
		if ( isset( $settings['time'] ) ) {
			$this->client->set_time( $settings['time'] );
		}
		if ( isset( $settings['inf'] ) ) {
			$this->client->set_inf( $settings['inf'] );
		}
		if ( isset( $settings['risk'] ) ) {
			$this->client->set_risk( $settings['risk'] );
		}
		if ( isset( $settings['port'] ) ) {
			$this->client->set_port( $settings['port'] );
		}
		if ( isset( $settings['seen'] ) ) {
			$this->client->set_seen( $settings['seen'] );
		}
		if ( isset( $settings['days'] ) ) {
			$this->client->set_days( $settings['days'] );
		}
		if ( isset( $settings['tag'] ) ) {
			$this->client->set_tag( $settings['tag'] );
		}
	}

	/**
	 * Enqueue required scripts and styles
	 */
	public function enqueue_dashboard_scripts( $hook ) {
		if ( 'tools_page_proxycheck-dashboard' !== $hook ) {
			return;
		}

		wp_enqueue_script(
			'proxycheck-stats-chart',
			plugins_url( 'assets/js/stats-chart.js', __FILE__ ),
			[],
			'1.0.0',
			true
		);
	}

	/**
	 * Enqueue admin styles
	 */
	public function enqueue_admin_styles( $hook ) {
		if ( ! in_array( $hook, [ 'tools_page_proxycheck-tester', 'tools_page_proxycheck-dashboard' ] ) ) {
			return;
		}

		wp_enqueue_style(
			'proxycheck-admin',
			plugins_url( 'assets/css/admin.css', __FILE__ ),
			[],
			'1.0.0'
		);

		wp_enqueue_script(
			'proxycheck-admin',
			plugins_url( 'assets/js/admin.js', __FILE__ ),
			[ 'jquery' ],
			'1.0.0',
			true
		);
	}

	/**
	 * Add admin menu pages
	 */
	public function add_admin_menu() {
		add_management_page(
			esc_html__( 'ProxyCheck Tester', 'shotcowboystyle-proxycheck' ),
			esc_html__( 'ProxyCheck Tester', 'shotcowboystyle-proxycheck' ),
			'manage_options',
			'proxycheck-tester',
			[ $this, 'render_admin_page' ]
		);
	}

	/**
	 * Register plugin settings
	 *
	 * Registers all the settings fields for the plugin including API key
	 * and query parameters.
	 */
	public function register_settings() {  // Changed from private to public
		register_setting( 'proxycheck_settings', 'proxycheck_api_key' );
		register_setting( 'proxycheck_settings', 'proxycheck_settings', [
			'type'    => 'array',
			'default' => [
				'vpn'  => false,
				'asn'  => false,
				'node' => false,
				'time' => false,
				'inf'  => false,
				'risk' => false,
				'port' => false,
				'seen' => false,
				'days' => 7,
				'tag'  => '',
			]
		] );
	}

	/**
	 * Render API key field
	 */
	public function render_key_field() {
		$key = get_option( 'proxycheck_api_key' );
		echo '<input type="text" name="proxycheck_api_key" value="' . esc_attr( $key ) . '" class="regular-text">';
	}

	/**
	 * Render admin page
	 */
	public function render_admin_page() {
		// Get test parameters
		$test_type   = isset( $_POST['test_type'] ) ? sanitize_text_field( $_POST['test_type'] ) : 'single_ip';
		$test_ip     = isset( $_POST['test_ip'] ) ? sanitize_text_field( $_POST['test_ip'] ) : '';
		$test_email  = isset( $_POST['test_email'] ) ? sanitize_text_field( $_POST['test_email'] ) : '';
		$batch_ips   = isset( $_POST['batch_ips'] ) ? sanitize_textarea_field( $_POST['batch_ips'] ) : '';
		$query_flags = isset( $_POST['query_flags'] ) ? array_map( 'sanitize_text_field', (array) $_POST['query_flags'] ) : [];

		$results = null;

		// Process form submission
		if ( $this->client && isset( $_POST['submit'] ) ) {
			// Build query options
			$options = $this->build_query_options(
				$query_flags,
				isset( $_POST['test_tag'] ) ? sanitize_text_field( $_POST['test_tag'] ) : null
			);

			// Add country rules if provided
			if ( ! empty( $_POST['blocked_countries'] ) ) {
				$blocked = array_map( 'trim', explode( ',', sanitize_text_field( $_POST['blocked_countries'] ) ) );
				$this->client->set_blocked_countries( $blocked );
			}

			if ( ! empty( $_POST['allowed_countries'] ) ) {
				$allowed = array_map( 'trim', explode( ',', sanitize_text_field( $_POST['allowed_countries'] ) ) );
				$this->client->set_allowed_countries( $allowed );
			}

			switch ( $test_type ) {
				case 'single_ip':
					if ( $test_ip ) {
						$results = $this->client->check_ip( $test_ip, $options );
					}
					break;

				case 'batch_ip':
					if ( $batch_ips ) {
						$ips     = array_map( 'trim', explode( "\n", $batch_ips ) );
						$results = $this->client->check_ips( $ips, $options );
					}
					break;

				case 'email':
					if ( $test_email ) {
						$mask    = ! empty( $_POST['mask_email'] );
						$results = $this->client->check_email( $test_email, $mask );
					}
					break;
			}
		}

		// Start rendering the page
		?>
        <div class="wrap">
            <h1><?php _e( 'ProxyCheck Tester', 'shotcowboystyle-proxycheck' ); ?></h1>

            <!-- Settings Form -->
			<?php $this->render_settings_form(); ?>

            <hr>

            <!-- Test Interface -->
			<?php $this->render_test_interface( $test_type, $test_ip, $test_email, $batch_ips, $query_flags ); ?>

            <!-- Results Section -->
			<?php $this->render_results( $results, $test_type ); ?>
        </div>
		<?php
	}

	/**
	 * Build query options from flags
	 */
	private function build_query_options( array $flags, ?string $tag = null ): array {
		$options       = [];
		$flag_mappings = [
			'vpn'  => 1,
			'asn'  => 1,
			'node' => 1,
			'time' => 1,
			'risk' => 1,
			'port' => 1,
			'seen' => 1
		];

		foreach ( $flag_mappings as $flag => $value ) {
			if ( in_array( $flag, $flags ) ) {
				$options[ $flag ] = $value;
			}
		}

		// Special case for risk=2
		if ( in_array( 'risk_history', $flags ) ) {
			$options['risk'] = 2;
		}

		// Add tag if provided
		if ( ! empty( $tag ) ) {
			$options['tag'] = $tag;
		}

		return $options;
	}

	/**
	 * Render the settings form
	 *
	 * Outputs the HTML form for plugin settings including API key.
	 */
	private function render_settings_form() {
		?>
        <form method="post" action="options.php">
			<?php
			settings_fields( 'proxycheck_settings' );
			?>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php _e( 'API Key', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
                        <input type="text" name="proxycheck_api_key"
                               value="<?php echo esc_attr( get_option( 'proxycheck_api_key' ) ); ?>"
                               class="regular-text">
                    </td>
                </tr>
            </table>
			<?php submit_button( 'Save API Key' ); ?>
        </form>
		<?php
	}

	/**
	 * Render the test interface
	 */
	private function render_test_interface( $test_type, $test_ip, $test_email, $batch_ips, $query_flags ) {
		$settings = get_option( 'proxycheck_settings', [] );

		?>
        <h2><?php _e( 'Test Options', 'shotcowboystyle-proxycheck' ); ?></h2>
        <form method="post">
            <table class="form-table">
                <!-- Test Type Selection -->
                <tr>
                    <th scope="row"><?php esc_html_e( 'Test Type', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
                        <label>
                            <input type="radio" name="test_type"
                                   value="single_ip" <?php checked( $test_type, 'single_ip' ); ?>>
							<?php esc_html_e( 'Single IP Check', 'shotcowboystyle-proxycheck' ); ?>
                        </label>
                        <br>
                        <label>
                            <input type="radio" name="test_type"
                                   value="batch_ip" <?php checked( $test_type, 'batch_ip' ); ?>>
							<?php esc_html_e( 'Batch IP Check', 'shotcowboystyle-proxycheck' ); ?>
                        </label>
                        <br>
                        <label>
                            <input type="radio" name="test_type" value="email" <?php checked( $test_type, 'email' ); ?>>
							<?php esc_html_e( 'Email Check', 'shotcowboystyle-proxycheck' ); ?>
                        </label>
                    </td>
                </tr>

                <!-- Single IP Fields -->
                <tr class="single-ip-fields" style="<?php echo $test_type !== 'single_ip' ? 'display:none;' : ''; ?>">
                    <th scope="row"><label for="test_ip"><?php _e( 'IP Address', 'shotcowboystyle-proxycheck' ); ?></label>
                    </th>
                    <td>
                        <input type="text" name="test_ip" id="test_ip"
                               value="<?php echo esc_attr( $test_ip ?: $this->get_current_ip() ); ?>"
                               class="regular-text">
                        <p class="description"><?php _e( 'Enter a single IP address (defaults to your current IP)', 'shotcowboystyle-proxycheck' ); ?></p>
                    </td>
                </tr>

                <!-- Batch Processing Fields -->
                <tr class="batch-ip-fields" style="<?php echo $test_type !== 'batch_ip' ? 'display:none;' : ''; ?>">
                    <th scope="row"><label
                                for="batch_ips"><?php _e( 'IP Addresses', 'shotcowboystyle-proxycheck' ); ?></label></th>
                    <td>
                        <textarea name="batch_ips" id="batch_ips" rows="5"
                                  class="large-text code"><?php echo esc_textarea( $batch_ips ); ?></textarea>
                        <p class="description"><?php _e( 'Enter multiple IP addresses, one per line (max 1000)', 'shotcowboystyle-proxycheck' ); ?></p>
                    </td>
                </tr>

                <!-- Email Check Fields -->
                <tr class="email-fields" style="<?php echo $test_type !== 'email' ? 'display:none;' : ''; ?>">
                    <th scope="row"><label
                                for="test_email"><?php _e( 'Email Address', 'shotcowboystyle-proxycheck' ); ?></label></th>
                    <td>
                        <input type="email" name="test_email" id="test_email"
                               value="<?php echo esc_attr( $test_email ); ?>" class="regular-text">
                        <p class="description"><?php _e( 'Enter an email address to check if it\'s disposable', 'shotcowboystyle-proxycheck' ); ?></p>
                    </td>
                </tr>

                <!-- Query Flags -->
                <tr class="ip-check-fields" style="<?php echo $test_type === 'email' ? 'display:none;' : ''; ?>">
                    <th scope="row"><?php _e( 'Query Options', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
                        <!-- Proxy/VPN Detection -->
                        <label>
                            <input type="checkbox" name="query_flags[]"
                                   value="vpn" <?php checked( in_array( 'vpn', $query_flags ) || ! empty( $settings['vpn'] ) ); ?>>
							<?php _e( 'VPN Detection', 'shotcowboystyle-proxycheck' ); ?>
                        </label>

                        <br>

                        <!-- ASN Data -->
                        <label>
                            <input type="checkbox" name="query_flags[]"
                                   value="asn" <?php checked( in_array( 'asn', $query_flags ) || ! empty( $settings['asn'] ) ); ?>>
							<?php _e( 'ASN Data', 'shotcowboystyle-proxycheck' ); ?>
                        </label>

                        <br>

                        <!-- Risk Score -->
                        <label>
                            <input type="checkbox" name="query_flags[]"
                                   value="risk" <?php checked( in_array( 'risk', $query_flags ) || ! empty( $settings['risk'] ) ); ?>>
							<?php _e( 'Risk Score', 'shotcowboystyle-proxycheck' ); ?>
                        </label>

                        <br>

                        <!-- Risk History -->
                        <label>
                            <input type="checkbox" name="query_flags[]"
                                   value="risk_history" <?php checked( in_array( 'risk_history', $query_flags ) || ! empty( $settings['risk_history'] ) ); ?>>
							<?php _e( 'Risk History (Detailed)', 'shotcowboystyle-proxycheck' ); ?>
                        </label>

                        <br>

                        <!-- Port Detection -->
                        <label>
                            <input type="checkbox" name="query_flags[]"
                                   value="port" <?php checked( in_array( 'port', $query_flags ) || ! empty( $settings['port'] ) ); ?>>
							<?php _e( 'Port Detection', 'shotcowboystyle-proxycheck' ); ?>
                        </label>

                        <br>

                        <!-- Last Seen -->
                        <label>
                            <input type="checkbox" name="query_flags[]"
                                   value="seen" <?php checked( in_array( 'seen', $query_flags ) || ! empty( $settings['seen'] ) ); ?>>
							<?php _e( 'Last Seen', 'shotcowboystyle-proxycheck' ); ?>
                        </label>

                        <br>

                        <!-- Node Info -->
                        <label>
                            <input type="checkbox" name="query_flags[]"
                                   value="node" <?php checked( in_array( 'node', $query_flags ) || ! empty( $settings['node'] ) ); ?>>
							<?php _e( 'Node Info', 'shotcowboystyle-proxycheck' ); ?>
                        </label>

                        <br>

                        <!-- Query Time -->
                        <label>
                            <input type="checkbox" name="query_flags[]"
                                   value="time" <?php checked( in_array( 'time', $query_flags ) || ! empty( $settings['time'] ) ); ?>>
							<?php _e( 'Query Time', 'shotcowboystyle-proxycheck' ); ?>
                        </label>
                    </td>
                </tr>

                <!-- Country Rules -->
                <tr class="ip-check-fields" style="<?php echo $test_type === 'email' ? 'display:none;' : ''; ?>">
                    <th scope="row"><?php _e( 'Country Rules', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
                        <label for="blocked_countries"><?php _e( 'Blocked Countries', 'shotcowboystyle-proxycheck' ); ?></label><br>
                        <input type="text" name="blocked_countries" id="blocked_countries"
                               value="<?php echo esc_attr( $_POST['blocked_countries'] ?? '' ); ?>"
                               class="regular-text">
                        <p class="description"><?php _e( 'Enter country codes separated by commas (e.g., RU,CN,IR)', 'shotcowboystyle-proxycheck' ); ?></p>

                        <label for="allowed_countries"><?php _e( 'Allowed Countries', 'shotcowboystyle-proxycheck' ); ?></label><br>
                        <input type="text" name="allowed_countries" id="allowed_countries"
                               value="<?php echo esc_attr( $_POST['allowed_countries'] ?? '' ); ?>"
                               class="regular-text">
                        <p class="description"><?php _e( 'These countries will bypass proxy/VPN blocking', 'shotcowboystyle-proxycheck' ); ?></p>
                    </td>
                </tr>

                <!-- Email Options -->
                <tr class="email-fields" style="<?php echo $test_type !== 'email' ? 'display:none;' : ''; ?>">
                    <th scope="row"><?php _e( 'Email Options', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="mask_email"
                                   value="1" <?php checked( isset( $_POST['mask_email'] ) ); ?>>
							<?php _e( 'Mask Email Address', 'shotcowboystyle-proxycheck' ); ?>
                        </label>
                        <p class="description">
							<?php _e( 'Replace email username with "anonymous" for privacy', 'shotcowboystyle-proxycheck' ); ?>
                        </p>
                    </td>
                </tr>

                <!-- Tag Field (for IP checks) -->
                <tr class="ip-check-fields" style="<?php echo $test_type === 'email' ? 'display:none;' : ''; ?>">
                    <th scope="row"><label for="test_tag"><?php _e( 'Request Tag', 'shotcowboystyle-proxycheck' ); ?></label>
                    </th>
                    <td>
                        <input type="text" name="test_tag" id="test_tag"
                               value="<?php echo esc_attr( $_POST['test_tag'] ?? '' ); ?>" class="regular-text">
                        <p class="description"><?php _e( 'Optional tag to identify this request in your ProxyCheck.io dashboard', 'shotcowboystyle-proxycheck' ); ?></p>
                    </td>
                </tr>
            </table>

			<?php submit_button( 'Run Test', 'primary', 'submit', false ); ?>
        </form>
		<?php
	}

	/**
	 * Render the results section
	 */
	private function render_results( $results, $test_type ) {
		if ( ! $results ) {
			return;
		}

		?>
        <h2><?php _e( 'Results', 'shotcowboystyle-proxycheck' ); ?></h2>
		<?php

		if ( is_wp_error( $results ) ) {
			?>
            <div class="notice notice-error">
                <p><?php echo esc_html( $results->get_error_message() ); ?></p>
            </div>
			<?php
			return;
		}

		if ( $test_type === 'email' ) {
			$this->render_email_result( $results );
		} elseif ( $test_type === 'single_ip' ) {
			$this->render_ip_result( $results );
		} else {
			foreach ( $results as $ip => $info ) {
				?>
                <h3><?php printf(
					/* translators: %s: IP address */
						esc_html__( 'Results for IP: %s', 'shotcowboystyle-proxycheck' ),
						esc_html( $ip )
					); ?></h3>
				<?php
				$this->render_ip_result( $info );
			}
		}

		// Debug information
		if ( ! is_string( $results ) ) {
			$this->render_debug_info( $results );
		}
	}

	/**
	 * Render a single IP result
	 */
	/**
	 * Render a single IP result
	 */
	/**
	 * Render a single IP result
	 */
	private function render_ip_result( IP $result ) {
		?>
        <div class="proxycheck-results">
            <table class="widefat">
                <tbody>
                <!-- Query Information -->
                <tr>
                    <th scope="row"><?php _e( 'Query Information', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
                        <strong><?php _e( 'Node:', 'shotcowboystyle-proxycheck' ); ?></strong> <?php echo esc_html( $result->get_node() ); ?>
                        <br>
                        <strong><?php _e( 'Query Time:', 'shotcowboystyle-proxycheck' ); ?></strong> <?php echo esc_html( $result->get_query_time() ); ?>
                        s
                    </td>
                </tr>

                <!-- Basic IP Information -->
                <tr>
                    <th scope="row"><?php _e( 'IP Details', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
                        <strong><?php _e( 'IP:', 'shotcowboystyle-proxycheck' ); ?></strong> <?php echo esc_html( $result->get_ip() ); ?>
                        <br>
						<?php if ( $hostname = $result->get_hostname() ): ?>
                            <strong><?php _e( 'Hostname:', 'shotcowboystyle-proxycheck' ); ?></strong> <?php echo esc_html( $hostname ); ?>
                            <br>
						<?php endif; ?>
						<?php if ( $range = $result->get_range() ): ?>
                            <strong><?php _e( 'IP Range:', 'shotcowboystyle-proxycheck' ); ?></strong> <?php echo esc_html( $range ); ?>
						<?php endif; ?>
                    </td>
                </tr>

                <!-- Proxy/VPN Status -->
                <tr>
                    <th scope="row"><?php _e( 'Proxy/VPN Status', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
						<?php
						$status_class = $result->is_proxy() ? 'proxycheck-status-danger' : 'proxycheck-status-safe';
						?>
                        <span class="proxycheck-status <?php echo esc_attr( $status_class ); ?>">
                                <?php echo $result->is_proxy() ? esc_html__( 'Proxy/VPN Detected', 'shotcowboystyle-proxycheck' ) : esc_html__( 'No Proxy Detected', 'shotcowboystyle-proxycheck' ); ?>
                            </span>
						<?php if ( $type = $result->get_type() ): ?>
                            <br>
                            <strong><?php _e( 'Type:', 'shotcowboystyle-proxycheck' ); ?></strong> <?php echo esc_html( $type ); ?>
						<?php endif; ?>

						<?php
						// Get operator details from raw data
						$raw_data = $result->get_all();
						$ip       = $result->get_ip();
						if ( isset( $raw_data[ $ip ]['operator'] ) ) {
							$operator = $raw_data[ $ip ]['operator'];
							?>
                            <div class="operator-details" style="margin-top: 10px;">
                                <strong><?php _e( 'VPN Provider:', 'shotcowboystyle-proxycheck' ); ?></strong>
								<?php echo esc_html( $operator['name'] ); ?>
								<?php if ( isset( $operator['url'] ) ): ?>
                                    (<a href="<?php echo esc_url( $operator['url'] ); ?>" target="_blank"
                                        rel="noopener noreferrer">Website</a>)
								<?php endif; ?>
                                <br>

                                <strong><?php _e( 'Anonymity Level:', 'shotcowboystyle-proxycheck' ); ?></strong>
								<?php echo esc_html( ucfirst( $operator['anonymity'] ) ); ?><br>

                                <strong><?php _e( 'Popularity:', 'shotcowboystyle-proxycheck' ); ?></strong>
								<?php echo esc_html( ucfirst( $operator['popularity'] ) ); ?><br>

								<?php if ( ! empty( $operator['protocols'] ) ): ?>
                                    <strong><?php _e( 'Protocols:', 'shotcowboystyle-proxycheck' ); ?></strong>
									<?php echo esc_html( implode( ', ', $operator['protocols'] ) ); ?><br>
								<?php endif; ?>

								<?php if ( ! empty( $operator['policies'] ) ): ?>
                                    <strong><?php _e( 'Policies:', 'shotcowboystyle-proxycheck' ); ?></strong><br>
                                    <ul style="margin-top: 5px; margin-bottom: 0;">
										<?php foreach ( $operator['policies'] as $policy => $value ): ?>
                                            <li><?php echo esc_html( ucwords( str_replace( '_', ' ', $policy ) ) ); ?>:
                                                <span style="color: <?php echo $value === 'yes' ? '#00a32a' : '#d63638'; ?>">
                                                        <?php echo $value === 'yes' ? '✓' : '✗'; ?>
                                                    </span>
                                            </li>
										<?php endforeach; ?>
                                    </ul>
								<?php endif; ?>
                            </div>
						<?php } ?>

                <!-- Risk Assessment -->
                <?php if ( $risk_score = $result->get_risk_score() ): ?>
                <tr>
                    <th scope="row"><?php _e( 'Risk Assessment', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
						<?php
						$risk_class = 'proxycheck-status-safe';
						if ( $risk_score > 66 ) {
							$risk_class = 'proxycheck-status-danger';
						} elseif ( $risk_score > 33 ) {
							$risk_class = 'proxycheck-status-warning';
						}
						?>
                        <span class="proxycheck-status <?php echo esc_attr( $risk_class ); ?>">
                            <?php echo esc_html( sprintf( __( 'Risk Score: %d', 'shotcowboystyle-proxycheck' ), $risk_score ) ); ?>
                        </span>

						<?php if ( $attack_history = $result->get_attack_history() ): ?>
                        <h4><?php _e( 'Attack History:', 'shotcowboystyle-proxycheck' ); ?></h4>
                        <ul>
                            <?php foreach ( $attack_history as $type => $count ): ?>
                                <li><?php echo esc_html( ucwords( str_replace( '_', ' ', $type ) ) ); ?>
                                    : <?php echo esc_html( $count ); ?></li>
                            <?php endforeach; ?>
                        </ul>
						<?php endif; ?>
                    </td>
                </tr>
				<?php endif; ?>

                <!-- Network Information -->
                <tr>
                    <th scope="row"><?php _e( 'Network Information', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
						<?php if ( $operator = $result->get_operator() ): ?>
                            <strong><?php _e( 'Provider:', 'shotcowboystyle-proxycheck' ); ?></strong> <?php echo esc_html( $operator['name'] ?? '' ); ?>
                            <br>
                            <strong><?php _e( 'ASN:', 'shotcowboystyle-proxycheck' ); ?></strong> <?php echo esc_html( $operator['asn'] ?? '' ); ?>
                            <br>
						<?php endif; ?>
						<?php if ( $organisation = $result->get_organisation() ): ?>
                            <strong><?php _e( 'Organization:', 'shotcowboystyle-proxycheck' ); ?></strong> <?php echo esc_html( $organisation ); ?>
                            <br>
						<?php endif; ?>
						<?php if ( $devices = $result->get_devices() ): ?>
                            <strong><?php _e( 'Devices:', 'shotcowboystyle-proxycheck' ); ?></strong>
							<?php echo sprintf( __( 'Address: %d, Subnet: %d', 'shotcowboystyle-proxycheck' ),
								esc_html( $devices['address'] ),
								esc_html( $devices['subnet'] )
							); ?>
						<?php endif; ?>
                    </td>
                </tr>

                <!-- Location Information -->
                <tr>
                    <th scope="row"><?php _e( 'Location', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
						<?php if ( $continent = $result->get_continent() ): ?>
                            <strong><?php _e( 'Continent:', 'shotcowboystyle-proxycheck' ); ?></strong>
							<?php echo esc_html( $continent['name'] ); ?>
                            (<?php echo esc_html( $continent['code'] ); ?>)<br>
						<?php endif; ?>

						<?php if ( $country = $result->get_country() ): ?>
                            <strong><?php _e( 'Country:', 'shotcowboystyle-proxycheck' ); ?></strong>
							<?php echo esc_html( $country['name'] ); ?>
                            (<?php echo esc_html( $country['code'] ); ?>)
							<?php if ( $country['is_eu'] ): ?>
                                🇪🇺
							<?php endif; ?><br>
						<?php endif; ?>

						<?php if ( $region = $result->get_region() ): ?>
                            <strong><?php _e( 'Region:', 'shotcowboystyle-proxycheck' ); ?></strong>
							<?php echo esc_html( $region['name'] ); ?>
                            (<?php echo esc_html( $region['code'] ); ?>)<br>
						<?php endif; ?>

						<?php if ( $result->get_city() ): ?>
                            <strong><?php _e( 'City:', 'shotcowboystyle-proxycheck' ); ?></strong>
							<?php echo esc_html( $result->get_city() ); ?><br>
						<?php endif; ?>

						<?php if ( $result->get_postcode() ): ?>
                            <strong><?php _e( 'Postal Code:', 'shotcowboystyle-proxycheck' ); ?></strong>
							<?php echo esc_html( $result->get_postcode() ); ?><br>
						<?php endif; ?>

						<?php if ( $coordinates = $result->get_coordinates() ): ?>
                            <strong><?php esc_html_e( 'Coordinates:', 'shotcowboystyle-proxycheck' ); ?></strong>
                            <div class="proxycheck-map-links">
								<?php echo esc_html( sprintf( '%s, %s', $coordinates['latitude'], $coordinates['longitude'] ) ); ?>
                                <div class="map-links">
									<?php if ( $google_url = $result->get_google_maps_url() ): ?>
                                        <a href="<?php echo esc_url( $google_url ); ?>" target="_blank"
                                           rel="noopener noreferrer">
											<?php esc_html_e( 'Google Maps', 'shotcowboystyle-proxycheck' ); ?>
                                        </a>
									<?php endif; ?>

									<?php if ( $apple_url = $result->get_apple_maps_url() ): ?>
                                        <a href="<?php echo esc_url( $apple_url ); ?>" target="_blank"
                                           rel="noopener noreferrer">
											<?php esc_html_e( 'Apple Maps', 'shotcowboystyle-proxycheck' ); ?>
                                        </a>
									<?php endif; ?>

									<?php if ( $bing_url = $result->get_bing_maps_url() ): ?>
                                        <a href="<?php echo esc_url( $bing_url ); ?>" target="_blank"
                                           rel="noopener noreferrer">
											<?php esc_html_e( 'Bing Maps', 'shotcowboystyle-proxycheck' ); ?>
                                        </a>
									<?php endif; ?>

									<?php if ( $osm_url = $result->get_openstreetmap_url() ): ?>
                                        <a href="<?php echo esc_url( $osm_url ); ?>" target="_blank"
                                           rel="noopener noreferrer">
											<?php esc_html_e( 'OpenStreetMap', 'shotcowboystyle-proxycheck' ); ?>
                                        </a>
									<?php endif; ?>
                                </div>
                            </div>
						<?php endif; ?>
                    </td>
                </tr>

                <!-- Time and Currency -->
                <tr>
                    <th scope="row"><?php _e( 'Regional Settings', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
						<?php if ( $timezone = $result->get_timezone() ): ?>
                            <strong><?php _e( 'Timezone:', 'shotcowboystyle-proxycheck' ); ?></strong>
							<?php echo esc_html( $timezone ); ?><br>
						<?php endif; ?>

						<?php if ( $formatted_currency = $result->get_formatted_currency() ): ?>
                            <strong><?php esc_html_e( 'Currency:', 'shotcowboystyle-proxycheck' ); ?></strong>
							<?php echo esc_html( $formatted_currency ); ?>
						<?php endif; ?>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
		<?php
	}

	/**
	 * Render an email check result
	 *
	 * @param DisposableEmail $result The email check result
	 */
	private function render_email_result( DisposableEmail $result ) {
		?>
        <div class="proxycheck-results">
            <table class="widefat">
                <tbody>
                <tr>
                    <th scope="row"><?php _e( 'Email Address', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td><?php echo esc_html( $result->get_email() ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php _e( 'Status', 'shotcowboystyle-proxycheck' ); ?></th>
                    <td>
						<?php
						if ( $result->is_disposable() ) {
							echo '<span class="proxycheck-status proxycheck-status-danger">';
							echo esc_html__( '✗ Disposable Email Address', 'shotcowboystyle-proxycheck' );
							echo '</span>';
						} else {
							echo '<span class="proxycheck-status proxycheck-status-safe">';
							echo esc_html__( '✓ Valid Email Address', 'shotcowboystyle-proxycheck' );
							echo '</span>';
						}
						?>
                    </td>
                </tr>
				<?php if ( $result->get_node() ): ?>
                    <tr>
                        <th scope="row"><?php _e( 'Query Information', 'shotcowboystyle-proxycheck' ); ?></th>
                        <td>
                            <strong><?php _e( 'Node:', 'shotcowboystyle-proxycheck' ); ?></strong>
							<?php echo esc_html( $result->get_node() ); ?>
							<?php if ( $result->get_query_time() ): ?>
                                <br>
                                <strong><?php _e( 'Query Time:', 'shotcowboystyle-proxycheck' ); ?></strong>
								<?php echo esc_html( $result->get_query_time() ); ?>s
							<?php endif; ?>
                        </td>
                    </tr>
				<?php endif; ?>
                </tbody>
            </table>
        </div>
		<?php
	}

	/**
	 * Render debug information
	 */
	private function render_debug_info( $results ) {
		?>
        <div class="debug-info" style="background: #f5f5f5; padding: 15px; margin-top: 20px;">
            <h3><?php _e( 'Raw Response Data:', 'shotcowboystyle-proxycheck' ); ?></h3>
            <pre style="background: #fff; padding: 10px; overflow: auto;">
                <?php
                if ( is_array( $results ) ) {
	                foreach ( $results as $ip => $info ) {
		                echo esc_html( $ip ) . ":\n";
		                print_r( $info->get_all() );
		                echo "\n";
	                }
                } else {
	                print_r( $results->get_all() );
                }
                ?>
            </pre>

            <h3><?php _e( 'API Response Status:', 'shotcowboystyle-proxycheck' ); ?></h3>
            <ul>
				<?php
				$result = is_array( $results ) ? current( $results ) : $results;
				?>
                <li>Status: <?php echo esc_html( $result->get_status() ?? 'ok' ); ?></li>
				<?php if ( $message = $result->get_message() ): ?>
                    <li>Message: <?php echo esc_html( $message ); ?></li>
				<?php endif; ?>
            </ul>
        </div>
		<?php
	}

	/**
	 * Get the current user's IP address
	 *
	 * @return string
	 */
	private function get_current_ip(): string {
		return ( $_SERVER["HTTP_CF_CONNECTING_IP"] ?? $_SERVER["REMOTE_ADDR"] );
	}

}

new Plugin();
