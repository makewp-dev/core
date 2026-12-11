<?php
/**
 * Site class.
 *
 * @package MakeWP
 */

namespace MakeWP\Core;

/**
 * Public site behavior.
 */
final class Site {
	/**
	 * Stop WordPress from redirecting a 404 to a guessed URL.
	 *
	 * @see https://developer.wordpress.org/reference/hooks/do_redirect_guess_404_permalink/
	 */
	public static function no_redirect_guess(): void {
		add_filter( 'do_redirect_guess_404_permalink', '__return_false' );
	}

	/**
	 * Don't use Gravatar for user images.
	 *
	 * @see https://developer.wordpress.org/reference/hooks/pre_get_avatar/
	 * @see https://developer.wordpress.org/reference/hooks/pre_get_avatar_data/
	 */
	public static function remove_gravatar(): void {
		add_filter( 'pre_get_avatar', '__return_empty_string' );
		add_filter(
			'pre_get_avatar_data',
			function ( array $args ): array {
				$args['url'] = '';
				return $args;
			}
		);
	}

	/**
	 * Don't fall back nav menu to page list.
	 * If intentional fall-back passed, respect it.
	 *
	 * @see https://developer.wordpress.org/reference/hooks/wp_nav_menu_args/
	 */
	public static function no_nav_menu_fallback(): void {
		add_filter(
			'wp_nav_menu_args',
			function ( array $args ): array {
				if ( 'wp_page_menu' === $args['fallback_cb'] ) {
					$args['fallback_cb'] = false;
				}
				return $args;
			}
		);
	}

	/**
	 * Remove legacy or unwanted output from <head>, HTTP headers, feeds, emails, and the admin.
	 *
	 * @see https://github.com/WordPress/wordpress-develop/blob/trunk/src/wp-includes/default-filters.php
	 * @see https://github.com/WordPress/wordpress-develop/blob/trunk/src/wp-admin/includes/admin-filters.php
	 * @see https://developer.wordpress.org/reference/hooks/the_generator/
	 */
	public static function cull_output(): void {
		/**
		 * Feed links. The feeds themselves stay live.
		 */
		remove_action( 'wp_head', 'feed_links', 2 );
		remove_action( 'wp_head', 'feed_links_extra', 3 );

		/**
		 * Emoji fallbacks for systems that can't render emoji: detection script, styles,
		 * and image replacement in feeds and emails. Browsers render emoji natively.
		 */
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'embed_head', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_action(
			'admin_init',
			function () {
				remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
				remove_action( 'admin_print_styles', 'print_emoji_styles' );
			}
		);

		/**
		 * REST API discovery, in <head> and the Link HTTP header.
	 * Doesn't turn off the API, just the links to it.
		 */
		remove_action( 'wp_head', 'rest_output_link_wp_head' );
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );

		/**
		 * WordPress version, in <head> and feeds.
		 */
		add_filter( 'the_generator', '__return_empty_string' );

		/**
		 * Shortlink, in <head> and the Link HTTP header.
		 */
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

		/**
		 * Previous and next post links.
		 */
		remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );

		/**
		 * Discovery links for remote publishing clients.
		 */
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' ); // Removed in WP 6.3.
	}

	/**
	 * Turn off XML-RPC and pingbacks. Blocks XML-RPC password brute force
	 * and pingback DDoS reflection. Overrides the Discussion settings for pings/pingbacks.
	 *
	 * @see https://developer.wordpress.org/reference/hooks/xmlrpc_methods/
	 * @see https://developer.wordpress.org/reference/hooks/pings_open/
	 */
	public static function disable_xmlrpc(): void {
		add_filter( 'xmlrpc_methods', '__return_empty_array' );
		add_filter( 'pings_open', '__return_false' );
	}
}
