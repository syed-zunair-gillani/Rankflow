<?php
if (!defined('ABSPATH')) {
    exit;
}

class RankFlow_Assets {
    public function init() {
        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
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
            RANKFLOW_VERSION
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
            RANKFLOW_VERSION,
            true
        );

        wp_localize_script('rankflow-admin', 'rankflowData', [
            'version' => RANKFLOW_VERSION,
            'siteName' => get_bloginfo('name'),
            'siteUrl' => home_url(),
            'adminUrl' => admin_url(),
            'isDemo' => true,
        ]);
    }
}
