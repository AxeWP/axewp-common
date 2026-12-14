<?php
/**
 * Abstract class to make it easy to register Fields to an existing type in WPGraphQL.
 *
 * @package AxeWP\Common\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Abstracts;

use AxeWP\Common\GraphQL\Interfaces\GraphQLType;
use AxeWP\Common\GraphQL\Interfaces\TypeWithFields;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( '\\AxeWP\\Common\\GraphQL\\Abstracts\\FieldsType' ) ) {

	/**
	 * Class - FieldsType
	 */
	abstract class FieldsType implements GraphQLType, TypeWithFields {
		/**
		 * Gets the name of the GraphQL type to add the fields to.
		 *
		 * Unlike other types, this is not filtered by default, as it usually refers to an existing type in the GraphQL schema.
		 *
		 * @return non-empty-string
		 */
		abstract public static function get_type_name(): string;

		/**
		 * {@inheritDoc}
		 */
		public function init(): void {
			add_action( 'graphql_register_types', [ $this, 'register' ] );
		}

		/**
		 * Register Fields to the GraphQL Schema.
		 */
		public function register(): void {
			register_graphql_fields( static::get_type_name(), static::get_fields() );
		}
	}
}
