<?php
if (!defined('ABSPATH')) {
    exit;
}

class RankFlow_Global_Meta {
    public function init() {
        if (is_admin()) {
            $this->maybe_enable_robots_txt();
        }
        add_action('parse_request', [$this, 'route_robots_txt']);
        add_filter('robots_txt', [$this, 'filter_robots_txt'], 10, 2);
        add_filter('wp_sitemaps_enabled', [$this, 'filter_sitemaps_enabled']);
        add_filter('wp_sitemaps_add_provider', [$this, 'filter_sitemap_provider'], 10, 2);
        add_filter('wp_sitemaps_post_types', [$this, 'filter_sitemap_post_types']);
        add_filter('wp_sitemaps_taxonomies', [$this, 'filter_sitemap_taxonomies']);
        add_filter('wp_sitemaps_max_urls', [$this, 'filter_sitemap_max_urls']);
        add_filter('wp_sitemaps_posts_query_args', [$this, 'filter_sitemap_posts_query_args']);
        add_action('wp_ajax_rankflow_sitemap_check', [$this, 'ajax_sitemap_check']);
        add_action('wp_ajax_rankflow_robots_check', [$this, 'ajax_robots_check']);
    }

    public static function robots_nonce() {
        return wp_create_nonce('rankflow_robots_check');
    }

    public function maybe_enable_robots_txt() {
        if (get_option('rankflow_robots_txt_migrated')) {
            return;
        }
        $saved = get_option('rankflow_global_meta', []);
        if (!is_array($saved)) {
            $saved = [];
        }
        if (isset($saved['robots_txt_enabled']) && $saved['robots_txt_enabled'] === '0') {
            $saved['robots_txt_enabled'] = '1';
            update_option('rankflow_global_meta', $saved, false);
        }
        update_option('rankflow_robots_txt_migrated', '1', false);
    }

    public function route_robots_txt($wp) {
        if (!class_exists('RankFlow_Modules') || !RankFlow_Modules::is_enabled('robots')) {
            return;
        }
        if (!is_object($wp) || !isset($wp->request)) {
            return;
        }
        if (trim((string) $wp->request, '/') !== 'robots.txt') {
            return;
        }
        $home_path = (string) wp_parse_url(home_url('/'), PHP_URL_PATH);
        if ($home_path === '' || $home_path === '/') {
            return;
        }
        if (isset($wp->query_vars['error'])) {
            unset($wp->query_vars['error']);
        }
        $wp->query_vars['robots'] = 1;
    }

    public static function sitemap_nonce() {
        return wp_create_nonce('rankflow_sitemap_check');
    }

    public static function get_defaults() {
        return [
            'separator' => '-',
            'title_home' => '%sitename% %sep% %tagline%',
            'title_post' => '%title% %sep% %sitename%',
            'title_page' => '%title% %sep% %sitename%',
            'title_product' => '%title% %sep% %sitename%',
            'desc_home' => '%tagline%',
            'desc_post' => '%excerpt%',
            'desc_page' => '%excerpt%',
            'desc_product' => '%excerpt%',
            'robots_index' => '1',
            'robots_follow' => '1',
            'og_enabled' => '1',
            'twitter_enabled' => '1',
            'twitter_card' => 'summary_large_image',
            'robots_txt_enabled' => '1',
            'robots_txt_content' => "User-agent: *\nAllow: /\n\nSitemap: %sitemap%",
            'sitemap_enabled' => '1',
            'sitemap_posts' => '1',
            'sitemap_pages' => '1',
            'sitemap_users' => '0',
            'sitemap_taxonomies' => '1',
            'sitemap_url' => home_url('/sitemap_index.xml'),
            'sitemap_max_urls' => '2000',
            'sitemap_include_types' => '*',
            'sitemap_include_taxonomies' => '*',
            'sitemap_exclude_ids' => '',
        ];
    }

    public static function get_settings() {
        $defaults = self::get_defaults();
        $saved = get_option('rankflow_global_meta', []);
        if (!is_array($saved)) {
            $saved = [];
        }
        return array_merge($defaults, array_intersect_key($saved, $defaults));
    }

    public static function expand_robots_tokens($content) {
        $settings = self::get_settings();
        $sitemap = trim((string) ($settings['sitemap_url'] ?? ''));
        if ($sitemap === '') {
            $sitemap = home_url('/sitemap_index.xml');
        }
        $replacements = [
            '%sitemap%'  => $sitemap,
            '%home_url%' => home_url('/'),
            '%site_url%' => site_url('/'),
        ];
        return str_replace(array_keys($replacements), array_values($replacements), (string) $content);
    }

    public function filter_robots_txt($output, $public) {
        if (!class_exists('RankFlow_Modules') || !RankFlow_Modules::is_enabled('robots')) {
            return $output;
        }
        $settings = self::get_settings();
        if (($settings['robots_txt_enabled'] ?? '0') !== '1') {
            return $output;
        }
        $content = trim(self::expand_robots_tokens((string) ($settings['robots_txt_content'] ?? '')));
        if ($content === '') {
            return $output;
        }
        // Normalize line endings.
        $content = str_replace(["\r\n", "\r"], "\n", $content);
        return $content . "\n";
    }

    public function filter_sitemaps_enabled($enabled) {
        $settings = self::get_settings();
        if (($settings['sitemap_enabled'] ?? '1') !== '1') {
            return false;
        }
        return $enabled;
    }

    public function filter_sitemap_provider($provider, $name) {
        $settings = self::get_settings();
        if (($settings['sitemap_enabled'] ?? '1') !== '1') {
            return $provider;
        }
        if ($name === 'posts' && ($settings['sitemap_posts'] ?? '1') !== '1' && ($settings['sitemap_pages'] ?? '1') !== '1') {
            return false;
        }
        $map = [
            'taxonomies' => 'sitemap_taxonomies',
            'users' => 'sitemap_users',
        ];
        if (isset($map[$name]) && ($settings[$map[$name]] ?? '1') !== '1') {
            return false;
        }
        return $provider;
    }

    public function filter_sitemap_post_types($post_types) {
        $settings = self::get_settings();
        if (($settings['sitemap_enabled'] ?? '1') !== '1') {
            return $post_types;
        }
        $raw = (string) ($settings['sitemap_include_types'] ?? '*');
        if ($raw !== '*') {
            return array_intersect_key($post_types, array_flip(self::parse_list($raw)));
        }
        if (($settings['sitemap_pages'] ?? '1') !== '1') {
            unset($post_types['page']);
        }
        if (($settings['sitemap_posts'] ?? '1') !== '1') {
            unset($post_types['post']);
        }
        return $post_types;
    }

    public function filter_sitemap_taxonomies($taxonomies) {
        $settings = self::get_settings();
        if (($settings['sitemap_enabled'] ?? '1') !== '1') {
            return $taxonomies;
        }
        if (($settings['sitemap_taxonomies'] ?? '1') !== '1') {
            return [];
        }
        $raw = (string) ($settings['sitemap_include_taxonomies'] ?? '*');
        if ($raw !== '*') {
            return array_intersect_key($taxonomies, array_flip(self::parse_list($raw)));
        }
        return $taxonomies;
    }

    public function filter_sitemap_max_urls($max) {
        $settings = self::get_settings();
        $value = absint($settings['sitemap_max_urls'] ?? 0);
        return $value > 0 ? $value : $max;
    }

    public function filter_sitemap_posts_query_args($args) {
        $settings = self::get_settings();
        $ids = array_filter(array_map('absint', preg_split('/[\s,]+/', (string) ($settings['sitemap_exclude_ids'] ?? ''), -1, PREG_SPLIT_NO_EMPTY)));
        if (!empty($ids)) {
            $existing = isset($args['post__not_in']) ? (array) $args['post__not_in'] : [];
            $args['post__not_in'] = array_values(array_unique(array_merge($existing, $ids)));
        }
        return $args;
    }

    private static function parse_list($value) {
        if (!is_string($value) || trim($value) === '' || $value === '*') {
            return [];
        }
        $items = preg_split('/[\s,]+/', strtolower($value), -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_unique(array_map('sanitize_key', $items)));
    }

    public function ajax_sitemap_check() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Permission denied.'], 403);
        }
        check_ajax_referer('rankflow_sitemap_check', 'nonce');

        $settings = self::get_settings();
        $url = esc_url_raw((string) ($settings['sitemap_url'] ?? ''));
        if ($url === '') {
            $url = home_url('/sitemap_index.xml');
        }
        if ($url === '') {
            wp_send_json_error(['message' => 'No sitemap URL configured.']);
        }

        $version = defined('RANKFLOW_VERSION') ? RANKFLOW_VERSION : '1.0';
        $response = wp_remote_get($url, [
            'timeout'     => 15,
            'redirection' => 5,
            'user-agent'  => 'RankFlow/' . $version,
        ]);
        if (is_wp_error($response)) {
            wp_send_json_error(['message' => $response->get_error_message()]);
        }

        $body = (string) wp_remote_retrieve_body($response);
        $kind = 'unknown';
        $entries = 0;
        if (stripos($body, '<sitemapindex') !== false) {
            $kind = 'sitemap index';
            $entries = (int) preg_match_all('/<sitemap\b/i', $body);
        } elseif (stripos($body, '<urlset') !== false) {
            $kind = 'url set';
            $entries = (int) preg_match_all('/<url\b/i', $body);
        }

        wp_send_json_success([
            'url'          => $url,
            'status'       => (int) wp_remote_retrieve_response_code($response),
            'kind'         => $kind,
            'entries'      => $entries,
            'content_type' => (string) wp_remote_retrieve_header($response, 'content-type'),
        ]);
    }

    public function ajax_robots_check() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Permission denied.'], 403);
        }
        check_ajax_referer('rankflow_robots_check', 'nonce');

        $url = add_query_arg('rf_check', time(), home_url('/robots.txt'));
        $version = defined('RANKFLOW_VERSION') ? RANKFLOW_VERSION : '1.0';
        $response = wp_remote_get($url, [
            'timeout'     => 15,
            'redirection' => 5,
            'user-agent'  => 'RankFlow/' . $version,
        ]);
        if (is_wp_error($response)) {
            wp_send_json_error(['message' => $response->get_error_message()]);
        }

        $body = (string) wp_remote_retrieve_body($response);
        $status = (int) wp_remote_retrieve_response_code($response);
        $content_type = strtolower((string) wp_remote_retrieve_header($response, 'content-type'));
        $is_html = (strpos($content_type, 'text/html') !== false) || preg_match('/^\s*<(!doctype|html)/i', $body) === 1;
        $lines = 0;
        $has_sitemap = false;
        if (!$is_html) {
            $parts = preg_split('/\r\n|\r|\n/', trim($body), -1, PREG_SPLIT_NO_EMPTY);
            $lines = is_array($parts) ? count($parts) : 0;
            $has_sitemap = preg_match('/^\s*sitemap\s*:/im', $body) === 1;
        }
        $home_path = (string) wp_parse_url(home_url('/'), PHP_URL_PATH);
        $subdir = ($home_path !== '' && $home_path !== '/');

        wp_send_json_success([
            'url'          => home_url('/robots.txt'),
            'status'       => $status,
            'lines'        => $lines,
            'has_sitemap'  => $has_sitemap,
            'physical'     => file_exists(ABSPATH . 'robots.txt'),
            'is_html'      => $is_html,
            'subdir'       => $subdir,
            'home_path'    => $home_path,
            'content_type' => $content_type,
            'ok'           => (!$is_html && $status >= 200 && $status < 400),
        ]);
    }
}
