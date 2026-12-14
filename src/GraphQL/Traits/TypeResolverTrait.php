<?php
/**
 * Trait for getting possible resolve types.
 *
 * @package AxeWP\Common\GraphQL\Traits
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Traits;

use WPGraphQL;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! trait_exists( TypeResolverTrait::class ) ) {

	/**
	 * Trait - TypeResolverTrait
	 *
	 * @phpstan-import-type TypeDef from \WPGraphQL\Registry\TypeRegistry
	 */
	trait TypeResolverTrait {
		/**
		 * Gets the name of the GraphQL type the value resolves to.
		 *
		 * @param mixed $value The value from the resolver of the parent field.
		 *
		 * @return ?string The type name, or null to leave the value to WPGraphQL's `graphql_{interface|union}_resolve_type` filters.
		 */
		abstract protected function get_resolved_type_name( $value ): ?string;

		/**
		 * The type resolver function used in the `resolveType` callback of the GraphQL type.
		 *
		 * @param mixed $value The value from the resolver of the parent field.
		 *
		 * @return ?TypeDef The type, or null if `get_resolved_type_name()` returned no name.
		 * @throws \UnexpectedValueException If the name isn't a registered type.
		 */
		protected function resolve_type( $value ): (\GraphQL\Type\Definition\Type&\GraphQL\Type\Definition\NamedType)|null {
			$type_name = $this->get_resolved_type_name( $value );

			if ( empty( $type_name ) ) {
				return null;
			}

			$type = WPGraphQL::get_type_registry()->get_type( $type_name );

			if ( null === $type ) {
				throw new \UnexpectedValueException(
					sprintf( '%1$s resolved the type name "%2$s", which is not registered in the GraphQL schema.', static::class, $type_name )
				);
			}

			return $type;
		}
	}
}
