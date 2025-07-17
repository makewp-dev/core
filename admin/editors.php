<?php
/**
 * Disable file edits
 */
add_action( 'init', function(){
  // Disallow theme and plugin editing via WP Admin IDE in all environments
  if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) define( 'DISALLOW_FILE_EDIT', true );

  // If local, develop, or development env..
  // (must account for production envs that don't define WP_ENVIRONMENT_TYPE)
  if ( ! in_array( wp_get_environment_type(), ['local','develop','development'] ) )
    // Disallow ALL filesystem modifications.
    // Includes core, theme, and plugins update and install via WP Admin
    if ( ! defined( 'DISALLOW_FILE_MODS' ) ) define( 'DISALLOW_FILE_MODS', true );
} );
