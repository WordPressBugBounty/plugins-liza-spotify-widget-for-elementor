<?php
namespace LizaSpotify\Support;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Single place that registers the frontend stylesheets, shared by the
 * Elementor widgets and the Gutenberg blocks.
 */
class Styles {

    const BASE = 'liza-spotify-base';

    const HANDLES = [
        'liza-spotify-embed'       => 'assets/css/spotify-embed.css',
        'liza-spotify-profile'     => 'assets/css/spotify-profile.css',
        'liza-spotify-now-playing' => 'assets/css/spotify-now-playing.css',
        'liza-spotify-artist'      => 'assets/css/spotify-artist.css',
        'liza-spotify-podcast'     => 'assets/css/spotify-podcast.css',
        'liza-spotify-apple-music' => 'assets/css/apple-music-embed.css',
    ];

    /**
     * Safe to call repeatedly; handles registered elsewhere are kept.
     */
    public static function register() {
        if ( ! wp_style_is( self::BASE, 'registered' ) ) {
            wp_register_style( self::BASE, LIZA_SPOTIFY_URL . 'assets/css/liza-base.css', [], LIZA_SPOTIFY_VERSION );
        }
        foreach ( self::HANDLES as $handle => $path ) {
            if ( ! wp_style_is( $handle, 'registered' ) ) {
                wp_register_style( $handle, LIZA_SPOTIFY_URL . $path, [ self::BASE ], LIZA_SPOTIFY_VERSION );
            }
        }
    }
}
