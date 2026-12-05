<?php

namespace MakeWP\Site\Plugins;

final class Bedrock
{
  /**
   * Hide Bedrock's "Search engine indexing has been discouraged" notice.
   */
  public static function remove_admin_notice(): void
  {
    add_filter( 'roots/bedrock/disallow_indexing_admin_notice', '__return_false' );
  }
}
