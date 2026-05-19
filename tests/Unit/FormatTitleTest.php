<?php
/**
 * Unit tests for aemi_format_title().
 */

declare(strict_types=1);

namespace Aemi\Tests\Unit;

use Aemi\Tests\TestCase;
use Brain\Monkey\Functions;

final class FormatTitleTest extends TestCase {

	protected function set_up(): void {
		parent::set_up();
		Functions\when( 'esc_html' )->returnArg();
		Functions\when( 'esc_attr' )->returnArg();
	}

	public function test_returns_empty_when_title_is_empty(): void {
		$this->assertSame( '', aemi_format_title( '' ) );
	}

	public function test_wraps_non_empty_title_in_h1(): void {
		$this->assertSame(
			'<h1 class="post-title">Hello</h1>',
			aemi_format_title( 'Hello' )
		);
	}

	public function test_appends_archive_type_block_when_class_and_content_given(): void {
		$result = aemi_format_title( 'Posts', 'cat', 'Category' );

		$this->assertStringContainsString( '<h1 class="post-title">Posts</h1>', $result );
		$this->assertStringContainsString( '<div class="archive-type cat">Category</div>', $result );
	}

	public function test_screen_reader_marker_when_only_desc_content(): void {
		$result = aemi_format_title( 'Posts', '', '2024' );

		$this->assertStringContainsString( '<h1 class="post-title">Posts</h1>', $result );
		$this->assertStringContainsString( '<span class="screen-reader-text"> • 2024</span>', $result );
	}

	public function test_non_string_title_yields_no_markup(): void {
		// Defensive: aemi_format_title is sometimes called with NULL (e.g.
		// from the_archive_title filter chain for templates that have not
		// yet computed a title).
		// @phpstan-ignore-next-line — intentional non-string input.
		$this->assertSame( '', aemi_format_title( null ) );
	}
}
