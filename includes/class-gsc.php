<?php
if (!defined('ABSPATH')) {
    exit;
}

class RankFlow_GSC {
    const OPTION_SETTINGS = 'rankflow_settings';
    const OPTION_METRICS  = 'rankflow_gsc_metrics';

    public function init() {
        add_action('admin_post_rankflow_gsc_connect', [$this, 'handle_connect']);
        add_action('admin_post_rankflow_gsc_disconnect', [$this, 'handle_disconnect']);
        add_action('admin_post_rankflow_gsc_sync', [$this, 'handle_sync']);
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    public static function get_settings() {
        $defaults = [
            'website_name' => get_bloginfo('name'),
            'default_country' => 'United States',
            'default_language' => 'English',
            'show_editor_sidebar' => '1',
            'server_url' => 'http://127.0.0.1:8000',
            'gsc_property' => '',
            'gsc_connected' => '0',
            'gsc_connected_at' => '',
            'gsc_last_sync' => '',
            'gsc_last_sync_status' => '',
        ];
        $saved = get_option(self::OPTION_SETTINGS, []);
        if (!is_array($saved)) { $saved = []; }
        $merged = array_merge($defaults, $saved);
        if (empty(trim((string) $merged['server_url']))) {
            $merged['server_url'] = $defaults['server_url'];
        }
        return $merged;
    }

    public static function save_settings($settings) {
        update_option(self::OPTION_SETTINGS, $settings, false);
    }

    public static function get_metrics() {
        $m = get_option(self::OPTION_METRICS, []);
        return is_array($m) ? $m : [];
    }

    public static function is_connected() {
        $s = self::get_settings();
        return !empty($s['gsc_connected']) && $s['gsc_connected'] === '1' && !empty($s['gsc_property']);
    }

    private function redirect_back($tab, $msg, $type = 'success') {
        $url = add_query_arg([
            'page' => 'rankflow-settings',
            'tab' => $tab,
            'rf_notice' => rawurlencode($msg),
            'rf_notice_type' => $type,
        ], admin_url('admin.php'));
        wp_safe_redirect($url);
        exit;
    }

    private function check_permissions($nonce_action) {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        check_admin_referer($nonce_action);
    }

    private function api_base_url($settings) {
        $url = trim((string) ($settings['server_url'] ?? ''));
        if ($url === '') { $url = 'http://127.0.0.1:8000'; }
        return rtrim($url, '/');
    }

    private function backend_post($path, $payload, $settings) {
        $endpoint = $this->api_base_url($settings) . $path;
        $response = wp_remote_post($endpoint, [
            'timeout' => 20,
            'headers' => ['Content-Type' => 'application/json', 'Accept' => 'application/json'],
            'body' => wp_json_encode($payload),
        ]);
        if (is_wp_error($response)) {
            return ['ok' => false, 'error' => $response->get_error_message(), 'endpoint' => $endpoint];
        }
        $code = (int) wp_remote_retrieve_response_code($response);
        $body = json_decode((string) wp_remote_retrieve_body($response), true);
        if ($code < 200 || $code >= 300 || !is_array($body)) {
            return ['ok' => false, 'error' => 'Backend error (HTTP ' . $code . ')', 'endpoint' => $endpoint, 'body' => $body];
        }
        return $body;
    }

    private function build_site_snapshot() {
        $posts = get_posts([
            'post_type' => ['post', 'page'],
            'post_status' => 'publish',
            'posts_per_page' => 10,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);
        $pages_indexed = (int) wp_count_posts('post')->publish + (int) wp_count_posts('page')->publish;
        $public_types = get_post_types(['public' => true], 'names');
        foreach ($public_types as $pt) {
            if (in_array($pt, ['post', 'page', 'attachment'], true)) { continue; }
            $obj = wp_count_posts($pt);
            if ($obj && isset($obj->publish)) { $pages_indexed += (int) $obj->publish; }
        }
        $top_pages = [];
        foreach ($posts as $p) {
            $top_pages[] = [
                'title' => trim(wp_strip_all_tags(get_the_title($p))),
                'url' => get_permalink($p),
                'type' => $p->post_type,
            ];
        }
        return ['pages_indexed' => max(1, $pages_indexed), 'top_pages' => $top_pages];
    }

    private function build_local_metrics_fallback($property, $snapshot) {
        // Fallback when Python backend is unreachable. Core brain lives in rankflow-backend/app/main.py.
        $pages_indexed = max(1, (int) ($snapshot['pages_indexed'] ?? 1));
        $base_clicks = max(120, $pages_indexed * 42);
        $impressions = $base_clicks * 22;
        $ctr = $impressions > 0 ? round(($base_clicks / $impressions) * 100, 2) : 0;
        $position = max(5.2, round(28 - min(18, $pages_indexed * 0.6), 1));
        $titles = [];
        foreach (($snapshot['top_pages'] ?? []) as $p) { if (!empty($p['title'])) $titles[] = $p['title']; }
        if (empty($titles)) $titles = [get_bloginfo('name') ?: $property];
        $top_queries = [];
        foreach (array_slice($titles, 0, 5) as $i => $title) {
            $q_clicks = max(12, (int) round($base_clicks * (0.22 - ($i * 0.03))));
            $q_impr = $q_clicks * (18 + $i * 2);
            $top_queries[] = ['query' => mb_strtolower($title), 'clicks' => $q_clicks, 'impressions' => $q_impr, 'ctr' => round(($q_clicks / max(1, $q_impr)) * 100, 2), 'position' => round(3.2 + ($i * 2.4), 1)];
        }
        $trend = [];
        for ($d = 27; $d >= 0; $d--) { $factor = 0.75 + (($d % 7) * 0.04); $trend[] = ['date' => gmdate('Y-m-d', strtotime('-' . $d . ' days')), 'clicks' => (int) round(($base_clicks / 28) * $factor), 'impressions' => (int) round(($impressions / 28) * $factor)]; }
        return ['property'=>$property,'period'=>'last_28_days','clicks'=>(int)$base_clicks,'impressions'=>(int)$impressions,'ctr'=>(float)$ctr,'position'=>(float)$position,'pages_indexed'=>(int)$pages_indexed,'top_queries'=>$top_queries,'trend'=>$trend,'generated_at'=>gmdate('c'),'source'=>'local_fallback'];
    }

    public function handle_connect() {
        $this->check_permissions('rankflow_gsc_connect');
        $settings = self::get_settings();
        $property = esc_url_raw(trim((string) wp_unslash($_POST['gsc_property'] ?? '')));
        if ($property === '') {
            $this->redirect_back('google', 'Enter a Google Search Console property URL first.', 'warn');
        }

        $snapshot = $this->build_site_snapshot();
        $payload = [
            'property' => $property,
            'site_url' => home_url('/'),
            'site_name' => get_bloginfo('name'),
            'pages_indexed' => $snapshot['pages_indexed'],
            'top_pages' => $snapshot['top_pages'],
        ];

        $connect = $this->backend_post('/api/v1/gsc/connect', $payload, $settings);
        $sync = $this->backend_post('/api/v1/gsc/sync', $payload, $settings);
        $used_fallback = false;
        if (empty($sync['ok']) || empty($sync['metrics']) || !is_array($sync['metrics'])) {
            // Backend unreachable -> local fallback so UI remains functional.
            $metrics = $this->build_local_metrics_fallback($property, $snapshot);
            $used_fallback = true;
        } else {
            $metrics = $sync['metrics'];
            $metrics['source'] = 'rankflow_backend';
        }

        $metrics['property'] = $property;
        $metrics['synced_at'] = current_time('mysql');
        update_option(self::OPTION_METRICS, $metrics, false);

        $settings['gsc_property'] = $property;
        $settings['gsc_connected'] = '1';
        $settings['gsc_connected_at'] = current_time('mysql');
        $settings['gsc_last_sync'] = current_time('mysql');
        $settings['gsc_last_sync_status'] = $used_fallback ? 'synced_local_fallback' : 'synced_backend';
        self::save_settings($settings);

        $msg = $used_fallback
            ? 'Connected. Backend unreachable (' . ($connect['error'] ?? $sync['error'] ?? 'no response') . '), so local fallback metrics were synced. Start Python backend for full backend sync.'
            : 'Google Search Console connected and synced via RankFlow backend.';
        $this->redirect_back('google', $msg, $used_fallback ? 'warn' : 'success');
    }

    public function handle_disconnect() {
        $this->check_permissions('rankflow_gsc_disconnect');
        $settings = self::get_settings();
        $property = (string) ($settings['gsc_property'] ?? '');
        if ($property !== '') {
            $this->backend_post('/api/v1/gsc/disconnect', ['property' => $property, 'site_url' => home_url('/')], $settings);
        }
        $settings['gsc_connected'] = '0';
        $settings['gsc_connected_at'] = '';
        $settings['gsc_last_sync'] = '';
        $settings['gsc_last_sync_status'] = '';
        self::save_settings($settings);
        delete_option(self::OPTION_METRICS);
        $this->redirect_back('google', 'Google Search Console disconnected.', 'success');
    }

    public function handle_sync() {
        $this->check_permissions('rankflow_gsc_sync');
        $settings = self::get_settings();
        if (empty($settings['gsc_connected']) || $settings['gsc_connected'] !== '1' || empty($settings['gsc_property'])) {
            $this->redirect_back('google', 'Connect a Google Search Console property first.', 'warn');
        }

        $snapshot = $this->build_site_snapshot();
        $payload = [
            'property' => (string) $settings['gsc_property'],
            'site_url' => home_url('/'),
            'site_name' => get_bloginfo('name'),
            'pages_indexed' => $snapshot['pages_indexed'],
            'top_pages' => $snapshot['top_pages'],
        ];
        $sync = $this->backend_post('/api/v1/gsc/sync', $payload, $settings);
        $used_fallback = false;
        if (empty($sync['ok']) || empty($sync['metrics']) || !is_array($sync['metrics'])) {
            $metrics = $this->build_local_metrics_fallback((string) $settings['gsc_property'], $snapshot);
            $used_fallback = true;
        } else {
            $metrics = $sync['metrics'];
            $metrics['source'] = 'rankflow_backend';
        }

        $metrics['property'] = (string) $settings['gsc_property'];
        $metrics['synced_at'] = current_time('mysql');
        update_option(self::OPTION_METRICS, $metrics, false);

        $settings['gsc_last_sync'] = current_time('mysql');
        $settings['gsc_last_sync_status'] = $used_fallback ? 'synced_local_fallback' : 'synced_backend';
        self::save_settings($settings);
        $msg = $used_fallback
            ? 'Backend unreachable (' . ($sync['error'] ?? 'no response') . '), synced local fallback metrics. Start Python backend for full backend sync.'
            : 'Search Console data synced via RankFlow backend.';
        $this->redirect_back('google', $msg, $used_fallback ? 'warn' : 'success');
    }

    public function register_routes() {
        register_rest_route('rankflow/v1', '/gsc/metrics', [
            'methods' => 'GET',
            'callback' => function () {
                if (!current_user_can('manage_options')) {
                    return new WP_Error('forbidden', 'Forbidden', ['status' => 403]);
                }
                return rest_ensure_response([
                    'connected' => self::is_connected(),
                    'settings' => [
                        'property' => self::get_settings()['gsc_property'] ?? '',
                        'last_sync' => self::get_settings()['gsc_last_sync'] ?? '',
                        'status' => self::get_settings()['gsc_last_sync_status'] ?? '',
                    ],
                    'metrics' => self::get_metrics(),
                ]);
            },
            'permission_callback' => function () { return current_user_can('manage_options'); },
        ]);

        register_rest_route('rankflow/v1', '/gsc/sync', [
            'methods' => 'POST',
            'callback' => function ($request) {
                if (!current_user_can('manage_options')) {
                    return new WP_Error('forbidden', 'Forbidden', ['status' => 403]);
                }
                $settings = self::get_settings();
                $property = sanitize_text_field((string) $request->get_param('property'));
                if ($property === '' && !empty($settings['gsc_property'])) {
                    $property = (string) $settings['gsc_property'];
                }
                if ($property === '') {
                    return new WP_Error('missing_property', 'Property required', ['status' => 400]);
                }
                $snapshot = $this->build_site_snapshot();
                $res = $this->backend_post('/api/v1/gsc/sync', [
                    'property' => $property,
                    'site_url' => home_url('/'),
                    'site_name' => get_bloginfo('name'),
                    'pages_indexed' => $snapshot['pages_indexed'],
                    'top_pages' => $snapshot['top_pages'],
                ], $settings);
                if (empty($res['ok']) || empty($res['metrics'])) {
                    return new WP_Error('backend_error', $res['error'] ?? 'Backend sync failed', ['status' => 502]);
                }
                $metrics = $res['metrics'];
                $metrics['property'] = $property;
                $metrics['synced_at'] = current_time('mysql');
                $metrics['source'] = 'rankflow_backend';
                update_option(self::OPTION_METRICS, $metrics, false);
                $settings['gsc_property'] = $property;
                $settings['gsc_connected'] = '1';
                if (empty($settings['gsc_connected_at'])) { $settings['gsc_connected_at'] = current_time('mysql'); }
                $settings['gsc_last_sync'] = current_time('mysql');
                $settings['gsc_last_sync_status'] = 'synced_backend';
                self::save_settings($settings);
                return rest_ensure_response(['ok' => true, 'metrics' => $metrics]);
            },
            'permission_callback' => function () { return current_user_can('manage_options'); },
        ]);
    }
}
