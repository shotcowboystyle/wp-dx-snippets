<?php
/**
 * Registration
 *
 * @package     Shotcowboystyle\RegisterContentTypes
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL2+
 * @since       1.0.0
 */

declare( strict_types=1 );

use Shotcowboystyle\RegisterContentTypes\PostType;
use Shotcowboystyle\RegisterContentTypes\Taxonomy;

if ( ! function_exists( 'register_content_type' ) ) {
	/**
	 * Register a post type, with labels that use its own name.
	 *
	 *     register_content_type( 'book', [
	 *         'singular'   => 'Book',
	 *         'icon'       => 'book-alt',
	 *         'taxonomies' => [
	 *             'genre' => [ 'singular' => 'Genre', 'hierarchical' => true ],
	 *         ],
	 *     ] );
	 *
	 * @param string               $post_type The slug.
	 * @param array<string, mixed> $config    Its configuration.
	 *
	 * @return PostType
	 */
	function register_content_type( string $post_type, array $config = [] ): PostType {
		return new PostType( $post_type, $config );
	}
}

if ( ! function_exists( 'register_content_taxonomy' ) ) {
	/**
	 * Register a taxonomy on its own.
	 *
	 *     register_content_taxonomy( 'genre', [
	 *         'singular' => 'Genre',
	 *         'objects'  => [ 'book' ],
	 *     ] );
	 *
	 * @param string               $taxonomy The slug.
	 * @param array<string, mixed> $config   Its configuration.
	 *
	 * @return Taxonomy
	 */
	function register_content_taxonomy( string $taxonomy, array $config = [] ): Taxonomy {
		return new Taxonomy( $taxonomy, $config );
	}
}
