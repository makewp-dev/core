# Make WP Core

> Helpers for WordPress sites. Intended for a custom site must-use plugin, to survive theme changes.

## Models

```php
use MakeWP\Core\Models;
```

### Register post types succinctly

Outputs the same as [`wp scaffold post-type`](https://developer.wordpress.org/cli/commands/scaffold/post-type/).

> **WARNING!** Labels and messages are currently English-only and don't support translation. A solve for this is on the to do list.

```php
# Shortest possible
Models::register_post_type( 'article' );

# Longer example
Models::register_post_type( 'ox',
  singular: 'Ox',
  plural: 'Oxen',
  supports: [ 'title', 'editor' ],
  menu_icon: 'dashicons-pets',
  options: [
    'public' => true,
    'has_archive' => false,
  ],
);
```

### Register taxonomies succinctly

_Coming soon.._

### Add excerpt to pages

```php
Models::page_supports_excerpt();
```

## Admin changes

```php
use MakeWP\Core\Admin;

// Disable file edits in the browser.
// Disable core, theme, and plugin installs + updates
// unless wp_get_environment_type() = local or development.
// wp-config.php can override.
Admin::disable_file_edits();

// Pages, custom post types, Posts, etc.
Admin::reorder_menu();

// Remove dashboard widgets by meta box ID.
// Default = remove "WordPress Events and News" and "Quick Draft".
Admin::dashboard_widgets_remove();
Admin::dashboard_widgets_remove( [ 'dashboard_activity', 'dashboard_site_health' ] );

// Change default dashboard layout.
Admin::dashboard_widgets_default_layout();
```

## Block editor changes

```php
use MakeWP\Core\Admin\BlockEditor;

// Remove block patterns that come with WordPress.
// The theme should own the design system.
BlockEditor::remove_core_block_patterns();

// Stop block inserter from searching for "block plugins".
BlockEditor::remove_block_plugin_search();

// Remove Openverse from media inserters.
BlockEditor::remove_openverse_search();
```

## Public site changes

```php
use MakeWP\Core\Site;

// Stop WordPress from redirecting a 404 to a similar URL.
Site::no_redirect_guess();

// Stop WordPress from using Gravatar.
Site::remove_gravatar();

// Don't fallback nav menu to page list.
Site::no_nav_menu_fallback();

// Remove feed links, emoji fallbacks, REST API discovery links, generator tags,
// shortlinks, adjacent post links, and the RSD link.
Site::cull_output();

// Turn off XML-RPC and pingbacks.
Site::disable_xmlrpc();
```

## Plugins

```php
use MakeWP\Core\Plugins;

// Hide Bedrock's persistant admin notice.
Plugins\Bedrock::remove_admin_notice();
```
