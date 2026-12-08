<?php
/**
 * EDD functions used by packages/, for symbol discovery only (scanFiles: never
 * executed). Signatures from Easy Digital Downloads 3.x.
 */

/** @return string */
function edd_currency_filter( $price = '', $currency = '', $wrap_with_tags = false ) {}

/** @return string */
function edd_format_amount( $amount = 0, $decimals = true, $currency = '', $context = 'display' ) {}

/** @return list<object{product_name: string, total: float}> */
function edd_get_order_items( $args = array() ) {}

/** @return string[] */
function edd_get_complete_order_statuses( $include_partial = true ) {}
