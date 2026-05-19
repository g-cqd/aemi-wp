<?php
/**
 * Unit tests for aemi_ensure_https() — verifies the S-12 fix that replaced
 * a lossy preg_replace with set_url_scheme().
 */

declare(strict_types=1);

namespace Aemi\Tests\Unit;

use Aemi\Tests\TestCase;
use Brain\Monkey\Functions;

final class EnsureHttpsTest extends TestCase {

	public function test_returns_input_unchanged_when_ssl_is_inactive(): void {
		Functions\when( 'is_ssl' )->justReturn( false );
		Functions\when( 'set_url_scheme' )->returnArg();

		$this->assertSame(
			'http://example.com',
			aemi_ensure_https( 'http://example.com' )
		);
	}

	public function test_promotes_scheme_to_https_when_ssl_is_active(): void {
		Functions\when( 'is_ssl' )->justReturn( true );
		Functions\expect( 'set_url_scheme' )
			->once()
			->with( 'http://example.com', 'https' )
			->andReturn( 'https://example.com' );

		$this->assertSame(
			'https://example.com',
			aemi_ensure_https( 'http://example.com' )
		);
	}

	public function test_does_not_corrupt_strings_with_embedded_http_substring(): void {
		// Regression for the pre-P3a bug:
		//   preg_replace('/http\:/', '', $string)
		// would have eaten the literal "http:" in any querystring argument.
		Functions\when( 'is_ssl' )->justReturn( true );
		Functions\when( 'set_url_scheme' )->returnArg();

		$url = 'https://cdn.example.com/file?ref=http://other.example.com';

		// set_url_scheme passthrough — assert that aemi_ensure_https
		// delegates without mangling the input.
		$this->assertSame( $url, aemi_ensure_https( $url ) );
	}
}
