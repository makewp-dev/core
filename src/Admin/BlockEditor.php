<?php
/**
 * Changes to WP Admin's block editor (AKA Gutenberg)
 *
 * @package MakeWP
 */

namespace MakeWP\Core\Admin;

/**
 * Every block editor change as a function
 */
final class BlockEditor {
	/**
	 * Remove built-in block patterns.
	 * The theme should own the design system, not WordPress.
	 *
	 * @see https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
	 */
	public static function remove_core_block_patterns(): void {
		add_action(
			'after_setup_theme',
			function (): void {
				remove_theme_support( 'core-block-patterns' );
			}
		);
	}

	/**
	 * Don't search for remote "block plugins".
	 * In block editor, hit plus symbol in top left, choose Blocks or Patterns tab, and search.
	 * WordPress will search the plugin directory for those with blocks that satisfy your query.
	 * No thank you.
	 *
	 * @see https://developer.wordpress.org/themes/patterns/registering-patterns/#disabling-remote-patterns
	 * @see https://developer.wordpress.org/reference/functions/wp_enqueue_editor_block_directory_assets/
	 */
	public static function remove_block_plugin_search(): void {
		add_filter( 'should_load_remote_block_patterns', '__return_false' );
		remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
	}

	/**
	 * Remove Openverse in Media inserter.
	 * Editors should choose media intentionally.
	 */
	public static function remove_openverse_search(): void {
		add_filter(
			'block_editor_settings_all',
			function ( array $settings ): array {
				$settings['enableOpenverseMediaCategory'] = false;
				return $settings;
			}
		);
	}
}
