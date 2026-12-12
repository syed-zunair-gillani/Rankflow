<?php
if (!defined('ABSPATH')) {
    exit;
}

class RankFlow_Admin {
    private $pages = [];

    public function init() {
        $this->pages = $this->get_pages();
        add_action('admin_menu', [$this, 'register_menu']);
        add_filter('admin_body_class', [$this, 'admin_body_class']);
    }

    public function admin_body_class($classes) {
        $screen = get_current_screen();
        if ($screen && strpos($screen->id, 'rankflow') !== false) {
            $classes .= ' rankflow-admin-page';
        }
        return $classes;
    }

    public function get_pages() {
        return [
            'rankflow-dashboard' => ['title' => 'Dashboard', 'menu' => 'Dashboard'],
            'rankflow-keyword-research' => ['title' => 'Keyword Research', 'menu' => 'Keyword Research'],
            'rankflow-content-optimizer' => ['title' => 'Content Optimizer', 'menu' => 'Content Optimizer'],
            'rankflow-seo-audit' => ['title' => 'SEO Audit', 'menu' => 'SEO Audit'],
            'rankflow-competitor-analysis' => ['title' => 'Competitor Analysis', 'menu' => 'Competitor Analysis'],
            'rankflow-internal-linking' => ['title' => 'Internal Linking', 'menu' => 'Internal Linking'],
            'rankflow-image-seo' => ['title' => 'Image SEO', 'menu' => 'Image SEO'],
            'rankflow-schema-markup' => ['title' => 'Schema Markup', 'menu' => 'Schema Markup'],
            'rankflow-global-meta' => ['title' => 'Global Meta', 'menu' => 'Global Meta'],
            'rankflow-seo-reports' => ['title' => 'SEO Reports', 'menu' => 'SEO Reports'],
            'rankflow-modules' => ['title' => 'Modules', 'menu' => 'Modules'],
            'rankflow-settings' => ['title' => 'Settings', 'menu' => 'Settings'],
            'rankflow-get-pro' => ['title' => 'Get Pro', 'menu' => 'Get Pro'],
        ];
    }

    public function register_menu() {
        add_menu_page(
            'RankFlow',
            'RankFlow',
            'manage_options',
            'rankflow-dashboard',
            [$this, 'render_page'],
            'dashicons-chart-line',
            58
        );

        foreach ($this->pages as $slug => $page) {
            add_submenu_page(
                'rankflow-dashboard',
                $page['title'] . ' - RankFlow',
                $page['menu'],
                'manage_options',
                $slug,
                [$this, 'render_page']
            );
        }
    }

    public function render_page() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'rankflow'));
        }

        $screen = get_current_screen();
        $slug = $screen ? str_replace('rankflow_page_', '', $screen->id) : 'rankflow-dashboard';
        if ($screen && $screen->id === 'toplevel_page_rankflow-dashboard') {
            $slug = 'rankflow-dashboard';
        }

        $pages = $this->pages;
        $current = isset($pages[$slug]) ? $slug : 'rankflow-dashboard';
        $page_title = $pages[$current]['title'];

        $page_file = RANKFLOW_PLUGIN_DIR . 'admin/pages/' . $current . '.php';
        echo '<div class="rankflow-app" data-page="' . esc_attr($current) . '">';
        include RANKFLOW_PLUGIN_DIR . 'admin/components/header.php';
        echo '<div class="rankflow-shell" style="display: flex; flex-direction: row;">';
        include RANKFLOW_PLUGIN_DIR . 'admin/components/sidebar.php';
        echo '<main class="rankflow-main" style="padding: 20px; width: 100%;">';
        if (file_exists($page_file)) {
            include $page_file;
        } else {
            echo '<div class="rf-card"><p>Page not found.</p></div>';
        }
        echo '</main></div></div>';
    }

    public static function get_nav_items() {
        return [
            'rankflow-dashboard' => ['label' => 'Dashboard', 'icon' => 'layout-dashboard'],
            'rankflow-keyword-research' => ['label' => 'Keyword Research', 'icon' => 'search'],
            'rankflow-content-optimizer' => ['label' => 'Content Optimizer', 'icon' => 'sparkles'],
            'rankflow-seo-audit' => ['label' => 'SEO Audit', 'icon' => 'activity'],
            'rankflow-competitor-analysis' => ['label' => 'Competitor Analysis', 'icon' => 'users'],
            'rankflow-internal-linking' => ['label' => 'Internal Linking', 'icon' => 'link-2'],
            'rankflow-image-seo' => ['label' => 'Image SEO', 'icon' => 'image'],
            'rankflow-schema-markup' => ['label' => 'Schema Markup', 'icon' => 'braces'],
            'rankflow-global-meta' => ['label' => 'Global Meta', 'icon' => 'globe'],
            'rankflow-seo-reports' => ['label' => 'SEO Reports', 'icon' => 'bar-chart-3'],
            'rankflow-modules' => ['label' => 'Modules', 'icon' => 'blocks'],
            'rankflow-settings' => ['label' => 'Settings', 'icon' => 'settings'],
            'rankflow-get-pro' => ['label' => 'Get Pro', 'icon' => 'zap'],
        ];
    }
}
