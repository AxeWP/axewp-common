<?php
/**
 * Abstract class to make it easy to register Mutation types to WPGraphQL.
 *
 * @package AxeWP\Common\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Abstracts;

use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( '\\AxeWP\\Common\\GraphQL\\Abstracts\\MutationType' ) ) {

	/**
	 * Class - MutationType
	 *
	 * phpcs:disable SlevomatCodingStandard.Namespaces.FullyQualifiedClassNameInAnnotation -- PHPStan formatting.
	 *
	 * @phpstan-type MutationInputFieldConfig array{
	 *   type:string|array<string,string|array<string,string|array<string,string>>>,
	 *   description:callable():string,
	 *   defaultValue?:string
	 * }
	 *
	 * @phpstan-type MutationOutputFieldConfig array{
	 *   type:string|array<string,string|array<string,string|array<string,string>>>,
	 *   description:callable():string,
	 *   args?:array<string,array{
	 *     type:string|array<string,string|array<string,string|array<string,string>>>,
	 *     description:callable():string,
	 *     defaultValue?:mixed
	 *   }>,
	 *   resolve?:callable,
	 *   deprecationReason?:callable():string
	 * }
	 *
	 * @phpstan-type MutationTypeConfig array{
	 *   description:callable():string,
	 *   eagerlyLoadType:bool,
	 *   inputFields:array<string,MutationInputFieldConfig>,
	 *   outputFields:array<string,MutationOutputFieldConfig>,
	 *   mutateAndGetPayload:callable(array<string,mixed>,\WPGraphQL\AppContext,\GraphQL\Type\Definition\ResolveInfo):array<string,mixed>,
	 * }
	 *
	 * @extends \AxeWP\Common\GraphQL\Abstracts\Type<MutationTypeConfig>
	 *
	 * phpcs:disable SlevomatCodingStandard.Namespaces.FullyQualifiedClassNameInAnnotation
	 */
	abstract class MutationType extends Type {
		/**
		 * Gets the input fields for the mutation.
		 *
		 * @return array<string,MutationInputFieldConfig>
		 */
		abstract protected function get_input_fields(): array;

		/**
		 * Gets the fields for the type.
		 *
		 * @return array<string,MutationOutputFieldConfig>
		 */
		abstract protected function get_output_fields(): array;

		/**
		 * Resolves the mutation: modifies the data and returns the payload for the output fields.
		 *
		 * @param array<string,mixed>                  $input   The mutation input.
		 * @param \WPGraphQL\AppContext                $context The AppContext passed down the resolve tree.
		 * @param \GraphQL\Type\Definition\ResolveInfo $info    The ResolveInfo passed down the resolve tree.
		 *
		 * @return array<string,mixed> The payload.
		 */
		abstract protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array;

		/**
		 * Register mutations to the GraphQL Schema.
		 */
		public function register(): void {
			register_graphql_mutation( static::get_type_name(), $this->get_type_config() );
		}

		/**
		 * {@inheritDoc}
		 *
		 * @return MutationTypeConfig
		 */
		protected function get_type_config(): array {
			$config                        = parent::get_type_config();
			$config['inputFields']         = $this->get_input_fields();
			$config['outputFields']        = $this->get_output_fields();
			$config['mutateAndGetPayload'] = $this->mutate_and_get_payload( ... );

			return $config;
		}

		/**
		 * {@inheritDoc}
		 *
		 * WPGraphQL doesn't lazy-load mutations and ignores `eagerlyLoadType` for them, so this can't be overridden.
		 */
		final protected function should_load_eagerly(): bool {
			return false;
		}
	}
}
