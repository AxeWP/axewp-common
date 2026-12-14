<?php
/**
 * ConfigTest file.
 *
 * @package AxeWP\Common\Tests\Integration\Core
 */

declare( strict_types = 1 );

namespace AxeWP\Common\Tests\Integration\Core;

use AxeWP\Common\Core\Config;
use AxeWP\Common\Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Class - ConfigTest
 */
#[CoversClass( Config::class )]
class ConfigTest extends TestCase {
	/**
	 * {@inheritDoc}
	 */
	protected function setUp(): void {
		parent::setUp();

		self::reset_hook_prefix();
	}

	/**
	 * {@inheritDoc}
	 */
	protected function tearDown(): void {
		self::reset_hook_prefix();

		parent::tearDown();
	}

	/**
	 * Test that the hook prefix roundtrips.
	 */
	public function test_set_hook_prefix_and_hook_prefix_roundtrip(): void {
		Config::set_hook_prefix( 'my_plugin' );

		$this->assertSame( 'my_plugin', Config::hook_prefix() );
	}

	/**
	 * Test that an empty hook prefix logs incorrect usage.
	 */
	public function test_hook_prefix_logs_doing_it_wrong_when_empty(): void {
		$this->setExpectedIncorrectUsage( Config::class . '::hook_prefix' );

		$this->assertSame( '', Config::hook_prefix() );

		// Ensure it can be overridden.
		Config::set_hook_prefix( 'overridden_prefix' );

		$this->assertSame( 'overridden_prefix', Config::hook_prefix() );
	}

	/**
	 * Test that hook prefix can be set to an empty string.
	 */
	public function test_set_hook_prefix_allows_empty_string(): void {
		Config::set_hook_prefix( '' );

		$this->assertSame( '', Config::hook_prefix() );
	}

	/**
	 * Test that an empty string hook prefix counts as set and can't be changed.
	 */
	public function test_set_hook_prefix_keeps_empty_string_prefix(): void {
		$this->setExpectedIncorrectUsage( Config::class . '::set_hook_prefix' );

		Config::set_hook_prefix( '' );
		Config::set_hook_prefix( 'other_plugin' );

		$this->assertSame( '', Config::hook_prefix() );
	}

	/**
	 * Test that a different hook prefix logs incorrect usage and keeps the first one.
	 */
	public function test_set_hook_prefix_keeps_first_prefix(): void {
		$this->setExpectedIncorrectUsage( Config::class . '::set_hook_prefix' );

		Config::set_hook_prefix( 'my_plugin' );
		Config::set_hook_prefix( 'other_plugin' );

		$this->assertSame( 'my_plugin', Config::hook_prefix() );
	}

	/**
	 * Test that setting the same hook prefix again is a no-op.
	 */
	public function test_set_hook_prefix_allows_same_prefix(): void {
		Config::set_hook_prefix( 'my_plugin' );
		Config::set_hook_prefix( 'my_plugin' );

		$this->assertSame( 'my_plugin', Config::hook_prefix() );
	}
}
