<?php
/**
 * Admin class.
 *
 * @package MakeWP
 */

namespace MakeWP\Site;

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
}
