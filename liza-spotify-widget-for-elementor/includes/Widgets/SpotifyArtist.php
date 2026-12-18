<?php
namespace LizaSpotify\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use LizaSpotify\SpotifyAPI\Client;
use LizaSpotify\Support\Icons;
use LizaSpotify\Support\Styles;

class SpotifyArtist extends Widget_Base {
    public function __construct( $data = [], $args = null ) {
        parent::__construct( $data, $args );
        Styles::register();
    }

    public function get_style_depends() {
        return [ 'liza-spotify-artist' ];
    }

    public function get_name() {
        return 'spotify-artist';
    }

    public function get_title() {
        return __('Spotify Artist', 'liza-spotify-widget-for-elementor');
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return ['liza-spotify'];
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Artist Settings', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'artist_id',
            [
                'label' => __('Artist ID/URL', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::TEXT,
                'description' => __('Enter Spotify Artist ID or URL', 'liza-spotify-widget-for-elementor'),
            ]
        );

        $this->add_control(
            'layout',
            [
                'label' => __('Layout', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => __('Horizontal', 'liza-spotify-widget-for-elementor'),
                    'vertical' => __('Vertical', 'liza-spotify-widget-for-elementor'),
                    'compact' => __('Compact', 'liza-spotify-widget-for-elementor'),
                ],
            ]
        );

        $this->add_control(
            'show_image',
            [
                'label' => __('Show Artist Image', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Style Section - Container
        $this->start_controls_section(
            'section_style_container',
            [
                'label' => __('Container', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => __('Background Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget' => '--lsw-bg: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => __('Text Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget' => '--lsw-text: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => __('Border Radius', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'padding',
            [
                'label' => __('Padding', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Artist Image
        $this->start_controls_section(
            'section_style_image',
            [
                'label' => __('Artist Image', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_image' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'image_size',
            [
                'label' => __('Image Size', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 300,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget:not(.layout-compact) .artist-image img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_border_radius',
            [
                'label' => __('Border Radius', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .artist-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'default' => [
                    'top' => '50',
                    'right' => '50',
                    'bottom' => '50',
                    'left' => '50',
                    'unit' => '%',
                    'isLinked' => true,
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Typography
        $this->start_controls_section(
            'section_style_typography',
            [
                'label' => __('Typography', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'artist_name_typography',
                'label' => __('Artist Name', 'liza-spotify-widget-for-elementor'),
                'selector' => '{{WRAPPER}} .spotify-artist-widget .artist-name',
            ]
        );

        $this->end_controls_section();

        // Style Section - Follow Button
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => __('Follow Button', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('button_styles');

        $this->start_controls_tab(
            'button_normal',
            [
                'label' => __('Normal', 'liza-spotify-widget-for-elementor'),
            ]
        );

        $this->add_control(
            'button_background_color',
            [
                'label' => __('Background Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget' => '--lsw-btn-bg: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => __('Text Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget .follow-button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'button_hover',
            [
                'label' => __('Hover', 'liza-spotify-widget-for-elementor'),
            ]
        );

        $this->add_control(
            'button_background_color_hover',
            [
                'label' => __('Background Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget' => '--lsw-btn-bg-hover: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_color_hover',
            [
                'label' => __('Text Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget .follow-button:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'button_border_radius',
            [
                'label' => __('Border Radius', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .spotify-artist-widget .follow-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        global $liza_spotify_fs;

        if (!$liza_spotify_fs || !$liza_spotify_fs->can_use_premium_code()) {
            ?>
            <div class="spotify-widget-premium-notice">
                <h3><?php esc_html_e('Premium Feature', 'liza-spotify-widget-for-elementor'); ?></h3>
                <p><?php esc_html_e('The Spotify Artist widget is only available in the premium version.', 'liza-spotify-widget-for-elementor'); ?></p>
                <a href="<?php echo $liza_spotify_fs ? esc_url($liza_spotify_fs->get_upgrade_url()) : '#'; ?>" class="button button-primary" target="_blank">
                    <?php esc_html_e('Upgrade to Premium', 'liza-spotify-widget-for-elementor'); ?>
                </a>
            </div>
            <?php
            return;
        }

        $settings = $this->get_settings_for_display();
        $client = new Client();

        // Extract artist ID from URL or use as-is
        $artist_id = sanitize_text_field($settings['artist_id']);
        if (strpos($artist_id, 'spotify.com/artist/') !== false) {
            if (preg_match('/artist\/([a-zA-Z0-9]+)/', $artist_id, $matches)) {
                $artist_id = $matches[1];
            } else {
                $artist_id = '';
            }
        }
        // Also handle spotify:artist:ID URI format
        if (strpos($artist_id, 'spotify:artist:') === 0) {
            $artist_id = substr($artist_id, strlen('spotify:artist:'));
        }

        if (empty($artist_id)) {
            echo '<div class="lsw-message spotify-artist-widget-error">' . esc_html__('Please enter a valid Spotify Artist ID or URL.', 'liza-spotify-widget-for-elementor') . '</div>';
            return;
        }

        // Get artist data
        $artist_data = $client->get_artist($artist_id);
        if (!$artist_data || !is_array($artist_data)) {
            echo '<div class="lsw-message spotify-artist-widget-error">' . esc_html__('Unable to fetch artist data.', 'liza-spotify-widget-for-elementor') . '</div>';
            return;
        }

        $this->render_artist_widget($artist_data, $settings);
    }

    protected function render_artist_widget($artist_data, $settings) {
        $classes = [
            'lsw',
            'lsw-card',
            'spotify-artist-widget',
            'layout-' . $settings['layout']
        ];
        ?>
        <div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
            <?php if ($settings['show_image'] === 'yes' && !empty($artist_data['images'][0]['url'])) : ?>
            <div class="artist-image">
                <img src="<?php echo esc_url($artist_data['images'][0]['url']); ?>" 
                     alt="<?php echo esc_attr($artist_data['name']); ?>">
            </div>
            <?php endif; ?>

            <div class="artist-info">
                <span class="artist-label"><?php esc_html_e('Artist', 'liza-spotify-widget-for-elementor'); ?></span>
                <h3 class="artist-name"><?php echo esc_html($artist_data['name']); ?></h3>

                <a href="<?php echo esc_url($artist_data['external_urls']['spotify']); ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="lsw-button follow-button">
                    <?php echo Icons::get('spotify'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?>
                    <?php esc_html_e('Follow on Spotify', 'liza-spotify-widget-for-elementor'); ?>
                </a>
            </div>
        </div>
        <?php
    }
} 