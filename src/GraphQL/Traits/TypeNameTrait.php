<?php
/**
 * Trait for getting Type Names.
 *
 * @package AxeWP\Common\GraphQL\Traits
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Traits;

use AxeWP\Common\Core\Config;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! trait_exists( '\\AxeWP\\Common\\GraphQL\\Traits\\TypeNameTrait' ) ) {

	/**
	 * Trait - TypeNameTrait
	 */
	trait TypeNameTrait {
		/**
		 * Defines the GraphQL type name registered in WPGraphQL.
		 *
		 * @return non-empty-string The GraphQL type name.
		 */
		abstract protected static function type_name(): string;

		/**
		 * Gets the GraphQL type name.
		 *
		 * @return non-empty-string The GraphQL type name.
		 */
		final public static function get_type_name(): string {
			return static::prefix_type_name( static::type_name() );
		}

		/**
		 * Applies the type prefix filter to a GraphQL type name.
		 *
		 * Use it for type names that don't come from `type_name()`, e.g. when one class registers a type per variant.
		 *
		 * @param non-empty-string $type_name The unprefixed GraphQL type name.
		 *
		 * @return non-empty-string The prefixed GraphQL type name.
		 */
		final protected static function prefix_type_name( string $type_name ): string {
			$hook_prefix = Config::hook_prefix();

			/**
			 * Filter the GraphQL type name.
			 *
			 * Useful for adding a namespace or preventing plugin conflicts.
			 *
			 * @param string $prefix the prefix for the type.
			 * @param string $type the GraphQL type name.
			 */
			return apply_filters( $hook_prefix . '_type_prefix', '', $type_name ) . $type_name; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		}
	}
}
