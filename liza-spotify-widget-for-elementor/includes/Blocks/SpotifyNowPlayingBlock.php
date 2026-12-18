<?php
namespace LizaSpotify\Blocks;

use LizaSpotify\SpotifyAPI\Client;
use LizaSpotify\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Gutenberg version of the Spotify Now Playing widget (premium).
 */
class SpotifyNowPlayingBlock extends AbstractBlock {

    public function get_name() {
        return 'spotify-now-playing';
    }

    public function get_title() {
        return __( 'Spotify Now Playing', 'liza-spotify-widget-for-elementor' );
    }

    public function is_premium() {
        return true;
    }

    public function get_style_handles() {
        return [ 'liza-spotify-now-playing' ];
    }

    public function get_attributes() {
        return [
            'layout'            => [ 'type' => 'string', 'default' => 'card' ],
            'showArtwork'       => [ 'type' => 'boolean', 'default' => true ],
            'showListenNow'     => [ 'type' => 'boolean', 'default' => true ],
            'refreshInterval'   => [ 'type' => 'number', 'default' => 5 ],
            'placeholderText'   => [ 'type' => 'string', 'default' => '' ],
            // Style attributes: empty colors mean "use the stylesheet tokens"
            'backgroundColor'   => [ 'type' => 'string', 'default' => '' ],
            'borderRadius'      => [ 'type' => 'number', 'default' => 20 ],
            'padding'           => [ 'type' => 'number', 'default' => 24 ],
            'artworkSize'       => [ 'type' => 'number', 'default' => 104 ],
            'trackNameColor'    => [ 'type' => 'string', 'default' => '' ],
            'artistColor'       => [ 'type' => 'string', 'default' => '' ],
            'albumColor'        => [ 'type' => 'string', 'default' => '' ],
            'placeholderColor'  => [ 'type' => 'string', 'default' => '' ],
            'progressHeight'    => [ 'type' => 'number', 'default' => 4 ],
            'progressBgColor'   => [ 'type' => 'string', 'default' => '' ],
            'progressColor'     => [ 'type' => 'string', 'default' => '' ],
            'buttonBgColor'     => [ 'type' => 'string', 'default' => '' ],
            'buttonTextColor'   => [ 'type' => 'string', 'default' => '' ],
            'buttonHoverBgColor' => [ 'type' => 'string', 'default' => '' ],
        ];
    }

    public function render( $attributes ) {
        $client        = new Client();
        $current_track = $client->get_currently_playing();

        $uid         = wp_unique_id( 'liza-spotify-now-playing-' );
        $placeholder = '' !== trim( (string) $attributes['placeholderText'] )
            ? $attributes['placeholderText']
            : __( 'No track currently playing', 'liza-spotify-widget-for-elementor' );
        $refresh     = max( 1, min( 60, (int) $attributes['refreshInterval'] ) );

        $layout = isset( $attributes['layout'] ) && in_array( $attributes['layout'], [ 'compact', 'inline' ], true )
            ? $attributes['layout']
            : 'card';

        $show_artwork = $this->truthy( $attributes['showArtwork'] ) && 'inline' !== $layout;
        $show_listen  = $this->truthy( $attributes['showListenNow'] );

        if ( 'inline' === $layout ) {
            // Inline text inherits the surrounding typography and colors.
            $css = '';
        } else {
            $rules = [
                '&' => [
                    '--lsw-bg'           => $this->changed_color( $attributes, 'backgroundColor' ),
                    '--lsw-btn-bg'       => $this->changed_color( $attributes, 'buttonBgColor' ),
                    '--lsw-btn-bg-hover' => $this->changed_color( $attributes, 'buttonHoverBgColor' ),
                ],
                '.track-name'             => [ 'color' => $this->changed_color( $attributes, 'trackNameColor' ) ],
                '.track-artist'           => [ 'color' => $this->changed_color( $attributes, 'artistColor' ) ],
                '.track-album'            => [ 'color' => $this->changed_color( $attributes, 'albumColor' ) ],
                '.no-track-playing'       => [ 'color' => $this->changed_color( $attributes, 'placeholderColor' ) ],
                '.progress-bar'           => [ 'background-color' => $this->changed_color( $attributes, 'progressBgColor' ) ],
                '.progress-bar .progress' => [ 'background-color' => $this->changed_color( $attributes, 'progressColor' ) ],
                '.listen-now'             => [ 'color' => $this->changed_color( $attributes, 'buttonTextColor' ) ],
            ];

            // Structural values only apply to the card layout; compact uses the stylesheet preset.
            if ( 'card' === $layout ) {
                $rules['&']['--np-art']           = $this->changed_size( $attributes, 'artworkSize', 'px', 40 );
                $rules['&']['border-radius']      = $this->changed_size( $attributes, 'borderRadius' );
                $rules['&']['padding']            = $this->changed_size( $attributes, 'padding' );
                $rules['.progress-bar']['height'] = $this->changed_size( $attributes, 'progressHeight', 'px', 1 );
            }

            $css = $this->build_scoped_css( '#' . $uid, $rules );
        }

        $html  = '<div class="wp-block-liza-spotify-now-playing">';
        $is_paused = $current_track && empty( $current_track['is_playing'] );

        $html .= '<div class="lsw lsw-card spotify-now-playing layout-' . esc_attr( $layout ) . ( $is_paused ? ' is-paused' : '' ) . '" id="' . esc_attr( $uid ) . '"'
            . ' data-refresh="' . esc_attr( $refresh ) . '"'
            . ' data-placeholder="' . esc_attr( $placeholder ) . '"'
            . ' data-show-artwork="' . ( $show_artwork ? '1' : '0' ) . '"'
            . ' data-show-listen="' . ( $show_listen ? '1' : '0' ) . '">';

        if ( $current_track && isset( $current_track['item'] ) ) {
            $html .= $this->render_track( $current_track, $show_artwork, $show_listen );
        } else {
            $html .= '<div class="no-track-playing">' . esc_html( $placeholder ) . '</div>';
        }

        $html .= '</div></div>';
        $html .= $css;
        $html .= $this->render_refresh_script( $uid );

        return $html;
    }

    /**
     * Same markup as SpotifyNowPlaying::render_track().
     */
    private function render_track( $track_data, $show_artwork, $show_listen ) {
        $item             = $track_data['item'];
        $progress_ms      = isset( $track_data['progress_ms'] ) ? (int) $track_data['progress_ms'] : 0;
        $duration_ms      = isset( $item['duration_ms'] ) && $item['duration_ms'] > 0 ? (int) $item['duration_ms'] : 1;
        $progress_percent = ( $progress_ms / $duration_ms ) * 100;

        $artists = isset( $item['artists'] ) && is_array( $item['artists'] )
            ? implode( ', ', array_map( function ( $artist ) {
                return isset( $artist['name'] ) ? $artist['name'] : '';
            }, $item['artists'] ) )
            : '';

        ob_start();
        ?>
        <div class="track-info">
            <?php if ( $show_artwork && ! empty( $item['album']['images'][0]['url'] ) ) : ?>
            <div class="track-artwork">
                <img src="<?php echo esc_url( $item['album']['images'][0]['url'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>">
            </div>
            <?php endif; ?>
            <div class="track-details">
                <div class="track-text">
                <div class="track-status">
                    <span class="track-eq" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span class="track-status-label"><?php echo empty( $track_data['is_playing'] ) ? esc_html__( 'Paused', 'liza-spotify-widget-for-elementor' ) : esc_html__( 'Now playing', 'liza-spotify-widget-for-elementor' ); ?></span>
                </div>
                <div class="track-name"><?php echo esc_html( $item['name'] ); ?></div>
                <div class="track-artist"><?php echo esc_html( $artists ); ?></div>
                <div class="track-album"><?php echo esc_html( isset( $item['album']['name'] ) ? $item['album']['name'] : '' ); ?></div>
                </div>
                <div class="progress-bar">
                    <div class="progress" style="width: <?php echo esc_attr( $progress_percent ); ?>%"></div>
                </div>
                <?php if ( $show_listen && ! empty( $item['external_urls']['spotify'] ) ) : ?>
                <a href="<?php echo esc_url( $item['external_urls']['spotify'] ); ?>" target="_blank" rel="noopener noreferrer" class="lsw-button listen-now">
                    <?php echo Icons::get( 'spotify' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?>
                    <?php esc_html_e( 'Listen Now', 'liza-spotify-widget-for-elementor' ); ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Per-instance vanilla JS refresher (no jQuery dependency, so it works on
     * Gutenberg-only sites). Rebuilds the track markup when playback starts
     * after the placeholder was shown.
     */
    private function render_refresh_script( $uid ) {
        $config = wp_json_encode( [
            'id'      => $uid,
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'spotify_now_playing' ),
            'listen'  => __( 'Listen Now', 'liza-spotify-widget-for-elementor' ),
            'playing' => __( 'Now playing', 'liza-spotify-widget-for-elementor' ),
            'paused'  => __( 'Paused', 'liza-spotify-widget-for-elementor' ),
            'icon'    => Icons::get( 'spotify' ),
        ] );

        return '<script>(function(){
            var cfg = ' . $config . ';
            var root = document.getElementById(cfg.id);
            if (!root) { return; }
            var interval = Math.max(5, parseInt(root.getAttribute("data-refresh"), 10) || 5) * 1000;
            var showArtwork = root.getAttribute("data-show-artwork") === "1";
            var showListen = root.getAttribute("data-show-listen") === "1";
            function buildTrackDom() {
                var artworkHtml = showArtwork ? \'<div class="track-artwork"><img src="" alt=""></div>\' : "";
                var listenHtml = showListen ? \'<a href="#" target="_blank" rel="noopener noreferrer" class="lsw-button listen-now">\' + cfg.icon + cfg.listen + "</a>" : "";
                root.innerHTML = \'<div class="track-info">\' + artworkHtml +
                    \'<div class="track-details"><div class="track-text"><div class="track-status"><span class="track-eq" aria-hidden="true"><i></i><i></i><i></i></span><span class="track-status-label"></span></div><div class="track-name"></div><div class="track-artist"></div><div class="track-album"></div></div>\' +
                    \'<div class="progress-bar"><div class="progress" style="width:0%"></div></div>\' + listenHtml + "</div></div>";
            }

            function showPlaceholder() {
                if (!root.querySelector(".no-track-playing")) {
                    root.innerHTML = "";
                    var div = document.createElement("div");
                    div.className = "no-track-playing";
                    div.textContent = root.getAttribute("data-placeholder") || "";
                    root.appendChild(div);
                }
            }

            function update(data) {
                if (!data || !data.item) { showPlaceholder(); return; }
                if (!root.querySelector(".track-info")) { buildTrackDom(); }
                var item = data.item;
                var pct = item.duration_ms > 0 ? (data.progress_ms / item.duration_ms) * 100 : 0;
                var img = root.querySelector(".track-artwork img");
                var art = item.album && item.album.images && item.album.images[0] ? item.album.images[0].url : "";
                if (img && art) { img.src = art; img.alt = item.name || ""; }
                var set = function(sel, text) { var n = root.querySelector(sel); if (n) { n.textContent = text; } };
                root.classList.toggle("is-paused", !data.is_playing);
                set(".track-status-label", data.is_playing ? cfg.playing : cfg.paused);
                set(".track-name", item.name || "");
                set(".track-artist", (item.artists || []).map(function(a) { return a.name; }).join(", "));
                set(".track-album", item.album ? item.album.name : "");
                var progress = root.querySelector(".progress");
                if (progress) { progress.style.width = pct + "%"; }
                var listen = root.querySelector(".listen-now");
                if (listen && item.external_urls && item.external_urls.spotify) { listen.href = item.external_urls.spotify; }
            }

            function tick() {
                if (!document.getElementById(cfg.id)) { return; }
                var request = new XMLHttpRequest();
                request.open("POST", cfg.ajaxUrl, true);
                request.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
                request.onloadend = function() {
                    try {
                        var res = JSON.parse(request.responseText);
                        if (res && res.success) { update(res.data); }
                    } catch (e) {}
                    setTimeout(tick, interval);
                };
                request.send("action=get_now_playing_data&nonce=" + encodeURIComponent(cfg.nonce));
            }

            setTimeout(tick, interval);
        })();</script>';
    }
}
