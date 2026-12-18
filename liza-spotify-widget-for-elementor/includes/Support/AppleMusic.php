<?php
namespace LizaSpotify\Support;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Reads Apple Music links, for both the Elementor widget and the block.
 */
class AppleMusic {
    /**
     * Understands album, song, playlist and artist links, with or without the
     * older "id" prefix (/album/name/id123) and the name part.
     *
     * @return array|false country, type, slug, id and song (the ?i= track of an album)
     */
    private static function parse($url) {
        $pattern = '~(?:^|//|\.)music\.apple\.com/([a-z]{2})/(album|song|playlist|artist)/(?:([^/?#]+)/)?(?:id)?(\d+|pl\.[a-z0-9.\-]+)/?(?:[?#]|$)~i';
        if (!preg_match($pattern, trim($url), $m)) {
            return false;
        }

        return [
            'country' => strtolower($m[1]),
            'type'    => strtolower($m[2]),
            'slug'    => $m[3],
            'id'      => $m[4],
            'song'    => preg_match('~[?&]i=(\d+)~', $url, $song) ? $song[1] : '',
        ];
    }

    /**
     * @return string|false Address of the embedded player
     */
    public static function embed_url($url) {
        $link = self::parse($url);
        if (!$link) {
            return false;
        }

        return 'https://embed.music.apple.com/' . $link['country'] . '/' . $link['type'] . '/' . $link['id']
            . ($link['song'] ? '?i=' . $link['song'] : '');
    }

    /**
     * Readable title taken from the link, '' when it has none.
     */
    public static function title($url) {
        $link = self::parse($url);

        return $link ? ucwords(str_replace('-', ' ', rawurldecode($link['slug']))) : '';
    }

    /**
     * The Elementor widget stores its link as text in the free plugin and as a
     * URL field in Pro, and a site may move from one to the other.
     */
    public static function from_setting($value) {
        return trim((string) (is_array($value) ? ($value['url'] ?? '') : $value));
    }
}
