<?php
namespace LizaSpotify\Blocks;

use LizaSpotify\SpotifyAPI\Client;
use LizaSpotify\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Gutenberg version of the Spotify Artist widget (premium).
 */
class SpotifyArtistBlock extends AbstractBlock {

    public function get_name() {
        return 'spotify-artist';
    }

    public function get_title() {
        return __( 'Spotify Artist', 'liza-spotify-widget-for-elementor' );
    }

    public function is_premium() {
        return true;
    }

    public function get_style_handles() {
        return [ 'liza-spotify-artist' ];
    }

    public function get_attributes() {
        return [
            'artistId'          => [ 'type' => 'string', 'default' => '' ],
            'layout'            => [ 'type' => 'string', 'default' => 'horizontal' ],
            'showImage'         => [ 'type' => 'boolean', 'default' => true ],
            // Style attributes: empty colors mean "use the stylesheet tokens"
            'backgroundColor'   => [ 'type' => 'string', 'default' => '' ],
            'textColor'         => [ 'type' => 'string', 'default' => '' ],
            'borderRadius'      => [ 'type' => 'number', 'default' => 20 ],
            'padding'           => [ 'type' => 'number', 'default' => 24 ],
            'imageSize'         => [ 'type' => 'number', 'default' => 136 ],
            'imageBorderRadius' => [ 'type' => 'number', 'default' => 50 ],
            'buttonBgColor'     => [ 'type' => 'string', 'default' => '' ],
            'buttonTextColor'   => [ 'type' => 'string', 'default' => '' ],
            'buttonHoverBgColor' => [ 'type' => 'string', 'default' => '' ],
            'buttonHoverTextColor' => [ 'type' => 'string', 'default' => '' ],
            'buttonBorderRadius' => [ 'type' => 'number', 'default' => 50 ],
        ];
    }

    public function render( $attributes ) {
        // Extract artist ID from URL, URI, or use as-is (same logic as the widget).
        $artist_id = sanitize_text_field( (string) $attributes['artistId'] );
        if ( false !== strpos( $artist_id, 'spotify.com/artist/' ) ) {
            if ( preg_match( '/artist\/([a-zA-Z0-9]+)/', $artist_id, $matches ) ) {
                $artist_id = $matches[1];
            } else {
                $artist_id = '';
            }
        }
        if ( 0 === strpos( $artist_id, 'spotify:artist:' ) ) {
            $artist_id = substr( $artist_id, strlen( 'spotify:artist:' ) );
        }

        if ( '' === $artist_id ) {
            return '<div class="lsw-message spotify-artist-widget-error">' . esc_html__( 'Please enter a valid Spotify Artist ID or URL.', 'liza-spotify-widget-for-elementor' ) . '</div>';
        }

        $client = new Client();
        $artist = $client->get_artist( $artist_id );
        if ( ! $artist || ! is_array( $artist ) ) {
            return '<div class="lsw-message spotify-artist-widget-error">' . esc_html__( 'Unable to fetch artist data.', 'liza-spotify-widget-for-elementor' ) . '</div>';
        }

        $uid    = wp_unique_id( 'liza-spotify-artist-' );
        $layout = in_array( $attributes['layout'], [ 'horizontal', 'vertical', 'compact' ], true ) ? $attributes['layout'] : 'horizontal';

        $rules = [
            '&' => [
                '--lsw-bg'           => $this->changed_color( $attributes, 'backgroundColor' ),
                '--lsw-text'         => $this->changed_color( $attributes, 'textColor' ),
                '--lsw-btn-bg'       => $this->changed_color( $attributes, 'buttonBgColor' ),
                '--lsw-btn-bg-hover' => $this->changed_color( $attributes, 'buttonHoverBgColor' ),
                'border-radius'      => $this->changed_size( $attributes, 'borderRadius' ),
                'padding'            => $this->changed_size( $attributes, 'padding' ),
            ],
            '.artist-image img' => [
                'border-radius' => $this->changed_size( $attributes, 'imageBorderRadius', '%' ),
            ],
            '.follow-button' => [
                'color'         => $this->changed_color( $attributes, 'buttonTextColor' ),
                'border-radius' => $this->changed_size( $attributes, 'buttonBorderRadius' ),
            ],
            '.follow-button:hover' => [
                'color' => $this->changed_color( $attributes, 'buttonHoverTextColor' ),
            ],
        ];
        if ( 'compact' !== $layout ) { // compact has its own fixed image size
            $rules['&']['--artist-image'] = $this->changed_size( $attributes, 'imageSize', 'px', 50 );
        }
        $css = $this->build_scoped_css( '#' . $uid, $rules );

        ob_start();
        ?>
        <div class="wp-block-liza-spotify-artist">
            <div class="lsw lsw-card spotify-artist-widget layout-<?php echo esc_attr( $layout ); ?>" id="<?php echo esc_attr( $uid ); ?>">
                <?php if ( $this->truthy( $attributes['showImage'] ) && ! empty( $artist['images'][0]['url'] ) ) : ?>
                <div class="artist-image">
                    <img src="<?php echo esc_url( $artist['images'][0]['url'] ); ?>"
                         alt="<?php echo esc_attr( $artist['name'] ); ?>">
                </div>
                <?php endif; ?>

                <div class="artist-info">
                    <span class="artist-label"><?php esc_html_e( 'Artist', 'liza-spotify-widget-for-elementor' ); ?></span>
                    <h3 class="artist-name"><?php echo esc_html( $artist['name'] ); ?></h3>

                    <?php if ( ! empty( $artist['external_urls']['spotify'] ) ) : ?>
                    <a href="<?php echo esc_url( $artist['external_urls']['spotify'] ); ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="lsw-button follow-button">
                        <?php echo Icons::get( 'spotify' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?>
                        <?php esc_html_e( 'Follow on Spotify', 'liza-spotify-widget-for-elementor' ); ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean() . $css;
    }
}
