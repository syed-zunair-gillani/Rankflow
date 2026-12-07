<?php
if (!defined('ABSPATH')) {
    exit;
}

$rf_public_types = get_post_types(['public' => true], 'objects');
$rf_allowed_types = [];
foreach ($rf_public_types as $rf_pt_name => $rf_pt_obj) {
    if ($rf_pt_name === 'attachment') {
        continue;
    }
    $rf_allowed_types[$rf_pt_name] = $rf_pt_obj->labels->singular_name ? $rf_pt_obj->labels->singular_name : $rf_pt_name;
}

$rf_filter_type = isset($_GET['rf_link_type']) ? sanitize_key(wp_unslash($_GET['rf_link_type'])) : 'all';
if ($rf_filter_type !== 'all' && !isset($rf_allowed_types[$rf_filter_type])) {
    $rf_filter_type = 'all';
}
$rf_filter_status = isset($_GET['rf_link_status']) ? sanitize_key(wp_unslash($_GET['rf_link_status'])) : 'all';
if (!in_array($rf_filter_status, ['all', 'orphan', 'linked'], true)) {
    $rf_filter_status = 'all';
}
$rf_paged = isset($_GET['paged']) ? max(1, absint($_GET['paged'])) : 1;
$rf_per_page = 15;
$rf_active_tab = isset($_GET['rf_link_tab']) ? sanitize_key(wp_unslash($_GET['rf_link_tab'])) : 'suggestions';
if (!in_array($rf_active_tab, ['suggestions', 'content'], true)) {
    $rf_active_tab = 'suggestions';
}
if (!isset($_GET['rf_link_tab']) && $rf_paged > 1) {
    $rf_active_tab = 'content';
}

$rf_query_types = ($rf_filter_type === 'all') ? array_keys($rf_allowed_types) : [$rf_filter_type];
if (empty($rf_query_types)) {
    $rf_query_types = ['post', 'page'];
}

$rf_site_host = (string) wp_parse_url(home_url(), PHP_URL_HOST);
$rf_site_host = strtolower(preg_replace('/^www\./', '', $rf_site_host));

$rf_posts = get_posts([
    'post_type'      => $rf_query_types,
    'post_status'    => 'publish',
    'posts_per_page' => 200,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);

$rf_items = [];
$rf_total_outgoing = 0;
$rf_orphan_count = 0;
foreach ($rf_posts as $rf_post) {
    $rf_content = (string) $rf_post->post_content;
    $rf_internal_links = 0;
    if ($rf_content !== '' && preg_match_all('/<a\s[^>]*href=["\']([^"\']+)["\']/i', $rf_content, $rf_matches)) {
        foreach ($rf_matches[1] as $rf_href) {
            $rf_href = trim((string) $rf_href);
            if ($rf_href === '' || strpos($rf_href, '#') === 0 || strpos($rf_href, 'mailto:') === 0 || strpos($rf_href, 'tel:') === 0 || strpos($rf_href, 'javascript:') === 0) {
                continue;
            }
            $rf_href_host = (string) wp_parse_url($rf_href, PHP_URL_HOST);
            $rf_href_host = strtolower(preg_replace('/^www\./', '', $rf_href_host));
            if ($rf_href_host === '' || $rf_href_host === $rf_site_host) {
                $rf_internal_links++;
            }
        }
    }
    $rf_title = get_the_title($rf_post);
    if (trim((string) $rf_title) === '') {
        $rf_title = '(Untitled)';
    }
    $rf_item = [
        'id' => (int) $rf_post->ID,
        'title' => $rf_title,
        'type' => $rf_post->post_type,
        'type_label' => isset($rf_allowed_types[$rf_post->post_type]) ? $rf_allowed_types[$rf_post->post_type] : $rf_post->post_type,
        'url' => get_permalink($rf_post),
        'edit_url' => get_edit_post_link($rf_post->ID, ''),
        'internal_links' => $rf_internal_links,
        'word_count' => str_word_count(wp_strip_all_tags($rf_content)),
    ];
    $rf_items[] = $rf_item;
    $rf_total_outgoing += $rf_internal_links;
    if ($rf_internal_links === 0) {
        $rf_orphan_count++;
    }
}

$rf_total_pages_scanned = count($rf_items);
$rf_avg_links = $rf_total_pages_scanned > 0 ? round($rf_total_outgoing / $rf_total_pages_scanned, 1) : 0;

$rf_stop_words = ['the','and','for','with','your','you','are','how','what','why','from','that','this','into','our','best','top','new','guide','tips','ultimate','complete','learn','about','page','post','use','using','can','will','all','not','but','has','have','was','were','their','they','its','get','make','one','two','more','most','also','just','than'];
$rf_tokenize = function ($text) use ($rf_stop_words) {
    $text = strtolower(wp_strip_all_tags((string) $text));
    $text = preg_replace('/[^a-z0-9\s]/', ' ', $text);
    $parts = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
    $tokens = [];
    foreach ($parts as $part) {
        if (strlen($part) < 3 || in_array($part, $rf_stop_words, true)) {
            continue;
        }
        $tokens[$part] = true;
    }
    return array_keys($tokens);
};

$rf_index = [];
foreach ($rf_items as $rf_item) {
    $rf_index[$rf_item['id']] = $rf_tokenize($rf_item['title']);
}

$rf_suggestions = [];
$rf_used_pairs = [];
foreach ($rf_items as $rf_source) {
    $rf_source_tokens = isset($rf_index[$rf_source['id']]) ? $rf_index[$rf_source['id']] : [];
    $rf_best = null;
    $rf_best_score = -1;
    $rf_best_shared = [];
    foreach ($rf_items as $rf_target) {
        if ($rf_target['id'] === $rf_source['id']) {
            continue;
        }
        $rf_pair_key = $rf_source['id'] . ':' . $rf_target['id'];
        if (isset($rf_used_pairs[$rf_pair_key])) {
            continue;
        }
        $rf_target_tokens = isset($rf_index[$rf_target['id']]) ? $rf_index[$rf_target['id']] : [];
        $rf_shared = (!empty($rf_source_tokens) && !empty($rf_target_tokens)) ? array_values(array_intersect($rf_source_tokens, $rf_target_tokens)) : [];
        $rf_score = count($rf_shared);
        if ($rf_score === 0) {
            $rf_score = 0.1 + min(0.5, $rf_target['word_count'] / 5000);
        }
        if ($rf_score > $rf_best_score) {
            $rf_best_score = $rf_score;
            $rf_best = $rf_target;
            $rf_best_shared = $rf_shared;
        }
    }
    if ($rf_best) {
        $rf_anchor = $rf_best['title'];
        if (!empty($rf_best_shared)) {
            $rf_reason = 'Related topic keywords found (' . implode(', ', array_slice($rf_best_shared, 0, 3)) . ').';
        } elseif ($rf_source['internal_links'] === 0) {
            $rf_reason = 'Source page has no internal links. Link to a relevant page to strengthen site structure.';
        } else {
            $rf_reason = 'Suggested related destination to improve internal navigation.';
        }
        $rf_suggestions[] = [
            'source' => $rf_source,
            'target' => $rf_best,
            'anchor' => $rf_anchor,
            'reason' => $rf_reason,
        ];
        $rf_used_pairs[$rf_source['id'] . ':' . $rf_best['id']] = true;
    }
    if (count($rf_suggestions) >= 10) {
        break;
    }
}

$rf_filtered_items = array_values(array_filter($rf_items, function ($item) use ($rf_filter_status) {
    if ($rf_filter_status === 'orphan') {
        return (int) $item['internal_links'] === 0;
    }
    if ($rf_filter_status === 'linked') {
        return (int) $item['internal_links'] > 0;
    }
    return true;
}));

$rf_filtered_total = count($rf_filtered_items);
$rf_total_pages = max(1, (int) ceil($rf_filtered_total / $rf_per_page));
if ($rf_paged > $rf_total_pages) {
    $rf_paged = $rf_total_pages;
}
$rf_offset = ($rf_paged - 1) * $rf_per_page;
$rf_paged_items = array_slice($rf_filtered_items, $rf_offset, $rf_per_page);
$rf_suggestion_count = count($rf_suggestions);

$rf_base_args = [
    'page' => 'rankflow-internal-linking',
    'rf_link_type' => $rf_filter_type,
    'rf_link_status' => $rf_filter_status,
    'rf_link_tab' => 'content',
];
$rf_page_url = function ($page_num) use ($rf_base_args) {
    $rf_base_args['paged'] = max(1, (int) $page_num);
    return add_query_arg($rf_base_args, admin_url('admin.php'));
};
$rf_from = $rf_filtered_total > 0 ? $rf_offset + 1 : 0;
$rf_to = min($rf_offset + count($rf_paged_items), $rf_filtered_total);
?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Internal Linking</h1>
        <p class="rf-page-sub">Discover internal link opportunities from your published content to strengthen site structure.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-primary" type="button" data-demo-action="AI-powered link analysis will run via RankFlow server."><i data-lucide="sparkles"></i><span>Analyze Links</span></button>
    </div>
</div>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="link-2"></i></div></div><div class="rf-metric-label">Suggestions</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_suggestion_count)); ?></div><div class="rf-metric-meta">Based on current content</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="check-circle-2"></i></div></div><div class="rf-metric-label">Applied</div><div class="rf-metric-value">0</div><div class="rf-metric-meta">Apply actions available after connect</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="unlink"></i></div></div><div class="rf-metric-label">Orphan Pages</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_orphan_count)); ?></div><div class="rf-metric-meta">No outgoing internal links detected</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="network"></i></div></div><div class="rf-metric-label">Avg. Links / Page</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_avg_links, 1)); ?></div><div class="rf-metric-meta">Outgoing internal links (scanned)</div></div>
</div>

<div class="rf-card rf-card-pad">
    <div class="rf-card-header">
        <div><h3 class="rf-card-title">Internal Linking</h3><p class="rf-card-sub">Review suggestions and monitor internal links across your published content.</p></div>
    </div>
    <div class="rf-tabs" data-tabs>
        <button class="rf-tab <?php echo $rf_active_tab === 'suggestions' ? 'is-active' : ''; ?>" type="button" data-tab="suggestions">Link Suggestions <span class="rf-tab-count"><?php echo esc_html(number_format_i18n($rf_suggestion_count)); ?></span></button>
        <button class="rf-tab <?php echo $rf_active_tab === 'content' ? 'is-active' : ''; ?>" type="button" data-tab="content">Content Internal Links <span class="rf-tab-count"><?php echo esc_html(number_format_i18n($rf_filtered_total)); ?></span></button>
    </div>

    <div class="rf-tab-panel <?php echo $rf_active_tab === 'suggestions' ? 'is-active' : ''; ?>" data-tab-panel="suggestions">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Link Suggestions</h3><p class="rf-card-sub">Review suggestions generated from your published content. RankFlow never changes content without your approval.</p></div>
        </div>
            <div class="rf-table-wrap">
                <table class="rf-table">
                    <thead><tr><th>Source Page</th><th>Suggested Anchor Text</th><th>Destination Page</th><th>Reason</th><th>Action</th></tr></thead>
                    <tbody>
                <?php if (!empty($rf_suggestions)) : ?>
                    <?php foreach ($rf_suggestions as $rf_suggestion) : ?>
                        <tr>
                            <td class="rf-keyword-cell">
                                <div class="rf-link-source">
                                    <span class="rf-type-pill"><?php echo esc_html($rf_suggestion['source']['type_label']); ?></span>
                                    <?php if (!empty($rf_suggestion['source']['edit_url'])) : ?>
                                        <a class="rf-link" href="<?php echo esc_url($rf_suggestion['source']['edit_url']); ?>"><?php echo esc_html($rf_suggestion['source']['title']); ?></a>
                                    <?php else : ?>
                                        <?php echo esc_html($rf_suggestion['source']['title']); ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><span class="rf-badge purple"><?php echo esc_html(wp_trim_words($rf_suggestion['anchor'], 6, '...')); ?></span></td>
                            <td>
                                <div class="rf-link-source">
                                    <span class="rf-type-pill"><?php echo esc_html($rf_suggestion['target']['type_label']); ?></span>
                                    <?php if (!empty($rf_suggestion['target']['edit_url'])) : ?>
                                        <a class="rf-link" href="<?php echo esc_url($rf_suggestion['target']['edit_url']); ?>"><?php echo esc_html($rf_suggestion['target']['title']); ?></a>
                                    <?php else : ?>
                                        <?php echo esc_html($rf_suggestion['target']['title']); ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="rf-text-muted" style="white-space:normal;min-width:220px;"><?php echo esc_html($rf_suggestion['reason']); ?></td>
                            <td>
                                <div class="rf-flex" style="gap:8px;flex-wrap:wrap;">
                                    <button class="rf-btn rf-btn-success-soft rf-btn-sm" type="button" data-demo-action="Will apply when connected.">Approve</button>
                                    <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url($rf_suggestion['source']['url']); ?>" target="_blank" rel="noopener noreferrer">View</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5">
                            <div class="rf-empty-state">
                                <div class="rf-empty-icon"><i data-lucide="link-2"></i></div>
                                <div class="rf-empty-title">No link suggestions found</div>
                                <p class="rf-empty-desc">Publish more content (posts, pages, or products) to generate internal linking suggestions.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <div class="rf-tab-panel <?php echo $rf_active_tab === 'content' ? 'is-active' : ''; ?>" data-tab-panel="content">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Content Internal Links</h3><p class="rf-card-sub">Published content and detected outgoing internal links.</p></div>
            <form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>" class="rf-inline-filter">
                <input type="hidden" name="page" value="rankflow-internal-linking">
                <input type="hidden" name="paged" value="1">
                <input type="hidden" name="rf_link_tab" value="content">
            <label class="rf-filter-label" for="rf-link-type">Type</label>
            <select class="rf-select" id="rf-link-type" name="rf_link_type">
                <option value="all" <?php selected($rf_filter_type, 'all'); ?>>All types</option>
                <?php foreach ($rf_allowed_types as $rf_type_name => $rf_type_label) : ?>
                    <option value="<?php echo esc_attr($rf_type_name); ?>" <?php selected($rf_filter_type, $rf_type_name); ?>><?php echo esc_html($rf_type_label); ?></option>
                <?php endforeach; ?>
            </select>
            <label class="rf-filter-label" for="rf-link-status">Status</label>
            <select class="rf-select" id="rf-link-status" name="rf_link_status">
                <option value="all" <?php selected($rf_filter_status, 'all'); ?>>All</option>
                <option value="orphan" <?php selected($rf_filter_status, 'orphan'); ?>>Orphan (no links)</option>
                <option value="linked" <?php selected($rf_filter_status, 'linked'); ?>>Has internal links</option>
            </select>
            <button class="rf-btn rf-btn-secondary rf-btn-sm" type="submit">Apply</button>
        </form>
    </div>
    <div class="rf-table-wrap">
        <table class="rf-table">
            <thead><tr><th>Title</th><th>Type</th><th>Outgoing Internal Links</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                <?php if (!empty($rf_paged_items)) : ?>
                    <?php foreach ($rf_paged_items as $rf_item) : ?>
                        <tr>
                            <td class="rf-keyword-cell">
                                <?php if (!empty($rf_item['edit_url'])) : ?>
                                    <a class="rf-link" href="<?php echo esc_url($rf_item['edit_url']); ?>"><?php echo esc_html($rf_item['title']); ?></a>
                                <?php else : ?>
                                    <?php echo esc_html($rf_item['title']); ?>
                                <?php endif; ?>
                            </td>
                            <td><span class="rf-type-pill"><?php echo esc_html($rf_item['type_label']); ?></span></td>
                            <td><?php echo esc_html(number_format_i18n($rf_item['internal_links'])); ?></td>
                            <td>
                                <?php if ((int) $rf_item['internal_links'] === 0) : ?>
                                    <span class="rf-badge orange">Orphan</span>
                                <?php else : ?>
                                    <span class="rf-badge green">Linked</span>
                                <?php endif; ?>
                            </td>
                            <td><a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url($rf_item['url']); ?>" target="_blank" rel="noopener noreferrer">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5">
                            <div class="rf-empty-state">
                                <div class="rf-empty-icon"><i data-lucide="file-search"></i></div>
                                <div class="rf-empty-title">No content found</div>
                                <p class="rf-empty-desc">No published content matches the selected filters.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="rf-table-footer">
        <div class="rf-text-muted" style="font-size:12px;font-weight:600;">
            Showing <?php echo esc_html(number_format_i18n($rf_from)); ?>-<?php echo esc_html(number_format_i18n($rf_to)); ?> of <?php echo esc_html(number_format_i18n($rf_filtered_total)); ?> filtered item<?php echo $rf_filtered_total === 1 ? '' : 's'; ?> (<?php echo esc_html(number_format_i18n($rf_total_pages_scanned)); ?> scanned)
        </div>
        <div class="rf-pagination">
            <?php if ($rf_paged > 1) : ?>
                <a class="rf-page-link" href="<?php echo esc_url($rf_page_url($rf_paged - 1)); ?>">Previous</a>
            <?php else : ?>
                <span class="rf-page-link is-disabled">Previous</span>
            <?php endif; ?>
            <span class="rf-page-current">Page <?php echo esc_html(number_format_i18n($rf_paged)); ?> of <?php echo esc_html(number_format_i18n($rf_total_pages)); ?></span>
            <?php if ($rf_paged < $rf_total_pages) : ?>
                <a class="rf-page-link" href="<?php echo esc_url($rf_page_url($rf_paged + 1)); ?>">Next</a>
            <?php else : ?>
                <span class="rf-page-link is-disabled">Next</span>
            <?php endif; ?>
        </div>
    </div>
    </div>
</div>








