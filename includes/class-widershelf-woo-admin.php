<?php
/**
 * The WooCommerce → Widershelf page.
 *
 * @package Widershelf_Woo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers and renders the admin page.
 */
class Widershelf_Woo_Admin {

	const PAGE = 'widershelf-woo';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 60 );
		add_filter( 'plugin_action_links_' . plugin_basename( WIDERSHELF_WOO_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Adds the page under WooCommerce.
	 */
	public static function menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Widershelf', 'widershelf-woo' ),
			__( 'Widershelf', 'widershelf-woo' ),
			'manage_woocommerce',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Adds a link to the page on the Plugins screen.
	 *
	 * @param string[] $links Existing links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		$url = admin_url( 'admin.php?page=' . self::PAGE );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Connection', 'widershelf-woo' ) . '</a>' );
		return $links;
	}

	/**
	 * Renders the page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$webhooks     = Widershelf_Woo_Status::webhooks();
		$state        = Widershelf_Woo_Status::state( $webhooks );
		$requirements = Widershelf_Woo_Status::requirements();
		$app_url      = Widershelf_Woo_Status::app_url();
		$keys_url     = admin_url( 'admin.php?page=wc-settings&tab=advanced&section=keys&create-key=1' );
		$hooks_url    = admin_url( 'admin.php?page=wc-settings&tab=advanced&section=webhooks' );
		$notices      = array(
			'connected' => array( 'success', __( 'This shop is connected to Widershelf.', 'widershelf-woo' ) ),
			'attention' => array( 'warning', __( 'This shop is connected to Widershelf, but one or more of its webhooks is paused or disabled. Widershelf turns them back on the next time it checks the store.', 'widershelf-woo' ) ),
			'none'      => array( 'info', __( 'This shop is not connected to Widershelf yet.', 'widershelf-woo' ) ),
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Widershelf', 'widershelf-woo' ); ?></h1>

			<div class="notice notice-<?php echo esc_attr( $notices[ $state ][0] ); ?> inline">
				<p><strong><?php echo esc_html( $notices[ $state ][1] ); ?></strong></p>
			</div>

			<h2><?php esc_html_e( 'Requirements', 'widershelf-woo' ); ?></h2>
			<table class="widefat striped" style="max-width: 900px;">
				<tbody>
					<?php foreach ( $requirements as $row ) : ?>
						<tr>
							<td style="width: 30px;">
								<span class="dashicons <?php echo $row['ok'] ? 'dashicons-yes-alt' : 'dashicons-warning'; ?>" style="color: <?php echo $row['ok'] ? '#008a20' : '#d63638'; ?>;" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php echo $row['ok'] ? esc_html__( 'Ready', 'widershelf-woo' ) : esc_html__( 'Needs attention', 'widershelf-woo' ); ?></span>
							</td>
							<th scope="row" style="width: 200px;"><?php echo esc_html( $row['label'] ); ?></th>
							<td><?php echo esc_html( $row['detail'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<?php if ( 'none' === $state ) : ?>
				<h2><?php esc_html_e( 'Connect this shop', 'widershelf-woo' ); ?></h2>
				<ol>
					<li>
						<?php esc_html_e( 'Create a WooCommerce API key with Read/Write permission.', 'widershelf-woo' ); ?>
						<a href="<?php echo esc_url( $keys_url ); ?>"><?php esc_html_e( 'Create a key', 'widershelf-woo' ); ?></a>
					</li>
					<li>
						<?php esc_html_e( 'In Widershelf, go to Stores, add a WooCommerce store, and enter this address with the key and secret:', 'widershelf-woo' ); ?>
						<code><?php echo esc_html( home_url() ); ?></code>
					</li>
					<li><?php esc_html_e( 'Widershelf checks the shop and registers its webhooks. Reload this page to see the connection.', 'widershelf-woo' ); ?></li>
				</ol>
				<p>
					<?php if ( $app_url ) : ?>
						<a class="button button-primary" href="<?php echo esc_url( $app_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open Widershelf', 'widershelf-woo' ); ?></a>
					<?php endif; ?>
					<button type="button" class="button" disabled><?php esc_html_e( 'Connect in one step', 'widershelf-woo' ); ?></button>
					<span class="description"><?php esc_html_e( 'One-step connection is not available yet.', 'widershelf-woo' ); ?></span>
				</p>
			<?php else : ?>
				<h2><?php esc_html_e( 'Widershelf webhooks', 'widershelf-woo' ); ?></h2>
				<table class="widefat striped" style="max-width: 900px;">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Name', 'widershelf-woo' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Topic', 'widershelf-woo' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Status', 'widershelf-woo' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Delivered to', 'widershelf-woo' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $webhooks as $webhook ) : ?>
							<tr>
								<td><?php echo esc_html( $webhook['name'] ); ?></td>
								<td><code><?php echo esc_html( $webhook['topic'] ); ?></code></td>
								<td><?php echo esc_html( $webhook['status'] ); ?></td>
								<td><?php echo esc_html( $webhook['host'] ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p>
					<a href="<?php echo esc_url( $hooks_url ); ?>"><?php esc_html_e( 'All webhooks', 'widershelf-woo' ); ?></a>
					<?php if ( $app_url ) : ?>
						| <a href="<?php echo esc_url( $app_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open Widershelf', 'widershelf-woo' ); ?></a>
					<?php endif; ?>
				</p>
			<?php endif; ?>

			<p class="description" style="max-width: 900px;">
				<?php esc_html_e( 'Prices and stock are set in Widershelf, which sends them to this shop. This plugin stores nothing and sends nothing; removing it does not disconnect the shop.', 'widershelf-woo' ); ?>
			</p>
		</div>
		<?php
	}
}
