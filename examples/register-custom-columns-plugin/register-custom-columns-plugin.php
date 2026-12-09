<?php
/**
 * Plugin Name:       Register Custom Columns Plugin
 * Plugin URI:        https://github.com/shotcowboystyle/register-custom-columns-plugin
 * Description:       Example plugin showing how to use shotcowboystyle/wp-register-columns: columns, filters, bulk actions and row actions on WordPress's own list tables.
 * Author:            Shotcowboystyle
 * Author URI:        https://shotcowboystyle.github.io
 * License:           GNU General Public License v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       register-custom-columns-plugin
 * Requires PHP:      8.3
 * Requires at least: 6.5.4
 * Version:           1.0.0
 *
 * @package Shotcowboystyle\RegisterCustomColumnsPlugin
 */

declare( strict_types=1 );

namespace Shotcowboystyle\RegisterCustomColumnsPlugin;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/vendor/autoload.php';

// Registered on init: labels are translated, and WordPress 6.7+ warns about
// translations loaded before init. The library itself waits for admin_init.
add_action( 'init', __NAMESPACE__ . '\\register_columns' );
add_action( 'init', __NAMESPACE__ . '\\register_post_tools' );

// EDD's own tables (orders, customers, discounts) go through
// wp-edd-registrars, which builds on the same column API.
add_action(
	'plugins_loaded',
	static function (): void {
		if ( class_exists( 'Easy_Digital_Downloads' ) ) {
			require_once __DIR__ . '/easy-digital-downloads.php';
		}
	}
);

/**
 * Columns on posts, comments, terms, media and users.
 *
 * A column with a `meta_key` hands its display_callback ( $value, $object_id );
 * one without hands it ( $object_id ) only.
 *
 * @return void
 */
function register_columns(): void {
	register_post_columns(
		[ 'post', 'page' ],
		[
			// No meta_key: the table's natural image, i.e. the featured image.
			'thumbnail'   => [
				'label'      => '',
				'image'      => true,
				'image_size' => 64,
				'position'   => 'before:title',
				'width'      => '64px',
			],
			'review_date' => [
				'label'               => __( 'Review Date', 'register-custom-columns-plugin' ),
				'meta_key'            => 'review_date',
				'position'            => 'before:date',
				'sortable'            => true,
				'display_callback'    => static fn( $value ): string => format_review_date( (string) $value ),
				'permission_callback' => static fn(): bool => current_user_can( 'edit_posts' ),
			],
		]
	);

	register_comment_columns(
		[
			'word_count' => [
				'label'               => __( 'Word Count', 'register-custom-columns-plugin' ),
				'position'            => 'after:author',
				'display_callback'    => static function ( $comment_id ): string {
					$comment = get_comment( (int) $comment_id );

					return $comment ? number_format_i18n( str_word_count( $comment->comment_content ) ) : '&mdash;';
				},
				'permission_callback' => static fn(): bool => current_user_can( 'moderate_comments' ),
			],
		]
	);

	register_taxonomy_columns(
		[ 'category', 'post_tag' ],
		[
			'color'            => [
				'label'            => __( 'Color', 'register-custom-columns-plugin' ),
				'meta_key'         => 'color',
				'position'         => 'after:slug',
				'display_callback' => static fn( $value ): string => color_swatch( (string) $value ),
			],
			'membership_level' => [
				'label'            => __( 'Membership Level', 'register-custom-columns-plugin' ),
				'meta_key'         => 'membership_level',
				'position'         => 'after:color',
				'sortable'         => true,
				'display_callback' => static fn( $value ): string => esc_html(
					get_membership_levels()[ (string) $value ] ?? __( 'N/A', 'register-custom-columns-plugin' )
				),
			],
		]
	);

	register_media_columns(
		[
			'file_size' => [
				'label'            => __( 'File Size', 'register-custom-columns-plugin' ),
				'position'         => 'after:author',
				'display_callback' => static function ( $attachment_id ): string {
					$meta = wp_get_attachment_metadata( (int) $attachment_id );
					$size = is_array( $meta ) ? (int) ( $meta['filesize'] ?? 0 ) : 0;

					return $size ? esc_html( size_format( $size ) ) : '&mdash;';
				},
			],
			'file_type' => [
				'label'            => __( 'File Type', 'register-custom-columns-plugin' ),
				'position'         => 'after:file_size',
				'display_callback' => static fn( $attachment_id ): string => esc_html( (string) get_post_mime_type( (int) $attachment_id ) ),
			],
		]
	);

	register_user_columns(
		[
			'points' => [
				'label'               => __( 'Points', 'register-custom-columns-plugin' ),
				'meta_key'            => 'points',
				'sortable'            => true,
				'numeric'             => true, // Without it, 9 sorts after 10.
				'display_callback'    => static fn( $value ): string => number_format_i18n( (float) $value ),
				'permission_callback' => static fn(): bool => current_user_can( 'edit_users' ),
			],
		]
	);
}

/**
 * A filter, a bulk action and a row action on posts.
 *
 * @return void
 */
function register_post_tools(): void {
	register_post_list_filters(
		'post',
		[
			'review_status' => [
				'label'          => __( 'All review dates', 'register-custom-columns-plugin' ),
				'capability'     => 'edit_posts',
				'options'        => [
					'overdue'  => __( 'Review overdue', 'register-custom-columns-plugin' ),
					'upcoming' => __( 'Review upcoming', 'register-custom-columns-plugin' ),
				],
				'query_callback' => static function ( \WP_Query $query, string $value ): void {
					$query->set(
						'meta_query',
						[
							[
								'key'     => 'review_date',
								'value'   => gmdate( 'Y-m-d' ),
								'compare' => 'overdue' === $value ? '<' : '>=',
								'type'    => 'DATE',
							],
						]
					);
				},
			],
		]
	);

	register_post_bulk_actions(
		'post',
		[
			'clear_review_date' => [
				'label'      => __( 'Clear review date', 'register-custom-columns-plugin' ),
				'capability' => 'edit_posts',
				'callback'   => static function ( array $post_ids ): array {
					foreach ( $post_ids as $post_id ) {
						delete_post_meta( (int) $post_id, 'review_date' );
					}

					return [ 'message' => __( 'Review dates cleared.', 'register-custom-columns-plugin' ) ];
				},
			],
		]
	);

	// Runs over ajax; get_toggle_label() / toggle_meta() ship with the library.
	register_post_row_actions(
		'post',
		[
			'toggle_featured' => [
				'label_callback'      => static fn( $post_id ): string => get_toggle_label(
					'post',
					(int) $post_id,
					'featured',
					__( 'Unfeature', 'register-custom-columns-plugin' ),
					__( 'Feature', 'register-custom-columns-plugin' )
				),
				'ajax'                => true,
				'callback'            => static fn( $post_id ): array => [
					'success' => true,
					'active'  => toggle_meta( 'post', (int) $post_id, 'featured' ),
				],
				'permission_callback' => static fn( $post_id ): bool => current_user_can( 'edit_post', (int) $post_id ),
			],
		]
	);
}

/**
 * A review date, red once it has passed.
 *
 * @param string $date Stored Y-m-d date.
 *
 * @return string
 */
function format_review_date( string $date ): string {
	$timestamp = strtotime( $date );

	if ( '' === $date || false === $timestamp ) {
		return '&mdash;';
	}

	return sprintf(
		'<span style="color:%s">%s</span>',
		$timestamp < time() ? '#d63638' : 'inherit',
		esc_html( date_i18n( (string) get_option( 'date_format' ), $timestamp ) )
	);
}

/**
 * A round swatch for a stored hex colour.
 *
 * @param string $color Stored colour.
 *
 * @return string
 */
function color_swatch( string $color ): string {
	$color = sanitize_hex_color( $color );

	if ( ! $color ) {
		return '&mdash;';
	}

	return sprintf(
		'<span style="display:inline-block;width:16px;height:16px;border-radius:50%%;background:%1$s" title="%1$s"></span>',
		esc_attr( $color )
	);
}

/**
 * The membership levels.
 *
 * @return array<string, string>
 */
function get_membership_levels(): array {
	return [
		''         => __( 'None', 'register-custom-columns-plugin' ),
		'bronze'   => __( 'Bronze', 'register-custom-columns-plugin' ),
		'silver'   => __( 'Silver', 'register-custom-columns-plugin' ),
		'gold'     => __( 'Gold', 'register-custom-columns-plugin' ),
		'platinum' => __( 'Platinum', 'register-custom-columns-plugin' ),
	];
}
