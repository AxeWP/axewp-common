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
use GraphQL\Type\Definition\ResolveInfo;
use PHPUnit\Framework\Attributes\CoversClass;
use WPGraphQL\AppContext;

/**
 * Mutation type test double.
 */
final class ConcreteMutationTypeTestDouble extends MutationType {
	/**
	 * How many times get_description() was called.
	 *
	 * @var int
	 */
	public static int $description_calls = 0;

	/**
	 * @return non-empty-string
	 */
	protected static function type_name(): string {
		return 'TestMutation';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		++self::$description_calls;

		return 'Test mutation description';
	}

	/**
	 * @return array<string,array{type:string,description:callable():string}>
	 */
	protected function get_input_fields(): array {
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
	protected function get_output_fields(): array {
		return [
			'result' => [
				'type'        => 'String',
				'description' => static fn (): string => 'Result field',
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array {
		return [ 'result' => 'received:' . $input['input'] ];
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

		ConcreteMutationTypeTestDouble::$description_calls = 0;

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
	 * Verifies the mutation description is only built when it's requested.
	 */
	public function test_mutation_description_is_lazy(): void {
		$actual = graphql( [ 'query' => '{ __typename }' ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );
		$this->assertSame( 0, ConcreteMutationTypeTestDouble::$description_calls, 'The description should not be built for an unrelated query.' );

		$actual = graphql( [ 'query' => '{ __schema { mutationType { fields { name description } } } }' ] );

		$this->assertArrayNotHasKey( 'errors', $actual, 'GraphQL response should not contain errors.' );

		$fields = array_column( $actual['data']['__schema']['mutationType']['fields'], 'description', 'name' );

		$this->assertSame( 'Test mutation description', $fields['testMutation'] );
	}
}
