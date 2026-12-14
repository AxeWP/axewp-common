<?php
/**
 * InterfaceTypeTest file.
 *
 * @package AxeWP\Common\Tests\Integration\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\Tests\Integration\GraphQL\Abstracts;

use AxeWP\Common\Core\Config;
use AxeWP\Common\GraphQL\Abstracts\InterfaceType;
use AxeWP\Common\GraphQL\Interfaces\TypeWithConnections;
use AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;
use AxeWP\Common\GraphQL\Traits\TypeResolverTrait;
use AxeWP\Common\Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Interface type test double.
 */
final class ConcreteInterfaceTypeTestDouble extends InterfaceType {
	/**
	 * @return non-empty-string
	 */
	protected static function type_name(): string {
		return 'TestInterfaceType';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return 'Test interface type';
	}

	/**
	 * @return array<string,array{type:string,description:callable():string}>
	 */
	public function get_fields(): array {
		return [
			'id' => [
				'type'        => 'ID',
				'description' => static fn (): string => 'The ID',
			],
		];
	}
}

/**
 * Resolving interface type test double.
 */
final class ResolvingInterfaceTypeTestDouble extends InterfaceType {
	use TypeResolverTrait;

	/**
	 * @return non-empty-string
	 */
	protected static function type_name(): string {
		return 'ResolvingTestInterface';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return 'Resolving interface';
	}

	/**
	 * @return array<string,array{type:string,description:callable():string}>
	 */
	public function get_fields(): array {
		return [
			'id' => [
				'type'        => 'ID',
				'description' => static fn (): string => 'The ID',
			],
		];
	}

	/**
	 * Resolve the type name from the value.
	 *
	 * @param mixed $value Source value passed to the resolver.
	 */
	protected function get_resolved_type_name( $value ): ?string {
		return is_array( $value ) ? ( $value['type'] ?? null ) : null;
	}
}

/**
 * Interfacing interface type test double.
 */
final class InterfacingInterfaceTypeTestDouble extends InterfaceType implements TypeWithInterfaces {
	/**
	 * @return non-empty-string
	 */
	protected static function type_name(): string {
		return 'InterfacingTestInterface';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return 'Interfacing interface';
	}

	/**
	 * @return array<string,array{type:string,description:callable():string}>
	 */
	public function get_fields(): array {
		return [
			'id' => [
				'type'        => 'ID',
				'description' => static fn (): string => 'The ID',
			],
		];
	}

	/**
	 * @return string[]
	 */
	public function get_interfaces(): array {
		return [ 'Node' ];
	}
}

/**
 * Interface type test double that implements TypeWithConnections.
 */
final class ConnectingInterfaceTypeTestDouble extends InterfaceType implements TypeWithConnections {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ConnectingTestInterface';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return 'Connecting test interface';
	}

	/**
	 * @return array<string,array{type:string,description:callable():string}>
	 */
	public function get_fields(): array {
		return [
			'id' => [
				'type'        => 'ID',
				'description' => static fn (): string => 'The ID',
			],
		];
	}

	/**
	 * @return array<string,array{toType:string,description:callable():string}>
	 */
	public function get_connections(): array {
		return [
			'children' => [
				'toType'      => 'InterfaceChildNode',
				'description' => static fn (): string => 'Child nodes',
			],
		];
	}
}

/**
 * Tests interface type behavior.
 */
#[CoversClass( InterfaceType::class )]
final class InterfaceTypeTest extends TestCase {
	/**
	 * {@inheritDoc}
	 */
	protected function setUp(): void {
		parent::setUp();

		Config::set_hook_prefix( 'test_graphql' );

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
		self::reset_hook_prefix();

		parent::tearDown();
	}

	/**
	 * Test that the interface type is registered with its fields.
	 */
	public function test_interface_type_is_registered_with_fields(): void {
		$instance = new ConcreteInterfaceTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		$query = '
			{
				__type(name: "TestInterfaceType") {
					name
					kind
					fields {
						name
						type {
							name
						}
					}
				}
			}
		';

		$actual = graphql( [ 'query' => $query ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );

		$type = $actual['data']['__type'];

		$this->assertSame( 'TestInterfaceType', $type['name'] );
		$this->assertSame( 'INTERFACE', $type['kind'] );

		$field_names = array_column( $type['fields'], 'name' );
		$this->assertContains( 'id', $field_names );
	}

	/**
	 * Test that interface types aren't loaded eagerly by default.
	 */
	public function test_interface_type_is_not_eagerly_loaded(): void {
		$instance = new ConcreteInterfaceTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		// Nothing references the type, so it's only in the schema's type map if it was loaded eagerly.
		$query = '
			{
				__schema {
					types {
						name
					}
				}
			}
		';

		$actual = graphql( [ 'query' => $query ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );
		$this->assertNotContains( 'TestInterfaceType', array_column( $actual['data']['__schema']['types'], 'name' ) );
	}

	/**
	 * Test that WPGraphQL can call the (protected) trait resolver to resolve the interface to its concrete type.
	 */
	public function test_resolving_interface_type_resolves_to_concrete_type(): void {
		add_action(
			'graphql_register_types',
			static function (): void {
				register_graphql_object_type(
					'ResolvingTestObject',
					[
						'description' => static fn (): string => 'Resolving test object',
						'interfaces'  => [ 'ResolvingTestInterface' ],
						'fields'      => [
							'id' => [
								'type'        => 'ID',
								'description' => static fn (): string => 'The ID',
							],
						],
					]
				);

				register_graphql_field(
					'RootQuery',
					'resolvingTestInterface',
					[
						'type'        => 'ResolvingTestInterface',
						'description' => static fn (): string => 'A value that resolves to a ResolvingTestObject',
						'resolve'     => static fn (): array => [
							'type' => 'ResolvingTestObject',
							'id'   => 'test-id',
						],
					]
				);
			}
		);

		$instance = new ResolvingInterfaceTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		$query = '
			{
				resolvingTestInterface {
					__typename
					id
				}
			}
		';

		$actual = graphql( [ 'query' => $query ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );
		$this->assertSame( 'ResolvingTestObject', $actual['data']['resolvingTestInterface']['__typename'] );
		$this->assertSame( 'test-id', $actual['data']['resolvingTestInterface']['id'] );
	}

	/**
	 * Test that an interface with connections registers the connection field.
	 */
	public function test_interface_type_with_connections_has_connection_field(): void {
		// Register the target type for the connection.
		add_action(
			'graphql_register_types',
			static function (): void {
				register_graphql_object_type(
					'InterfaceChildNode',
					[
						'description' => static fn (): string => 'A child node',
						'fields'      => [
							'id' => [
								'type'        => 'ID',
								'description' => static fn (): string => 'The ID',
							],
						],
					]
				);
			}
		);

		$instance = new ConnectingInterfaceTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		$actual = graphql( [ 'query' => '{ __type(name: "ConnectingTestInterface") { kind fields { name } } }' ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );
		$this->assertSame( 'INTERFACE', $actual['data']['__type']['kind'] );
		$this->assertContains( 'children', array_column( $actual['data']['__type']['fields'], 'name' ) );
	}

	/**
	 * Data provider for interface types that leave a value unresolved.
	 *
	 * @return array<string, array{0:class-string<\AxeWP\Common\GraphQL\Abstracts\InterfaceType>, 1:non-empty-string}>
	 */
	public static function unresolving_interface_types(): array {
		return [
			'default resolve_type()' => [ ConcreteInterfaceTypeTestDouble::class, 'TestInterfaceType' ],
			'TypeResolverTrait'      => [ ResolvingInterfaceTypeTestDouble::class, 'ResolvingTestInterface' ],
		];
	}

	/**
	 * Test that a value the resolver doesn't know is left to WPGraphQL's filter.
	 *
	 * Covers both the base class's default `resolve_type()` and `TypeResolverTrait`'s, which return null for it.
	 *
	 * @param class-string<\AxeWP\Common\GraphQL\Abstracts\InterfaceType> $interface_class The interface type test double.
	 * @param non-empty-string                                            $interface_name  Its GraphQL type name.
	 */
	#[DataProvider( 'unresolving_interface_types' )]
	public function test_unresolved_value_uses_resolve_type_filter( string $interface_class, string $interface_name ): void {
		add_action(
			'graphql_register_types',
			static function () use ( $interface_name ): void {
				register_graphql_object_type(
					'FilterResolvedTestObject',
					[
						'description' => static fn (): string => 'Filter-resolved test object',
						'interfaces'  => [ $interface_name ],
						'fields'      => [
							'id' => [
								'type'        => 'ID',
								'description' => static fn (): string => 'The ID',
							],
						],
					]
				);

				register_graphql_field(
					'RootQuery',
					'testInterface',
					[
						'type'        => $interface_name,
						'description' => static fn (): string => 'A value the filter resolves',
						'resolve'     => static fn (): array => [ 'id' => 'test-id' ],
					]
				);
			}
		);
		add_filter(
			'graphql_interface_resolve_type',
			static fn ( $type ) => $type ?? \WPGraphQL::get_type_registry()->get_type( 'FilterResolvedTestObject' )
		);

		$instance = new $interface_class();
		$instance->init();
		\WPGraphQL::clear_schema();

		$actual = graphql( [ 'query' => '{ testInterface { __typename id } }' ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );
		$this->assertSame( 'FilterResolvedTestObject', $actual['data']['testInterface']['__typename'] );
	}

	/**
	 * Test that an interface implementing other interfaces is registered correctly.
	 */
	public function test_interfacing_interface_type_implements_node(): void {
		$instance = new InterfacingInterfaceTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		$query = '
			{
				__type(name: "InterfacingTestInterface") {
					name
					interfaces {
						name
					}
				}
			}
		';

		$actual = graphql( [ 'query' => $query ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );

		$type            = $actual['data']['__type'];
		$interface_names = array_column( $type['interfaces'], 'name' );

		$this->assertSame( 'InterfacingTestInterface', $type['name'] );
		$this->assertContains( 'Node', $interface_names );
	}
}
