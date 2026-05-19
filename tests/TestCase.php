<?php
/**
 * Shared TestCase that wires Brain\Monkey set-up/tear-down.
 */

declare(strict_types=1);

namespace Aemi\Tests;

use Brain\Monkey;
use Yoast\PHPUnitPolyfills\TestCases\TestCase as PolyTestCase;

abstract class TestCase extends PolyTestCase {

	protected function set_up(): void {
		parent::set_up();
		Monkey\setUp();
	}

	protected function tear_down(): void {
		Monkey\tearDown();
		parent::tear_down();
	}
}
