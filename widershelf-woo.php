<?php
/**
 * Plugin Name:       Widershelf for WooCommerce
 * Plugin URI:        https://github.com/acceloris/widershelf-woo
 * Description:       Shows whether this shop is connected to Widershelf and walks you through connecting it.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Acceloris
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       widershelf-woo
 * WC requires at least: 9.2
 *
 * @package Widershelf_Woo
 */

defined( 'ABSPATH' ) || exit;

define( 'WIDERSHELF_WOO_VERSION', '0.1.0' );
define( 'WIDERSHELF_WOO_FILE', __FILE__ );
define( 'WIDERSHELF_WOO_MIN_WC', '9.2' );

/*
 * The plugin reads this shop's webhooks and never writes orders, so it is safe with either order storage.
 */
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

add_action(
	'plugins_loaded',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) || ! is_admin() ) {
			return;
		}
		require_once __DIR__ . '/includes/class-widershelf-woo-status.php';
		require_once __DIR__ . '/includes/class-widershelf-woo-admin.php';
		Widershelf_Woo_Admin::init();
	}
);
