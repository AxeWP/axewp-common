<?php
/**
 * ObjectTypeTest file.
 *
 * @package AxeWP\Common\Tests\Integration\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\Tests\Integration\GraphQL\Abstracts;

use AxeWP\Common\Core\Config;
use AxeWP\Common\GraphQL\Abstracts\ObjectType;
use AxeWP\Common\GraphQL\Interfaces\TypeWithConnections;
use AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;
use AxeWP\Common\Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Object type test double that counts calls to its description and fields.
 */
final class LazyObjectTypeTestDouble extends ObjectType {
	/**
	 * How many times get_description() and get_fields() were called.
	 *
	 * @var array{description:int,fields:int}
	 */
	public static array $calls = [
		'description' => 0,
		'fields'      => 0,
	];

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'LazyTestObjectType';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		++self::$calls['description'];

		return 'Lazy test object type';
	}

	/**
	 * Get fields.
	 *
	 * @return array<string,array{type:string,description:callable():string}>
	 */
	public function get_fields(): array {
		++self::$calls['fields'];

		return [
			'id' => [
				'type'        => 'ID',
				'description' => static fn (): string => 'The ID',
			],
		];
	}
}

/**
 * Concrete test double for ObjectType.
 */
final class ConcreteObjectTypeTestDouble extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'TestObjectType';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return 'Test object type';
	}

	/**
	 * Get fields.
	 *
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
 * Object type test double that implements TypeWithConnections.
 */
final class ConnectingObjectTypeTestDouble extends ObjectType implements TypeWithConnections {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ConnectingTestObjectType';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return 'Connecting test object type';
	}

	/**
	 * Get fields.
	 *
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
	 * Get connections.
	 *
	 * @return array<string,array{toType:string,description:callable():string}>
	 */
	public function get_connections(): array {
		return [
			'children' => [
				'toType'      => 'ChildNode',
				'description' => static fn (): string => 'Child nodes',
			],
		];
	}
}

/**
 * Object type test double that implements TypeWithInterfaces.
 */
final class InterfacingObjectTypeTestDouble extends ObjectType implements TypeWithInterfaces {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'InterfacingTestObjectType';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return 'Interfacing test object type';
	}

	/**
	 * Get fields.
	 *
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
	 * Get interfaces.
	 *
	 * @return string[]
	 */
	public function get_interfaces(): array {
		return [ 'Node' ];
	}
}

/**
 * Class - ObjectTypeTest
 */
#[CoversClass( ObjectType::class )]
class ObjectTypeTest extends TestCase {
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
	 * Test that the object type is registered in the schema with its fields.
	 */
	public function test_object_type_is_registered_with_fields(): void {
		$instance = new ConcreteObjectTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		$query = '
			{
				__type(name: "TestObjectType") {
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

		$this->assertSame( 'TestObjectType', $type['name'] );
		$this->assertSame( 'OBJECT', $type['kind'] );

		$field_names = array_column( $type['fields'], 'name' );
		$this->assertContains( 'id', $field_names );
	}

	/**
	 * Test that the description and fields are only built when the type is used.
	 */
	public function test_object_type_description_and_fields_are_lazy(): void {
		LazyObjectTypeTestDouble::$calls = [
			'description' => 0,
			'fields'      => 0,
		];

		$instance = new LazyObjectTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		$actual = graphql( [ 'query' => '{ __typename }' ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );
		$this->assertSame( 0, LazyObjectTypeTestDouble::$calls['description'], 'The description should not be built for an unrelated query.' );
		$this->assertSame( 0, LazyObjectTypeTestDouble::$calls['fields'], 'The fields should not be built for an unrelated query.' );

		$actual = graphql( [ 'query' => '{ __type(name: "LazyTestObjectType") { description fields { name } } }' ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );
		$this->assertSame( 'Lazy test object type', $actual['data']['__type']['description'] );
		$this->assertContains( 'id', array_column( $actual['data']['__type']['fields'], 'name' ) );
	}

	/**
	 * Test that the object type with connections registers the connection field.
	 */
	public function test_object_type_with_connections_has_connection_field(): void {
		// Register the target type for the connection.
		add_action(
			'graphql_register_types',
			static function (): void {
				register_graphql_object_type(
					'ChildNode',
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

		$instance = new ConnectingObjectTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		$query = '
			{
				__type(name: "ConnectingTestObjectType") {
					name
					kind
					fields {
						name
					}
				}
			}
		';

		$actual = graphql( [ 'query' => $query ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );

		$type        = $actual['data']['__type'];
		$field_names = array_column( $type['fields'], 'name' );

		$this->assertSame( 'ConnectingTestObjectType', $type['name'] );
		$this->assertSame( 'OBJECT', $type['kind'] );
		$this->assertContains( 'children', $field_names );
	}

	/**
	 * Test that the object type with interfaces implements the specified interface.
	 */
	public function test_object_type_with_interfaces_implements_node(): void {
		$instance = new InterfacingObjectTypeTestDouble();
		$instance->init();
		\WPGraphQL::clear_schema();

		$query = '
			{
				__type(name: "InterfacingTestObjectType") {
					name
					kind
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

		$this->assertSame( 'InterfacingTestObjectType', $type['name'] );
		$this->assertContains( 'Node', $interface_names );
	}
}
