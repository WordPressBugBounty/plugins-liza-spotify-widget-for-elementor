<?php
namespace LizaSpotify\Blocks;

use LizaSpotify\SpotifyAPI\Client;
use LizaSpotify\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Gutenberg version of the Spotify Profile widget.
 */
class SpotifyProfileBlock extends AbstractBlock {

    public function get_name() {
        return 'spotify-profile';
    }

    public function get_title() {
        return __( 'Spotify Profile', 'liza-spotify-widget-for-elementor' );
    }

    public function get_style_handles() {
        return [ 'liza-spotify-profile' ];
    }

    public function get_attributes() {
        return [
            'showImage'            => [ 'type' => 'boolean', 'default' => true ],
            'showFollowers'        => [ 'type' => 'boolean', 'default' => true ],
            'showSpotifyLink'      => [ 'type' => 'boolean', 'default' => true ],
            'showButtonIcon'       => [ 'type' => 'boolean', 'default' => true ],
            'buttonIcon'           => [ 'type' => 'string', 'default' => 'dashicons-spotify' ],
            'buttonText'           => [ 'type' => 'string', 'default' => '' ],
            'iconPosition'         => [ 'type' => 'string', 'default' => 'before' ],
            'contentAlignment'     => [ 'type' => 'string', 'default' => 'center' ],
            // Style attributes: empty colors mean "use the stylesheet tokens"
            'backgroundColor'      => [ 'type' => 'string', 'default' => '' ],
            'imageSize'            => [ 'type' => 'number', 'default' => 120 ],
            'imageBorderRadius'    => [ 'type' => 'number', 'default' => 50 ],
            'nameColor'            => [ 'type' => 'string', 'default' => '' ],
            'followersColor'       => [ 'type' => 'string', 'default' => '' ],
            'buttonBgColor'        => [ 'type' => 'string', 'default' => '' ],
            'buttonTextColor'      => [ 'type' => 'string', 'default' => '' ],
            'buttonHoverBgColor'   => [ 'type' => 'string', 'default' => '' ],
            'buttonHoverTextColor' => [ 'type' => 'string', 'default' => '' ],
            'buttonBorderRadius'   => [ 'type' => 'number', 'default' => 50 ],
        ];
    }

    public function render( $attributes ) {
        $client  = new Client();
        $profile = $client->get_user_profile();

        if ( ! $profile ) {
            return '<p class="lsw-message">' . esc_html__( 'Please connect your Spotify account in the plugin settings.', 'liza-spotify-widget-for-elementor' ) . '</p>';
        }

        $uid   = wp_unique_id( 'liza-spotify-profile-' );
        $align = in_array( $attributes['contentAlignment'], [ 'left', 'center', 'right' ], true ) ? $attributes['contentAlignment'] : 'center';

        $button_text = '' !== trim( (string) $attributes['buttonText'] )
            ? $attributes['buttonText']
            : __( 'Follow on Spotify', 'liza-spotify-widget-for-elementor' );

        $icon          = $this->truthy( $attributes['showButtonIcon'] ) ? Icons::get( $attributes['buttonIcon'] ) : '';
        $icon_position = 'after' === $attributes['iconPosition'] ? 'after' : 'before';

        $image_size = $this->changed_size( $attributes, 'imageSize', 'px', 50 );

        $css = $this->build_scoped_css( '#' . $uid, [
            '&' => [
                'text-align'         => $align,
                '--lsw-bg'           => $this->changed_color( $attributes, 'backgroundColor' ),
                '--lsw-btn-bg'       => $this->changed_color( $attributes, 'buttonBgColor' ),
                '--lsw-btn-bg-hover' => $this->changed_color( $attributes, 'buttonHoverBgColor' ),
            ],
            '.profile-image img'  => [
                'width'         => $image_size,
                'height'        => $image_size,
                'border-radius' => $this->changed_size( $attributes, 'imageBorderRadius', '%' ),
            ],
            '.profile-name'       => [ 'color' => $this->changed_color( $attributes, 'nameColor' ) ],
            '.profile-followers'  => [ 'color' => $this->changed_color( $attributes, 'followersColor' ) ],
            '.profile-link a'     => [
                'color'         => $this->changed_color( $attributes, 'buttonTextColor' ),
                'border-radius' => $this->changed_size( $attributes, 'buttonBorderRadius' ),
            ],
            '.profile-link a:hover' => [ 'color' => $this->changed_color( $attributes, 'buttonHoverTextColor' ) ],
        ] );

        ob_start();
        ?>
        <div class="wp-block-liza-spotify-profile">
            <div class="lsw lsw-card spotify-profile-widget" id="<?php echo esc_attr( $uid ); ?>">
                <?php if ( $this->truthy( $attributes['showImage'] ) && ! empty( $profile['images'][0]['url'] ) ) : ?>
                    <div class="profile-image">
                        <img src="<?php echo esc_url( $profile['images'][0]['url'] ); ?>"
                             alt="<?php echo esc_attr( $profile['display_name'] ); ?>">
                    </div>
                <?php endif; ?>

                <h3 class="profile-name"><?php echo esc_html( $profile['display_name'] ); ?></h3>

                <?php // Spotify stopped sending follower counts in February 2026. ?>
                <?php if ( $this->truthy( $attributes['showFollowers'] ) && isset( $profile['followers']['total'] ) ) : ?>
                    <p class="profile-followers">
                        <?php
                        printf(
                            /* translators: %s: number of followers */
                            esc_html( _n( '%s Follower', '%s Followers', (int) $profile['followers']['total'], 'liza-spotify-widget-for-elementor' ) ),
                            esc_html( number_format_i18n( (int) $profile['followers']['total'] ) )
                        );
                        ?>
                    </p>
                <?php endif; ?>

                <?php if ( $this->truthy( $attributes['showSpotifyLink'] ) && ! empty( $profile['external_urls']['spotify'] ) ) : ?>
                    <p class="profile-link">
                        <a href="<?php echo esc_url( $profile['external_urls']['spotify'] ); ?>"
                           class="lsw-button icon-<?php echo esc_attr( $icon ? $icon_position : 'none' ); ?>"
                           target="_blank"
                           rel="noopener noreferrer">
                            <?php
                            // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG
                            echo 'before' === $icon_position ? $icon : '';
                            echo '<span>' . esc_html( $button_text ) . '</span>';
                            echo 'after' === $icon_position ? $icon : '';
                            // phpcs:enable
                            ?>
                        </a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean() . $css;
    }
}
