<?php
/**
 * Interface for classes that register a GraphQL type with fields to the GraphQL schema.
 *
 * @package AxeWP\Common\GraphQL\Interfaces
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Interfaces;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit; // @codeCoverageIgnore

if ( ! interface_exists( '\\AxeWP\\Common\\GraphQL\\Interfaces\\TypeWithFields' ) ) { // @codeCoverageIgnore

	/**
	 * Interface - TypeWithFields.
	 *
	 * @phpstan-type FieldType string|array<'list_of'|'non_null',string|array<'list_of'|'non_null',string|array<'list_of'|'non_null',string>>>
	 *
	 * @phpstan-type FieldConfigArgs array{
	 *   type: FieldType,
	 *   description?: callable(): string,
	 *   defaultValue?: mixed,
	 *   deprecationReason?: callable(): string,
	 * }
	 *
	 * @phpstan-type FieldAuthConfig array{
	 *   callback?: callable(\GraphQL\Type\Definition\FieldDefinition, string, mixed, array<string,mixed>, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo, ?callable): bool,
	 *   allowedCaps?: string[],
	 *   allowedRoles?: string[],
	 *   errorMessage?: string,
	 * }
	 *
	 * @phpstan-type FieldConfig array{
	 *   type: FieldType,
	 *   description?: callable(): string,
	 *   args?: array<string,FieldConfigArgs>,
	 *   resolve?: callable(mixed, array<string,mixed>, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo): mixed,
	 *   deprecationReason?: callable(): string,
	 *   auth?: FieldAuthConfig,
	 *   isPrivate?: bool,
	 *   allowFieldUnderscores?: bool,
	 *   complexity?: callable(int, array<string,mixed>): int,
	 *   visible?: callable(): bool,
	 *   argsMapper?: callable(array<string,mixed>, \GraphQL\Type\Definition\FieldDefinition, \GraphQL\Language\AST\FieldNode, mixed): mixed,
	 *   isPreviewable?: bool,
	 *   previewResolve?: callable(mixed, array<string,mixed>, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo, array<string,mixed>): mixed,
	 * }
	 */
	interface TypeWithFields extends GraphQLType {
		/**
		 * Gets the fields for the type.
		 *
		 * @return array<string,FieldConfig>
		 */
		public function get_fields(): array;
	}
}
