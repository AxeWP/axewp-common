<?php
/**
 * Abstract class to make it easy to register Object types to WPGraphQL.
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

if ( ! class_exists( '\\AxeWP\\Common\\GraphQL\\Abstracts\\ObjectType' ) ) {

	/**
	 * Class - ObjectType
	 *
	 * @phpstan-import-type FieldConfig from \AxeWP\Common\GraphQL\Interfaces\TypeWithFields
	 * @phpstan-import-type ConnectionConfig from \AxeWP\Common\GraphQL\Interfaces\TypeWithConnections
	 * @phpstan-import-type BaseTypeConfig from \AxeWP\Common\GraphQL\Abstracts\Type
	 *
	 * @phpstan-type ObjectTypeConfig array{
	 *   description?: callable(): string,
	 *   eagerlyLoadType?: bool,
	 *   fields: callable(): array<string,FieldConfig>,
	 *   interfaces?: string[],
	 *   connections?: array<string,ConnectionConfig>,
	 *   model?: class-string,
	 *   isTypeOf?: callable(mixed, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo): (bool|\GraphQL\Deferred|null),
	 *   resolveField?: callable(mixed, array<string,mixed>, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo): mixed,
	 *   argsMapper?: callable(array<string,mixed>, \GraphQL\Type\Definition\FieldDefinition, \GraphQL\Language\AST\FieldNode, mixed): mixed,
	 * }
	 *
	 * @phpstan-type ObjectTypeConfigResult ObjectTypeConfig&BaseTypeConfig
	 *
	 * @extends \AxeWP\Common\GraphQL\Abstracts\Type<ObjectTypeConfig>
	 */
	abstract class ObjectType extends Type implements TypeWithFields {
		/**
		 * {@inheritDoc}
		 */
		public function register(): void {
			register_graphql_object_type( static::get_type_name(), $this->get_type_config() );
		}

		/**
		 * {@inheritDoc}
		 *
		 * @return ObjectTypeConfigResult
		 */
		protected function get_type_config(): array {
			$config = parent::get_type_config();

			$config['fields'] = $this->get_fields( ... );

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
