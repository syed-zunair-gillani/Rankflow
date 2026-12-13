<?php
if (!defined('ABSPATH')) {
    exit;
}

class RankFlow_Cannibalization {
    const NONCE_ACTION = 'rankflow_cannibalization_scan';
    const MAX_CONFLICTS = 200;
    const SCAN_LIMIT = 1000;

    public function init() {
        add_action('wp_ajax_rankflow_cannibalization_scan', [$this, 'ajax_scan']);
    }

    public static function nonce() {
        return wp_create_nonce(self::NONCE_ACTION);
    }

    public static function get_types() {
        $types = get_post_types(['public' => true], 'objects');
        $allowed = [];
        foreach ($types as $name => $obj) {
            if ($name === 'attachment') {
                continue;
            }
            $allowed[$name] = $obj->labels->singular_name ? $obj->labels->singular_name : $name;
        }
        if (empty($allowed)) {
            $allowed = ['post' => 'Post', 'page' => 'Page'];
        }
        return $allowed;
    }

    private static function stop_words() {
        return ['the','and','for','with','your','you','are','how','what','why','from','that','this','into','our','best','top','new','guide','tips','ultimate','complete','learn','about','page','post','use','using','can','will','all','not','but','has','have','was','were','their','they','its','get','make','one','two','more','most','also','just','than','vs','versus','home','contact','site','website','read','click','here','via','per','out','who','when','where','which','while','then','them','these','those','some','any','own'];
    }

    private static function extract_words($text) {
        $stop = self::stop_words();
        $text = strtolower(wp_strip_all_tags((string) $text));
        $text = preg_replace('/[^a-z0-9\s]/', ' ', $text);
        $parts = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $words = [];
        foreach ($parts as $part) {
            if (strlen($part) < 3 || in_array($part, $stop, true)) {
                continue;
            }
            if (ctype_digit($part)) {
                continue;
            }
            $words[] = $part;
        }
        return array_values(array_unique($words));
    }

    private static function meta_description($post) {
        $keys = [
            '_yoast_wpseo_metadesc',
            '_yoast_wpseo_focuskw',
            '_yoast_wpseo_focuskeywords',
            'rank_math_description',
            'rank_math_focus_keyword',
            '_aioseo_description',
            '_aioseo_keywords',
            '_aioseo_keyphrases',
            '_seopress_titles_desc',
            '_seopress_analysis_target_kw',
        ];
        $parts = [];
        foreach ($keys as $key) {
            $value = get_post_meta($post->ID, $key, true);
            if (is_string($value) && $value !== '') {
                $parts[] = $value;
            } elseif (is_array($value)) {
                $parts[] = wp_json_encode($value);
            }
        }
        return implode(' ', $parts);
    }

    private static function field_data($post) {
        $title_words = self::extract_words(get_the_title($post));
        $slug_words = self::extract_words(str_replace(['-', '_'], ' ', (string) $post->post_name));
        $desc_text = (string) $post->post_excerpt . ' ' . wp_strip_all_tags((string) $post->post_content) . ' ' . self::meta_description($post);
        if (function_exists('mb_substr')) {
            $desc_text = mb_substr($desc_text, 0, 4000);
        } else {
            $desc_text = substr($desc_text, 0, 4000);
        }
        $desc_words = self::extract_words($desc_text);

        $all = array_values(array_unique(array_merge($title_words, $slug_words, $desc_words)));

        return [
            'fields' => [
                'title' => $title_words,
                'slug'  => $slug_words,
                'desc'  => $desc_words,
            ],
            'texts' => [
                'title' => implode(' ', $title_words),
                'slug'  => implode(' ', $slug_words),
                'desc'  => implode(' ', $desc_words),
            ],
            'words' => $all,
        ];
    }

    private static function keyword_in_all_fields($keyword, $item) {
        $is_phrase = strpos($keyword, ' ') !== false;
        foreach (['title', 'slug', 'desc'] as $field) {
            if ($is_phrase) {
                $haystack = ' ' . $item['texts'][$field] . ' ';
                if (strpos($haystack, ' ' . $keyword . ' ') === false) {
                    return false;
                }
            } else {
                if (!in_array($keyword, $item['fields'][$field], true)) {
                    return false;
                }
            }
        }
        return true;
    }

    private static function shared_phrases(array $words_a, array $words_b, $max = 6) {
        $found = [];
        $len_a = count($words_a);
        $len_b = count($words_b);
        for ($n = 3; $n >= 2; $n--) {
            if ($len_a < $n || $len_b < $n) {
                continue;
            }
            $grams_b = [];
            for ($i = 0; $i + $n <= $len_b; $i++) {
                $grams_b[implode(' ', array_slice($words_b, $i, $n))] = true;
            }
            for ($i = 0; $i + $n <= $len_a; $i++) {
                $gram = implode(' ', array_slice($words_a, $i, $n));
                if (isset($grams_b[$gram]) && !isset($found[$gram])) {
                    $found[$gram] = $n;
                }
            }
        }
        arsort($found);
        return array_slice(array_keys($found), 0, $max);
    }

    public static function scan($limit = self::SCAN_LIMIT) {
        $allowed_types = self::get_types();
        $posts = get_posts([
            'post_type'      => array_keys($allowed_types),
            'post_status'    => ['publish', 'draft', 'pending', 'private', 'future'],
            'posts_per_page' => $limit,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ]);

        $items = [];
        foreach ($posts as $post) {
            $title = trim((string) get_the_title($post));
            if ($title === '') {
                $title = '(Untitled)';
            }
            $fields = self::field_data($post);
            if (empty($fields['words'])) {
                continue;
            }
            $items[] = [
                'id'         => (int) $post->ID,
                'title'      => $title,
                'status'     => (string) $post->post_status,
                'type'       => $post->post_type,
                'type_label' => isset($allowed_types[$post->post_type]) ? $allowed_types[$post->post_type] : $post->post_type,
                'url'        => get_permalink($post),
                'edit_url'   => (string) get_edit_post_link($post->ID, ''),
                'fields'     => $fields['fields'],
                'texts'      => $fields['texts'],
                'words'      => $fields['words'],
            ];
        }

        $index = [];
        foreach ($items as $i => $item) {
            foreach ($item['words'] as $word) {
                if (!isset($index[$word])) {
                    $index[$word] = [];
                }
                $index[$word][] = $i;
            }
        }

        $pair_shared = [];
        $df_limit = max(50, (int) ceil(count($items) * 0.4));
        foreach ($index as $word => $list) {
            $n = count($list);
            if ($n < 2 || $n > $df_limit) {
                continue;
            }
            for ($a = 0; $a < $n; $a++) {
                for ($b = $a + 1; $b < $n; $b++) {
                    $i = $list[$a];
                    $j = $list[$b];
                    if ($i > $j) {
                        $tmp = $i;
                        $i = $j;
                        $j = $tmp;
                    }
                    $key = $i . ':' . $j;
                    if (!isset($pair_shared[$key])) {
                        $pair_shared[$key] = [];
                    }
                    $pair_shared[$key][] = $word;
                }
            }
        }

        $conflicts = [];
        $high_risk = 0;
        $topics = [];
        foreach ($pair_shared as $key => $shared) {
            list($i, $j) = array_map('intval', explode(':', $key));
            $a = $items[$i];
            $b = $items[$j];

            $qualified = [];
            foreach ($shared as $word) {
                if (self::keyword_in_all_fields($word, $a) && self::keyword_in_all_fields($word, $b)) {
                    $qualified[] = $word;
                }
            }
            if (count($qualified) < 2) {
                continue;
            }

            $phrases = self::shared_phrases($a['words'], $b['words']);
            $qualified_phrases = [];
            foreach ($phrases as $phrase) {
                if (self::keyword_in_all_fields($phrase, $a) && self::keyword_in_all_fields($phrase, $b)) {
                    $qualified_phrases[] = $phrase;
                }
            }

            $qualified_count = count($qualified);
            $union = count($a['words']) + count($b['words']) - count($shared);
            $similarity = $union > 0 ? (int) round(($qualified_count / $union) * 100) : 0;
            $subset = ($qualified_count === count($a['words']) || $qualified_count === count($b['words']));
            $risk = ($qualified_count >= 3 || !empty($qualified_phrases) || $subset) ? 'high' : 'medium';
            if ($risk === 'high') {
                $high_risk++;
            }
            foreach ($qualified as $word) {
                $topics[$word] = true;
            }

            $display = !empty($qualified_phrases) ? $qualified_phrases : array_slice($qualified, 0, 6);
            $conflicts[] = [
                'a'          => $a,
                'b'          => $b,
                'shared'     => $display,
                'shared_ct'  => $qualified_count,
                'similarity' => $similarity,
                'risk'       => $risk,
            ];
        }

        usort($conflicts, function ($x, $y) {
            if ($x['shared_ct'] === $y['shared_ct']) {
                return $y['similarity'] <=> $x['similarity'];
            }
            return $y['shared_ct'] <=> $x['shared_ct'];
        });

        $total_conflicts = count($conflicts);
        $conflicts = array_slice($conflicts, 0, self::MAX_CONFLICTS);

        $payload = [];
        foreach ($conflicts as $conflict) {
            $payload[] = [
                'id'         => $conflict['a']['id'] . '-' . $conflict['b']['id'],
                'a'          => [
                    'id'         => $conflict['a']['id'],
                    'title'      => $conflict['a']['title'],
                    'status'     => $conflict['a']['status'],
                    'type'       => $conflict['a']['type'],
                    'type_label' => $conflict['a']['type_label'],
                    'url'        => $conflict['a']['url'],
                    'edit_url'   => $conflict['a']['edit_url'],
                ],
                'b'          => [
                    'id'         => $conflict['b']['id'],
                    'title'      => $conflict['b']['title'],
                    'status'     => $conflict['b']['status'],
                    'type'       => $conflict['b']['type'],
                    'type_label' => $conflict['b']['type_label'],
                    'url'        => $conflict['b']['url'],
                    'edit_url'   => $conflict['b']['edit_url'],
                ],
                'shared'     => $conflict['shared'],
                'shared_ct'  => $conflict['shared_ct'],
                'similarity' => $conflict['similarity'],
                'risk'       => $conflict['risk'],
            ];
        }

        return [
            'scanned'        => count($items),
            'conflict_count' => $total_conflicts,
            'high_risk'      => $high_risk,
            'topic_count'    => count($topics),
            'conflicts'      => $payload,
            'truncated'      => $total_conflicts > self::MAX_CONFLICTS,
            'types'          => $allowed_types,
            'generated_at'   => current_time('mysql'),
        ];
    }

    public function ajax_scan() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Permission denied.'], 403);
        }
        check_ajax_referer(self::NONCE_ACTION, 'nonce');
        wp_send_json_success(self::scan());
    }
}
