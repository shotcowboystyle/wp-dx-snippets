<?php
/**
 * WooCommerce Product Conditions
 *
 * @package     Shotcowboystyle\Conditions\Conditions\WooCommerce
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\WooCommerce;

use Shotcowboystyle\Conditions\Helpers\Parse;
use Shotcowboystyle\Conditions\Integrations\WooCommerce\Options;
use Shotcowboystyle\Conditions\Integrations\WooCommerce\Product as ProductHelper;
use Shotcowboystyle\Conditions\Operators;
use Shotcowboystyle\Conditions\Options\Periods;
use Shotcowboystyle\Conditions\Options\WordPress;

/**
 * Class Product
 *
 * Provides WooCommerce product conditions.
 */
class Product {

	/**
	 * Get all product conditions.
	 *
	 * @return array<string, array>
	 *
	 * @since 1.0.0
	 */
	public static function get_all(): array {
		$details = __('Product', 'shotcowboystyle');
		$pricing = __('Product: Pricing', 'shotcowboystyle');
		$stock = __('Product: Stock', 'shotcowboystyle');
		$shipping = __('Product: Shipping', 'shotcowboystyle');
		$performance = __('Product: Performance', 'shotcowboystyle');

		return [
			// Identity.
			'wc_product' => [
				'label' => __('Product', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'ajax',
				'multiple' => true,
				'placeholder' => __('Search products...', 'shotcowboystyle'),
				'description' => __(
					'Which product this is. Use "is any of" to name the products a rule applies to, or "is none of" to carve specific products out of a broader rule.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'ajax' => fn(
					?string $search,
					?array $ids,
				): array => Options::get_product_options($search, $ids),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_id_and_parent($args),
				'required_args' => [ 'product_id' ],
			],

			// Details.
			'wc_product_type' => [
				'label' => __('Type', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select type...', 'shotcowboystyle'),
				'description' => __(
					'Product type — simple, variable, grouped, external, or a type added by an extension.',
					'shotcowboystyle',
				),
				'options' => Options::get_product_types(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => ProductHelper::get_type($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_status' => [
				'label' => __('Status', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select status...', 'shotcowboystyle'),
				'description' => __(
					'The post status of the product.',
					'shotcowboystyle',
				),
				'options' => WordPress::get_post_statuses(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => ProductHelper::get_status(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_sku' => [
				'label' => __('SKU', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'text',
				'placeholder' => __('e.g. TSHIRT-', 'shotcowboystyle'),
				'description' => __('The product SKU.', 'shotcowboystyle'),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => ProductHelper::get_sku($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_author' => [
				'label' => __('Author', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'user',
				'multiple' => true,
				'placeholder' => __('Search users...', 'shotcowboystyle'),
				'description' => __(
					'The author of the product.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => ProductHelper::get_author(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_date_created' => [
				'label' => __('Date Created', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'date',
				'description' => __(
					'The date the product was published.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_date_created(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_date_modified' => [
				'label' => __('Date Modified', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'date',
				'description' => __(
					'The date the product was last modified.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_date_modified($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_age' => [
				'label' => __('Age', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'number_unit',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'units' => fn() => Periods::get_age_units(),
				'description' => __(
					'How long ago the product was published.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_age($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_categories' => [
				'label' => __('Categories', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'term',
				'taxonomy' => 'product_cat',
				'multiple' => true,
				'placeholder' => __('Search categories...', 'shotcowboystyle'),
				'description' => __(
					'The categories assigned to the product.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => ProductHelper::get_categories(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_tags' => [
				'label' => __('Tags', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'term',
				'taxonomy' => 'product_tag',
				'multiple' => true,
				'placeholder' => __('Search tags...', 'shotcowboystyle'),
				'description' => __(
					'The tags assigned to the product.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => ProductHelper::get_tags($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_is_featured' => [
				'label' => __('Featured', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'boolean',
				'description' => __(
					'Whether the product is marked as featured.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::is_featured(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],

			// Pricing.
			'wc_product_price' => [
				'label' => __('Price', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'number',
				'placeholder' => __('e.g. 49.99', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The active price — the sale price while one is running, otherwise the regular price.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_price($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_regular_price' => [
				'label' => __('Regular Price', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'number',
				'placeholder' => __('e.g. 49.99', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The regular price, ignoring any sale.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_regular_price($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_sale_price' => [
				'label' => __('Sale Price', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'number',
				'placeholder' => __('e.g. 29.99', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The sale price. Reports 0 when the product has no sale price set.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_sale_price(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_discount_percentage' => [
				'label' => __('Discount (%)', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'number',
				'placeholder' => __('e.g. 50', 'shotcowboystyle'),
				'min' => 0,
				'max' => 100,
				'step' => 0.1,
				'description' => __(
					'How far the active price sits below the regular price.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_discount_percentage($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_is_on_sale' => [
				'label' => __('On Sale', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'boolean',
				'description' => __(
					'Whether the product is currently on sale.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::is_on_sale(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_is_free' => [
				'label' => __('Free', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'boolean',
				'description' => __(
					'Whether the product costs nothing.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::is_free($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_tax_class' => [
				'label' => __('Tax Class', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select tax class...', 'shotcowboystyle'),
				'description' => __(
					'The tax class assigned to the product. WooCommerce stores the standard class as an empty slug.',
					'shotcowboystyle',
				),
				'options' => Options::get_tax_classes(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => ProductHelper::get_tax_class(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_tax_status' => [
				'label' => __('Tax Status', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select tax status...', 'shotcowboystyle'),
				'description' => __(
					'Whether the product is taxable, taxed on shipping only, or not taxed.',
					'shotcowboystyle',
				),
				'options' => Options::get_tax_statuses(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => ProductHelper::get_tax_status(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],

			// Stock.
			'wc_product_stock_quantity' => [
				'label' => __('Stock Quantity', 'shotcowboystyle'),
				'group' => $stock,
				'type' => 'number',
				'placeholder' => __('e.g. 5', 'shotcowboystyle'),
				'step' => 1,
				'description' => __(
					'Units in stock. Products that do not manage stock report 0, so pair this with "Manages Stock" when that distinction matters.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_stock_quantity($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_stock_status' => [
				'label' => __('Stock Status', 'shotcowboystyle'),
				'group' => $stock,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select status...', 'shotcowboystyle'),
				'description' => __(
					'In stock, out of stock, or on backorder.',
					'shotcowboystyle',
				),
				'options' => Options::get_stock_statuses(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => ProductHelper::get_stock_status(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_is_in_stock' => [
				'label' => __('In Stock', 'shotcowboystyle'),
				'group' => $stock,
				'type' => 'boolean',
				'description' => __(
					'Whether the product is purchasable from stock.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::is_in_stock(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_manages_stock' => [
				'label' => __('Manages Stock', 'shotcowboystyle'),
				'group' => $stock,
				'type' => 'boolean',
				'description' => __(
					'Whether stock is tracked at product level.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::is_managing_stock($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_is_on_backorder' => [
				'label' => __('On Backorder', 'shotcowboystyle'),
				'group' => $stock,
				'type' => 'boolean',
				'description' => __(
					'Whether the product is currently on backorder.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::is_on_backorder(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_sold_individually' => [
				'label' => __('Sold Individually', 'shotcowboystyle'),
				'group' => $stock,
				'type' => 'boolean',
				'description' => __(
					'Whether the product is limited to one per order.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::is_sold_individually($args),
				'required_args' => [ 'product_id' ],
			],

			// Shipping — weight and dimensions.
			'wc_product_weight' => [
				'label' => __('Weight', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'number',
				'placeholder' => __('e.g. 2.5', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Product weight, in the store\'s configured weight unit.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_weight(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_length' => [
				'label' => __('Length', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'number',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Product length, in the store\'s configured dimension unit.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_length(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_width' => [
				'label' => __('Width', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'number',
				'placeholder' => __('e.g. 20', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Product width, in the store\'s configured dimension unit.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_width($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_height' => [
				'label' => __('Height', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'number',
				'placeholder' => __('e.g. 10', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Product height, in the store\'s configured dimension unit.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_height(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_longest_dimension' => [
				'label' => __('Longest Dimension', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'number',
				'placeholder' => __('e.g. 120', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The longest of the three dimensions. Carriers state oversize limits the same way, so this is usually the figure a shipping rule wants.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_longest_dimension($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_volume' => [
				'label' => __('Volume', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'number',
				'placeholder' => __('e.g. 6000', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Length x width x height. Reports 0 when any dimension is unset, since a partial box has no meaningful volume.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_volume(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_shipping_class' => [
				'label' => __('Shipping Class', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select shipping class...',
					'shotcowboystyle',
				),
				'description' => __(
					'The shipping class assigned to the product.',
					'shotcowboystyle',
				),
				'options' => Options::get_shipping_classes(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn(
					$args,
				) => (string) ProductHelper::get_shipping_class_id($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_needs_shipping' => [
				'label' => __('Needs Shipping', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'boolean',
				'description' => __(
					'Whether the product has to be shipped.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::needs_shipping(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_is_virtual' => [
				'label' => __('Virtual', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'boolean',
				'description' => __(
					'Whether the product is virtual.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::is_virtual(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_is_downloadable' => [
				'label' => __('Downloadable', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'boolean',
				'description' => __(
					'Whether the product is downloadable.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::is_downloadable(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_file_count' => [
				'label' => __('File Count', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'number',
				'placeholder' => __('e.g. 1', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'How many downloadable files the product carries.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_file_count(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_download_limit' => [
				'label' => __('Download Limit', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'number',
				'placeholder' => __('e.g. 5', 'shotcowboystyle'),
				'step' => 1,
				'description' => __(
					'How many times a file may be downloaded. WooCommerce stores unlimited as -1.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_download_limit($args),
				'required_args' => [ 'product_id' ],
			],

			// Performance.
			'wc_product_total_sales' => [
				'label' => __('Total Sales', 'shotcowboystyle'),
				'group' => $performance,
				'type' => 'number',
				'placeholder' => __('e.g. 100', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __('Lifetime units sold.', 'shotcowboystyle'),
				'compare_value' => fn( $args ) => ProductHelper::get_total_sales(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_average_rating' => [
				'label' => __('Average Rating', 'shotcowboystyle'),
				'group' => $performance,
				'type' => 'number',
				'placeholder' => __('e.g. 4.5', 'shotcowboystyle'),
				'min' => 0,
				'max' => 5,
				'step' => 0.1,
				'description' => __(
					'Average review rating, from 0 to 5.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_average_rating($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_review_count' => [
				'label' => __('Review Count', 'shotcowboystyle'),
				'group' => $performance,
				'type' => 'number',
				'placeholder' => __('e.g. 10', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'How many reviews the product has.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_review_count(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],

			// Details — catalogue and variations.
			'wc_product_catalog_visibility' => [
				'label' => __('Catalog Visibility', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select visibility...', 'shotcowboystyle'),
				'description' => __(
					'Where the product appears — shop, search, both, or hidden.',
					'shotcowboystyle',
				),
				'options' => Options::get_catalog_visibilities(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_catalog_visibility($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_is_purchasable' => [
				'label' => __('Purchasable', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'boolean',
				'description' => __(
					'Whether the product can actually be bought. A product can be published and in stock and still not purchasable — a variable product with no price set is the usual case.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::is_purchasable(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_reviews_allowed' => [
				'label' => __('Reviews Allowed', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'boolean',
				'description' => __(
					'Whether reviews are open on the product.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::is_reviews_allowed($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_is_variation' => [
				'label' => __('Is Variation', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'boolean',
				'description' => __(
					'Whether this is a variation of a variable product rather than a product in its own right.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::is_variation(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_parent' => [
				'label' => __('Parent Product', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'ajax',
				'multiple' => true,
				'placeholder' => __('Search products...', 'shotcowboystyle'),
				'description' => __(
					'The parent product. Only a variation has one; everything else reports 0.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'ajax' => fn(
					?string $search,
					?array $ids,
				): array => Options::get_product_options($search, $ids),
				'compare_value' => fn( $args ) => ProductHelper::get_parent_id(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_variation_count' => [
				'label' => __('Variation Count', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'number',
				'placeholder' => __('e.g. 3', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'How many variations a variable product has. Anything that is not variable reports 0 — a simple product has no variations, it is not its own single variation.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_variation_count($args),
				'required_args' => [ 'product_id' ],
			],

			// Attributes — sizes, colours, and anything else the store defines.
			'wc_product_attribute' => [
				'label' => __('Attribute', 'shotcowboystyle'),
				'group' => __('Product: Attributes', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('pa_size:large', 'shotcowboystyle'),
				'description' => __(
					'Match an attribute value. Format: attribute:value — for example `pa_size:large` or `pa_colour:black`. The attribute name is the taxonomy, with or without its pa_ prefix; the value is compared against every value the product carries for it.',
					'shotcowboystyle',
				),
				'compare_as' => 'tags',
				'operators' => Operators::tags_exact(),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'compare_value' => fn(
					$args,
					$value,
				) => ProductHelper::get_attribute_from_rule($args, $value),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_attribute_names' => [
				'label' => __('Has Attribute', 'shotcowboystyle'),
				'group' => __('Product: Attributes', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select attribute...', 'shotcowboystyle'),
				'description' => __(
					'Which global attributes the product carries, regardless of their values.',
					'shotcowboystyle',
				),
				'options' => Options::get_attribute_taxonomies(),
				'operators' => Operators::collection(),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_attribute_names($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_attribute_count' => [
				'label' => __('Attribute Count', 'shotcowboystyle'),
				'group' => __('Product: Attributes', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 2', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'How many attributes the product carries.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_attribute_count($args),
				'required_args' => [ 'product_id' ],
			],

			// Pricing — scheduled sales.
			'wc_product_sale_date_from' => [
				'label' => __('Sale Starts', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'date',
				'description' => __(
					'The date a scheduled sale begins. Blank when the sale has no schedule.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_sale_date_from($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_sale_date_to' => [
				'label' => __('Sale Ends', 'shotcowboystyle'),
				'group' => $pricing,
				'type' => 'date',
				'description' => __(
					'The date a scheduled sale ends. Blank when the sale has no schedule.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_sale_date_to(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],

			// Stock — policy as well as level.
			'wc_product_backorders' => [
				'label' => __('Backorder Policy', 'shotcowboystyle'),
				'group' => $stock,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select policy...', 'shotcowboystyle'),
				'description' => __(
					'What the product allows when stock runs out. Distinct from the stock status: a product set to allow backorders is only "on backorder" once its stock has actually gone.',
					'shotcowboystyle',
				),
				'options' => Options::get_backorder_options(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => ProductHelper::get_backorders(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_backorders_allowed' => [
				'label' => __('Backorders Allowed', 'shotcowboystyle'),
				'group' => $stock,
				'type' => 'boolean',
				'description' => __(
					'Whether backorders are permitted at all, notified or otherwise.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::is_backorders_allowed($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_low_stock_amount' => [
				'label' => __('Low Stock Threshold', 'shotcowboystyle'),
				'group' => $stock,
				'type' => 'number',
				'placeholder' => __('e.g. 2', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'The product\'s own low-stock threshold. Products without one report 0 and fall back to the store setting, which this does not read.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_low_stock_amount($args),
				'required_args' => [ 'product_id' ],
			],

			// Shipping — class by slug, and download terms.
			'wc_product_shipping_class_slug' => [
				'label' => __('Shipping Class (Slug)', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select shipping class...',
					'shotcowboystyle',
				),
				'description' => __(
					'The shipping class by slug, which is what a zone\'s rates are keyed on. Reads more clearly in a rule than the term ID does.',
					'shotcowboystyle',
				),
				'options' => Options::get_shipping_class_slugs(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_shipping_class($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_download_expiry' => [
				'label' => __('Download Expiry', 'shotcowboystyle'),
				'group' => $shipping,
				'type' => 'number',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'step' => 1,
				'description' => __(
					'How many days a download stays available. 0 means it never expires.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_download_expiry($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_brands' => [
				'label' => __('Brands', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'term',
				'taxonomy' => 'product_brand',
				'multiple' => true,
				'placeholder' => __('Search categories...', 'shotcowboystyle'),
				'description' => __(
					'The product\'s brands, read from a variation\'s parent. A brand is WooCommerce\'s own taxonomy.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => ProductHelper::get_brands(
					$args,
				),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_cost' => [
				'label' => __('Cost', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'number',
				'placeholder' => __('e.g. 12.50', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'What the product costs the store, per unit. Requires WooCommerce\'s cost of goods feature; without it the rule does not apply.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => ProductHelper::get_cost($args),
				'required_args' => [ 'product_id' ],
			],
			'wc_product_margin_percentage' => [
				'label' => __('Margin (%)', 'shotcowboystyle'),
				'group' => $details,
				'type' => 'number',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'step' => 0.01,
				'description' => __(
					'The product\'s margin as a percentage of its current price. Requires the cost of goods feature.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => ProductHelper::get_margin_percentage($args),
				'required_args' => [ 'product_id' ],
			],
		];
	}
}
