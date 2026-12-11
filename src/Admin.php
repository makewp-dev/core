<?php
/**
 * Admin class.
 *
 * @package MakeWP
 */

namespace MakeWP\Core;

/**
 * WordPress admin settings.
 */
final class Admin {
	/**
	 * Disallow the theme and plugin file editors in every environment.
	 * Disallow all file modifications - including core, theme, and plugin installs and updates - except on local or development.
	 * Worth noting, wp_get_environment_type() defaults to production.
	 */
	public static function disable_file_edits(): void {
		if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
			define( 'DISALLOW_FILE_EDIT', true );
		}

		$is_dev = in_array( wp_get_environment_type(), [ 'local', 'development' ], true );
		if ( ! $is_dev && ! defined( 'DISALLOW_FILE_MODS' ) ) {
			define( 'DISALLOW_FILE_MODS', true );
		}
	}

	/**
	 * Reorder admin menu to:
	 * Dashboard and any plugin additions with it
	 * Seperator gap
	 * Pages, custom post types
	 * Continue as usual (Posts, Media, etc.)
	 *
	 * @see https://developer.wordpress.org/reference/hooks/menu_order/
	 */
	public static function reorder_menu(): void {
		add_filter( 'custom_menu_order', '__return_true' );
		add_filter(
			'menu_order',
			function ( array $menu_order ): array {
				// Keep Dashboard and any plugin items above the first separator.
				$above_separator = array_slice( $menu_order, 0, (int) array_search( 'separator1', $menu_order, true ) );

				// Collect custom post types.
				$custom_post_types = array_map(
					fn( string $post_type ): string => 'edit.php?post_type=' . $post_type,
					array_values( get_post_types( [ '_builtin' => false ] ) )
				);

				return [
					...$above_separator,
					'separator1',
					'edit.php?post_type=page',
					...$custom_post_types,
				// Default menu order will continue after.
				];
			}
		);
	}

	/**
	 * Remove dashboard widgets. Defaults to "WordPress Events and News" and "Quick Draft".
	 * Removes from every dashboard column, so caller doesn't need to know in which it's registered.
	 *
	 * @see https://developer.wordpress.org/reference/functions/wp_dashboard_setup/
	 *
	 * @param string[] $ids Meta box IDs to remove.
	 */
	public static function dashboard_widgets_remove(
		array $ids = [
			'dashboard_primary',
			'dashboard_quick_press',
		]
	): void {
		add_action(
			'wp_dashboard_setup',
			function () use ( $ids ): void {
				foreach ( $ids as $id ) {
					foreach ( [ 'normal', 'side', 'column3', 'column4' ] as $context ) {
						remove_meta_box( $id, 'dashboard', $context );
					}
				}
			}
		);
	}

	/**
	 * Change default dashboard widget layout.
	 * Users can still modify.
	 *
	 * @see https://developer.wordpress.org/reference/hooks/get_user_option_option/
	 */
	public static function dashboard_widgets_default_layout(): void {
		add_filter(
			'get_user_option_meta-box-order_dashboard',
			function ( $order ) {
				if ( ! empty( $order ) ) {
					return $order;
				}
				return [
					'normal'  => 'dashboard_right_now,dashboard_site_health',
					'side'    => 'dashboard_activity',
					'column3' => '',
					'column4' => '',
				];
			}
		);
	}
}
