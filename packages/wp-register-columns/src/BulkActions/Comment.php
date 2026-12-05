<?php
/**
 * Comment Bulk Actions
 *
 * @package     Shotcowboystyle\RegisterColumns
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL2+
 * @since       2.1.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\RegisterColumns\BulkActions;

use Shotcowboystyle\RegisterColumns\Abstracts\BulkActions;
use Shotcowboystyle\RegisterColumns\Support\Screen;

/**
 * Custom bulk actions on the comments list table.
 */
class Comment extends BulkActions {

	/**
	 * The object type these actions are for.
	 *
	 * @var string
	 */
	protected const OBJECT_TYPE = 'comment';

	/**
	 * Attach to the two hooks a bulk action needs.
	 *
	 * Both are named for the screen — core builds them as
	 * `bulk_actions-{$screen->id}` and `handle_bulk_actions-{$screen->id}` —
	 * which is why the screen id is worked out in one place rather than
	 * spelled out per table.
	 *
	 * @return void
	 */
	public function load_hooks(): void {
		$screen = Screen::id( $this->object_type, $this->object_subtype );

		add_filter( "bulk_actions-{$screen}", [ $this, 'register_bulk_actions' ] );
		add_filter( "handle_bulk_actions-{$screen}", [ $this, 'handle_bulk_action' ], 10, 3 );
		add_action( 'admin_notices', [ $this, 'display_admin_notice' ] );
	}
}
