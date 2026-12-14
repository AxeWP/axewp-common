<?php
/**
 * Config for integrating the library with the plugin
 *
 * @package AxeWP\Common\Core\Config
 */

declare( strict_types = 1 );

namespace AxeWP\Common\Core;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit; // @codeCoverageIgnore

if ( ! class_exists( '\\AxeWP\\Common\\Core\\Config' ) ) { // @codeCoverageIgnore
	/**
	 * Class - Config
	 */
	class Config {
		/**
		 * The hook prefix for the plugin.
		 */
		private static ?string $hook_prefix;

		/**
		 * Sets the hook prefix for the plugin.
		 *
		 * @param ?string $hook_prefix the hook prefix to use for this plugin.
		 */
		public static function set_hook_prefix( ?string $hook_prefix ): void {
			if ( null === $hook_prefix ) {
				_doing_it_wrong( __METHOD__, 'The hook prefix must be explicitly set. Use \'\' for none.', '0.5.0' );
				return;
			}

			if ( ! empty( self::$hook_prefix ) && $hook_prefix !== self::$hook_prefix ) {
				_doing_it_wrong(
					__METHOD__,
					sprintf( 'The hook prefix is already set to "%s".', esc_html( self::$hook_prefix ) ),
					'0.5.0'
				);
				return;
			}

			self::$hook_prefix = $hook_prefix;
		}

		/**
		 * Gets the hook prefix for the plugin.
		 *
		 * Returns an empty string if the prefix has not been set.
		 */
		public static function hook_prefix(): string {
			if ( ! isset( self::$hook_prefix ) ) {
				_doing_it_wrong( __METHOD__, 'The hook prefix has not been set. Use ::set_hook_prefix() to set it.', '0.1.0' );
				return '';
			}

			return self::$hook_prefix;
		}
	}
}
