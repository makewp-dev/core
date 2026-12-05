<?php
/**
 * Site class.
 *
 * @package MakeWP
 */

namespace MakeWP\Site;

/**
 * Public site behavior.
 */
final class Site {

	/**
	 * Stop WordPress from redirecting a 404 to a guessed URL.
	 *
	 * @see https://developer.wordpress.org/reference/hooks/do_redirect_guess_404_permalink/
	 */
	public static function no_redirect_guess(): void {
		add_filter( 'do_redirect_guess_404_permalink', '__return_false' );
	}
}
