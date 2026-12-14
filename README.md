# Widershelf for WooCommerce

A small WordPress plugin for shops connected to Widershelf. It adds **WooCommerce → Widershelf**, which checks what
Widershelf needs from the shop, lists the steps to connect it, and shows the webhooks Widershelf registered.

Widershelf talks to the shop through WooCommerce's REST API and webhooks, so the shop works without this plugin. The
plugin stores nothing and sends nothing. Prices and stock are set in Widershelf.

One-step connection from the page is not wired yet: the button is present and disabled.

## Requirements

WordPress 6.5, WooCommerce 9.2, PHP 7.4.

## Configuration

Optional. To show an "Open Widershelf" button, set the app's address in `wp-config.php`
(or use the `widershelf_woo_app_url` filter):

```php
define( 'WIDERSHELF_APP_URL', 'https://your-widershelf-address' );
```

## Releasing

1. Set the version in `widershelf-woo.php` (header and `WIDERSHELF_WOO_VERSION`) and `readme.txt` (`Stable tag`).
2. Tag it: `git tag v0.1.0 && git push origin v0.1.0`.

The release workflow refuses a tag that does not match those versions, builds `widershelf-woo.zip` and attaches it to
a GitHub release. To build the same zip by hand:

```sh
git archive --format=zip --prefix=widershelf-woo/ -o widershelf-woo.zip HEAD
```
