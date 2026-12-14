<?php
/**
 * ConnectionTypeTest file.
 *
 * @package AxeWP\Common\Tests\Integration\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\Tests\Integration\GraphQL\Abstracts;

use AxeWP\Common\GraphQL\Abstracts\ConnectionType;
use AxeWP\Common\Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Connection type test double that registers a connection with a filtered subset of its args.
 */
final class ConcreteConnectionTypeTestDouble extends ConnectionType {
	/**
	 * @return array<string,array{type:string,description:callable():string}>
	 */
	protected static function connection_args(): array {
		return [
			'includedArg' => [
				'type'        => 'String',
				'description' => static fn (): string => 'An included arg',
			],
			'excludedArg' => [
				'type'        => 'String',
				'description' => static fn (): string => 'An excluded arg',
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		register_graphql_connection(
			[
				'fromType'       => 'RootQuery',
				'toType'         => 'Post',
				'fromFieldName'  => 'testConnection',
				'resolve'        => static fn () => null,
				'connectionArgs' => self::get_connection_args( [ 'includedArg' ] ),
			]
		);
	}
}

/**
 * Tests connection type behavior.
 */
#[CoversClass( ConnectionType::class )]
final class ConnectionTypeTest extends TestCase {
	/**
	 * {@inheritDoc}
	 */
	protected function setUp(): void {
		parent::setUp();

		// Enable public introspection for schema queries.
		$settings                                 = get_option( 'graphql_general_settings', [] );
		$settings['public_introspection_enabled'] = 'on';
		update_option( 'graphql_general_settings', $settings );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function tearDown(): void {
		\WPGraphQL::clear_schema();

		parent::tearDown();
	}

	/**
	 * Verifies the connection is registered and only exposes the filtered args.
	 */
	public function test_connection_is_registered_with_filtered_args(): void {
		$instance = new ConcreteConnectionTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		$query = '
			{
				__type(name: "RootQuery") {
					fields {
						name
						args {
							name
							type {
								inputFields {
									name
								}
							}
						}
					}
				}
				edge: __type(name: "RootQueryToTestConnectionConnectionEdge") {
					fields {
						name
						type {
							ofType {
								name
							}
						}
					}
				}
			}
		';

		$actual = graphql( [ 'query' => $query ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );

		$fields           = array_column( $actual['data']['__type']['fields'], null, 'name' );
		$connection_field = $fields['testConnection'] ?? null;

		$this->assertNotNull( $connection_field, 'testConnection field should exist on RootQuery.' );

		$edge_fields = array_column( $actual['data']['edge']['fields'], null, 'name' );
		$this->assertSame( 'Post', $edge_fields['node']['type']['ofType']['name'] );

		// WPGraphQL wraps custom connection args inside a 'where' input field.
		$args      = array_column( $connection_field['args'], null, 'name' );
		$where_arg = $args['where'] ?? null;

		$this->assertNotNull( $where_arg, 'testConnection should have a where argument.' );

		$where_field_names = array_column( $where_arg['type']['inputFields'], 'name' );
		$this->assertContains( 'includedArg', $where_field_names );
		$this->assertNotContains( 'excludedArg', $where_field_names );
	}

	/**
	 * Verifies other classes can read a subset of the connection args.
	 */
	public function test_get_connection_args_is_public(): void {
		$this->assertSame( [ 'includedArg' ], array_keys( ConcreteConnectionTypeTestDouble::get_connection_args( [ 'includedArg' ] ) ) );
	}

	/**
	 * Data provider for filters that don't filter.
	 *
	 * @return array<string, array{0:?string[]}>
	 */
	public static function unfiltered_args(): array {
		return [
			'null'        => [ null ],
			'empty array' => [ [] ],
		];
	}

	/**
	 * Verifies that without a filter, every connection arg is returned.
	 *
	 * An empty array counts as no filter, so it returns every arg rather than none.
	 *
	 * @param ?string[] $filter_by The filter passed to get_connection_args().
	 */
	#[DataProvider( 'unfiltered_args' )]
	public function test_get_connection_args_without_filter_returns_all_args( ?array $filter_by ): void {
		$this->assertSame( [ 'includedArg', 'excludedArg' ], array_keys( ConcreteConnectionTypeTestDouble::get_connection_args( $filter_by ) ) );
	}

	/**
	 * Verifies an unknown arg is skipped and flagged, instead of passing a null config to WPGraphQL.
	 */
	public function test_get_connection_args_skips_unknown_args(): void {
		$this->setExpectedIncorrectUsage( ConnectionType::class . '::get_connection_args' );

		$this->assertSame( [ 'includedArg' ], array_keys( ConcreteConnectionTypeTestDouble::get_connection_args( [ 'includedArg', 'missingArg' ] ) ) );
	}
}
