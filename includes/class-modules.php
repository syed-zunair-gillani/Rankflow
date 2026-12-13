<?php
if (!defined('ABSPATH')) {
    exit;
}

class RankFlow_Modules {
    const OPTION = 'rankflow_modules';

    public function init() {
    }

    public static function get_groups() {
        return [
            'ai' => [
                'label' => 'AI & Content',
                'desc' => 'AI-powered visibility, content, and linking features.',
            ],
            'seo' => [
                'label' => 'SEO & Technical',
                'desc' => 'On-page analysis, schema, sitemaps, and site health.',
            ],
            'integrations' => [
                'label' => 'Integrations & Tracking',
                'desc' => 'Connect RankFlow with other plugins and services.',
            ],
        ];
    }

    public static function get_definitions() {
        return [
            'ai-visibility' => [
                'label' => 'AI Visibility',
                'desc' => 'Monitor how AI search engines and assistants surface your content.',
                'icon' => 'eye',
                'group' => 'ai',
                'enabled' => '1',
            ],
            'content-ai' => [
                'label' => 'Content AI',
                'desc' => 'AI suggestions for titles, meta descriptions, and content.',
                'icon' => 'sparkles',
                'group' => 'ai',
                'enabled' => '1',
            ],
            'ai-link-genius' => [
                'label' => 'AI Link Genius',
                'desc' => 'AI internal linking recommendations across your site.',
                'icon' => 'brain',
                'group' => 'ai',
                'enabled' => '1',
            ],
            'ai-badge' => [
                'label' => 'AI Badge',
                'desc' => 'Display an AI badge to highlight AI-optimized content on your site.',
                'icon' => 'badge-check',
                'group' => 'ai',
                'enabled' => '1',
            ],
            'llms-txt' => [
                'label' => 'LLMS Txt',
                'desc' => 'Generate an llms.txt file to guide AI crawlers.',
                'icon' => 'file-text',
                'group' => 'ai',
                'enabled' => '1',
            ],
            'image-seo' => [
                'label' => 'Image SEO',
                'desc' => 'Optimize image alt text, titles, and related attributes.',
                'icon' => 'image',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'instant-indexing' => [
                'label' => 'Instant Indexing',
                'desc' => 'Submit URLs to search engines for faster indexing.',
                'icon' => 'rocket',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'link-counter' => [
                'label' => 'Link Counter',
                'desc' => 'Count and monitor internal and external links.',
                'icon' => 'link',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'schema' => [
                'label' => 'Schema (Structured Data)',
                'desc' => 'Add schema.org structured data markup to your content.',
                'icon' => 'braces',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'seo-analyzer' => [
                'label' => 'SEO Analyzer',
                'desc' => 'Analyze on-page SEO and surface actionable fixes.',
                'icon' => 'activity',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'sitemap' => [
                'label' => 'Sitemap',
                'desc' => 'Generate XML sitemaps for search engines.',
                'icon' => 'network',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'robots' => [
                'label' => 'Robots.txt',
                'desc' => 'Serve and manage a custom robots.txt file for crawlers.',
                'icon' => 'bot',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'video-sitemap' => [
                'label' => 'Video Sitemap',
                'desc' => 'Include video content in a dedicated XML sitemap.',
                'icon' => 'video',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'news-sitemap' => [
                'label' => 'News Sitemap',
                'desc' => 'Publish a Google News sitemap for recent articles.',
                'icon' => 'newspaper',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'local-seo' => [
                'label' => 'Local SEO',
                'desc' => 'Local business schema, opening hours, and location data.',
                'icon' => 'map-pin',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'redirections' => [
                'label' => 'Redirections',
                'desc' => 'Manage 301/302 redirects and fix broken links.',
                'icon' => 'corner-up-right',
                'group' => 'seo',
                'enabled' => '1',
            ],
            '404-monitor' => [
                'label' => '404 Monitor',
                'desc' => 'Track 404 errors and spot broken or missing pages.',
                'icon' => 'search-x',
                'group' => 'seo',
                'enabled' => '1',
            ],
            'amp' => [
                'label' => 'AMP',
                'desc' => 'Accelerated Mobile Pages support for faster mobile pages.',
                'icon' => 'zap',
                'group' => 'integrations',
                'enabled' => '1',
            ],
            'analytics' => [
                'label' => 'Analytics',
                'desc' => 'Connect analytics to track traffic and behavior.',
                'icon' => 'bar-chart-3',
                'group' => 'integrations',
                'enabled' => '1',
            ],
            'bbpress' => [
                'label' => 'bbPress',
                'desc' => 'SEO enhancements for bbPress forums.',
                'icon' => 'message-square',
                'group' => 'integrations',
                'enabled' => '1',
            ],
            'buddypress' => [
                'label' => 'BuddyPress',
                'desc' => 'SEO enhancements for BuddyPress communities.',
                'icon' => 'users',
                'group' => 'integrations',
                'enabled' => '1',
            ],
            'podcast' => [
                'label' => 'Podcast',
                'desc' => 'Podcast schema and episode metadata.',
                'icon' => 'mic',
                'group' => 'integrations',
                'enabled' => '1',
            ],
            'role-manager' => [
                'label' => 'Role Manager',
                'desc' => 'Control which roles can manage RankFlow settings.',
                'icon' => 'shield',
                'group' => 'integrations',
                'enabled' => '1',
            ],
            'web-stories' => [
                'label' => 'Google Web Stories',
                'desc' => 'Optimize Google Web Stories for search.',
                'icon' => 'book-open',
                'group' => 'integrations',
                'enabled' => '1',
            ],
            'woocommerce' => [
                'label' => 'WooCommerce',
                'desc' => 'Product schema, sitemaps, and SEO for WooCommerce.',
                'icon' => 'shopping-cart',
                'group' => 'integrations',
                'enabled' => '1',
            ],
        ];
    }

    public static function get_saved() {
        $saved = get_option(self::OPTION, []);
        return is_array($saved) ? $saved : [];
    }

    public static function get_modules() {
        $modules = self::get_definitions();
        $saved = self::get_saved();
        foreach ($modules as $slug => &$module) {
            if (array_key_exists($slug, $saved)) {
                $module['enabled'] = ($saved[$slug] === '1') ? '1' : '0';
            }
        }
        unset($module);
        return $modules;
    }

    public static function save($submitted) {
        $submitted = is_array($submitted) ? $submitted : [];
        $definitions = self::get_definitions();
        $values = [];
        foreach ($definitions as $slug => $module) {
            $values[$slug] = (!empty($submitted[$slug]) && $submitted[$slug] === '1') ? '1' : '0';
        }
        update_option(self::OPTION, $values, false);
        return self::get_modules();
    }

    public static function set_enabled($slug, $enabled) {
        $definitions = self::get_definitions();
        if (!isset($definitions[$slug])) {
            return false;
        }
        $saved = self::get_saved();
        $saved[$slug] = $enabled ? '1' : '0';
        update_option(self::OPTION, $saved, false);
        return true;
    }

    public static function is_enabled($slug) {
        $modules = self::get_modules();
        return isset($modules[$slug]) && $modules[$slug]['enabled'] === '1';
    }
}
