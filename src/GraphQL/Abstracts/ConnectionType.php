<?php
/**
 * Abstract class to make it easy to register Connection types to WPGraphQL.
 *
 * @package AxeWP\Common\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\GraphQL\Abstracts;

use AxeWP\Common\GraphQL\Interfaces\GraphQLType;

// Bail if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( '\\AxeWP\\Common\\GraphQL\\Abstracts\\ConnectionType' ) ) {

	/**
	 * Class - ConnectionType
	 *
	 * phpcs:disable SlevomatCodingStandard.Namespaces.FullyQualifiedClassNameInAnnotation -- PHPStan formatting.
	 *
	 * @phpstan-type ConnectionArgsConfig array{
	 *  type: string|array<string,string|array<string,string|array<string,string>>>,
	 *  description: callable():string,
	 *  defaultValue?: mixed
	 * }
	 *
	 * @phpstan-type ConnectionFieldConfig array{
	 *   type: string|array<string,string | array<string,string>>,
	 *   description: callable():string,
	 *   args?: array<string,ConnectionArgsConfig>,
	 *   resolve?: callable,
	 *   deprecationReason?: callable():string,
	 * }
	 *
	 * @phpstan-type ConnectionConfig array{
	 *   fromType: string,
	 *   fromFieldName: string,
	 *   resolve: callable,
	 *   oneToOne?: bool,
	 *   toType?: string,
	 *   connectionArgs?: array<string,ConnectionArgsConfig>,
	 *   connectionFields?: array<string,ConnectionFieldConfig>,
	 * }
	 *
	 * phpcs:enable SlevomatCodingStandard.Namespaces.FullyQualifiedClassNameInAnnotation
	 */
	abstract class ConnectionType implements GraphQLType {
		/**
		 * {@inheritDoc}
		 */
		public function init(): void {
			add_action( 'graphql_register_types', [ $this, 'register' ] );
		}

		/**
		 * Defines all possible connection args for the GraphQL type.
		 *
		 * @return array<string,ConnectionArgsConfig>
		 */
		abstract protected static function connection_args(): array;

		/**
		 * Returns a filtered array of connection args.
		 *
		 * @param ?non-falsy-string[] $filter_by an array of specific connections to return.
		 *
		 * @return array<string,ConnectionArgsConfig>
		 */
		final public static function get_connection_args( ?array $filter_by = null ): array {
			$connection_args = static::connection_args();

			if ( empty( $filter_by ) ) {
				return $connection_args;
			}

			$filtered_args = [];
			foreach ( $filter_by as $filter ) {
				if ( ! isset( $connection_args[ $filter ] ) ) {
					_doing_it_wrong(
						__METHOD__,
						sprintf( '%1$s has no connection arg named "%2$s".', esc_html( static::class ), esc_html( $filter ) ),
						'0.5.0'
					);
					continue;
				}

				$filtered_args[ $filter ] = $connection_args[ $filter ];
			}

			return $filtered_args;
		}
	}
}
