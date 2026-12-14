<?php
/**
 * Abstract class to make it easy to register Enum types to WPGraphQL.
 *
 * @package AxeWP\Common\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Abstracts;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( '\\AxeWP\\Common\\GraphQL\\Abstracts\\EnumType' ) ) {

	/**
	 * Class - EnumType
	 *
	 * @phpstan-import-type BaseTypeConfig from \AxeWP\Common\GraphQL\Abstracts\Type
	 *
	 * @phpstan-type EnumValueConfig array{
	 *   value?: mixed,
	 *   description?: callable(): string,
	 *   deprecationReason?: callable(): string,
	 * }
	 *
	 * @phpstan-type EnumTypeConfig array{
	 *   description?: callable(): string,
	 *   eagerlyLoadType?: bool,
	 *   values: array<string,EnumValueConfig>,
	 * }
	 *
	 * @phpstan-type EnumTypeConfigResult EnumTypeConfig&BaseTypeConfig
	 *
	 * @extends \AxeWP\Common\GraphQL\Abstracts\Type<EnumTypeConfig>
	 */
	abstract class EnumType extends Type {
		/**
		 * Gets the Enum values configuration array.
		 *
		 * @return array<string,EnumValueConfig>
		 */
		abstract protected function get_values(): array;

		/**
		 * {@inheritDoc}
		 */
		public function register(): void {
			register_graphql_enum_type( static::get_type_name(), $this->get_type_config() );
		}

		/**
		 * {@inheritDoc}
		 *
		 * @return EnumTypeConfigResult
		 */
		protected function get_type_config(): array {
			$config = parent::get_type_config();

			$config['values'] = $this->get_values();

			return $config;
		}
	}
}
