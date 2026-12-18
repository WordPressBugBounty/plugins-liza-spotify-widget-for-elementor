<?php
namespace LizaSpotify\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use LizaSpotify\Support\Icons;
use LizaSpotify\Support\Styles;

class SpotifyEmbed extends Widget_Base {
    public function __construct($data = [], $args = null) {
        parent::__construct($data, $args);
        Styles::register();
    }

    public function get_style_depends() {
        return ['liza-spotify-embed'];
    }

    public function get_name() {
        return 'spotify-embed';
    }

    public function get_title() {
        return __('Spotify Embed', 'liza-spotify-widget-for-elementor');
    }

    public function get_icon() {
        return 'eicon-code';
    }

    public function get_categories() {
        return ['liza-spotify'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Spotify URL', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'spotify_url',
            [
                'label' => __('Spotify URL', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => 'https://open.spotify.com/track/...',
                'description' => __('Enter the Spotify URL for track, album, artist, playlist, or podcast.', 'liza-spotify-widget-for-elementor'),
            ]
        );

        $this->add_control(
            'theme',
            [
                'label' => __('Theme', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => '0',
                'options' => [
                    '0' => __('Black', 'liza-spotify-widget-for-elementor'),
                    '1' => __('White', 'liza-spotify-widget-for-elementor'),
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Layout', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'width',
            [
                'label' => __('Width', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .spotify-embed-wrapper' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label' => __('Alignment', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'liza-spotify-widget-for-elementor'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'liza-spotify-widget-for-elementor'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'liza-spotify-widget-for-elementor'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .spotify-embed-wrapper' => 'margin: 0 auto; text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        if (empty($settings['spotify_url'])) {
            echo '<div class="lsw lsw-card spotify-embed-placeholder">';
            echo Icons::get('spotify'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG
            echo '<h3>' . esc_html__('Spotify Embed', 'liza-spotify-widget-for-elementor') . '</h3>';
            echo '<p>' . esc_html__('Please enter a Spotify URL.', 'liza-spotify-widget-for-elementor') . '</p>';
            echo '</div>';
            return;
        }

        // Extract the Spotify URI from the URL
        preg_match('/spotify\.com\/(track|album|artist|playlist|episode|show)\/([a-zA-Z0-9]+)/', $settings['spotify_url'], $matches);

        if (empty($matches[1]) || empty($matches[2])) {
            echo '<div class="lsw-message spotify-embed-error">' . esc_html__('Invalid Spotify URL.', 'liza-spotify-widget-for-elementor') . '</div>';
            return;
        }

        $type = $matches[1];
        $id = $matches[2];
        $theme = $settings['theme'];

        $embed_url = "https://open.spotify.com/embed/{$type}/{$id}?theme={$theme}";
        
        ?>
        <div class="spotify-embed-wrapper">
            <iframe 
                src="<?php echo esc_url($embed_url); ?>"
                width="100%" 
                height="352" 
                frameborder="0" 
                allowtransparency="true" 
                allow="encrypted-media"
                loading="lazy"
                title="<?php esc_attr_e('Spotify player', 'liza-spotify-widget-for-elementor'); ?>"
            ></iframe>
        </div>
        <?php
    }
} 