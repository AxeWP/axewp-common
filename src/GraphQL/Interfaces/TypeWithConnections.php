<?php
/**
 * Interface for classes that register a GraphQL type with connections to the GraphQL schema.
 *
 * @package AxeWP\Common\GraphQL\Interfaces
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Interfaces;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit; // @codeCoverageIgnore

if ( ! interface_exists( '\\AxeWP\\Common\\GraphQL\\Interfaces\\TypeWithConnections' ) ) { // @codeCoverageIgnore

	/**
	 * Interface - TypeWithConnections
	 *
	 * @phpstan-import-type FieldConfig from \AxeWP\Common\GraphQL\Interfaces\TypeWithFields
	 * @phpstan-import-type FieldAuthConfig from \AxeWP\Common\GraphQL\Interfaces\TypeWithFields
	 * @phpstan-import-type InputFieldConfig from \AxeWP\Common\GraphQL\Interfaces\TypeWithInputFields
	 *
	 * @phpstan-type ConnectionConfigArgs InputFieldConfig
	 *
	 * @phpstan-type ConnectionConfig array{
	 *   toType: string,
	 *   description?: callable(): string,
	 *   deprecationReason?: callable(): string,
	 *   resolve?: callable(mixed, array<string,mixed>, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo): mixed,
	 *   resolveCursor?: callable(mixed, array<string,mixed>, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo): mixed,
	 *   oneToOne?: bool,
	 *   connectionTypeName?: string,
	 *   connectionArgs?: array<string,ConnectionConfigArgs>,
	 *   connectionFields?: array<string,FieldConfig>,
	 *   edgeFields?: array<string,FieldConfig>,
	 *   connectionInterfaces?: string[],
	 *   includeDefaultInterfaces?: bool,
	 *   queryClass?: class-string,
	 *   auth?: FieldAuthConfig,
	 *   isPrivate?: bool,
	 *   allowFieldUnderscores?: bool,
	 *   complexity?: callable(int, array<string,mixed>): int,
	 *   visible?: callable(): bool,
	 *   argsMapper?: callable(array<string,mixed>, \GraphQL\Type\Definition\FieldDefinition, \GraphQL\Language\AST\FieldNode, mixed): mixed,
	 * }
	 */
	interface TypeWithConnections extends GraphQLType {
		/**
		 * Gets the properties for the type.
		 *
		 * @return array<string,ConnectionConfig>
		 */
		public function get_connections(): array;
	}
}
