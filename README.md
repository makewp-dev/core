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
```

### Disable file edits

Disables file edits in browser.

Disables file modifications, including core, theme, and plugin installs and updates except where `wp_get_environment_type()` is `local` or `development`.

Can be overridden by your `wp-config.php`.

```php
Admin::disable_file_edits();
```

### Reorder admin menu

Puts Pages and every custom post type directly below the first separator. Dashboard and any plugin items above that separator stay there. Custom post types keep their registration order. The rest of the menu follows in its default order.

```php
Admin::reorder_menu();
```

### Remove dashboard widgets

Removes widgets from the admin dashboard by meta box ID. Defaults to the "WordPress Events and News" and "Quick Draft" widgets.

```php
# Remove the default widgets
Admin::dashboard_widgets_remove();

# Remove specific widgets
Admin::dashboard_widgets_remove( [ 'dashboard_activity', 'dashboard_site_health' ] );
```

### Set default dashboard widget layout

Puts "At a Glance" then "Site Health Status" in the first column, and "Activity" in the second. Applies only to users who haven't arranged their dashboard. Users can still drag widgets, and their saved layout replaces the default.

```php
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
```

## Plugins

```php
use MakeWP\Core\Plugins;

// Hide Bedrock's persistant admin notice.
Plugins\Bedrock::remove_admin_notice();
```
