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

## Public site changes

### Stop guessing URLs

Stops WordPress from redirecting a 404 to a similar URL.

```php
use MakeWP\Core\Site;

Site::no_redirect_guess();
```

## Plugins

### Bedrock

Hides Bedrock's "Search engine indexing has been discouraged" admin notice.

```php
use MakeWP\Core\Plugins\Bedrock;

Bedrock::remove_admin_notice();
```
