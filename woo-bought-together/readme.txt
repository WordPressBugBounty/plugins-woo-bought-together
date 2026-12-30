=== WPC Frequently Bought Together for WooCommerce ===
Contributors: wpclever
Donate link: https://wpclever.net
Tags: woocommerce, wpc, upsells, related, bought together
Tested up to: 7.2
Stable tag: 8.0.9
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

WPC Frequently Bought Together helps you increase your sales with personalized product recommendations.

== Description ==

**WPC Frequently Bought Together for WooCommerce** is a highly effective plugin developed for assisting online businesses in improving sales and profits through the cross-selling marketing strategy. Particularly, offers are given as buy-together suggestions at the bottom of the single product description page.

= Live demo =

Visit our [live demo](https://demo.wpclever.net/woobt/ "live demo") here to see how this plugin works.

= Basic steps for settings =

https://www.youtube.com/watch?v=FpOS16IH3fg

= Features =

- Ajax advanced search by SKU, exact title, phrase or sentence
- Set the discount price by entering a percentage or an amount
- Drag & drop to rearrange the order of products
- Enable/disable check all options by default
- Customize the product list’s position
- Various selector interface: default/ WPC Variations Radio Buttons
- Adjust main product’s visibility, image, and price
- Customizable additional price & associated text, before/after text
- Show/hide the product details: thumbnail, price, short description
- Allow customers to customize the quantity
- Set the min/max quantity for the deal
- Add separately: make additional items to be treated as separate individual products
- When none is chosen, upsells/ related products can be set as default products
- Compatible with all WordPress themes, WooCommerce & WPC plugins

= Premium Version =

- Add a variable product or an exact variation as additional items
- Use Smart Rules to configure multiple Bought Together products at once

= Practical Uses of WPC Frequently Bought Together =

Technically, this plugin offers a way for shop owners to get all related products together and put them in a deal for an irresistible price. This acts as a great reminder for customers to consider things that they might need to buy alongside the currently being viewed product. Consider the following cases when you need a WPC Frequently Bought Together plugin:

- Give a suggestion to buy a charger alongside a laptop or computer for 10% off.
- Suggest a suitable jean and a pair of shoes that fit well with the beautiful shirt being considered. Buyers can get all three items with $20 off.
- Invite customers to buy two more pieces of jewelry from the same collection.
- Combine three products from three different collections and give a 15% discount.
- Allow customers to buy various pattern designs of the same variable product in a deal. (Users must enable to Allow same products in the Bought Together settings to do this).
- Create a complex deal with additional items’ quantities and prices are adjusted differently. For example, a deal with 3 additional items: item 1 - quantity= 1 & 90% price, item 2 - quantity=2 & 80% price, item 3 - quantity=3 & 75% price. And finally, you put the main product’s price at 20% off. It’s totally possible. See this screenshot http://prntscr.com/piohqc or visit this product on our demo site for your reference. Even the most complicated deal can be easily handled with WPC Frequently Bought Together.

= Not what you needed? =

Please try other plugins from us:

- [WPC Product Bundles](https://wordpress.org/plugins/woo-product-bundle/ "WPC Product Bundles")
- [WPC Composite Products](https://wordpress.org/plugins/wpc-composite-products/ "WPC Composite Products")
- [WPC Grouped Product](https://wordpress.org/plugins/wpc-grouped-product/ "WPC Grouped Product")
- [WPC Force Sells](https://wordpress.org/plugins/wpc-force-sells/ "WPC Force Sells")
- [WPC Linked Variation](https://wordpress.org/plugins/wpc-linked-variation/ "WPC Linked Variation")

== Installation ==

1. Please make sure that you installed WooCommerce
2. Go to plugins in your dashboard and select "Add New"
3. Search for "WPC Frequently Bought Together," Install & Activate it
4. When adding/editing the product, you can choose the "Bought Together" tab, then add some products with the new price

== Changelog ==

= 8.0.9 =
* Updated: Optimized performance for variable products (added variation transient caching, AJAX variation threshold support, Smart Rule query deduplication, and conditional Slick carousel asset loading)

= 8.0.8 =
* Fixed: Re-initialization loop and compatibility issue with WPC Variations Radio Buttons on variable products
* Updated: Compatible with WP 7.2 & Woo 11.4

= 8.0.7 =
* Fixed: Security - validated submitted woobt_ids items (IDs and keys) against server-side allowed items in default-items mode, restricted Smart Rule price lookups to rules matching the product/variation, and prevented unauthorized items from being stored or restored in cart/order-again flows (reported by Faizan Khan, realf4izan.cv)

= 8.0.6 =
* Fixed: Security - enforced WooCommerce stock amount quantity validation to prevent fractional quantity manipulation (reported by Aaron - WellKnown, wellknown.info)

= 8.0.5 =
* Fixed: Security - hardened woobt_ids and variation attribute sanitization (rebuilt strictly from whitelisted components, fully rawurldecodes keys/values, disallows "%" in attribute names, rejects invalid/non-variation attributes) and ensured order/cart item variation meta keys are HTML-escaped

= 8.0.4 =
* Fixed: WPC Variations Radio Buttons selector issue on variable main products

= 8.0.3 =
* Fixed: Stored XSS vulnerability via unsanitized variation attributes
* Updated: Compatible with WP 7.1 & Woo 11.3

= 8.0.2 =
* Fixed: Minor CSS/JS issues in the backend
* Updated: Compatible with WP 7.1 & Woo 11.2

= 8.0.1 =
* Fixed: Minor JS issues on the frontend

= 8.0.0 =
* Updated: Optimized the code for item quantity

= 7.8.7 =
* Fixed: Minor CSS/JS issues in the backend
* Updated: Compatible with WP 7.1 & Woo 11.0

= 7.8.6 =
* Updated: Optimized the code

= 7.8.5 =
* Updated: Optimized the code
* Updated: Compatible with WP 7.0 & Woo 10.9

= 7.8.4 =
* Updated: Removed load_plugin_textdomain()

= 7.8.3 =
* Fixed: Minor CSS/JS issues in the backend
* Updated: Compatible with WP 7.0 & Woo 10.8

= 7.8.2 =
* Fixed: Can't save selected products

= 7.8.1 =
* Fixed: Minor CSS/JS issues in the backend
* Updated: Compatible with WP 6.9 & Woo 10.7

= 7.8.0 =
* Updated: Optimized the code for better performance

= 7.7.7 =
* Fixed: Minor CSS/JS issues in the backend
* Updated: Compatible with WP 6.9 & Woo 10.6

= 7.7.6 =
* Updated: Optimized the code
* Updated: Compatible with WP 6.9 & Woo 10.5

= 7.7.5 =
* Added: Option to ignore on-sale products when calculating FBT sale prices and discounts

= 7.7.4 =
* Fixed: Missing attribute with variable product

= 7.7.3 =
* Updated: Optimized the code

= 7.7.2 =
* Added: Import/export settings and rules
* Updated: Compatible with WP 6.8 & Woo 10.3

= 7.7.1 =
* Fixed: Minor CSS/JS issues on the "Separate images" layout

= 7.7.0 =
* Fixed: Minor CSS/JS issues in the backend
* Updated: Compatible with WP 6.8 & Woo 10.2

= 7.6.9 =
* Added: Filter hook 'woobt_price_trim_zeros' & 'woobt_item_id'

= 7.6.8 =
* Fixed: Position "Above summary"
* Fixed: Minor CSS/JS issues in the backend

= 7.6.7 =
* Fixed: Cart/Checkout Blocks

= 7.6.6 =
* Added: Sortable for products in Smart Rules

= 7.6.5 =
* Fixed: Minor CSS/JS issues in the backend
* Updated: Compatible with WP 6.8 & Woo 9.9

= 7.6.4 =
* Fixed: Minor CSS/JS issues

= 7.6.3 =
* Updated: Optimized the code
* Updated: Compatible with WP 6.8 & Woo 9.8

= 7.6.2 =
* Added: Before/after text in each rule
* Fixed: Minor CSS/JS issues

= 7.6.1 =
* Fixed: Minor CSS/JS issues

= 7.6.0 =
* Fixed: Compatible with WooCommerce's Cart Block
* Updated: Compatible with WP 6.7 & Woo 9.7

= 7.5.9 =
* Fixed: Minor CSS/JS issues

= 7.5.8 =
* Updated: Optimized the code
* Updated: Compatible with WP 6.7 & Woo 9.6

= 7.5.7 =
* Fixed: Minor CSS/JS issues for the carousel layout

= 7.5.6 =
* Updated: JS issues when switching variations

= 7.5.5 =
* Updated: Minor JS issues on frontend

= 7.5.4 =
* Updated: Minor CSS/JS issues
* Updated: Compatible with WP 6.7 & Woo 9.5

= 7.5.3 =
* Updated: Minor CSS/JS issues

= 7.5.2 =
* Updated: Minor CSS/JS issues
* Updated: Compatible with WP 6.7 & Woo 9.4

= 7.5.1 =
* Fixed: Minor JS issues for variable product

= 7.5.0 =
* Added: Option to enable/disable a smart rule
* Added: Carousel layout
* Updated: Optimized the code

= 7.4.2 =
* Fixed: Minor JS issues for variable product

= 7.4.1 =
* Fixed: Critical Error when adding products to the cart

= 7.4.0 =
* Fixed: Minor CSS/JS issues

= 7.3.0 =
* Updated: Optimized the code

= 7.2.1 =
* Updated: Compatible with WP 6.6 & Woo 9.3
* Updated: Compatible with WPC Variation Swatches

= 7.2.0 =
* Fixed: Broken Access Control vulnerability

= 7.1.9 =
* Fixed: Don't display draft products by default

= 7.1.8 =
* Added: Option to select products that have the same attribute with the main product

= 7.1.7 =
* Fixed: Minor CSS/JS issues

= 7.1.6 =
* Fixed: Hide "this item" option

= 7.1.5 =
* Fixed: Minor CSS/JS issues for the compact layout

= 7.1.4 =
* Added: New compact layout

= 7.1.3 =
* Added: Option to choose variations selector interface

= 7.1.2 =
* Fixed: Minor CSS/JS issues in backend

= 7.1.1 =
* Added: Filter hook 'woobt_item_data_attributes' & 'woobt_this_item_data_attributes'

= 7.1.0 =
* Fixed: Minor CSS/JS issues in backend

= 7.0.9 =
* Updated: Optimized the code

= 7.0.8 =
* Fixed: Minor issues in backend
* Added: Filter hook 'woobt_ignore_backend_scripts'

= 7.0.7 =
* Updated: Optimized the code

= 7.0.6 =
* Updated: Compatible with WP 6.4 & Woo 8.7

= 7.0.5 =
* Updated: Optimized the code

= 7.0.4 =
* Fixed: Permission check on woobt_import_export_save

= 7.0.3 =
* Fixed: Permission check

= 7.0.2 =
* Fixed: Broken Access Control

= 7.0.1 =
* Updated: Optimized the code

= 7.0.0 =
* Updated: Optimized the code
* Added: Option to disable Bought Together at product basis
* Added: Use Smart Rules to configure multiple Bought Together products at once (Premium)

= 6.2.5 =
* Updated: Compatible with WP 6.4 & Woo 8.5

= 6.2.4 =
* Fixed: Minor CSS/JS issues in the backend

= 6.2.3 =
* Updated: Optimized the code

= 6.2.2 =
* Updated: Implement role/permission and nonce check

= 6.2.1 =
* Updated: Compatible with WPC Force Sells

= 6.2.0 =
* Updated: Optimized the code

= 6.1.9 =
* Updated: Show the regular total before discounted total

= 6.1.8 =
* Fixed: Minor CSS/JS issues

= 6.1.7 =
* Updated: Compatible with WP 6.3 & Woo 8.0

= 6.1.6 =
* Updated: Optimized the code

= 6.1.5 =
* Fixed: CSRF vulnerability

= 6.1.4 =
* Fixed: Max purchase quantity for each product

= 6.1.3 =
* Fixed: Minor CSS/JS issues in the backend

= 6.1.2 =
* Fixed: Import/Export tool

= 6.1.1 =
* Fixed: Minor CSS/JS issue in the backend

= 6.1.0 =
* Added: Data Migrate tool

= 6.0.4 =
* Fixed: Change image for variable product

= 6.0.3 =
* Fixed: Hide "this product" on grid layout

= 6.0.2 =
* Fixed: Missing linked products when using "Add separately"

= 6.0.1 =
* Added: New price and Discount for Default products

= 6.0.0 =
* Updated: Optimized the code

...

= 1.0 =
* Released