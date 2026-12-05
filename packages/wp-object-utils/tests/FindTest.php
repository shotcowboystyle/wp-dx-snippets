<?php
/**
 * Resolver tests.
 *
 * @package Shotcowboystyle\ObjectUtils
 */

declare( strict_types=1 );

namespace Shotcowboystyle\ObjectUtils\Tests;

use Shotcowboystyle\ObjectUtils\Posts;
use Shotcowboystyle\ObjectUtils\Terms;
use Shotcowboystyle\ObjectUtils\Users;
use PHPUnit\Framework\TestCase;
use WP_Post;
use WP_Term;
use WP_User;

/**
 * One way in, and one kind of nothing.
 *
 * The whole library is that sentence. Core has a different function per field
 * -- get_post(), get_page_by_path(), get_term_by( 'slug', … ) -- so calling
 * one means deciding first what kind of thing you are holding, which is
 * exactly what a CSV column headed "category" will not tell you.
 *
 * And they fail differently. get_term() returns a WP_Error, which is truthy,
 * so `if ( $term )` is true for a term that was not found.
 */
final class FindTest extends TestCase {

	/**
	 * Empty the stubbed database.
	 */
	protected function setUp(): void {
		ou_reset();

		ou_add_post( [ 'ID' => 10, 'post_name' => 'hello-world', 'post_title' => 'Hello World', 'post_type' => 'post' ] );
		ou_add_post( [ 'ID' => 11, 'post_name' => 'a-product', 'post_title' => 'A Product', 'post_type' => 'product' ] );
		ou_add_post( [ 'ID' => 12, 'post_name' => 'draft-one', 'post_title' => 'Draft One', 'post_type' => 'post', 'post_status' => 'draft' ] );

		ou_add_term( [ 'term_id' => 20, 'slug' => 'shoes', 'name' => 'Shoes', 'taxonomy' => 'product_cat' ] );
		ou_add_term( [ 'term_id' => 21, 'slug' => 'hats', 'name' => 'Hats', 'taxonomy' => 'product_cat' ] );
		ou_add_term( [ 'term_id' => 22, 'slug' => 'shoes', 'name' => 'Shoes', 'taxonomy' => 'post_tag' ] );

		ou_add_user( [ 'ID' => 30, 'user_login' => 'ada', 'user_email' => 'ada@example.test', 'user_nicename' => 'ada-l' ] );
	}

	/**
	 * A post resolves from an id, a slug, a title or itself.
	 */
	public function test_a_post_resolves_from_anything(): void {
		$this->assertSame( 10, Posts::find( 10 )?->ID );
		$this->assertSame( 10, Posts::find( '10' )?->ID, 'A numeric string is an id.' );
		$this->assertSame( 10, Posts::find( 'hello-world' )?->ID );
		$this->assertSame( 10, Posts::find( 'Hello World' )?->ID );

		$post = get_post( 10 );
		$this->assertSame( $post, Posts::find( $post ), 'An object is handed straight back.' );

		// A plain object carrying an ID, which is what $wpdb gives you.
		$this->assertSame( 10, Posts::find( (object) [ 'ID' => 10 ] )?->ID );
	}

	/**
	 * A title resolves through its slug, in one query.
	 *
	 * "Hello World" is not the slug, but sanitize_title() turns it into one on
	 * the way in, so the slug lookup finds it and the title query never runs.
	 * Without that step the answer is the same and the cost is doubled --
	 * which is why the assertion is on the query count rather than the result.
	 */
	public function test_a_title_resolves_through_its_slug_in_one_query(): void {
		$GLOBALS['ou_queries'] = 0;

		$this->assertSame( 10, Posts::find( 'Hello World' )?->ID );
		$this->assertSame( 1, $GLOBALS['ou_queries'], 'The title fell through to a second query.' );
	}

	/**
	 * A title whose slug no longer matches still resolves.
	 *
	 * A post renamed after publication keeps its old slug, so the slug lookup
	 * misses and the title query is what finds it. Both passes earn their
	 * place.
	 */
	public function test_a_title_resolves_when_the_slug_has_diverged(): void {
		ou_add_post( [ 'ID' => 13, 'post_name' => 'renamed', 'post_title' => 'Original Title', 'post_type' => 'post' ] );

		$GLOBALS['ou_queries'] = 0;

		$this->assertSame( 13, Posts::find( 'Original Title' )?->ID );
		$this->assertSame( 2, $GLOBALS['ou_queries'], 'The title should be found by the second pass.' );
	}

	/**
	 * The post type narrows the slug and title lookups, not the id one.
	 *
	 * An id is unique across every type, so restricting it would refuse a post
	 * the caller has already identified exactly.
	 */
	public function test_the_post_type_narrows_the_name_lookups(): void {
		$this->assertSame( 11, Posts::find( 'a-product', 'product' )?->ID );
		$this->assertNull( Posts::find( 'a-product', 'post' ) );

		// The id still resolves whatever type is asked for.
		$this->assertSame( 11, Posts::find( 11, 'post' )?->ID );
	}

	/**
	 * A draft resolves, because 'any' means any.
	 */
	public function test_status_is_not_filtered_by_default(): void {
		$this->assertSame( 12, Posts::find( 'draft-one' )?->ID );
		$this->assertNull( Posts::find( 'draft-one', 'any', 'publish' ) );
	}

	/**
	 * A term resolves from an id, a slug, a name or itself.
	 */
	public function test_a_term_resolves_from_anything(): void {
		$this->assertSame( 20, Terms::find( 20, 'product_cat' )?->term_id );
		$this->assertSame( 20, Terms::find( 'shoes', 'product_cat' )?->term_id );
		$this->assertSame( 20, Terms::find( 'Shoes', 'product_cat' )?->term_id );

		$term = get_term( 20, 'product_cat' );
		$this->assertSame( $term, Terms::find( $term, 'product_cat' ) );
	}

	/**
	 * The taxonomy is honoured, including for an object.
	 *
	 * Two taxonomies can both have a "shoes" term, and handing back the wrong
	 * one attaches a product to a tag.
	 */
	public function test_the_taxonomy_is_honoured(): void {
		$this->assertSame( 20, Terms::find( 'shoes', 'product_cat' )?->term_id );
		$this->assertSame( 22, Terms::find( 'shoes', 'post_tag' )?->term_id );

		$this->assertNull( Terms::find( 20, 'post_tag' ), 'An id from another taxonomy resolved.' );

		// And an object from the wrong taxonomy is refused rather than passed
		// through, which is the case a plain instanceof check would miss.
		$this->assertNull( Terms::find( get_term( 20, 'product_cat' ), 'post_tag' ) );
	}

	/**
	 * A term that does not exist is null, not a WP_Error.
	 *
	 * This is the one that bites: get_term() returns a WP_Error for a missing
	 * term, and a WP_Error is an object, so `if ( $term )` is true and the
	 * next line reads ->term_id off an error.
	 */
	public function test_a_missing_term_is_null_not_an_error(): void {
		$this->assertNull( Terms::find( 999, 'product_cat' ) );
		$this->assertNull( Terms::find( 'nothing', 'product_cat' ) );
		$this->assertNull( Terms::find( 20, 'no_such_taxonomy' ) );
		$this->assertNull( Terms::find( 'shoes', '' ) );
	}

	/**
	 * A user resolves from an id, an email, a login, a nicename or itself.
	 *
	 * The email case is the one worth having: an order is keyed by email far
	 * more often than by id.
	 */
	public function test_a_user_resolves_from_anything(): void {
		$this->assertSame( 30, Users::find( 30 )?->ID );
		$this->assertSame( 30, Users::find( 'ada@example.test' )?->ID );
		$this->assertSame( 30, Users::find( 'ada' )?->ID );
		$this->assertSame( 30, Users::find( 'ada-l' )?->ID );

		$user = get_userdata( 30 );
		$this->assertSame( $user, Users::find( $user ) );
	}

	/**
	 * A zero user id is nobody, not the current user.
	 *
	 * A caller who means "whoever is logged in" should say so. Treating a
	 * falsy id as the current user turns a missing customer on an order into
	 * whoever happens to be looking at it.
	 */
	public function test_a_zero_user_id_is_nobody(): void {
		$this->assertNull( Users::find( 0 ) );
		$this->assertNull( Users::find( '0' ) );
	}

	/**
	 * Nothing in gives nothing out, for all three.
	 *
	 * @param mixed $identifier What arrived.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'nothingProvider' )]
	public function test_nothing_in_gives_nothing_out( mixed $identifier ): void {
		$this->assertNull( Posts::find( $identifier ) );
		$this->assertNull( Terms::find( $identifier, 'product_cat' ) );
		$this->assertNull( Users::find( $identifier ) );
	}

	/**
	 * @return array<string, array{0: mixed}>
	 */
	public static function nothingProvider(): array {
		return [
			'null'        => [ null ],
			'empty'       => [ '' ],
			'whitespace'  => [ '   ' ],
			'false'       => [ false ],
			'an array'    => [ [ 1, 2 ] ],
			'unknown id'  => [ 99999 ],
			'unknown name'=> [ 'nothing-here' ],
		];
	}

	/**
	 * An array is refused rather than fataling.
	 *
	 * property_exists() and method_exists() both throw a TypeError when handed
	 * an array in PHP 8, so the object check has to come first.
	 */
	public function test_an_array_does_not_fatal(): void {
		$this->assertNull( Posts::find( [ 'ID' => 10 ] ) );
		$this->assertNull( Terms::find( [ 'term_id' => 20 ], 'product_cat' ) );
		$this->assertNull( Users::find( [ 'ID' => 30 ] ) );
	}

	/**
	 * Several at once, deduplicated by id.
	 *
	 * The same post named twice -- once by id, once by slug -- is one post.
	 */
	public function test_several_resolve_and_deduplicate(): void {
		$this->assertSame( [ 10, 11 ], Posts::find_many( [ 10, 'a-product', 'hello-world', 'nothing' ] ) );
		$this->assertSame( [ 20, 21 ], Terms::find_many( [ 'shoes', 21, 'Shoes', 'nothing' ], 'product_cat' ) );
		$this->assertSame( [ 30 ], Users::find_many( [ 30, 'ada@example.test', 'nobody' ] ) );
	}

	/**
	 * And can hand back the objects instead.
	 */
	public function test_several_can_come_back_as_objects(): void {
		$posts = Posts::find_many( [ 10, 11 ], 'any', true );

		$this->assertContainsOnlyInstancesOf( WP_Post::class, $posts );
		$this->assertCount( 2, $posts );
		$this->assertSame( [ 0, 1 ], array_keys( $posts ), 'The list is not reindexed.' );

		$this->assertContainsOnlyInstancesOf( WP_Term::class, Terms::find_many( [ 20 ], 'product_cat', true ) );
		$this->assertContainsOnlyInstancesOf( WP_User::class, Users::find_many( [ 30 ], true ) );
	}

	/**
	 * The id and existence shorthands agree with find().
	 */
	public function test_the_shorthands_agree(): void {
		$this->assertSame( 10, Posts::id( 'hello-world' ) );
		$this->assertTrue( Posts::exists( 'hello-world' ) );
		$this->assertNull( Posts::id( 'nothing' ) );
		$this->assertFalse( Posts::exists( 'nothing' ) );

		$this->assertSame( 20, Terms::id( 'shoes', 'product_cat' ) );
		$this->assertTrue( Terms::exists( 'Shoes', 'product_cat' ) );
		$this->assertFalse( Terms::exists( 'shoes', 'no_such_taxonomy' ) );

		$this->assertSame( 30, Users::id( 'ada@example.test' ) );
		$this->assertTrue( Users::exists( 'ada' ) );
		$this->assertFalse( Users::exists( 'nobody@example.test' ) );
	}

	/**
	 * An id costs no query.
	 *
	 * The commonest case by far, and the one that would be quietly expensive
	 * if it went through the same path as a title.
	 */
	public function test_an_id_costs_no_query(): void {
		$GLOBALS['ou_queries'] = 0;

		Posts::find( 10 );

		$this->assertSame( 0, $GLOBALS['ou_queries'] );

		Posts::find( 'hello-world' );

		$this->assertSame( 1, $GLOBALS['ou_queries'], 'A slug should take one query, not two.' );
	}
}
