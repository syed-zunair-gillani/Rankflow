<?php
if (!defined('ABSPATH')) {
    exit;
}

class RankFlow_Global_Meta {
    public function init() {
        add_filter('robots_txt', [$this, 'filter_robots_txt'], 10, 2);
        add_filter('wp_sitemaps_enabled', [$this, 'filter_sitemaps_enabled']);
        add_filter('wp_sitemaps_add_provider', [$this, 'filter_sitemap_provider'], 10, 2);
        add_filter('wp_sitemaps_post_types', [$this, 'filter_sitemap_post_types']);
    }

    public static function get_defaults() {
        $sitemap_url = home_url('/wp-sitemap.xml');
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
            'robots_txt_enabled' => '0',
            'robots_txt_content' => "User-agent: *\nAllow: /\n\nSitemap: " . $sitemap_url,
            'sitemap_enabled' => '1',
            'sitemap_posts' => '1',
            'sitemap_pages' => '1',
            'sitemap_users' => '0',
            'sitemap_taxonomies' => '1',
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

    public function filter_robots_txt($output, $public) {
        $settings = self::get_settings();
        if (($settings['robots_txt_enabled'] ?? '0') !== '1') {
            return $output;
        }
        $content = trim((string) ($settings['robots_txt_content'] ?? ''));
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
        if (($settings['sitemap_pages'] ?? '1') !== '1') {
            unset($post_types['page']);
        }
        if (($settings['sitemap_posts'] ?? '1') !== '1') {
            unset($post_types['post']);
        }
        return $post_types;
    }
}
