<?php

namespace MakeWP\Site\Models;

/**
 * Helper to register a custom post type with minimal unique properties.
 *
 * Example usage:
 *
 * ```php
 * \MakeWP\Site\Models\register_post_type('article', [
 *     'singular' => 'Article',
 *     'plural' => 'Articles',
 *     'supports' => ['title', 'editor'],
 *     'menu_icon' => 'dashicons-admin-post', // optional
 *     'text_domain' => 'yourthemeorplugin', // optional
 *     'options' => [ // optional, overrides defaults
 *         'public' => true,
 *         'has_archive' => true,
 *     ],
 * ]);
 * ```
 */
function register_post_type( $slug, $args ) {
  // Fall back to defaults
  $args['singular'] ??= ucfirst( $slug );
  $args['plural']   ??= $args['singular'] . 's';
  $args['options']  ??= [];

  // Simpler variables
  extract( $args );

  $labels = [
    'name'                  => __( $plural, $text_domain ),
    'singular_name'         => __( $singular, $text_domain ),
    'all_items'             => __( "All $plural", $text_domain ),
    'archives'              => __( "$singular Archives", $text_domain ),
    'attributes'            => __( "$singular Attributes", $text_domain ),
    'insert_into_item'      => __( "Insert into $singular", $text_domain ),
    'uploaded_to_this_item' => __( "Uploaded to this $singular", $text_domain ),
    'featured_image'        => _x( 'Featured Image', $slug, $text_domain ),
    'set_featured_image'    => _x( 'Set featured image', $slug, $text_domain ),
    'remove_featured_image' => _x( 'Remove featured image', $slug, $text_domain ),
    'use_featured_image'    => _x( 'Use as featured image', $slug, $text_domain ),
    'filter_items_list'     => __( "Filter $plural list", $text_domain ),
    'items_list_navigation' => __( "$plural list navigation", $text_domain ),
    'items_list'            => __( "$plural list", $text_domain ),
    'new_item'              => __( "New $singular", $text_domain ),
    'add_new'               => __( 'Add New', $text_domain ),
    'add_new_item'          => __( "Add New $singular", $text_domain ),
    'edit_item'             => __( "Edit $singular", $text_domain ),
    'view_item'             => __( "View $singular", $text_domain ),
    'view_items'            => __( "View $plural", $text_domain ),
    'search_items'          => __( "Search $plural", $text_domain ),
    'not_found'             => __( "No $plural found", $text_domain ),
    'not_found_in_trash'    => __( "No $plural found in trash", $text_domain ),
    'parent_item_colon'     => __( "Parent $singular:", $text_domain ),
    'menu_name'             => __( $plural, $text_domain ),
  ];

	// Only set defaults here that we want to be different from WordPress's defaults
  $default_options = [
    'labels'                => $labels,
    'public'                => true,
    'hierarchical'          => true,
    'supports'              => [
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
    'has_archive'           => true,
    'show_in_rest'          => true,
  ];

  $final_options = array_merge($default_options, $options);

  add_action('init', function() use ($slug, $final_options) {
    \register_post_type($slug, $final_options);
  });

  // Post updated messages
  add_filter('post_updated_messages', function($messages) use ($slug, $text_domain, $singular, $plural) {
    global $post;
    $permalink = get_permalink($post);
    $messages[$slug] = [
      0  => '',
      1  => sprintf( __( "$singular updated. <a target=\"_blank\" href=\"%s\">View $singular</a>", $text_domain ), esc_url( $permalink ) ),
      2  => __( 'Custom field updated.', $text_domain ),
      3  => __( 'Custom field deleted.', $text_domain ),
      4  => __( "$singular updated.", $text_domain ),
      5  => isset( $_GET['revision'] ) ? sprintf( __( "$singular restored to revision from %s", $text_domain ), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
      6  => sprintf( __( "$singular published. <a href=\"%s\">View $singular</a>", $text_domain ), esc_url( $permalink ) ),
      7  => __( "$singular saved.", $text_domain ),
      8  => sprintf( __( "$singular submitted. <a target=\"_blank\" href=\"%s\">Preview $singular</a>", $text_domain ), esc_url( add_query_arg( 'preview', 'true', $permalink ) ) ),
      9  => sprintf( __( "$singular scheduled for: <strong>%1$s</strong>. <a target=\"_blank\" href=\"%2$s\">Preview $singular</a>", $text_domain ), date_i18n( __( 'M j, Y @ G:i', $text_domain ), strtotime( $post->post_date ) ), esc_url( $permalink ) ),
      10 => sprintf( __( "$singular draft updated. <a target=\"_blank\" href=\"%s\">Preview $singular</a>", $text_domain ), esc_url( add_query_arg( 'preview', 'true', $permalink ) ) ),
    ];
    return $messages;
  });

  // Bulk updated messages
  add_filter('bulk_post_updated_messages', function($bulk_messages, $bulk_counts) use ($slug, $text_domain, $singular, $plural) {
    $bulk_messages[$slug] = [
      'updated'   => _n( "%s $singular updated.", "%s $plural updated.", $bulk_counts['updated'], $text_domain ),
      'locked'    => ( 1 === $bulk_counts['locked'] ) ? __( "1 $singular not updated, somebody is editing it.", $text_domain ) :
                      _n( "%s $singular not updated, somebody is editing it.", "%s $plural not updated, somebody is editing them.", $bulk_counts['locked'], $text_domain ),
      'deleted'   => _n( "%s $singular permanently deleted.", "%s $plural permanently deleted.", $bulk_counts['deleted'], $text_domain ),
      'trashed'   => _n( "%s $singular moved to the Trash.", "%s $plural moved to the Trash.", $bulk_counts['trashed'], $text_domain ),
      'untrashed' => _n( "%s $singular restored from the Trash.", "%s $plural restored from the Trash.", $bulk_counts['untrashed'], $text_domain ),
    ];
    return $bulk_messages;
  }, 10, 2);
}
