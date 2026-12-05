<?php
/**
 * REST Permissions
 *
 * @package     Shotcowboystyle\RegisterReports
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL2+
 * @since       1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\RegisterReports\Rest;

use Shotcowboystyle\RegisterReports\Registry;
use WP_Error;
use WP_REST_Request;

/**
 * Who is allowed to ask.
 *
 * The capability the report declared, not a hardcoded one — a report about
 * orders and a report about site health are not the same secret. Checked on
 * the endpoint rather than where the buttons are drawn: a page that hides a
 * control has hidden a control, not closed a route.
 */
trait Permissions {

	/**
	 * Check permissions for REST API access.
	 */
	public static function check_permissions( WP_REST_Request $request ) {
		$report_id = $request->get_param( 'report_id' );
		$report    = Registry::instance()->get( $report_id );

		if ( ! $report ) {
			return new WP_Error( 'invalid_report', __( 'Invalid report ID.', 'shotcowboystyle' ), [ 'status' => 404 ] );
		}

		$capability = $report->get_config( 'capability', 'manage_options' );

		if ( ! current_user_can( $capability ) ) {
			return new WP_Error( 'rest_forbidden', __( 'Permission denied.', 'shotcowboystyle' ), [ 'status' => 403 ] );
		}

		return true;
	}

	/**
	 * Check permissions for batch export requests.
	 */
	public static function check_batch_permissions( WP_REST_Request $request ) {
		$export_token = $request->get_param( 'export_token' );
		$config       = get_transient( self::export_key( $export_token ) );

		if ( ! $config ) {
			return new WP_Error( 'invalid_export', __( 'Export session expired.', 'shotcowboystyle' ), [ 'status' => 400 ] );
		}

		$report = Registry::instance()->get( $config['report_id'] );

		if ( ! $report ) {
			return new WP_Error( 'invalid_report', __( 'Invalid report.', 'shotcowboystyle' ), [ 'status' => 404 ] );
		}

		$capability = $report->get_config( 'capability', 'manage_options' );

		return current_user_can( $capability ) ? true : new WP_Error( 'rest_forbidden', __( 'Permission denied.', 'shotcowboystyle' ), [ 'status' => 403 ] );
	}
}
