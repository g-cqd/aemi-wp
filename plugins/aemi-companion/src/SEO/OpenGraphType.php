<?php

declare(strict_types=1);

namespace AemiCompanion\SEO;

/**
 * Allowed Open Graph types — see https://ogp.me/#types.
 *
 * @package AemiCompanion
 */
enum OpenGraphType: string
{
	case ARTICLE              = 'article';
	case BOOK                 = 'book';
	case MUSIC_SONG           = 'music.song';
	case MUSIC_ALBUM          = 'music.album';
	case MUSIC_PLAYLIST       = 'music.playlist';
	case MUSIC_RADIO_STATION  = 'music.radio_station';
	case PROFILE              = 'profile';
	case VIDEO_MOVIE          = 'video.movie';
	case VIDEO_EPISODE        = 'video.episode';
	case VIDEO_TV_SHOW        = 'video.tv_show';
	case VIDEO_OTHER          = 'video.other';
	case WEBSITE              = 'website';

	/**
	 * @return array<int, string>
	 */
	public static function values(): array
	{
		return array_map(static fn (OpenGraphType $t): string => $t->value, self::cases());
	}
}
