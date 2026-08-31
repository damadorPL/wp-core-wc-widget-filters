<?php
/**
 * Created by Netivo for Netivo Modules
 * User: manveru
 * Date: 14.05.2026
 * Time: 16:19
 *
 */

namespace Netivo\Module\WooCommerce\Filters;

if ( ! defined( 'ABSPATH' ) ) {
	header( 'HTTP/1.0 403 Forbidden' );
	exit;
}

class Archive {

	public function __construct() {

		add_filter( 'posts_clauses', [ $this, 'availability_filter' ], 10, 2 );
		add_filter( 'posts_clauses', [ $this, 'promotion_filter' ], 10, 2 );
	}

	public function availability_filter( $args, $query ) {
		if ( $query->is_main_query() && ! empty( $_GET['filter_availability'] ) ) {
			$filter = explode( ',', wc_clean( wp_unslash( $_GET['filter_availability'] ) ) );
			if ( ! empty( $filter ) ) {
				if ( ! in_array( 'order', $filter ) ) {
					global $wpdb;
					$args['join'] = $args['join'] . " LEFT JOIN {$wpdb->prefix}wc_product_meta_lookup nt_lookup ON {$wpdb->posts}.ID = nt_lookup.product_id";
					if ( in_array( 'yes', $filter ) && count( $filter ) == 1 ) {
						$args['where'] = $args['where'] . ' AND nt_lookup.stock_status = \'instock\'';
					} elseif ( in_array( 'no', $filter ) && count( $filter ) == 1 ) {
						$args['where'] = $args['where'] . ' AND nt_lookup.stock_status = \'outofstock\'';
					}
				}
			}
			apply_filters( 'netivo/widget/filters/availability-clauses', $args, $filter, $query );
		}

		return $args;
	}

	public function promotion_filter( $args, $query ) {
		if ( $query->is_main_query() && ! empty( $_GET['filter_promotion'] ) ) {
			$filter = explode( ',', wc_clean( wp_unslash( $_GET['filter_promotion'] ) ) );
			if ( ! empty( $filter ) ) {
				// wc_product_meta_lookup.onsale only reflects a variable product's own
				// sale price fields, not its variations' — a variable parent with an
				// on-sale variation shows onsale=0 on its own lookup row. WooCommerce's
				// own wc_get_product_ids_on_sale() already resolves that correctly (it
				// merges on-sale variations' parent IDs into the list), so filter against
				// post ID instead of re-deriving sale status from the lookup table.
				global $wpdb;
				$on_sale_ids = wc_get_product_ids_on_sale();
				$ids_sql     = ! empty( $on_sale_ids ) ? implode( ',', array_map( 'absint', $on_sale_ids ) ) : '0';

				if ( in_array( 'yes', $filter, true ) && count( $filter ) === 1 ) {
					$args['where'] = $args['where'] . " AND {$wpdb->posts}.ID IN ({$ids_sql})";
				} elseif ( in_array( 'no', $filter, true ) && count( $filter ) === 1 ) {
					$args['where'] = $args['where'] . " AND {$wpdb->posts}.ID NOT IN ({$ids_sql})";
				}
			}
			apply_filters( 'netivo/widget/filters/promotion-clauses', $args, $filter, $query );
		}

		return $args;
	}
}