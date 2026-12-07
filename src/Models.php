<?php
/**
 * Models class.
 *
 * @package MakeWP
 */

namespace MakeWP\Core;

/**
 * Post type registration and post type support.
 */
final class Models {

	/**
	 * Add excerpts to pages.
	 */
	public static function page_supports_excerpt(): void {
		add_action(
			'init',
			function () {
				add_post_type_support( 'page', 'excerpt' );
			}
		);
	}

	/**
	 * Register a custom post type with labels and messages generated from its names.
	 *
	 * @param string      $slug      Post type key.
	 * @param string|null $singular  Singular name. Defaults to the slug, capitalized.
	 * @param string|null $plural    Plural name. Defaults to the singular name plus "s".
	 * @param string[]    $supports  Editor features.
	 * @param string|null $menu_icon Dashicon class, image URL, or base64 SVG.
	 * @param array       $options   Raw register_post_type() arguments, merged last.
	 */
	public static function register_post_type(
		string $slug,
		?string $singular = null,
		?string $plural = null,
		array $supports = [
			'title',
			'editor',
			'author',
			'thumbnail',
			'excerpt',
			'trackbacks',
			'custom-fields',
			'revisions',
			'page-attributes',
		],
		?string $menu_icon = null,
		array $options = [],
	): void {
		$singular ??= ucfirst( $slug );
		$plural   ??= $singular . 's';

		// English only. Labels built from a name can't be translated, because "All %s" doesn't translate correctly into languages where the noun changes the words around it.
		// A translated site passes its own translated labels in $options['labels'].
		// Featured image labels are left out because WordPress's defaults are generic and already translated.
		$labels = [
			'name'                  => $plural,
			'singular_name'         => $singular,
			'menu_name'             => $plural,
			'all_items'             => "All $plural",
			'archives'              => "$singular Archives",
			'attributes'            => "$singular Attributes",
			'insert_into_item'      => "Insert into $singular",
			'uploaded_to_this_item' => "Uploaded to this $singular",
			'filter_items_list'     => "Filter $plural list",
			'items_list_navigation' => "$plural list navigation",
			'items_list'            => "$plural list",
			'new_item'              => "New $singular",
			'add_new'               => 'Add New',
			'add_new_item'          => "Add New $singular",
			'edit_item'             => "Edit $singular",
			'view_item'             => "View $singular",
			'view_items'            => "View $plural",
			'search_items'          => "Search $plural",
			'not_found'             => "No $plural found",
			'not_found_in_trash'    => "No $plural found in trash",
			'parent_item_colon'     => "Parent $singular:",
		];

		// Only set defaults here that we want to be different from WordPress's defaults.
		$final_options = array_merge(
			[
				'labels'       => $labels,
				'public'       => true,
				'hierarchical' => true,
				'supports'     => $supports,
				'menu_icon'    => $menu_icon,
				'has_archive'  => true,
				'show_in_rest' => true,
			],
			$options
		);

		add_action(
			'init',
			function () use ( $slug, $final_options ) {
				\register_post_type( $slug, $final_options );
			}
		);

		// Post updated messages.
		add_filter(
			'post_updated_messages',
			function ( array $messages ) use ( $slug, $singular ): array {
				$post = get_post();

				// WordPress only reads the current post type's messages.
				if ( ! $post || $post->post_type !== $slug ) {
					return $messages;
				}

				$permalink = get_permalink( $post );
				$preview   = add_query_arg( 'preview', 'true', $permalink );
				$revision  = isset( $_GET['revision'] ) ? (int) $_GET['revision'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only revision ID for a display message.

				// English only, except core's own strings: __() with no text domain uses WordPress's translation.
				// Single quotes, so PHP doesn't read %1$s as a variable named $s.
				$messages[ $slug ] = [
					0  => '',
					1  => sprintf( '%1$s updated. <a target="_blank" href="%2$s">View %1$s</a>', $singular, esc_url( $permalink ) ),
					2  => __( 'Custom field updated.' ),
					3  => __( 'Custom field deleted.' ),
					4  => "$singular updated.",
					5  => $revision ? sprintf( '%1$s restored to revision from %2$s', $singular, wp_post_revision_title( $revision, false ) ) : false,
					6  => sprintf( '%1$s published. <a href="%2$s">View %1$s</a>', $singular, esc_url( $permalink ) ),
					7  => "$singular saved.",
					8  => sprintf( '%1$s submitted. <a target="_blank" href="%2$s">Preview %1$s</a>', $singular, esc_url( $preview ) ),
					9  => sprintf( '%1$s scheduled for: <strong>%2$s</strong>. <a target="_blank" href="%3$s">Preview %1$s</a>', $singular, date_i18n( __( 'M j, Y @ H:i' ), strtotime( $post->post_date ) ), esc_url( $permalink ) ),
					10 => sprintf( '%1$s draft updated. <a target="_blank" href="%2$s">Preview %1$s</a>', $singular, esc_url( $preview ) ),
				];
				return $messages;
			}
		);

		// Bulk updated messages.
		// WordPress runs sprintf() on these and fills %s with the count.
		add_filter(
			'bulk_post_updated_messages',
			function ( array $bulk_messages, array $bulk_counts ) use ( $slug, $singular, $plural ): array {
				$name = fn( int $count ): string => 1 === $count ? $singular : $plural;

				$bulk_messages[ $slug ] = [
					'updated'   => '%s ' . $name( $bulk_counts['updated'] ) . ' updated.',
					'locked'    => 1 === $bulk_counts['locked'] ? "%s $singular not updated, somebody is editing it." : "%s $plural not updated, somebody is editing them.",
					'deleted'   => '%s ' . $name( $bulk_counts['deleted'] ) . ' permanently deleted.',
					'trashed'   => '%s ' . $name( $bulk_counts['trashed'] ) . ' moved to the Trash.',
					'untrashed' => '%s ' . $name( $bulk_counts['untrashed'] ) . ' restored from the Trash.',
				];
				return $bulk_messages;
			},
			10,
			2
		);
	}
}
