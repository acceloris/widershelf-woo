<?php
/**
 * What this shop looks like from Widershelf's side. Read-only.
 *
 * @package Widershelf_Woo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reads the shop's readiness and its Widershelf webhooks.
 */
class Widershelf_Woo_Status {

	/**
	 * Most webhooks inspected. A shop has a handful; the cap keeps the page cheap on one that does not.
	 */
	const MAX_WEBHOOKS = 200;

	/**
	 * The address of the Widershelf app, when the shop owner or host has set one.
	 *
	 * Set `WIDERSHELF_APP_URL` in wp-config.php or use the `widershelf_woo_app_url` filter. Empty by default.
	 *
	 * @return string An https URL, or an empty string.
	 */
	public static function app_url() {
		$url = defined( 'WIDERSHELF_APP_URL' ) ? (string) WIDERSHELF_APP_URL : '';
		$url = esc_url_raw( (string) apply_filters( 'widershelf_woo_app_url', $url ), array( 'https' ) );
		return $url ? untrailingslashit( $url ) : '';
	}

	/**
	 * What Widershelf needs from the shop before it can connect.
	 *
	 * @return array[] Each row: label, ok, detail.
	 */
	public static function requirements() {
		$version = defined( 'WC_VERSION' ) ? WC_VERSION : '';
		return array(
			array(
				'label'  => __( 'WooCommerce version', 'widershelf-woo' ),
				'ok'     => '' !== $version && version_compare( $version, WIDERSHELF_WOO_MIN_WC, '>=' ),
				/* translators: 1: installed WooCommerce version, 2: lowest supported version. */
				'detail' => sprintf( __( '%1$s installed; Widershelf needs %2$s or later.', 'widershelf-woo' ), $version, WIDERSHELF_WOO_MIN_WC ),
			),
			array(
				'label'  => __( 'Secure address', 'widershelf-woo' ),
				'ok'     => 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ),
				'detail' => __( 'The shop must be served over HTTPS so its API keys are never sent in the clear.', 'widershelf-woo' ),
			),
			array(
				'label'  => __( 'Permalinks', 'widershelf-woo' ),
				'ok'     => '' !== (string) get_option( 'permalink_structure' ),
				'detail' => __( 'Widershelf reaches the shop at /wp-json/, which needs a permalink setting other than Plain.', 'widershelf-woo' ),
			),
		);
	}

	/**
	 * The webhooks Widershelf registered in this shop.
	 *
	 * Widershelf creates one webhook per topic, delivered to its own address ending in /api/webhooks/stores/{id}.
	 * They are recognised by that address, not by name, because a name can be edited.
	 *
	 * @return array[] Each row: name, topic, status, host.
	 */
	public static function webhooks() {
		$found = array();
		try {
			$ids = WC_Data_Store::load( 'webhook' )->search_webhooks( array( 'limit' => self::MAX_WEBHOOKS ) );
		} catch ( Exception $e ) {
			return $found;
		}
		foreach ( (array) $ids as $id ) {
			$webhook = wc_get_webhook( $id );
			if ( ! $webhook ) {
				continue;
			}
			$parts = wp_parse_url( $webhook->get_delivery_url() );
			$path  = isset( $parts['path'] ) ? $parts['path'] : '';
			if ( ! preg_match( '#/api/webhooks/stores/[^/]+/?$#', $path ) ) {
				continue;
			}
			$found[] = array(
				'name'   => $webhook->get_name(),
				'topic'  => $webhook->get_topic(),
				'status' => $webhook->get_status(),
				'host'   => isset( $parts['host'] ) ? $parts['host'] : '',
			);
		}
		return $found;
	}

	/**
	 * One word for the connection: `connected`, `attention` or `none`.
	 *
	 * @param array[] $webhooks Rows from webhooks().
	 * @return string
	 */
	public static function state( array $webhooks ) {
		if ( ! $webhooks ) {
			return 'none';
		}
		foreach ( $webhooks as $webhook ) {
			if ( 'active' !== $webhook['status'] ) {
				return 'attention';
			}
		}
		return 'connected';
	}
}
