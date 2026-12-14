<?php
/**
 * MutationTypeTest file.
 *
 * @package AxeWP\Common\Tests\Integration\GraphQL\Abstracts
 */

declare( strict_types = 1 );

namespace AxeWP\Common\Tests\Integration\GraphQL\Abstracts;

use AxeWP\Common\Core\Config;
use AxeWP\Common\GraphQL\Abstracts\MutationType;
use AxeWP\Common\Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Mutation type test double.
 */
final class ConcreteMutationTypeTestDouble extends MutationType {
	/**
	 * @return non-empty-string
	 */
	protected static function type_name(): string {
		return 'TestMutation';
	}

	/**
	 * @return array<string,array{type:string,description:callable():string}>
	 */
	protected static function get_input_fields(): array {
		return [
			'input' => [
				'type'        => 'String',
				'description' => static fn (): string => 'Input field',
			],
		];
	}

	/**
	 * @return array<string,array{type:string,description:callable():string}>
	 */
	protected static function get_output_fields(): array {
		return [
			'result' => [
				'type'        => 'String',
				'description' => static fn (): string => 'Result field',
			],
		];
	}

	/**
	 * @return callable(array{input:string}):array{result:string}
	 */
	protected static function mutate_and_get_payload(): callable {
		return static fn ( array $input ): array => [ 'result' => 'received:' . $input['input'] ];
	}
}

/**
 * Tests mutation type behavior.
 */
#[CoversClass( MutationType::class )]
final class MutationTypeTest extends TestCase {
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

		$instance = new ConcreteMutationTypeTestDouble();
		$instance->init();

		\WPGraphQL::clear_schema();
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
	 * Verifies the mutation is registered and can be executed via GraphQL.
	 */
	public function test_mutation_is_registered_and_executable(): void {
		$query = '
			mutation TestMutation($input: TestMutationInput!) {
				testMutation(input: $input) {
					result
				}
			}
		';

		$actual = graphql(
			[
				'query'     => $query,
				'variables' => [
					'input' => [
						'input' => 'hello',
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );
		$this->assertSame( 'received:hello', $actual['data']['testMutation']['result'] );
	}

	/**
	 * Verifies a mutation without a description gets WPGraphQL's default one.
	 */
	public function test_mutation_without_description_gets_default_description(): void {
		$actual = graphql( [ 'query' => '{ __schema { mutationType { fields { name description } } } }' ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );

		$fields = array_column( $actual['data']['__schema']['mutationType']['fields'], 'description', 'name' );

		$this->assertSame( 'The TestMutation mutation', $fields['testMutation'] );
	}
}
