<?php
if (!defined('ABSPATH')) {
    exit;
}

class RankFlow_LLMS_Txt {
    public function init() {
        add_action('parse_request', [$this, 'maybe_serve'], 1);
    }

    private function request_path() {
        $request = isset($_SERVER['REQUEST_URI']) ? wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH) : '';
        return untrailingslashit((string) $request);
    }

    private function home_path($path) {
        $home = wp_parse_url(home_url('/'), PHP_URL_PATH);
        $home = untrailingslashit((string) $home);
        return untrailingslashit($home . '/' . ltrim($path, '/'));
    }

    public function maybe_serve() {
        if (is_admin()) {
            return;
        }
        if (!class_exists('RankFlow_Modules') || !RankFlow_Modules::is_enabled('llms-txt')) {
            return;
        }
        if ($this->request_path() !== $this->home_path('llms.txt')) {
            return;
        }

        status_header(200);
        nocache_headers();
        header('Content-Type: text/plain; charset=utf-8');
        header('X-Robots-Tag: noindex');

        echo $this->build_content();
        exit;
    }

    private function clean_text($value, $limit = 0) {
        $value = wp_strip_all_tags((string) $value);
        $value = preg_replace('/\s+/', ' ', $value);
        $value = trim((string) $value);
        if ($limit > 0 && $value !== '') {
            $value = wp_trim_words($value, $limit, '...');
        }
        return $value;
    }

    private function line($title, $url, $desc = '') {
        $title = str_replace(['[', ']'], '', $this->clean_text($title));
        $url = esc_url_raw((string) $url);
        $out = '- [' . $title . '](' . $url . ')';
        if ($desc !== '') {
            $out .= ': ' . $this->clean_text($desc, 24);
        }
        return $out;
    }

    private function build_content() {
        $site_name = $this->clean_text(get_bloginfo('name')) ?: 'Website';
        $tagline = $this->clean_text(get_bloginfo('description'));

        $lines = [];
        $lines[] = '# ' . $site_name;
        $lines[] = '';
        if ($tagline !== '') {
            $lines[] = '> ' . $tagline;
            $lines[] = '';
        }
        $lines[] = 'This file helps AI systems and language models understand and navigate this website.';
        $lines[] = '';

        $pages = get_posts([
            'post_type' => 'page',
            'post_status' => 'publish',
            'posts_per_page' => 100,
            'orderby' => 'menu_order title',
            'order' => 'ASC',
        ]);
        if (!empty($pages)) {
            $lines[] = '## Pages';
            foreach ($pages as $page) {
                $lines[] = $this->line(get_the_title($page), get_permalink($page), $page->post_excerpt);
            }
            $lines[] = '';
        }

        $posts = get_posts([
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => 100,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);
        if (!empty($posts)) {
            $lines[] = '## Posts';
            foreach ($posts as $post) {
                $lines[] = $this->line(get_the_title($post), get_permalink($post), $post->post_excerpt);
            }
            $lines[] = '';
        }

        $lines[] = '## Optional';
        $lines[] = $this->line('Sitemap', home_url('/wp-sitemap.xml'));
        $lines[] = '';

        return implode("\n", $lines);
    }
}
