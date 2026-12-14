<?php
/**
 * Abstract class to make it easy to register Union types to WPGraphQL.
 *
 * @package AxeWP\Common\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Abstracts;

use AxeWP\Common\GraphQL\Traits\TypeResolverTrait;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( UnionType::class ) ) {

	/**
	 * Class - UnionType
	 *
	 * @phpstan-import-type BaseTypeConfig from \AxeWP\Common\GraphQL\Abstracts\Type
	 * @phpstan-import-type TypeDef from \WPGraphQL\Registry\TypeRegistry
	 *
	 * @phpstan-type UnionTypeConfig array{
	 *   description?: callable(): string,
	 *   eagerlyLoadType?: bool,
	 *   typeNames: string[],
	 *   resolveType?: callable(mixed, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo): ?TypeDef,
	 *   resolveValue?: callable(mixed, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo): mixed,
	 * }
	 *
	 * @phpstan-type UnionTypeConfigResult UnionTypeConfig&BaseTypeConfig&array{resolveType: callable(mixed, \WPGraphQL\AppContext, \GraphQL\Type\Definition\ResolveInfo): ?TypeDef}
	 *
	 * @extends \AxeWP\Common\GraphQL\Abstracts\Type<UnionTypeConfig>
	 */
	abstract class UnionType extends Type {
		use TypeResolverTrait;

		/**
		 * Gets the array of possible GraphQL types that can be resolved to.
		 *
		 * @return string[]
		 */
		abstract protected function get_possible_types(): array;

		/**
		 * {@inheritDoc}
		 */
		public function register(): void {
			register_graphql_union_type( static::get_type_name(), $this->get_type_config() );
		}

		/**
		 * {@inheritDoc}
		 *
		 * @return UnionTypeConfigResult
		 */
		protected function get_type_config(): array {
			$config              = parent::get_type_config();
			$config['typeNames'] = $this->get_possible_types();

			$config['resolveType'] = $this->resolve_type( ... );

			return $config;
		}
	}
}
