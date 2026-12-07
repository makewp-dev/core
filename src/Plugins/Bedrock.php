<?php
/**
 * Bedrock class.
 *
 * @package MakeWP
 */

namespace MakeWP\Core\Plugins;

/**
 * Bedrock boilerplate settings.
 */
final class Bedrock {

	/**
	 * Hide Bedrock's "Search engine indexing has been discouraged" notice.
	 */
	public static function remove_admin_notice(): void {
		add_filter( 'roots/bedrock/disallow_indexing_admin_notice', '__return_false' );
	}
}
