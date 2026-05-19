<?php

declare(strict_types=1);

namespace AemiCompanion\SEO;

/**
 * Allowed Twitter Card types.
 *
 * @package AemiCompanion
 */
enum TwitterCardType: string {

	case SUMMARY             = 'summary';
	case SUMMARY_LARGE_IMAGE = 'summary_large_image';

	/**
	 * @return array<int, string>
	 */
	public static function values(): array {
		return array_map( static fn ( TwitterCardType $t ): string => $t->value, self::cases() );
	}
}
