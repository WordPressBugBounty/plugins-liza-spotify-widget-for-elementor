<?php
namespace LizaSpotify\Blocks;

use LizaSpotify\Support\AppleMusic;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Gutenberg version of the Apple Music Embed widget (premium).
 */
class AppleMusicEmbedBlock extends AbstractBlock {

    public function get_name() {
        return 'apple-music-embed';
    }

    public function get_title() {
        return __( 'Apple Music Embed', 'liza-spotify-widget-for-elementor' );
    }

    public function is_premium() {
        return true;
    }

    public function get_style_handles() {
        return [ 'liza-spotify-apple-music' ];
    }

    public function get_attributes() {
        return [
            'appleMusicUrl'     => [ 'type' => 'string', 'default' => '' ],
            'embedHeight'       => [ 'type' => 'number', 'default' => 450 ],
            'showTitle'         => [ 'type' => 'boolean', 'default' => true ],
            'customTitle'       => [ 'type' => 'string', 'default' => '' ],
            'showDescription'   => [ 'type' => 'boolean', 'default' => false ],
            'customDescription' => [ 'type' => 'string', 'default' => '' ],
            'showPreview'       => [ 'type' => 'boolean', 'default' => true ],
            // Style attributes: empty colors mean "use the stylesheet tokens"
            'backgroundColor'   => [ 'type' => 'string', 'default' => '' ],
            'borderRadius'      => [ 'type' => 'number', 'default' => 20 ],
            'padding'           => [ 'type' => 'number', 'default' => 24 ],
            'titleColor'        => [ 'type' => 'string', 'default' => '' ],
            'descriptionColor'  => [ 'type' => 'string', 'default' => '' ],
            'embedBorderRadius' => [ 'type' => 'number', 'default' => 12 ],
        ];
    }

    public function render( $attributes ) {
        $url = trim( (string) $attributes['appleMusicUrl'] );

        if ( '' === $url ) {
            return '<div class="lsw-message apple-music-error">' . esc_html__( 'Please enter a valid Apple Music URL', 'liza-spotify-widget-for-elementor' ) . '</div>';
        }

        if ( ! filter_var( $url, FILTER_VALIDATE_URL ) || ! preg_match( '/music\.apple\.com/', $url ) ) {
            return '<div class="lsw-message apple-music-error">' . esc_html__( 'Please enter a valid Apple Music URL', 'liza-spotify-widget-for-elementor' ) . '</div>';
        }

        $embed_url = AppleMusic::embed_url( $url );
        if ( ! $embed_url ) {
            return '<div class="lsw-message apple-music-error">' . esc_html__( 'Invalid Apple Music URL format. Please check the URL and try again.', 'liza-spotify-widget-for-elementor' ) . '</div>';
        }

        $uid    = wp_unique_id( 'liza-apple-music-' );
        $height = max( 100, (int) $attributes['embedHeight'] );

        $css = $this->build_scoped_css( '#' . $uid, [
            '&' => [
                '--lsw-bg'      => $this->changed_color( $attributes, 'backgroundColor' ),
                'border-radius' => $this->changed_size( $attributes, 'borderRadius' ),
                'padding'       => $this->changed_size( $attributes, 'padding' ),
            ],
            '.apple-music-title'       => [ 'color' => $this->changed_color( $attributes, 'titleColor' ) ],
            '.apple-music-description' => [ 'color' => $this->changed_color( $attributes, 'descriptionColor' ) ],
            'iframe'                   => [ 'border-radius' => $this->changed_size( $attributes, 'embedBorderRadius' ) ],
        ] );

        $html  = '<div class="wp-block-liza-apple-music-embed">';
        $html .= '<div class="lsw lsw-card apple-music-embed" id="' . esc_attr( $uid ) . '">';

        if ( $this->truthy( $attributes['showTitle'] ) ) {
            $title = '' !== trim( (string) $attributes['customTitle'] )
                ? $attributes['customTitle']
                : ( AppleMusic::title( $url ) ?: __( 'Apple Music', 'liza-spotify-widget-for-elementor' ) );
            if ( $title ) {
                $html .= '<h3 class="apple-music-title">' . esc_html( $title ) . '</h3>';
            }
        }

        if ( $this->truthy( $attributes['showDescription'] ) && '' !== trim( (string) $attributes['customDescription'] ) ) {
            $html .= '<div class="apple-music-description">' . esc_html( $attributes['customDescription'] ) . '</div>';
        }

        if ( $this->truthy( $attributes['showPreview'] ) ) {
            $html .= $this->render_preview_info( $url );
        }

        $html .= '<iframe src="' . esc_url( $embed_url ) . '" width="100%" height="' . esc_attr( $height ) . 'px" frameborder="0" loading="lazy" title="' . esc_attr__( 'Apple Music player', 'liza-spotify-widget-for-elementor' ) . '" allow="autoplay *; encrypted-media *; fullscreen *; clipboard-write" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-storage-access-by-user-activation allow-top-navigation-by-user-activation"></iframe>';
        $html .= '</div></div>';

        return $html . $css;
    }

    private function render_preview_info( $url ) {
        $content_type = $this->get_content_type( $url );
        $country      = $this->extract_country_code( $url );

        $html  = '<div class="apple-music-preview"><div class="preview-info">';
        $html .= '<span class="content-type">' . esc_html( $content_type ) . '</span>';
        if ( $country ) {
            $html .= '<span class="country-code">' . esc_html( strtoupper( $country ) ) . '</span>';
        }
        $html .= '</div></div>';

        return $html;
    }

    private function get_content_type( $url ) {
        if ( false !== strpos( $url, '/album/' ) ) {
            if ( false !== strpos( $url, '?i=' ) ) {
                return __( 'Song', 'liza-spotify-widget-for-elementor' );
            }
            return __( 'Album', 'liza-spotify-widget-for-elementor' );
        }
        if ( false !== strpos( $url, '/playlist/' ) ) {
            return __( 'Playlist', 'liza-spotify-widget-for-elementor' );
        }
        return __( 'Music', 'liza-spotify-widget-for-elementor' );
    }

    private function extract_country_code( $url ) {
        if ( preg_match( '/music\.apple\.com\/([a-z]{2})\//', $url, $matches ) ) {
            return $matches[1];
        }
        return false;
    }
}
