<?php
/**
 * Finding a post by whatever you were handed.
 *
 * @package   Shotcowboystyle\ObjectUtils
 * @copyright Copyright (c) 2026, Shotcowboystyle Limited
 * @license   GPL-2.0-or-later
 * @since     1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\ObjectUtils;

use WP_Post;

/**
 * Class Posts
 *
 * A post id arrives as an id from one place, a slug from a URL, a title from a
 * CSV, and a WP_Post from a hook. Core has a different function for each --
 * get_post(), get_page_by_path(), a WP_Query with `title` -- and each returns
 * a different kind of nothing when it misses.
 *
 * This is one way in and one kind of nothing.
 *
 * @since 1.0.0
 */
final class Posts {

	/**
	 * Find a post.
	 *
	 * Tried in order: an object as given, a numeric id, a slug, a title. The
	 * order matters -- a numeric slug is vanishingly rare and a slug that
	 * matches a title is not, so the cheap exact lookups come first.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed           $identifier A WP_Post, an id, a slug or a title.
	 * @param string|string[] $post_type  Restrict the slug and title lookups.
	 * @param string|string[] $status     Restrict by status. 'any' for all.
	 *
	 * @return WP_Post|null
	 */
	public static function find( mixed $identifier, string|array $post_type = 'any', string|array $status = 'any' ): ?WP_Post {
		if ( $identifier instanceof WP_Post ) {
			return $identifier;
		}

		if ( is_object( $identifier ) && isset( $identifier->ID ) ) {
			return self::find( $identifier->ID, $post_type, $status );
		}

		if ( is_numeric( $identifier ) ) {
			$post = get_post( (int) $identifier );

			return $post instanceof WP_Post ? $post : null;
		}

		if ( ! is_string( $identifier ) || '' === trim( $identifier ) ) {
			return null;
		}

		$identifier = trim( $identifier );

		$args = array(
			'post_type'              => $post_type,
			'post_status'            => $status,
			'posts_per_page'         => 1,
			'no_found_rows'          => true,
			'ignore_sticky_posts'    => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'fields'                 => 'ids',
		);

		// By slug, then by exact title. sanitize_title() on the way in so a
		// title handed here still matches the slug it produced.
		$found = get_posts( $args + array( 'name' => sanitize_title( $identifier ) ) );

		if ( empty( $found ) ) {
			$found = get_posts( $args + array( 'title' => $identifier ) );
		}

		if ( empty( $found ) ) {
			return null;
		}

		$post = get_post( (int) $found[0] );

		return $post instanceof WP_Post ? $post : null;
	}

	/**
	 * Find several, dropping what does not resolve.
	 *
	 * Deduplicated by id, so the same post named twice -- once by id and once
	 * by slug -- comes back once.
	 *
	 * @since 1.0.0
	 *
	 * @param array           $identifiers  Ids, slugs, titles or objects.
	 * @param string|string[] $post_type    Restrict the slug and title lookups.
	 * @param bool            $with_objects Return WP_Post objects rather than ids.
	 *
	 * @return array<int, int|WP_Post>
	 */
	public static function find_many( array $identifiers, string|array $post_type = 'any', bool $with_objects = false ): array {
		$found = array();

		foreach ( $identifiers as $identifier ) {
			$post = self::find( $identifier, $post_type );

			if ( null !== $post ) {
				$found[ $post->ID ] = $post;
			}
		}

		return $with_objects ? array_values( $found ) : array_map( 'intval', array_keys( $found ) );
	}

	/**
	 * Does this resolve to a post?
	 *
	 * @since 1.0.0
	 *
	 * @param mixed           $identifier A WP_Post, an id, a slug or a title.
	 * @param string|string[] $post_type  Restrict the slug and title lookups.
	 *
	 * @return bool
	 */
	public static function exists( mixed $identifier, string|array $post_type = 'any' ): bool {
		return null !== self::find( $identifier, $post_type );
	}

	/**
	 * The id, or null.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed           $identifier A WP_Post, an id, a slug or a title.
	 * @param string|string[] $post_type  Restrict the slug and title lookups.
	 *
	 * @return int|null
	 */
	public static function id( mixed $identifier, string|array $post_type = 'any' ): ?int {
		return self::find( $identifier, $post_type )?->ID;
	}

	/**
	 * Search, for an autocomplete.
	 *
	 * @since 1.1.0
	 *
	 * @param string          $search    What was typed.
	 * @param string|string[] $post_type Which types to look in.
	 * @param int             $limit     How many at most.
	 *
	 * @return WP_Post[]
	 */
	public static function search( string $search, string|array $post_type = 'any', int $limit = 20 ): array {
		$search = trim( $search );

		// An empty search returns nothing rather than everything. The
		// difference matters where this feeds a dropdown: a blank box should
		// not render every post on the site.
		if ( '' === $search ) {
			return array();
		}

		return get_posts(
			array(
				's'                      => $search,
				'post_type'              => $post_type,
				'post_status'            => 'publish',
				'posts_per_page'         => max( 1, $limit ),
				'no_found_rows'          => true,
				'ignore_sticky_posts'    => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
	}

	/**
	 * Search, shaped for a select control.
	 *
	 * @since 1.1.0
	 *
	 * @param string          $search    What was typed.
	 * @param string|string[] $post_type Which types to look in.
	 * @param int             $limit     How many at most.
	 *
	 * @return array<int, array{value: int, label: string}>
	 */
	public static function search_options( string $search, string|array $post_type = 'any', int $limit = 20 ): array {
		return array_map(
			static fn( WP_Post $post ): array => array(
				'value' => (int) $post->ID,
				// A post with no title is "(no title)" in the admin and an
				// empty option here, which is unpickable.
				'label' => '' !== trim( (string) $post->post_title )
					? $post->post_title
					: sprintf( '#%d', $post->ID ),
			),
			self::search( $search, $post_type, $limit )
		);
	}
}
