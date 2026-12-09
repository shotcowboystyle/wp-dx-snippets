<?php
/**
 * Post Built-in Conditions
 *
 * @package     Shotcowboystyle\Conditions\Conditions\Core
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\Core;

use Shotcowboystyle\Conditions\Helpers\Parse;
use Shotcowboystyle\Conditions\Helpers\Post as PostHelper;
use Shotcowboystyle\Conditions\Options\WordPress;
use Shotcowboystyle\Conditions\Options\Periods;
use Shotcowboystyle\Conditions\Operators;

/**
 * Class Post
 *
 * Provides post related conditions.
 */
class Post {

	/**
	 * Get all post conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return array_merge(
			self::get_detail_conditions(),
			self::get_date_conditions(),
			self::get_taxonomy_conditions(),
			self::get_content_conditions(),
			self::get_meta_conditions(),
		);
	}

	/**
	 * Get detail-related conditions.
	 *
	 * @return array<string, array>
	 */
	private static function get_detail_conditions(): array {
		return [
			'post_title' => [
				'label' => __('Title', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. Hello World', 'shotcowboystyle'),
				'description' => __(
					'Match against the post title.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => PostHelper::get_title($args),
				'required_args' => [ 'post_id' ],
			],
			'post_slug' => [
				'label' => __('Slug', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. hello-world', 'shotcowboystyle'),
				'description' => __(
					'Match against the post slug.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => PostHelper::get_slug($args),
				'required_args' => [ 'post_id' ],
			],
			'post_status' => [
				'label' => __('Status', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select statuses...', 'shotcowboystyle'),
				'description' => __(
					'Match against the post status.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => WordPress::get_post_statuses(),
				'compare_value' => fn( $args ) => PostHelper::get_status($args),
				'required_args' => [ 'post_id' ],
			],
			'post_type' => [
				'label' => __('Type', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select post types...', 'shotcowboystyle'),
				'description' => __(
					'Match against the post type.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => WordPress::get_post_types(),
				'compare_value' => fn( $args ) => PostHelper::get_type($args),
				'required_args' => [ 'post_id' ],
			],
			'post_author' => [
				'label' => __('Author', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'user',
				'multiple' => true,
				'placeholder' => __('Search authors...', 'shotcowboystyle'),
				'description' => __(
					'Match against the post author.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::get_author($args),
				'required_args' => [ 'post_id' ],
			],
			'post_parent' => [
				'label' => __('Parent', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'post',
				'post_type' => 'page',
				'multiple' => true,
				'placeholder' => __(
					'Search parent pages...',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against the parent post/page.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => PostHelper::get_parent($args),
				'required_args' => [ 'post_id' ],
			],
			'post_template' => [
				'label' => __('Page Template', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select template...', 'shotcowboystyle'),
				'description' => __(
					'Match against the page template.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => WordPress::get_page_templates(),
				'compare_value' => fn( $args ) => PostHelper::get_template($args),
				'required_args' => [ 'post_id' ],
			],
			'post_format' => [
				'label' => __('Post Format', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select format...', 'shotcowboystyle'),
				'description' => __(
					'Match against the post format.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => WordPress::get_post_formats(),
				'compare_value' => fn( $args ) => PostHelper::get_format($args),
				'required_args' => [ 'post_id' ],
			],
			'post_password_protected' => [
				'label' => __('Password Protected', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the post is behind a password.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => PostHelper::is_password_protected($args),
				'required_args' => [ 'post_id' ],
			],
			'post_menu_order' => [
				'label' => __('Menu Order', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 0', 'shotcowboystyle'),
				'step' => 1,
				'description' => __(
					'The post\'s menu order. Pages and ordered post types use it for sorting; everything else leaves it at 0.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::get_menu_order(
					$args,
				),
				'required_args' => [ 'post_id' ],
			],
		];
	}

	/**
	 * Get date-related conditions.
	 *
	 * @return array<string, array>
	 */
	private static function get_date_conditions(): array {
		return [
			'post_date_created' => [
				'label' => __('Date Created', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'date',
				'description' => __(
					'Match against the post creation date.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::get_date_created(
					$args,
				),
				'required_args' => [ 'post_id' ],
			],
			'post_date_modified' => [
				'label' => __('Date Modified', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'date',
				'description' => __(
					'Match against the post last modified date.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::get_date_modified(
					$args,
				),
				'required_args' => [ 'post_id' ],
			],
			'post_age' => [
				'label' => __('Age', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'description' => __(
					'How long since the post was published.',
					'shotcowboystyle',
				),
				'min' => 0,
				'units' => Periods::get_age_units(),
				'compare_value' => fn( $args ) => PostHelper::get_age($args),
				'required_args' => [ 'post_id' ],
			],
			'post_modified_age' => [
				'label' => __('Time Since Modified', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'description' => __(
					'How long since the post was last modified.',
					'shotcowboystyle',
				),
				'min' => 0,
				'units' => Periods::get_age_units(),
				'compare_value' => fn( $args ) => PostHelper::get_modified_age(
					$args,
				),
				'required_args' => [ 'post_id' ],
			],
		];
	}

	/**
	 * Get taxonomy-related conditions.
	 *
	 * @return array<string, array>
	 */
	private static function get_taxonomy_conditions(): array {
		return [
			'post_category' => [
				'label' => __('Category', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'term',
				'taxonomy' => 'category',
				'multiple' => true,
				'placeholder' => __('Search categories...', 'shotcowboystyle'),
				'description' => __(
					'Match against post categories.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => PostHelper::get_terms(
					$args,
					'category',
				),
				'required_args' => [ 'post_id' ],
			],
			'post_tag' => [
				'label' => __('Tag', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'term',
				'taxonomy' => 'post_tag',
				'multiple' => true,
				'placeholder' => __('Search tags...', 'shotcowboystyle'),
				'description' => __(
					'Match against post tags.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => PostHelper::get_terms(
					$args,
					'post_tag',
				),
				'required_args' => [ 'post_id' ],
			],
			'has_term' => [
				'label' => __('Has Term', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'term',
				'taxonomy' => 'category',
				'multiple' => true,
				'placeholder' => __('Search terms...', 'shotcowboystyle'),
				'description' => __(
					'Check if post has specific terms (specify taxonomy when registering).',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::get_all_terms(
					$args,
				),
				'required_args' => [ 'post_id' ],
			],
		];
	}

	/**
	 * Get content-related conditions.
	 *
	 * @return array<string, array>
	 */
	private static function get_content_conditions(): array {
		return [
			'has_featured_image' => [
				'label' => __('Featured Image', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Check if the post has a featured image.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::has_featured_image(
					$args,
				),
				'required_args' => [ 'post_id' ],
			],
			'post_comment_count' => [
				'label' => __('Comment Count', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 10', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'The number of comments on the post.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::get_comment_count(
					$args,
				),
				'required_args' => [ 'post_id' ],
			],
			'post_comment_status' => [
				'label' => __('Comment Status', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => false,
				'placeholder' => __('Select status...', 'shotcowboystyle'),
				'description' => __(
					'Whether comments are open or closed.',
					'shotcowboystyle',
				),
				'options' => WordPress::get_comment_statuses(),
				'compare_value' => fn( $args ) => PostHelper::get_comment_status(
					$args,
				),
				'required_args' => [ 'post_id' ],
			],
			'is_sticky' => [
				'label' => __('Sticky', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Check if the post is sticky.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::is_sticky($args),
				'required_args' => [ 'post_id' ],
			],
			'has_excerpt' => [
				'label' => __('Excerpt', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Check if the post has a manual excerpt.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::has_excerpt($args),
				'required_args' => [ 'post_id' ],
			],
			'post_word_count' => [
				'label' => __('Word Count', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 500', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'The approximate word count of the post content.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => PostHelper::get_word_count(
					$args,
				),
				'required_args' => [ 'post_id' ],
			],
			'has_shortcode' => [
				'label' => __('Contains Shortcode', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. gallery', 'shotcowboystyle'),
				'description' => __(
					'Check if the post contains a specific shortcode.',
					'shotcowboystyle',
				),
				'operators' => Operators::contains(),
				'compare_value' => fn(
					$args,
					$user_value,
				) => PostHelper::has_shortcode($args, $user_value)
					? $user_value
					: '',
				'required_args' => [ 'post_id' ],
			],
			'has_block' => [
				'label' => __('Contains Block', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. core/image', 'shotcowboystyle'),
				'description' => __(
					'Check if the post contains a specific Gutenberg block.',
					'shotcowboystyle',
				),
				'operators' => Operators::contains(),
				'compare_value' => fn(
					$args,
					$user_value,
				) => PostHelper::has_block($args, $user_value)
					? $user_value
					: '',
				'required_args' => [ 'post_id' ],
			],
		];
	}

	/**
	 * Get meta-related conditions.
	 *
	 * @return array<string, array>
	 */
	private static function get_meta_conditions(): array {
		return [
			'post_meta_text' => [
				'label' => __('Post Meta (Text)', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('meta_key:value', 'shotcowboystyle'),
				'description' => __(
					'Format: meta_key:value_to_match',
					'shotcowboystyle',
				),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'compare_value' => fn(
					$args,
					$user_value,
				) => PostHelper::get_meta_text($args, $user_value),
				'required_args' => [ 'post_id' ],
			],
			'post_meta_number' => [
				'label' => __('Post Meta (Number)', 'shotcowboystyle'),
				'group' => __('Post', 'shotcowboystyle'),
				'type' => 'text',
				'compare_as' => 'number',
				'operators' => Operators::numeric(),
				'placeholder' => __('meta_key:value', 'shotcowboystyle'),
				'description' => __(
					'Match against a numeric post meta field. Format: meta_key:value',
					'shotcowboystyle',
				),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'compare_value' => fn(
					$args,
					$user_value,
				) => PostHelper::get_meta_number($args, $user_value),
				'required_args' => [ 'post_id' ],
			],
		];
	}
}
