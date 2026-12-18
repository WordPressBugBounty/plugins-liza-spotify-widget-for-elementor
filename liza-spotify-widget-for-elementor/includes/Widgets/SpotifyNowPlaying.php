<?php
namespace LizaSpotify\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use LizaSpotify\SpotifyAPI\Client;
use LizaSpotify\Support\Icons;
use LizaSpotify\Support\Styles;

class SpotifyNowPlaying extends Widget_Base {
    public function __construct( $data = [], $args = null ) {
        parent::__construct( $data, $args );
        Styles::register();
    }

    public function get_style_depends() {
        return [ 'liza-spotify-now-playing' ];
    }

    public function get_name() {
        return 'spotify-now-playing';
    }

    public function get_title() {
        return __('Spotify Now Playing', 'liza-spotify-widget-for-elementor');
    }

    public function get_icon() {
        return 'eicon-play';
    }

    public function get_categories() {
        return ['liza-spotify'];
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Display Settings', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'layout',
            [
                'label' => __('Layout', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'card',
                'options' => [
                    'card'    => __('Card (Full Widget)', 'liza-spotify-widget-for-elementor'),
                    'compact' => __('Compact', 'liza-spotify-widget-for-elementor'),
                    'inline'  => __('Inline Text', 'liza-spotify-widget-for-elementor'),
                ],
            ]
        );

        $this->add_control(
            'show_artwork',
            [
                'label' => __('Show Album Artwork', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => [
                    'layout!' => 'inline',
                ],
            ]
        );

        $this->add_control(
            'show_listen_now',
            [
                'label' => __('Show Listen Now Button', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'refresh_interval',
            [
                'label' => __('Refresh Interval (seconds)', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 60,
                'default' => 5,
            ]
        );

        $this->end_controls_section();

        // Container Style
        $this->start_controls_section(
            'section_container_style',
            [
                'label' => __('Container', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout!' => 'inline',
                ],
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => __('Background Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing' => '--lsw-bg: {{VALUE}};',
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
                    '{{WRAPPER}} .spotify-now-playing' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'layout' => 'card',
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
                    '{{WRAPPER}} .spotify-now-playing' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'layout' => 'card',
                ],
            ]
        );

        $this->end_controls_section();

        // Artwork Style
        $this->start_controls_section(
            'section_artwork_style',
            [
                'label' => __('Album Artwork', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_artwork' => 'yes',
                    'layout!' => 'inline',
                ],
            ]
        );

        $this->add_control(
            'artwork_size',
            [
                'label' => __('Size', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 40,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .track-artwork img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'layout' => 'card',
                ],
            ]
        );

        $this->add_control(
            'artwork_border_radius',
            [
                'label' => __('Border Radius', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .track-artwork img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Track Info Style
        $this->start_controls_section(
            'section_track_info_style',
            [
                'label' => __('Track Information', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout!' => 'inline',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'track_name_typography',
                'label' => __('Track Name Typography', 'liza-spotify-widget-for-elementor'),
                'selector' => '{{WRAPPER}} .spotify-now-playing .track-name',
            ]
        );

        $this->add_control(
            'track_name_color',
            [
                'label' => __('Track Name Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .track-name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'artist_typography',
                'label' => __('Artist Typography', 'liza-spotify-widget-for-elementor'),
                'selector' => '{{WRAPPER}} .spotify-now-playing .track-artist',
            ]
        );

        $this->add_control(
            'artist_color',
            [
                'label' => __('Artist Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .track-artist' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'album_typography',
                'label' => __('Album Typography', 'liza-spotify-widget-for-elementor'),
                'selector' => '{{WRAPPER}} .spotify-now-playing .track-album',
            ]
        );

        $this->add_control(
            'album_color',
            [
                'label' => __('Album Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .track-album' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Progress Bar Style
        $this->start_controls_section(
            'section_progress_style',
            [
                'label' => __('Progress Bar', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout!' => 'inline',
                ],
            ]
        );

        $this->add_control(
            'progress_height',
            [
                'label' => __('Height', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 20,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .progress-bar' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'layout' => 'card',
                ],
            ]
        );

        $this->add_control(
            'progress_background_color',
            [
                'label' => __('Background Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .progress-bar' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'progress_color',
            [
                'label' => __('Progress Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .progress-bar .progress' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Listen Now Button Style
        $this->start_controls_section(
            'section_button_style',
            [
                'label' => __('Listen Now Button', 'liza-spotify-widget-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_listen_now' => 'yes',
                    'layout!' => 'inline',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .spotify-now-playing .listen-now',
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
                    '{{WRAPPER}} .spotify-now-playing' => '--lsw-btn-bg: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => __('Text Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .listen-now' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .spotify-now-playing' => '--lsw-btn-bg-hover: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_color_hover',
            [
                'label' => __('Text Color', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .listen-now:hover' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .spotify-now-playing .listen-now' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'layout' => 'card',
                ],
            ]
        );

        $this->add_control(
            'button_padding',
            [
                'label' => __('Padding', 'liza-spotify-widget-for-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .spotify-now-playing .listen-now' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'layout' => 'card',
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
                <p><?php esc_html_e('The Spotify Now Playing widget is only available in the premium version.', 'liza-spotify-widget-for-elementor'); ?></p>
                <a href="<?php echo $liza_spotify_fs ? esc_url($liza_spotify_fs->get_upgrade_url()) : '#'; ?>" class="button button-primary" target="_blank">
                    <?php esc_html_e('Upgrade to Premium', 'liza-spotify-widget-for-elementor'); ?>
                </a>
            </div>
            <?php
            return;
        }

        $settings = $this->get_settings_for_display();
        $client = new Client();
        $current_track = $client->get_currently_playing();

        $layout = isset($settings['layout']) && in_array($settings['layout'], ['compact', 'inline'], true)
            ? $settings['layout']
            : 'card';

        $is_paused = $current_track && empty($current_track['is_playing']);

        echo '<div class="lsw lsw-card spotify-now-playing layout-' . esc_attr($layout) . ($is_paused ? ' is-paused' : '') . '"'
            . ' data-refresh="' . esc_attr($settings['refresh_interval']) . '"'
            . ' data-label-playing="' . esc_attr__('Now playing', 'liza-spotify-widget-for-elementor') . '"'
            . ' data-label-paused="' . esc_attr__('Paused', 'liza-spotify-widget-for-elementor') . '">';

        if ($current_track && isset($current_track['item'])) {
            $this->render_track($current_track);
        } else {
            echo '<div class="no-track-playing">';
            echo esc_html__('No track currently playing', 'liza-spotify-widget-for-elementor');
            echo '</div>';
        }

        echo '</div>';

        // Add refresh script
        $this->render_script();
    }

    protected function render_track($track_data) {
        $settings = $this->get_settings_for_display();
        $item             = $track_data['item'];
        $is_playing       = $track_data['is_playing'];
        $progress_ms      = (int) ($track_data['progress_ms'] ?? 0);
        $duration_ms      = isset($item['duration_ms']) && $item['duration_ms'] > 0 ? (int) $item['duration_ms'] : 1;
        $progress_percent = ($progress_ms / $duration_ms) * 100;
        // Inline layout is text-only; skip the artwork so the hidden image never loads.
        $show_artwork     = 'yes' === $settings['show_artwork'] && 'inline' !== ($settings['layout'] ?? 'card');

        ?>
        <div class="track-info">
            <?php if ($show_artwork) : ?>
            <div class="track-artwork">
                <img src="<?php echo esc_url($item['album']['images'][0]['url']); ?>" alt="<?php echo esc_attr($item['name']); ?>">
            </div>
            <?php endif; ?>
            <div class="track-details">
                <div class="track-text">
                <div class="track-status">
                    <span class="track-eq" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span class="track-status-label"><?php echo $is_playing ? esc_html__('Now playing', 'liza-spotify-widget-for-elementor') : esc_html__('Paused', 'liza-spotify-widget-for-elementor'); ?></span>
                </div>
                <div class="track-name"><?php echo esc_html($item['name']); ?></div>
                <div class="track-artist">
                    <?php echo esc_html(implode(', ', array_map(function($artist) { 
                        return $artist['name']; 
                    }, $item['artists']))); ?>
                </div>
                <div class="track-album"><?php echo esc_html($item['album']['name']); ?></div>
                </div>
                <div class="progress-bar">
                    <div class="progress" style="width: <?php echo esc_attr($progress_percent); ?>%"></div>
                </div>
                <?php if ('yes' === $settings['show_listen_now']) : ?>
                <a href="<?php echo esc_url($item['external_urls']['spotify']); ?>" target="_blank" rel="noopener noreferrer" class="lsw-button listen-now">
                    <?php echo Icons::get('spotify'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?>
                    <?php esc_html_e('Listen Now', 'liza-spotify-widget-for-elementor'); ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    protected function render_script() {
        $ajax_url = admin_url('admin-ajax.php');
        $nonce    = wp_create_nonce('spotify_now_playing');
        $no_track = esc_js(esc_html__('No track currently playing', 'liza-spotify-widget-for-elementor'));
        ?>
        <script>
        (function($) {
            var lizaSpotifyTimer = null;

            function updateTrackInfo(widget, data) {
                if (!data || !data.item) {
                    widget.html('<div class="no-track-playing"><?php echo $no_track; ?></div>');
                    return;
                }
                var progressPercent = data.item.duration_ms > 0
                    ? (data.progress_ms / data.item.duration_ms) * 100
                    : 0;
                var img = data.item.album && data.item.album.images && data.item.album.images[0]
                    ? data.item.album.images[0].url : '';
                if (img) {
                    widget.find('.track-artwork img').attr('src', img);
                }
                widget.find('.track-name').text(data.item.name || '');
                widget.find('.track-artist').text(
                    (data.item.artists || []).map(function(a) { return a.name; }).join(', ')
                );
                widget.find('.track-album').text(
                    data.item.album ? data.item.album.name : ''
                );
                widget.find('.progress').css('width', progressPercent + '%');
                widget.toggleClass('is-paused', !data.is_playing);
                widget.find('.track-status-label').text(
                    widget.attr(data.is_playing ? 'data-label-playing' : 'data-label-paused')
                );
                if (data.item.external_urls && data.item.external_urls.spotify) {
                    widget.find('.listen-now').attr('href', data.item.external_urls.spotify);
                }
            }

            function refreshNowPlaying() {
                var widget = $('.elementor-widget-spotify-now-playing .spotify-now-playing');
                // Stop polling if the widget has been removed from the DOM
                if (!widget.length) {
                    return;
                }
                var refreshInterval = Math.max(5, parseInt(widget.data('refresh'), 10) || 5) * 1000;

                $.ajax({
                    url: '<?php echo esc_js($ajax_url); ?>',
                    type: 'POST',
                    data: {
                        action: 'get_now_playing_data',
                        nonce: '<?php echo esc_js($nonce); ?>'
                    }
                })
                .done(function(response) {
                    if (response && response.success) {
                        updateTrackInfo(widget, response.data);
                    }
                })
                .always(function() {
                    // Re-check DOM before scheduling the next tick
                    if ($('.elementor-widget-spotify-now-playing .spotify-now-playing').length) {
                        lizaSpotifyTimer = setTimeout(refreshNowPlaying, refreshInterval);
                    }
                });
            }

            $(document).ready(function() {
                refreshNowPlaying();
            });
        }(jQuery));
        </script>
        <?php
    }
} 