<?php
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WPCleverWoobt_Helper' ) ) {
	class WPCleverWoobt_Helper {
		protected static $instance = null;
		protected static $settings = [];
		protected static $localization = [];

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
			return apply_filters( 'woobt_clean_ids', $ids );
		}

		public static function sanitize_array( $arr ) {
			foreach ( (array) $arr as $k => $v ) {
				if ( is_array( $v ) ) {
					$arr[ $k ] = self::sanitize_array( $v );
				} else {
					$arr[ $k ] = sanitize_post_field( 'post_content', $v, 0, 'db' );
				}
			}

			return $arr;
		}

		public static function sanitize_ids( $ids ) {
			if ( ! is_scalar( $ids ) ) {
				return '';
			}

			$ids = wp_strip_all_tags( (string) $ids );
			$ids = preg_replace( '/[\r\n\t]+/', '', $ids );

			return trim( $ids );
		}

		public static function sanitize_variation( $variation, $variation_product = null ) {
			if ( ! ( $variation_product instanceof WC_Product_Variation ) ) {
				return [];
			}

			$variation_attributes = $variation_product->get_variation_attributes();

			if ( empty( $variation_attributes ) || ! is_array( $variation_attributes ) ) {
				return [];
			}

			if ( is_object( $variation ) ) {
				$variation = (array) $variation;
			}

			$submitted = [];

			if ( is_array( $variation ) ) {
				foreach ( $variation as $key => $value ) {
					if ( ! is_string( $key ) || ! is_scalar( $value ) || strpos( $key, 'attribute_' ) !== 0 ) {
						continue;
					}

					$clean_value       = trim( preg_replace( '/[\r\n\t]+/', ' ', wp_strip_all_tags( (string) $value ) ) );
					$submitted[ $key ] = $clean_value;
					$normalized_key    = 'attribute_' . sanitize_title( substr( $key, 10 ) );

					if ( ! isset( $submitted[ $normalized_key ] ) ) {
						$submitted[ $normalized_key ] = $clean_value;
					}
				}
			}

			$parent_product    = wc_get_product( $variation_product->get_parent_id() );
			$parent_attributes = $parent_product ? $parent_product->get_attributes() : [];
			$sanitized         = [];

			foreach ( $variation_attributes as $attr_key => $attr_value ) {
				if ( ! is_string( $attr_key ) || strpos( $attr_key, 'attribute_' ) !== 0 ) {
					continue;
				}

				if ( '' !== $attr_value ) {
					$sanitized[ $attr_key ] = (string) $attr_value;
					continue;
				}

				$attr_slug      = substr( $attr_key, 10 );
				$normalized_key = 'attribute_' . sanitize_title( $attr_slug );
				$raw_value      = $submitted[ $attr_key ] ?? ( $submitted[ $normalized_key ] ?? '' );

				if ( '' === $raw_value ) {
					continue;
				}

				$matched_attr = null;

				if ( isset( $parent_attributes[ $attr_slug ] ) ) {
					$matched_attr = $parent_attributes[ $attr_slug ];
				} else {
					foreach ( $parent_attributes as $parent_attr ) {
						if ( ( $parent_attr instanceof WC_Product_Attribute ) && sanitize_title( $parent_attr->get_name() ) === sanitize_title( $attr_slug ) ) {
							$matched_attr = $parent_attr;
							break;
						}
					}
				}

				if ( $matched_attr instanceof WC_Product_Attribute ) {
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
								$decoded_candidate = sanitize_title( rawurldecode( $raw_value ) );

								if ( in_array( $decoded_candidate, $valid_slugs, true ) ) {
									$sanitized[ $attr_key ] = $decoded_candidate;
								}
							}
						}
					} else {
						$valid_options = $matched_attr->get_options();

						foreach ( $valid_options as $option ) {
							$clean_option = trim( preg_replace( '/[\r\n\t]+/', ' ', wp_strip_all_tags( (string) $option ) ) );

							if ( $raw_value === $clean_option ) {
								$sanitized[ $attr_key ] = $clean_option;
								break;
							}
						}
					}
				} else {
					$sanitized[ $attr_key ] = sanitize_text_field( $raw_value );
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
	}

	function WPCleverWoobt_Helper() {
		return WPCleverWoobt_Helper::instance();
	}
}