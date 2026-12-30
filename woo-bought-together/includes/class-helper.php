<?php
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WPCleverWoobt_Helper' ) ) {
	class WPCleverWoobt_Helper {
		const VARIATIONS_CACHE_KEYS_META = '_woobt_variations_cache_keys';

		protected static $instance = null;
		protected static $settings = [];
		protected static $localization = [];
		protected static $variations_cache = [];

		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		function __construct() {
			// settings
			self::$settings = (array) get_option( 'woobt_settings', [] );
			// localization
			self::$localization = (array) get_option( 'woobt_localization', [] );
		}

		public static function get_settings() {
			return apply_filters( 'woobt_get_settings', self::$settings );
		}

		public static function get_setting( $name, $default = false ) {
			if ( ! empty( self::$settings ) && isset( self::$settings[ $name ] ) ) {
				$setting = self::$settings[ $name ];
			} else {
				$setting = get_option( 'woobt_' . $name, $default );
			}

			return apply_filters( 'woobt_get_setting', $setting, $name, $default );
		}

		public static function localization( $key = '', $default = '' ) {
			$str = '';

			if ( ! empty( $key ) && ! empty( self::$localization[ $key ] ) ) {
				$str = self::$localization[ $key ];
			} elseif ( ! empty( $default ) ) {
				$str = $default;
			}

			return apply_filters( 'woobt_localization_' . $key, $str );
		}

		public static function clean_ids( $ids ) {
			if ( is_array( $ids ) ) {
				$ids = self::sanitize_array( $ids );
			} elseif ( is_scalar( $ids ) ) {
				$ids = self::sanitize_ids( (string) $ids );
			} else {
				$ids = '';
			}

			return apply_filters( 'woobt_clean_ids', $ids );
		}

		public static function sanitize_array( $arr ) {
			$clean = [];

			foreach ( (array) $arr as $k => $v ) {
				$clean_k = is_int( $k ) ? $k : sanitize_text_field( (string) $k );

				if ( is_array( $v ) ) {
					$clean[ $clean_k ] = self::sanitize_array( $v );
				} else {
					$clean[ $clean_k ] = sanitize_post_field( 'post_content', $v, 0, 'db' );
				}
			}

			return $clean;
		}

		/**
		 * Clean a numeric value (quantity) using WooCommerce stock amount rules,
		 * always returning a finite non-negative number (integer by default unless
		 * decimal quantities are enabled via the woocommerce_stock_amount filter).
		 */
		public static function clean_ids_number( $number ) {
			if ( ! is_scalar( $number ) || '' === trim( (string) $number ) ) {
				return 0;
			}

			$raw = (float) $number;

			if ( ! is_finite( $raw ) || $raw <= 0 ) {
				return 0;
			}

			if ( function_exists( 'wc_stock_amount' ) ) {
				$clean = wc_stock_amount( $raw );
			} else {
				$clean = (int) $raw;
			}

			if ( ! is_numeric( $clean ) || ! is_finite( (float) $clean ) || $clean <= 0 ) {
				return 0;
			}

			return $clean;
		}

		/**
		 * Repeatedly rawurldecode a string until no percent-encoded sequences remain,
		 * then validate UTF-8 so multi-encoded payloads cannot hide dangerous characters.
		 */
		protected static function rawurldecode_deep( string $str ): string {
			for ( $i = 0; $i < 10; $i ++ ) {
				$decoded = rawurldecode( $str );

				if ( $decoded === $str ) {
					break;
				}

				$str = $decoded;
			}

			return function_exists( 'wp_check_invalid_utf8' ) ? wp_check_invalid_utf8( $str ) : $str;
		}

		/**
		 * Check whether an attribute key matches a registered global WooCommerce product attribute taxonomy (attribute_pa_*).
		 */
		protected static function is_registered_product_attribute_key( string $clean_name ): bool {
			if ( ! preg_match( '/^attribute_[A-Za-z0-9_\-]+$/', $clean_name ) ) {
				return false;
			}

			$attr_slug = strtolower( substr( $clean_name, 10 ) );

			if ( function_exists( 'taxonomy_is_product_attribute' ) && taxonomy_is_product_attribute( $attr_slug ) ) {
				return taxonomy_exists( $attr_slug );
			}

			return false;
		}

		/**
		 * Clean variation attributes for storage in woobt_ids:
		 * - Fully rawurldecodes keys before applying a strict character whitelist without '%'.
		 * - Rejects any attribute key/value that does not match a legitimate WooCommerce variation attribute.
		 * - Returns an empty array for non-variation products.
		 *
		 * @param mixed $attrs      Raw attributes map.
		 * @param int   $product_id Optional variation product ID.
		 *
		 * @return array<string, string>
		 */
		public static function clean_ids_attrs( $attrs, $product_id = 0 ) {
			$clean = [];

			if ( is_object( $attrs ) ) {
				$attrs = (array) $attrs;
			}

			if ( ! is_array( $attrs ) || empty( $attrs ) ) {
				return $clean;
			}

			$product_id = absint( $product_id );

			if ( $product_id > 0 && function_exists( 'wc_get_product' ) ) {
				$product = wc_get_product( $product_id );

				// Non-variation / non-existent product cannot carry variation attributes
				if ( ! ( $product instanceof WC_Product_Variation ) ) {
					return $clean;
				}

				$submitted_lookup = [];

				foreach ( $attrs as $name => $value ) {
					if ( ! is_string( $name ) || ! is_scalar( $value ) ) {
						continue;
					}

					$decoded_name = self::rawurldecode_deep( $name );

					if ( $decoded_name === '' || str_contains( $decoded_name, '%' ) || ! str_starts_with( $decoded_name, 'attribute_' ) ) {
						continue;
					}

					$clean_name = preg_replace( '/[^\p{L}\p{N}_\-]/u', '', $decoded_name );

					if ( $clean_name === null || ! str_starts_with( $clean_name, 'attribute_' ) || substr( $clean_name, 10 ) === '' ) {
						continue;
					}

					$lower_clean                        = function_exists( 'mb_strtolower' ) ? mb_strtolower( $clean_name, 'UTF-8' ) : strtolower( $clean_name );
					$wc_key                             = 'attribute_' . sanitize_title( substr( $clean_name, 10 ) );
					$submitted_lookup[ $lower_clean ]   = true;
					$submitted_lookup[ $wc_key ]        = true;
				}

				if ( empty( $submitted_lookup ) ) {
					return $clean;
				}

				$sanitized = self::sanitize_variation( $attrs, $product );

				foreach ( $sanitized as $wc_key => $val ) {
					$decoded_wc = self::rawurldecode_deep( $wc_key );
					$clean_key  = preg_replace( '/[^\p{L}\p{N}_\-]/u', '', $decoded_wc );

					if ( $clean_key === null || ! str_starts_with( $clean_key, 'attribute_' ) || substr( $clean_key, 10 ) === '' ) {
						continue;
					}

					$lower_clean = function_exists( 'mb_strtolower' ) ? mb_strtolower( $clean_key, 'UTF-8' ) : strtolower( $clean_key );

					if ( ! isset( $submitted_lookup[ $wc_key ] ) && ! isset( $submitted_lookup[ $lower_clean ] ) ) {
						continue;
					}

					$clean[ $clean_key ] = $val;
				}

				return $clean;
			}

			// Fallback when product context is unavailable: only allow registered global product attribute taxonomies
			foreach ( $attrs as $name => $value ) {
				if ( ! is_string( $name ) || ! is_scalar( $value ) ) {
					continue;
				}

				$decoded_name = self::rawurldecode_deep( $name );

				if ( $decoded_name === '' || str_contains( $decoded_name, '%' ) ) {
					continue;
				}

				$clean_name = preg_replace( '/[^\p{L}\p{N}_\-]/u', '', $decoded_name );

				if ( $clean_name === null || ! self::is_registered_product_attribute_key( $clean_name ) ) {
					continue;
				}

				$decoded_value                        = self::rawurldecode_deep( (string) $value );
				$clean[ strtolower( $clean_name ) ]   = sanitize_text_field( str_replace( '%', '', $decoded_value ) );
			}

			return $clean;
		}

		/**
		 * Normalize and sanitize woobt_ids string (id/key/qty/attrs,...) by rebuilding
		 * strictly from whitelisted components so arbitrary payloads cannot persist in cart/order meta.
		 */
		public static function sanitize_ids( $ids ) {
			if ( ! is_scalar( $ids ) ) {
				return '';
			}

			$clean = [];

			foreach ( explode( ',', (string) $ids ) as $raw ) {
				$raw = trim( $raw );

				if ( $raw === '' ) {
					continue;
				}

				$data    = explode( '/', $raw );
				$item_id = absint( $data[0] ?? 0 );

				if ( $item_id <= 0 ) {
					continue;
				}

				if ( ! isset( $data[1] ) ) {
					$clean[] = (string) $item_id;
					continue;
				}

				$key = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $data[1] );
				$key = $key !== '' ? $key : self::generate_key();

				if ( ! isset( $data[2] ) ) {
					$clean[] = $item_id . '/' . $key;
					continue;
				}

				$qty   = self::clean_ids_number( $data[2] );
				$attrs = '';

				if ( isset( $data[3] ) && '' !== $data[3] ) {
					$decoded_attrs = json_decode( rawurldecode( (string) $data[3] ), true );

					if ( is_array( $decoded_attrs ) && ! empty( $decoded_attrs ) ) {
						$clean_attrs = self::clean_ids_attrs( $decoded_attrs, $item_id );
						$attrs       = ! empty( $clean_attrs ) ? rawurlencode( wp_json_encode( $clean_attrs ) ) : '';
					}
				}

				$clean[] = $item_id . '/' . $key . '/' . $qty . '/' . $attrs;
			}

			return implode( ',', $clean );
		}

		public static function sanitize_variation( $variation, $variation_product = null ) {
			if ( ! ( $variation_product instanceof WC_Product_Variation ) ) {
				return [];
			}

			$variation_attributes = $variation_product->get_variation_attributes();

			if ( empty( $variation_attributes ) || ! is_array( $variation_attributes ) ) {
				return [];
			}

			$parent_product    = wc_get_product( $variation_product->get_parent_id() );
			$parent_attributes = $parent_product ? $parent_product->get_attributes() : [];

			if ( empty( $parent_attributes ) || ! is_array( $parent_attributes ) ) {
				return [];
			}

			if ( is_object( $variation ) ) {
				$variation = (array) $variation;
			}

			$submitted = [];

			if ( is_array( $variation ) ) {
				foreach ( $variation as $key => $value ) {
					if ( ! is_string( $key ) || ! is_scalar( $value ) ) {
						continue;
					}

					// Canonicalize key by decoding all percent-encoding layers first, then disallow '%' completely
					$decoded_key = self::rawurldecode_deep( $key );

					if ( $decoded_key === '' || str_contains( $decoded_key, '%' ) || ! str_starts_with( $decoded_key, 'attribute_' ) ) {
						continue;
					}

					$clean_key = preg_replace( '/[^\p{L}\p{N}_\-]/u', '', $decoded_key );

					if ( $clean_key === null || ! str_starts_with( $clean_key, 'attribute_' ) || substr( $clean_key, 10 ) === '' ) {
						continue;
					}

					$decoded_value           = self::rawurldecode_deep( (string) $value );
					$clean_value             = trim( preg_replace( '/[\r\n\t]+/', ' ', wp_strip_all_tags( $decoded_value ) ) );
					$submitted[ $clean_key ] = $clean_value;

					$lower_clean_key = function_exists( 'mb_strtolower' ) ? mb_strtolower( $clean_key, 'UTF-8' ) : strtolower( $clean_key );

					if ( ! isset( $submitted[ $lower_clean_key ] ) ) {
						$submitted[ $lower_clean_key ] = $clean_value;
					}

					$normalized_key = 'attribute_' . sanitize_title( substr( $clean_key, 10 ) );

					if ( ! isset( $submitted[ $normalized_key ] ) ) {
						$submitted[ $normalized_key ] = $clean_value;
					}
				}
			}

			$sanitized = [];

			foreach ( $variation_attributes as $attr_key => $attr_value ) {
				if ( ! is_string( $attr_key ) || ! str_starts_with( $attr_key, 'attribute_' ) ) {
					continue;
				}

				$attr_slug         = substr( $attr_key, 10 );
				$decoded_attr_slug = self::rawurldecode_deep( $attr_slug );
				$matched_attr      = null;

				if ( isset( $parent_attributes[ $attr_slug ] ) && ( $parent_attributes[ $attr_slug ] instanceof WC_Product_Attribute ) && $parent_attributes[ $attr_slug ]->get_variation() ) {
					$matched_attr = $parent_attributes[ $attr_slug ];
				} else {
					$target_slug = sanitize_title( $decoded_attr_slug );

					foreach ( $parent_attributes as $parent_attr ) {
						if ( ( $parent_attr instanceof WC_Product_Attribute ) && $parent_attr->get_variation() && sanitize_title( $parent_attr->get_name() ) === $target_slug ) {
							$matched_attr = $parent_attr;
							break;
						}
					}
				}

				// Reject any attribute key that does not correspond to a real parent variation attribute
				if ( ! ( $matched_attr instanceof WC_Product_Attribute ) ) {
					continue;
				}

				if ( '' !== $attr_value ) {
					$sanitized[ $attr_key ] = (string) $attr_value;
					continue;
				}

				$clean_attr_key = preg_replace( '/[^\p{L}\p{N}_\-]/u', '', 'attribute_' . $decoded_attr_slug );
				$lower_attr_key = function_exists( 'mb_strtolower' ) ? mb_strtolower( (string) $clean_attr_key, 'UTF-8' ) : strtolower( (string) $clean_attr_key );
				$normalized_key = 'attribute_' . sanitize_title( $decoded_attr_slug );
				$raw_value      = $submitted[ $attr_key ] ?? ( $submitted[ $normalized_key ] ?? ( $submitted[ $clean_attr_key ] ?? ( $submitted[ $lower_attr_key ] ?? '' ) ) );

				if ( '' === $raw_value ) {
					continue;
				}

				if ( $matched_attr->is_taxonomy() ) {
					$valid_slugs = $matched_attr->get_slugs();

					if ( empty( $valid_slugs ) && $parent_product && function_exists( 'wc_get_product_terms' ) ) {
						$valid_slugs = wc_get_product_terms( $parent_product->get_id(), $matched_attr->get_name(), [ 'fields' => 'slugs' ] );
					}

					if ( in_array( $raw_value, $valid_slugs, true ) ) {
						$sanitized[ $attr_key ] = $raw_value;
					} else {
						$slug_candidate = sanitize_title( $raw_value );

						if ( in_array( $slug_candidate, $valid_slugs, true ) ) {
							$sanitized[ $attr_key ] = $slug_candidate;
						} else {
							$decoded_candidate = sanitize_title( self::rawurldecode_deep( $raw_value ) );

							if ( in_array( $decoded_candidate, $valid_slugs, true ) ) {
								$sanitized[ $attr_key ] = $decoded_candidate;
							}
						}
					}
				} else {
					$valid_options = $matched_attr->get_options();

					foreach ( $valid_options as $option ) {
						$clean_option   = trim( preg_replace( '/[\r\n\t]+/', ' ', wp_strip_all_tags( (string) $option ) ) );
						$decoded_option = trim( preg_replace( '/[\r\n\t]+/', ' ', wp_strip_all_tags( self::rawurldecode_deep( (string) $option ) ) ) );

						if ( $raw_value === $clean_option || $raw_value === $decoded_option ) {
							$sanitized[ $attr_key ] = $clean_option;
							break;
						}
					}
				}
			}

			return $sanitized;
		}

		public static function generate_key() {
			$key         = '';
			$key_str     = apply_filters( 'woobt_key_characters', 'abcdefghijklmnopqrstuvwxyz0123456789' );
			$key_str_len = strlen( $key_str );

			for ( $i = 0; $i < apply_filters( 'woobt_key_length', 4 ); $i ++ ) {
				$key .= $key_str[ random_int( 0, $key_str_len - 1 ) ];
			}

			if ( is_numeric( $key ) ) {
				$key = self::generate_key();
			}

			return apply_filters( 'woobt_generate_key', $key );
		}

		public static function data_attributes( $attrs ) {
			$attrs_arr = [];

			foreach ( $attrs as $key => $attr ) {
				$attrs_arr[] = esc_attr( 'data-' . sanitize_title( $key ) ) . '="' . esc_attr( $attr ) . '"';
			}

			return implode( ' ', $attrs_arr );
		}

		public static function format_price( $price ) {
			// format price to percent or number
			$format_price = preg_replace( '/[^.\-%0-9]/', '', $price );

			return apply_filters( 'woobt_format_price', $format_price, $price );
		}

		public static function new_price( $old_price, $new_price ) {
			if ( str_contains( $new_price, '%' ) ) {
				$calc_price = ( (float) $new_price * $old_price ) / 100;
			} else {
				$calc_price = $new_price;
			}

			return apply_filters( 'woobt_new_price', $calc_price, $old_price );
		}

		/**
		 * Get available variations for a variable product in FBT context with
		 * request-level and transient caching (7 days by default).
		 *
		 * @param WC_Product_Variable $product Variable product instance.
		 *
		 * @return array
		 */
		public static function get_available_variations( $product ) {
			if ( ! is_object( $product ) || ! method_exists( $product, 'get_available_variations' ) ) {
				return [];
			}

			$product_id = (int) $product->get_id();

			if ( ! apply_filters( 'woobt_enable_variations_cache', true, $product ) ) {
				return self::fetch_available_variations( $product );
			}

			$suffix        = (string) apply_filters( 'woobt_variations_cache_suffix', '', $product );
			$cache_hash    = md5( self::get_variations_cache_signature() . '|' . $suffix );
			$transient_key = 'woobt_avail_vars_' . $product_id . '_' . $cache_hash;

			if ( isset( self::$variations_cache[ $product_id ][ $cache_hash ] ) ) {
				return self::$variations_cache[ $product_id ][ $cache_hash ];
			}

			$cached = function_exists( 'get_transient' ) ? get_transient( $transient_key ) : false;

			if ( is_array( $cached ) ) {
				self::$variations_cache[ $product_id ][ $cache_hash ] = $cached;

				return $cached;
			}

			$variations = self::fetch_available_variations( $product );

			if ( function_exists( 'set_transient' ) ) {
				$expiration = (int) apply_filters( 'woobt_variations_cache_expiration', 7 * ( defined( 'DAY_IN_SECONDS' ) ? DAY_IN_SECONDS : 86400 ), $product );
				set_transient( $transient_key, $variations, $expiration );
				self::track_variations_cache_key( $product_id, $transient_key );
			}

			self::$variations_cache[ $product_id ][ $cache_hash ] = $variations;

			return $variations;
		}

		/**
		 * Fetch available variations while marking that we are inside an FBT variation lookup
		 * so WPCleverWoobt::available_variation() skips main-product variation rule queries.
		 *
		 * @param WC_Product_Variable $product Variable product instance.
		 *
		 * @return array
		 */
		protected static function fetch_available_variations( $product ) {
			if ( class_exists( 'WPCleverWoobt' ) ) {
				WPCleverWoobt::$fetching_variations ++;
			}

			try {
				$variations = $product->get_available_variations();
			} finally {
				if ( class_exists( 'WPCleverWoobt' ) && WPCleverWoobt::$fetching_variations > 0 ) {
					WPCleverWoobt::$fetching_variations --;
				}
			}

			return is_array( $variations ) ? $variations : [];
		}

		/**
		 * Build environment signature (URLs, currency, tax display, image size) for variation cache keys.
		 */
		protected static function get_variations_cache_signature(): string {
			$home     = function_exists( 'home_url' ) ? home_url() : '';
			$upload   = function_exists( 'wp_get_upload_dir' ) ? wp_get_upload_dir() : [];
			$currency = function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : '';
			$tax_disp = function_exists( 'get_option' ) ? (string) get_option( 'woocommerce_tax_display_shop', '' ) : '';
			$img_size = class_exists( 'WPCleverWoobt' ) ? (string) WPCleverWoobt::$image_size : 'woocommerce_thumbnail';

			return $home . '|' . ( $upload['baseurl'] ?? '' ) . '|' . $currency . '|' . $tax_disp . '|' . $img_size;
		}

		/**
		 * Track generated variation transient keys per product for targeted invalidation.
		 */
		protected static function track_variations_cache_key( int $product_id, string $transient_key ): void {
			if ( $product_id <= 0 || ! function_exists( 'get_post_meta' ) || ! function_exists( 'update_post_meta' ) ) {
				return;
			}

			$keys = get_post_meta( $product_id, self::VARIATIONS_CACHE_KEYS_META, true );
			$keys = is_array( $keys ) ? $keys : [];

			if ( ! in_array( $transient_key, $keys, true ) ) {
				$keys[] = $transient_key;
				update_post_meta( $product_id, self::VARIATIONS_CACHE_KEYS_META, $keys );
			}
		}

		/**
		 * Clear cached variations (transient + in-memory) for one product or all products.
		 */
		public static function clear_variations_cache( int $product_id = 0 ): void {
			if ( $product_id > 0 ) {
				if ( function_exists( 'get_post_meta' ) && function_exists( 'delete_transient' ) ) {
					$keys = get_post_meta( $product_id, self::VARIATIONS_CACHE_KEYS_META, true );

					if ( is_array( $keys ) ) {
						foreach ( $keys as $key ) {
							delete_transient( $key );
						}

						if ( function_exists( 'delete_post_meta' ) ) {
							delete_post_meta( $product_id, self::VARIATIONS_CACHE_KEYS_META );
						}
					}

					delete_transient( 'woobt_avail_vars_' . $product_id );
				}

				unset( self::$variations_cache[ $product_id ] );
			} else {
				global $wpdb;

				if ( isset( $wpdb ) && is_object( $wpdb ) && isset( $wpdb->options ) ) {
					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Bulk transient cleanup on cache invalidation.
					$wpdb->query(
						$wpdb->prepare(
							"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
							$wpdb->esc_like( '_transient_woobt_avail_vars_' ) . '%',
							$wpdb->esc_like( '_transient_timeout_woobt_avail_vars_' ) . '%'
						)
					);
				}

				if ( function_exists( 'delete_post_meta_by_key' ) ) {
					delete_post_meta_by_key( self::VARIATIONS_CACHE_KEYS_META );
				}

				self::$variations_cache = [];
			}
		}
	}

	function WPCleverWoobt_Helper() {
		return WPCleverWoobt_Helper::instance();
	}
}