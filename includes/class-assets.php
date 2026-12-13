<?php
if (!defined('ABSPATH')) {
    exit;
}

class RankFlow_Assets {
    public function init() {
        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
    }

    private function asset_version($relative_path) {
        $path = RANKFLOW_PLUGIN_DIR . $relative_path;
        if (file_exists($path)) {
            return (string) filemtime($path);
        }
        return RANKFLOW_VERSION;
    }

    public function enqueue($hook) {
        if (strpos($hook, 'rankflow') === false) {
            return;
        }

        wp_enqueue_style(
            'rankflow-fonts',
            'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
            [],
            null
        );

        wp_enqueue_style(
            'rankflow-admin',
            RANKFLOW_PLUGIN_URL . 'admin/styles/rankflow-admin.css',
            [],
            $this->asset_version('admin/styles/rankflow-admin.css')
        );

        wp_enqueue_script(
            'rankflow-lucide',
            'https://unpkg.com/lucide@latest/dist/umd/lucide.min.js',
            [],
            '0.468.0',
            true
        );

        wp_enqueue_script(
            'rankflow-chartjs',
            'https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js',
            [],
            '4.4.4',
            true
        );

        wp_enqueue_script(
            'rankflow-admin',
            RANKFLOW_PLUGIN_URL . 'admin/scripts/rankflow-admin.js',
            ['rankflow-lucide', 'rankflow-chartjs'],
            $this->asset_version('admin/scripts/rankflow-admin.js'),
            true
        );

        $settings = get_option('rankflow_settings', []);
        $metrics = get_option('rankflow_gsc_metrics', []);
        $gsc = null;
        if (is_array($settings) && !empty($settings['gsc_connected']) && $settings['gsc_connected'] === '1' && is_array($metrics) && array_key_exists('clicks', $metrics)) {
            $gsc = [
                'connected' => true,
                'property' => $settings['gsc_property'] ?? '',
                'lastSync' => $settings['gsc_last_sync'] ?? '',
                'clicks' => (int) ($metrics['clicks'] ?? 0),
                'impressions' => (int) ($metrics['impressions'] ?? 0),
                'ctr' => (float) ($metrics['ctr'] ?? 0),
                'position' => (float) ($metrics['position'] ?? 0),
                'trend' => array_values(array_map(function($p){
                    return [
                        'date' => $p['date'] ?? '',
                        'clicks' => (int) ($p['clicks'] ?? 0),
                        'impressions' => (int) ($p['impressions'] ?? 0),
                    ];
                }, is_array($metrics['trend'] ?? null) ? $metrics['trend'] : [])),
            ];
        }
        $ga_metrics = get_option('rankflow_ga_metrics', []);
        $ga = null;
        if (is_array($settings) && !empty($settings['ga_connected']) && $settings['ga_connected'] === '1' && is_array($ga_metrics) && array_key_exists('sessions', $ga_metrics)) {
            $ga = [
                'connected' => true,
                'property' => $settings['ga_property'] ?? '',
                'propertyName' => $settings['ga_property_name'] ?? '',
                'lastSync' => $settings['ga_last_sync'] ?? '',
                'activeUsers' => (int) ($ga_metrics['active_users'] ?? 0),
                'sessions' => (int) ($ga_metrics['sessions'] ?? 0),
                'pageViews' => (int) ($ga_metrics['page_views'] ?? 0),
                'engagementRate' => (float) ($ga_metrics['engagement_rate'] ?? 0),
                'trend' => array_values(array_map(function($p){
                    return [
                        'date' => $p['date'] ?? '',
                        'activeUsers' => (int) ($p['active_users'] ?? 0),
                        'sessions' => (int) ($p['sessions'] ?? 0),
                        'pageViews' => (int) ($p['page_views'] ?? 0),
                    ];
                }, is_array($ga_metrics['trend'] ?? null) ? $ga_metrics['trend'] : [])),
            ];
        }
        wp_localize_script('rankflow-admin', 'rankflowData', [
            'version' => RANKFLOW_VERSION,
            'siteName' => get_bloginfo('name'),
            'siteUrl' => home_url(),
            'adminUrl' => admin_url(),
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'isDemo' => !($gsc && !empty($gsc['connected'])),
            'gsc' => $gsc,
            'ga' => $ga,
        ]);
    }
}
