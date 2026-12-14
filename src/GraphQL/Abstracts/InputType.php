<?php
/**
 * Abstract class to make it easy to register Input types to WPGraphQL.
 *
 * @package AxeWP\Common\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Abstracts;

use AxeWP\Common\GraphQL\Interfaces\TypeWithInputFields;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( '\\AxeWP\\Common\\GraphQL\\Abstracts\\InputType' ) ) {

	/**
	 * Class - InputType
	 *
	 * @phpstan-import-type InputFieldConfig from \AxeWP\Common\GraphQL\Interfaces\TypeWithInputFields
	 * @phpstan-import-type BaseTypeConfig from \AxeWP\Common\GraphQL\Abstracts\Type
	 *
	 * @phpstan-type InputTypeConfig array{
	 *   description?: callable(): string,
	 *   eagerlyLoadType?: bool,
	 *   fields: callable(): array<string,InputFieldConfig>,
	 *   isOneOf?: bool,
	 *   parseValue?: callable(array<string,mixed>): mixed,
	 * }
	 *
	 * @phpstan-type InputTypeConfigResult InputTypeConfig&BaseTypeConfig
	 *
	 * @extends \AxeWP\Common\GraphQL\Abstracts\Type<InputTypeConfig>
	 */
	abstract class InputType extends Type implements TypeWithInputFields {
		/**
		 * {@inheritDoc}
		 */
		public function register(): void {
			register_graphql_input_type( static::get_type_name(), $this->get_type_config() );
		}

		/**
		 * {@inheritDoc}
		 *
		 * @return InputTypeConfigResult
		 */
		protected function get_type_config(): array {
			$config           = parent::get_type_config();
			$config['fields'] = $this->get_fields( ... );

			return $config;
		}
	}
}
