<?php
/**
 * Unit tests for aemi_get_meta_desc() — regression for C-B1 (the missing
 * `break;` after the archive case that caused fall-through into the
 * search-query branch).
 */

declare(strict_types=1);

namespace Aemi\Tests\Unit;

use Aemi\Tests\TestCase;
use Brain\Monkey\Functions;
use stdClass;

final class GetMetaDescTest extends TestCase {

	protected function set_up(): void {
		parent::set_up();
		Functions\when( '__' )->returnArg();
		Functions\when( 'esc_html' )->returnArg();
		Functions\when( 'wp_strip_all_tags' )->returnArg();
		Functions\when( 'wp_trim_words' )->alias( fn( $text, $max ) => $text );
		Functions\when( 'apply_filters' )->returnArg( 1 );
		Functions\when( 'is_archive' )->justReturn( false );
		Functions\when( 'is_search' )->justReturn( false );
		Functions\when( 'is_404' )->justReturn( false );
		Functions\when( 'is_home' )->justReturn( false );
		Functions\when( 'is_front_page' )->justReturn( false );
		Functions\when( 'have_posts' )->justReturn( true );
		Functions\when( 'get_search_query' )->justReturn( '' );
		Functions\when( 'aemi_is_enabled' )->justReturn( false );
		Functions\when( 'get_post_meta' )->justReturn( '' );
		Functions\when( 'get_bloginfo' )->justReturn( 'A description' );
		Functions\when( 'get_theme_mod' )->alias( fn( $key, $default = '' ) => $default );
	}

	public function test_404_returns_static_description(): void {
		Functions\when( 'is_404' )->justReturn( true );

		$post = new stdClass();
		$result = aemi_get_meta_desc( $post );

		$this->assertSame(
			'The page you are looking for is no longer available or never existed.',
			$result
		);
	}

	public function test_archive_uses_archive_description_not_search_query(): void {
		// Regression: B1 caused this branch to fall through into is_search
		// and produce "Here are the search results for..." on every archive.
		Functions\when( 'is_archive' )->justReturn( true );
		Functions\when( 'get_the_archive_description' )->justReturn( 'Archive copy.' );

		$post = new stdClass();
		$result = aemi_get_meta_desc( $post );

		$this->assertSame( 'Archive copy.', $result );
	}

	public function test_search_with_query_returns_results_phrase(): void {
		Functions\when( 'is_search' )->justReturn( true );
		Functions\when( 'get_search_query' )->justReturn( 'wordpress' );

		$post = new stdClass();
		$result = aemi_get_meta_desc( $post );

		$this->assertStringContainsString( 'Here are the search results for', $result );
		$this->assertStringContainsString( 'wordpress', $result );
	}

	public function test_search_with_no_query_returns_imprecise_message(): void {
		Functions\when( 'is_search' )->justReturn( true );
		Functions\when( 'get_search_query' )->justReturn( '' );

		$post = new stdClass();
		$result = aemi_get_meta_desc( $post );

		$this->assertStringContainsString(
			'The search is not precise enough',
			$result
		);
	}

	public function test_home_returns_theme_mod_or_bloginfo(): void {
		Functions\when( 'is_home' )->justReturn( true );
		Functions\when( 'is_front_page' )->justReturn( true );

		$post = new stdClass();
		$result = aemi_get_meta_desc( $post );

		$this->assertSame( 'A description', $result );
	}
}
