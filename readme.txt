=== Widershelf for WooCommerce ===
Contributors: acceloris
Tags: woocommerce, dropshipping, inventory, orders
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shows whether this shop is connected to Widershelf and walks you through connecting it.

== Description ==

Widershelf connects to a WooCommerce shop through WooCommerce's own REST API and webhooks. This plugin adds a page
at WooCommerce → Widershelf that:

* checks what Widershelf needs from the shop (WooCommerce 9.2 or later, HTTPS, permalinks);
* lists the steps to connect the shop;
* shows the webhooks Widershelf has registered and whether each is active.

The plugin stores nothing and sends nothing. Prices and stock are set in Widershelf. Removing the
plugin does not disconnect the shop.

One-step connection from this page is planned and not available yet.

== Installation ==

1. Upload the zip at Plugins → Add New → Upload Plugin, and activate it.
2. Open WooCommerce → Widershelf.

To show an "Open Widershelf" button, add your Widershelf address to wp-config.php:

`define( 'WIDERSHELF_APP_URL', 'https://your-widershelf-address' );`

== Changelog ==

= 0.1.0 =
* The connection page: requirements, connection steps, Widershelf webhooks.
