<?php
namespace LizaSpotify\Support;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Inline SVG icons shared by the Elementor widgets and the Gutenberg blocks.
 *
 * Everything is drawn on the same 24px grid, so icons stay sharp at any size
 * and never depend on an icon font being loaded on the frontend.
 */
class Icons {

    /** Filled shapes. */
    const SOLID = [
        'spotify' => 'M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z',
        // Rounded triangle whose visual centre sits on the centre of the grid.
        'play'    => 'M7.5 5.2c0-1.25 1.37-2.02 2.43-1.35l10.7 6.8a1.6 1.6 0 0 1 0 2.7l-10.7 6.8c-1.06.67-2.43-.1-2.43-1.35z',
    ];

    /** Stroked shapes, round caps and joins. */
    const LINE = [
        'external'      => 'M14 4h6v6M20 4l-9 9M18 14v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4',
        'arrow-right'   => 'M5 12h14M13 6l6 6-6 6',
        'chevron-right' => 'M9 5.5l6.5 6.5L9 18.5',
        'plus'          => 'M12 5v14M5 12h14',
    ];

    /** Values already saved by the "Button Icon" control => icon name. */
    const LEGACY = [
        'dashicons-spotify'         => 'spotify',
        'dashicons-external'        => 'external',
        'dashicons-arrow-right-alt' => 'arrow-right',
        'dashicons-arrow-right'     => 'chevron-right',
        'dashicons-plus'            => 'plus',
        'dashicons-controls-play'   => 'play',
    ];

    /**
     * Static, pre-escaped SVG markup. Unknown names fall back to Spotify.
     *
     * @param string $name  Icon name or a saved "dashicons-*" value.
     * @param string $class Extra class names.
     */
    public static function get( $name, $class = '' ) {
        if ( isset( self::LEGACY[ $name ] ) ) {
            $name = self::LEGACY[ $name ];
        }

        $is_line = isset( self::LINE[ $name ] );
        if ( ! $is_line && ! isset( self::SOLID[ $name ] ) ) {
            $name = 'spotify';
        }

        return sprintf(
            '<svg class="%1$s" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path d="%2$s"/></svg>',
            esc_attr( trim( 'lsw-icon ' . ( $is_line ? 'lsw-icon-line ' : '' ) . 'lsw-icon-' . $name . ' ' . $class ) ),
            $is_line ? self::LINE[ $name ] : self::SOLID[ $name ]
        );
    }
}
