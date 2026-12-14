<?php
/**
 * Abstract class to make it easy to register Interface types to WPGraphQL.
 *
 * @package AxeWP\Common\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Abstracts;

use AxeWP\Common\GraphQL\Interfaces\TypeWithConnections;
use AxeWP\Common\GraphQL\Interfaces\TypeWithFields;
use AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( '\\AxeWP\\Common\\GraphQL\\Abstracts\\InterfaceType' ) ) {

	/**
	 * Class - InterfaceType
	 *
	 * phpcs:disable SlevomatCodingStandard.Namespaces.FullyQualifiedClassNameInAnnotation -- PHPStan formatting.
	 *
	 * @phpstan-import-type FieldConfig from \AxeWP\Common\GraphQL\Interfaces\TypeWithFields
	 * @phpstan-import-type ConnectionConfig from \AxeWP\Common\GraphQL\Interfaces\TypeWithConnections
	 *
	 * @phpstan-type InterfaceTypeConfig array{
	 *  description:callable():string,
	 *  eagerlyLoadType: bool,
	 *  fields: callable():array<string,FieldConfig>,
	 *  connections?: array<string,ConnectionConfig>,
	 *  resolveType: callable,
	 *  interfaces?: string[],
	 * }
	 *
	 * @extends \AxeWP\Common\GraphQL\Abstracts\Type<InterfaceTypeConfig>
	 *
	 * phpcs:enable SlevomatCodingStandard.Namespaces.FullyQualifiedClassNameInAnnotation
	 */
	abstract class InterfaceType extends Type implements TypeWithFields {
		/**
		 * {@inheritDoc}
		 */
		public function register(): void {
			register_graphql_interface_type( static::get_type_name(), $this->get_type_config() );
		}

		/**
		 * Resolves a value to the concrete GraphQL type that implements the interface.
		 *
		 * Override it, e.g. with `TypeResolverTrait`, to resolve the type yourself. Returning null is the same as registering the interface without a `resolveType`.
		 *
		 * @param mixed $value The value from the resolver of the parent field.
		 *
		 * @return mixed The resolved GraphQL type, or null.
		 */
		protected function resolve_type( $value ) {
			return null;
		}

		/**
		 * {@inheritDoc}
		 */
		protected function get_type_config(): array {
			$config                = parent::get_type_config();
			$config['fields']      = $this->get_fields( ... );
			$config['resolveType'] = $this->resolve_type( ... );

			if ( $this instanceof TypeWithConnections ) {
				$config['connections'] = $this->get_connections();
			}

			if ( $this instanceof TypeWithInterfaces ) {
				$config['interfaces'] = $this->get_interfaces();
			}

			return $config;
		}
	}
}
