<?php
/**
 * Columns on Easy Digital Downloads' own tables, via wp-edd-registrars.
 *
 * Loaded only when EDD is active. EDD hands each display_callback the row's
 * object (discount, customer, order) rather than an id.
 *
 * @package Shotcowboystyle\RegisterCustomColumnsPlugin
 */

declare( strict_types=1 );

namespace Shotcowboystyle\RegisterCustomColumnsPlugin;

defined( 'ABSPATH' ) || exit;

add_action( 'init', __NAMESPACE__ . '\\register_edd_columns' );

/**
 * Register the EDD columns.
 *
 * @return void
 */
function register_edd_columns(): void {
	edd_register_discount_columns(
		[
			'earnings' => [
				'label'               => __( 'Earnings', 'register-custom-columns-plugin' ),
				'position'            => 'after:use_count',
				'display_callback'    => static fn( $discount ): string => esc_html(
					edd_currency_filter( edd_format_amount( get_discount_earnings( (int) $discount->id ) ) )
				),
				'permission_callback' => static fn(): bool => current_user_can( 'view_shop_reports' ),
			],
		]
	);

	edd_register_customer_columns(
		[
			'avg_order_value' => [
				'label'               => __( 'Average Order Value', 'register-custom-columns-plugin' ),
				'position'            => 'after:spent',
				'display_callback'    => static fn( $customer ): string => esc_html(
					edd_currency_filter( edd_format_amount( get_customer_average_order_value( (int) $customer->id ) ) )
				),
				'permission_callback' => static fn(): bool => current_user_can( 'view_shop_reports' ),
			],
		]
	);

	edd_register_order_columns(
		[
			'purchased' => [
				'label'               => __( 'Purchased', 'register-custom-columns-plugin' ),
				'position'            => 'after:customer',
				'display_callback'    => static fn( $order ): string => get_order_items( (int) $order->id ),
				'permission_callback' => static fn(): bool => current_user_can( 'view_shop_reports' ),
			],
		]
	);
}

/**
 * The order's most expensive item, "+ N more", and a tooltip listing all.
 *
 * @param int $order_id The order ID.
 *
 * @return string
 */
function get_order_items( int $order_id ): string {
	$order_items = edd_get_order_items(
		[
			'order_id'      => $order_id,
			'orderby'       => 'total',
			'order'         => 'DESC',
			'no_found_rows' => true,
			'number'        => 200,
		]
	);

	if ( ! $order_items ) {
		return '&mdash;';
	}

	$tooltip_content = '<ul>';
	foreach ( $order_items as $item ) {
		$tooltip_content .= sprintf(
			'<li>%s - %s</li>',
			esc_html( $item->product_name ),
			esc_html( edd_currency_filter( edd_format_amount( $item->total ) ) )
		);
	}
	$tooltip_content .= '</ul>';

	$tooltip = sprintf(
		'<span class="edd-help-tip dashicons dashicons-editor-help" title="%s"></span>',
		esc_attr( $tooltip_content )
	);

	$main_item_name = esc_html( $order_items[0]->product_name );
	$others         = count( $order_items ) - 1;

	if ( $others > 0 ) {
		return sprintf(
			'<span>%s + %d %s</span> %s',
			$main_item_name,
			$others,
			esc_html__( 'more', 'register-custom-columns-plugin' ),
			$tooltip
		);
	}

	return sprintf( '<span>%s</span> %s', $main_item_name, $tooltip );
}

/**
 * Total earnings of completed sales that used a discount, cached 15 minutes.
 *
 * @param int $discount_id The discount ID.
 *
 * @return float
 */
function get_discount_earnings( int $discount_id ): float {
	global $wpdb;

	$cache_key = "edd_discount_earnings_{$discount_id}";
	$cached    = get_transient( $cache_key );

	if ( false !== $cached ) {
		return (float) $cached;
	}

	$statuses     = edd_get_complete_order_statuses();
	$placeholders = implode( ', ', array_fill( 0, count( $statuses ), '%s' ) );

	// Aggregate (SUM): returns one row, so no LIMIT needed.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
	$total = (float) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT SUM(edd_o.total)
			FROM {$wpdb->prefix}edd_order_adjustments edd_oa
			INNER JOIN {$wpdb->prefix}edd_orders edd_o ON edd_oa.object_id = edd_o.id
			WHERE edd_oa.type = 'discount'
			AND edd_oa.type_id = %d
			AND edd_oa.object_type = 'order'
			AND edd_o.type = 'sale'
			AND edd_o.status IN ({$placeholders})", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			array_merge( [ $discount_id ], $statuses )
		)
	);

	set_transient( $cache_key, $total, 15 * MINUTE_IN_SECONDS );

	return $total;
}

/**
 * A customer's average completed-sale value, cached 15 minutes.
 *
 * @param int $customer_id The customer ID.
 *
 * @return float
 */
function get_customer_average_order_value( int $customer_id ): float {
	global $wpdb;

	$cache_key = "edd_average_order_earnings_{$customer_id}";
	$cached    = get_transient( $cache_key );

	if ( false !== $cached ) {
		return (float) $cached;
	}

	$statuses     = edd_get_complete_order_statuses();
	$placeholders = implode( ', ', array_fill( 0, count( $statuses ), '%s' ) );

	// Aggregate (AVG): returns one row, so no LIMIT needed.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
	$average = (float) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT AVG(edd_o.total)
			FROM {$wpdb->prefix}edd_orders edd_o
			WHERE edd_o.customer_id = %d
			AND edd_o.type = 'sale'
			AND edd_o.status IN ({$placeholders})", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			array_merge( [ $customer_id ], $statuses )
		)
	);

	set_transient( $cache_key, $average, 15 * MINUTE_IN_SECONDS );

	return $average;
}
