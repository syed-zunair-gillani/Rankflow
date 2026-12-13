<?php
if (!defined('ABSPATH')) {
    exit;
}

$rf_defaults = class_exists('RankFlow_Global_Meta') ? RankFlow_Global_Meta::get_defaults() : [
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

$rf_saved = get_option('rankflow_global_meta', []);
if (!is_array($rf_saved)) {
    $rf_saved = [];
}
$rf_meta = array_merge($rf_defaults, array_intersect_key($rf_saved, $rf_defaults));
$rf_notice = '';
$rf_notice_type = 'success';

if (isset($_POST['rankflow_global_meta_save'], $_POST['rankflow_global_meta_nonce'])) {
    $rf_nonce = sanitize_text_field(wp_unslash($_POST['rankflow_global_meta_nonce']));
    if (!current_user_can('manage_options') || !wp_verify_nonce($rf_nonce, 'rankflow_global_meta_save')) {
        $rf_notice = 'Unable to save global meta settings.';
        $rf_notice_type = 'warn';
    } else {
        $rf_meta['separator'] = sanitize_text_field(wp_unslash($_POST['separator'] ?? $rf_defaults['separator']));
        $rf_meta['title_home'] = sanitize_text_field(wp_unslash($_POST['title_home'] ?? ''));
        $rf_meta['title_post'] = sanitize_text_field(wp_unslash($_POST['title_post'] ?? ''));
        $rf_meta['title_page'] = sanitize_text_field(wp_unslash($_POST['title_page'] ?? ''));
        $rf_meta['title_product'] = sanitize_text_field(wp_unslash($_POST['title_product'] ?? ''));
        $rf_meta['desc_home'] = sanitize_textarea_field(wp_unslash($_POST['desc_home'] ?? ''));
        $rf_meta['desc_post'] = sanitize_textarea_field(wp_unslash($_POST['desc_post'] ?? ''));
        $rf_meta['desc_page'] = sanitize_textarea_field(wp_unslash($_POST['desc_page'] ?? ''));
        $rf_meta['desc_product'] = sanitize_textarea_field(wp_unslash($_POST['desc_product'] ?? ''));
        $rf_meta['robots_index'] = isset($_POST['robots_index']) ? '1' : '0';
        $rf_meta['robots_follow'] = isset($_POST['robots_follow']) ? '1' : '0';
        $rf_meta['og_enabled'] = isset($_POST['og_enabled']) ? '1' : '0';
        $rf_meta['twitter_enabled'] = isset($_POST['twitter_enabled']) ? '1' : '0';
        $rf_meta['twitter_card'] = sanitize_key(wp_unslash($_POST['twitter_card'] ?? 'summary_large_image'));
        if (!in_array($rf_meta['twitter_card'], ['summary', 'summary_large_image'], true)) {
            $rf_meta['twitter_card'] = 'summary_large_image';
        }
        if (isset($_POST['robots_section'])) {
            $rf_meta['robots_txt_enabled'] = isset($_POST['robots_txt_enabled']) ? '1' : '0';
            $rf_meta['robots_txt_content'] = sanitize_textarea_field(wp_unslash($_POST['robots_txt_content'] ?? ''));
        }
        if (isset($_POST['sitemap_section'])) {
            $rf_meta['sitemap_enabled'] = isset($_POST['sitemap_enabled']) ? '1' : '0';
            $rf_meta['sitemap_users'] = isset($_POST['sitemap_users']) ? '1' : '0';
            $rf_meta['sitemap_taxonomies'] = isset($_POST['sitemap_taxonomies']) ? '1' : '0';
            $rf_meta['sitemap_url'] = esc_url_raw(wp_unslash($_POST['sitemap_url'] ?? ''));
            if ($rf_meta['sitemap_url'] === '') {
                $rf_meta['sitemap_url'] = home_url('/sitemap_index.xml');
            }
            $rf_meta['sitemap_max_urls'] = (string) max(1, absint($_POST['sitemap_max_urls'] ?? 2000));
            $rf_meta['sitemap_exclude_ids'] = implode(',', array_values(array_unique(array_filter(array_map('absint', preg_split('/[\s,]+/', (string) wp_unslash($_POST['sitemap_exclude_ids'] ?? ''), -1, PREG_SPLIT_NO_EMPTY))))));

            $rf_all_types = get_post_types(['public' => true], 'names');
            unset($rf_all_types['attachment']);
            $rf_all_types = array_keys($rf_all_types);
            $rf_submitted_types = isset($_POST['sitemap_include_types']) ? array_map('sanitize_key', (array) wp_unslash($_POST['sitemap_include_types'])) : [];
            $rf_submitted_types = array_values(array_intersect($rf_all_types, $rf_submitted_types));
            $rf_meta['sitemap_include_types'] = (count($rf_all_types) > 0 && count($rf_submitted_types) === count($rf_all_types)) ? '*' : implode(',', $rf_submitted_types);

            $rf_all_taxes = array_keys(get_taxonomies(['public' => true], 'names'));
            $rf_submitted_taxes = isset($_POST['sitemap_include_taxonomies']) ? array_map('sanitize_key', (array) wp_unslash($_POST['sitemap_include_taxonomies'])) : [];
            $rf_submitted_taxes = array_values(array_intersect($rf_all_taxes, $rf_submitted_taxes));
            $rf_meta['sitemap_include_taxonomies'] = (count($rf_all_taxes) > 0 && count($rf_submitted_taxes) === count($rf_all_taxes)) ? '*' : implode(',', $rf_submitted_taxes);

            $rf_meta['sitemap_posts'] = '1';
            $rf_meta['sitemap_pages'] = '1';
        }
        update_option('rankflow_global_meta', $rf_meta, false);
        $rf_notice = 'Global meta settings saved.';
        $rf_notice_type = 'success';
    }
}

$rf_home_url = home_url('/');
$rf_site_name = get_bloginfo('name');
$rf_tagline = get_bloginfo('description');
$rf_sample_post = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 1, 'orderby' => 'date', 'order' => 'DESC']);
$rf_sample = !empty($rf_sample_post) ? $rf_sample_post[0] : null;
$rf_sample_title = $rf_sample ? get_the_title($rf_sample) : 'Sample Post Title';
$rf_sample_excerpt = $rf_sample ? wp_trim_words(wp_strip_all_tags((string) $rf_sample->post_excerpt !== '' ? $rf_sample->post_excerpt : $rf_sample->post_content), 24, '...') : 'Sample meta description generated from your content excerpt.';
$rf_sitemap_url = !empty($rf_meta['sitemap_url']) ? $rf_meta['sitemap_url'] : home_url('/sitemap_index.xml');
$rf_robots_url = home_url('/robots.txt');
$rf_robots_file = ABSPATH . 'robots.txt';
$rf_physical_robots = file_exists($rf_robots_file);
$rf_home_path = (string) wp_parse_url(home_url('/'), PHP_URL_PATH);
$rf_robots_subdir = ($rf_home_path !== '' && $rf_home_path !== '/');
$rf_sitemaps_available = function_exists('wp_sitemaps_get_server');
$rf_sitemap_module = class_exists('RankFlow_Modules') ? RankFlow_Modules::is_enabled('sitemap') : true;
$rf_robots_module = class_exists('RankFlow_Modules') ? RankFlow_Modules::is_enabled('robots') : true;

$rf_type_options = [];
foreach (get_post_types(['public' => true], 'objects') as $rf_type_key => $rf_type_obj) {
    if ($rf_type_key === 'attachment') {
        continue;
    }
    $rf_type_options[$rf_type_key] = $rf_type_obj->labels->singular_name ? $rf_type_obj->labels->singular_name : $rf_type_key;
}
$rf_tax_options = [];
foreach (get_taxonomies(['public' => true], 'objects') as $rf_tax_key => $rf_tax_obj) {
    $rf_tax_options[$rf_tax_key] = $rf_tax_obj->labels->singular_name ? $rf_tax_obj->labels->singular_name : $rf_tax_key;
}
$rf_include_types_raw = (string) ($rf_meta['sitemap_include_types'] ?? '*');
$rf_include_taxes_raw = (string) ($rf_meta['sitemap_include_taxonomies'] ?? '*');
$rf_selected_types = $rf_include_types_raw === '*' ? array_keys($rf_type_options) : array_filter(array_map('trim', explode(',', $rf_include_types_raw)));
$rf_selected_taxes = $rf_include_taxes_raw === '*' ? array_keys($rf_tax_options) : array_filter(array_map('trim', explode(',', $rf_include_taxes_raw)));

$rf_sitemap_source = 'WordPress core';
if (defined('WPSEO_VERSION')) {
    $rf_sitemap_source = 'Yoast SEO';
} elseif (defined('RANK_MATH_VERSION') || class_exists('RankMath')) {
    $rf_sitemap_source = 'Rank Math SEO';
} elseif (defined('AIOSEO_VERSION')) {
    $rf_sitemap_source = 'AIOSEO';
} elseif (!function_exists('wp_sitemaps_get_server')) {
    $rf_sitemap_source = 'Not detected';
}
$rf_sitemap_nonce = class_exists('RankFlow_Global_Meta') ? RankFlow_Global_Meta::sitemap_nonce() : '';
$rf_robots_nonce = class_exists('RankFlow_Global_Meta') ? RankFlow_Global_Meta::robots_nonce() : '';
$rf_robots_preview = class_exists('RankFlow_Global_Meta') ? RankFlow_Global_Meta::expand_robots_tokens((string) $rf_meta['robots_txt_content']) : (string) $rf_meta['robots_txt_content'];

$rf_replace = function ($template, $title, $excerpt) use ($rf_meta, $rf_site_name, $rf_tagline) {
    $value = (string) $template;
    $value = str_replace(
        ['%sitename%', '%tagline%', '%sep%', '%title%', '%excerpt%'],
        [$rf_site_name, $rf_tagline, $rf_meta['separator'], $title, $excerpt],
        $value
    );
    $value = preg_replace('/\s+/', ' ', trim($value));
    return $value;
};

$rf_preview_home_title = $rf_replace($rf_meta['title_home'], $rf_site_name, $rf_tagline);
$rf_preview_home_desc = $rf_replace($rf_meta['desc_home'], $rf_site_name, $rf_tagline);
$rf_preview_post_title = $rf_replace($rf_meta['title_post'], $rf_sample_title, $rf_sample_excerpt);
$rf_preview_post_desc = $rf_replace($rf_meta['desc_post'], $rf_sample_title, $rf_sample_excerpt);
?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Global Meta</h1>
        <p class="rf-page-sub">Set default SEO titles, meta descriptions, and social meta templates for your site.</p>
    </div>
    <div class="rf-page-actions">
        <span class="rf-text-muted" style="font-size:12px;font-weight:600;">Templates saved locally in WordPress</span>
    </div>
</div>

<?php if ($rf_notice !== '') : ?>
    <div class="rf-notice <?php echo esc_attr($rf_notice_type === 'warn' ? 'warn' : 'success'); ?>" style="margin-bottom:20px;"><i data-lucide="<?php echo $rf_notice_type === 'warn' ? 'alert-triangle' : 'check-circle-2'; ?>"></i><span><?php echo esc_html($rf_notice); ?></span></div>
<?php endif; ?>

<form method="post">
    <?php wp_nonce_field('rankflow_global_meta_save', 'rankflow_global_meta_nonce'); ?>
    <input type="hidden" name="rankflow_global_meta_save" value="1">

    <div class="rf-grid-4 rf-mb-24">
        <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="globe"></i></div></div><div class="rf-metric-label">Site</div><div class="rf-metric-value" style="font-size:20px;line-height:1.3;"><?php echo esc_html($rf_site_name ?: '—'); ?></div><div class="rf-metric-meta">Global meta source</div></div>
        <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="type"></i></div></div><div class="rf-metric-label">Title Separator</div><div class="rf-metric-value"><?php echo esc_html($rf_meta['separator']); ?></div><div class="rf-metric-meta">Used by %sep%</div></div>
        <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="bot"></i></div></div><div class="rf-metric-label">Default Robots</div><div class="rf-metric-value" style="font-size:22px;"><?php echo ($rf_meta['robots_index'] === '1' ? 'Index' : 'Noindex'); ?></div><div class="rf-metric-meta"><?php echo ($rf_meta['robots_follow'] === '1' ? 'Follow' : 'Nofollow'); ?></div></div>
        <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="share-2"></i></div></div><div class="rf-metric-label">Social Meta</div><div class="rf-metric-value" style="font-size:22px;"><?php echo ($rf_meta['og_enabled'] === '1' || $rf_meta['twitter_enabled'] === '1') ? 'Enabled' : 'Off'; ?></div><div class="rf-metric-meta">Open Graph / Twitter</div></div>
    </div>

    <div class="rf-split rf-mb-24">
        <div class="rf-card rf-card-pad">
            <div class="rf-card-header">
                <div><h3 class="rf-card-title">Title & Description Templates</h3><p class="rf-card-sub">Use variables: <code>%sitename%</code>, <code>%tagline%</code>, <code>%title%</code>, <code>%excerpt%</code>, <code>%sep%</code></p></div>
            </div>

            <div class="rf-field">
                <label class="rf-label" for="rf-separator">Title separator</label>
                <input class="rf-input" id="rf-separator" name="separator" type="text" value="<?php echo esc_attr($rf_meta['separator']); ?>" maxlength="10" style="max-width:160px;">
            </div>

            <div class="rf-field">
                <label class="rf-label" for="rf-title-home">Homepage title</label>
                <input class="rf-input" id="rf-title-home" name="title_home" type="text" value="<?php echo esc_attr($rf_meta['title_home']); ?>">
            </div>
            <div class="rf-field">
                <label class="rf-label" for="rf-desc-home">Homepage meta description</label>
                <textarea class="rf-textarea" id="rf-desc-home" name="desc_home" rows="3"><?php echo esc_textarea($rf_meta['desc_home']); ?></textarea>
            </div>

            <div class="rf-field">
                <label class="rf-label" for="rf-title-post">Posts title template</label>
                <input class="rf-input" id="rf-title-post" name="title_post" type="text" value="<?php echo esc_attr($rf_meta['title_post']); ?>">
            </div>
            <div class="rf-field">
                <label class="rf-label" for="rf-desc-post">Posts meta description template</label>
                <textarea class="rf-textarea" id="rf-desc-post" name="desc_post" rows="3"><?php echo esc_textarea($rf_meta['desc_post']); ?></textarea>
            </div>

            <div class="rf-field">
                <label class="rf-label" for="rf-title-page">Pages title template</label>
                <input class="rf-input" id="rf-title-page" name="title_page" type="text" value="<?php echo esc_attr($rf_meta['title_page']); ?>">
            </div>
            <div class="rf-field">
                <label class="rf-label" for="rf-desc-page">Pages meta description template</label>
                <textarea class="rf-textarea" id="rf-desc-page" name="desc_page" rows="3"><?php echo esc_textarea($rf_meta['desc_page']); ?></textarea>
            </div>

            <div class="rf-field">
                <label class="rf-label" for="rf-title-product">Products title template</label>
                <input class="rf-input" id="rf-title-product" name="title_product" type="text" value="<?php echo esc_attr($rf_meta['title_product']); ?>">
            </div>
            <div class="rf-field" style="margin-bottom:0;">
                <label class="rf-label" for="rf-desc-product">Products meta description template</label>
                <textarea class="rf-textarea" id="rf-desc-product" name="desc_product" rows="3"><?php echo esc_textarea($rf_meta['desc_product']); ?></textarea>
            </div>
        </div>

        <div class="rf-card rf-card-pad">
            <div class="rf-card-header">
                <div><h3 class="rf-card-title">Search Preview</h3><p class="rf-card-sub">Live preview based on your templates and site data.</p></div>
            </div>

            <div class="rf-serp-preview">
                <div class="rf-serp-url"><?php echo esc_html($rf_home_url); ?></div>
                <div class="rf-serp-title"><?php echo esc_html($rf_preview_home_title ?: $rf_site_name); ?></div>
                <div class="rf-serp-desc"><?php echo esc_html($rf_preview_home_desc ?: $rf_tagline); ?></div>
            </div>

            <div class="rf-serp-preview" style="margin-top:16px;">
                <div class="rf-serp-url"><?php echo esc_html($rf_sample ? get_permalink($rf_sample) : home_url('/sample-post/')); ?></div>
                <div class="rf-serp-title"><?php echo esc_html($rf_preview_post_title ?: $rf_sample_title); ?></div>
                <div class="rf-serp-desc"><?php echo esc_html($rf_preview_post_desc ?: $rf_sample_excerpt); ?></div>
            </div>

            <div class="rf-note-box" style="margin-top:18px;">
                <div class="rf-note-title">Variables</div>
                <div class="rf-note-text"><code>%sitename%</code> site name, <code>%tagline%</code> tagline, <code>%title%</code> content title, <code>%excerpt%</code> content excerpt, <code>%sep%</code> separator.</div>
            </div>
        </div>
    </div>

    <div class="rf-split-equal rf-mb-24">
        <div class="rf-card rf-card-pad">
            <div class="rf-card-header">
                <div><h3 class="rf-card-title">Robots & Indexing Defaults</h3><p class="rf-card-sub">Default indexing behavior for search engines.</p></div>
            </div>
            <label class="rf-check-row"><input type="checkbox" name="robots_index" value="1" <?php checked($rf_meta['robots_index'], '1'); ?>><span><strong>Allow indexing (index)</strong><small>Let search engines index pages by default.</small></span></label>
            <label class="rf-check-row"><input type="checkbox" name="robots_follow" value="1" <?php checked($rf_meta['robots_follow'], '1'); ?>><span><strong>Follow links (follow)</strong><small>Allow search engines to follow links by default.</small></span></label>
        </div>

        <div class="rf-card rf-card-pad">
            <div class="rf-card-header">
                <div><h3 class="rf-card-title">Social Meta Defaults</h3><p class="rf-card-sub">Control default Open Graph and Twitter card settings.</p></div>
            </div>
            <label class="rf-check-row"><input type="checkbox" name="og_enabled" value="1" <?php checked($rf_meta['og_enabled'], '1'); ?>><span><strong>Enable Open Graph tags</strong><small>Use title/description templates for social sharing.</small></span></label>
            <label class="rf-check-row"><input type="checkbox" name="twitter_enabled" value="1" <?php checked($rf_meta['twitter_enabled'], '1'); ?>><span><strong>Enable Twitter card tags</strong><small>Output Twitter card meta tags by default.</small></span></label>
            <div class="rf-field" style="margin-top:14px;margin-bottom:0;">
                <label class="rf-label" for="rf-twitter-card">Twitter card type</label>
                <select class="rf-select" id="rf-twitter-card" name="twitter_card">
                    <option value="summary_large_image" <?php selected($rf_meta['twitter_card'], 'summary_large_image'); ?>>Summary Large Image</option>
                    <option value="summary" <?php selected($rf_meta['twitter_card'], 'summary'); ?>>Summary</option>
                </select>
            </div>
        </div>
    </div>

    <?php if ($rf_robots_module) : ?>
    <div class="rf-card rf-card-pad rf-mb-24" id="rf-robots-card" data-nonce="<?php echo esc_attr($rf_robots_nonce); ?>" data-sitemap="<?php echo esc_url($rf_sitemap_url); ?>" data-home="<?php echo esc_url(home_url('/')); ?>" data-site="<?php echo esc_url(site_url('/')); ?>">
        <input type="hidden" name="robots_section" value="1">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Robots.txt</h3><p class="rf-card-sub">Manage the virtual robots.txt output WordPress serves.</p></div>
            <div class="rf-flex" style="gap:10px;flex-wrap:wrap;">
                <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url($rf_robots_url); ?>" target="_blank" rel="noopener noreferrer"><i data-lucide="external-link"></i><span>Open robots.txt</span></a>
                <button class="rf-btn rf-btn-primary rf-btn-sm" type="button" id="rf-robots-test" data-nonce="<?php echo esc_attr($rf_robots_nonce); ?>"><i data-lucide="activity"></i><span>Test robots.txt</span></button>
            </div>
        </div>
        <?php if ($rf_robots_subdir) : ?>
        <div class="rf-notice warn" style="margin-bottom:14px;"><i data-lucide="alert-triangle"></i><span>WordPress is installed in a subdirectory (<code><?php echo esc_html($rf_home_path); ?></code>). The plugin routes <code>robots.txt</code> to WordPress so it can be served here; this requires pretty permalinks / mod_rewrite (<code>.htaccess</code>). A physical <code>robots.txt</code> file overrides the virtual one.</span></div>
        <?php endif; ?>
        <label class="rf-check-row"><input type="checkbox" name="robots_txt_enabled" value="1" <?php checked($rf_meta['robots_txt_enabled'], '1'); ?>><span><strong>Enable custom robots.txt</strong><small>Override WordPress's virtual robots.txt content with the text below.</small></span></label>

        <div class="rf-flex" style="gap:8px;flex-wrap:wrap;margin:12px 0;">
            <span class="rf-text-muted" style="font-size:12px;align-self:center;">Quick insert:</span>
            <button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-robots-insert="allow">Allow all</button>
            <button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-robots-insert="admin">Disallow wp-admin</button>
            <button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-robots-insert="search">Disallow search</button>
            <button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-robots-insert="crawl">Crawl-delay</button>
            <button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-robots-insert="sitemap">Sitemap line</button>
        </div>

        <div class="rf-field" style="margin-bottom:0;">
            <label class="rf-label" for="rf-robots-txt">Robots.txt content</label>
            <textarea class="rf-textarea rf-code-textarea" id="rf-robots-txt" name="robots_txt_content" rows="8"><?php echo esc_textarea($rf_meta['robots_txt_content']); ?></textarea>
            <div class="rf-field-hint">Served at <code><?php echo esc_html($rf_robots_url); ?></code>. Tokens: <code>%sitemap%</code>, <code>%home_url%</code>, <code>%site_url%</code> expand automatically. <?php echo $rf_physical_robots ? 'A physical robots.txt file exists in the site root and may override this.' : 'No physical robots.txt file detected in site root.'; ?> <span id="rf-robots-status"></span></div>
        </div>

        <?php if ($rf_physical_robots) : ?>
        <div class="rf-notice warn" style="margin-top:14px;"><i data-lucide="alert-triangle"></i><span>A physical <code>robots.txt</code> file was found in the site root. The web server serves that file directly, so the virtual content below may not be applied until it is removed.</span></div>
        <?php endif; ?>

        <div class="rf-field" style="margin-top:14px;margin-bottom:0;">
            <label class="rf-label" for="rf-robots-preview">Live preview (tokens resolved)</label>
            <pre class="rf-robots-preview" id="rf-robots-preview"><?php echo esc_html($rf_robots_preview); ?></pre>
        </div>
    </div>
    <?php else : ?>
    <div class="rf-notice info rf-mb-24"><i data-lucide="info"></i><span>Robots.txt settings are hidden. Enable the <strong>Robots.txt</strong> module in <a class="rf-link" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-modules')); ?>">Modules</a> to manage them here.</span></div>
    <?php endif; ?>

    <?php if ($rf_sitemap_module) : ?>
    <div class="rf-card rf-card-pad rf-mb-24" id="rf-sitemap-card" data-nonce="<?php echo esc_attr($rf_sitemap_nonce); ?>">
        <input type="hidden" name="sitemap_section" value="1">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Sitemap</h3><p class="rf-card-sub">Control WordPress core sitemap output and included content.</p></div>
            <div class="rf-flex" style="gap:10px;flex-wrap:wrap;">
                <a class="rf-btn rf-btn-secondary rf-btn-sm" id="rf-sitemap-open" href="<?php echo esc_url($rf_sitemap_url); ?>" target="_blank" rel="noopener noreferrer"><i data-lucide="external-link"></i><span>Open sitemap</span></a>
                <button class="rf-btn rf-btn-primary rf-btn-sm" type="button" id="rf-sitemap-test" data-nonce="<?php echo esc_attr($rf_sitemap_nonce); ?>"><i data-lucide="activity"></i><span>Test sitemap</span></button>
            </div>
        </div>

        <label class="rf-check-row"><input type="checkbox" name="sitemap_enabled" value="1" <?php checked($rf_meta['sitemap_enabled'], '1'); ?>><span><strong>Enable XML sitemap</strong><small>WordPress serves the sitemap for search engines.</small></span></label>

        <div class="rf-field" style="margin-top:16px;">
            <label class="rf-label" for="rf-sitemap-url">Sitemap URL</label>
            <input class="rf-input" id="rf-sitemap-url" name="sitemap_url" type="url" value="<?php echo esc_attr($rf_sitemap_url); ?>">
            <div class="rf-field-hint">Used by the Open and Test buttons. Detected source: <strong><?php echo esc_html($rf_sitemap_source); ?></strong>. <span id="rf-sitemap-status"></span></div>
        </div>

        <div class="rf-grid-2">
            <div class="rf-field">
                <label class="rf-label" for="rf-sitemap-max">URLs per sitemap page</label>
                <input class="rf-input" id="rf-sitemap-max" name="sitemap_max_urls" type="number" min="1" max="50000" step="1" value="<?php echo esc_attr($rf_meta['sitemap_max_urls']); ?>">
                <div class="rf-field-hint">Maximum entries per sitemap file (WordPress default is 2000).</div>
            </div>
            <div class="rf-field">
                <label class="rf-label" for="rf-sitemap-exclude">Exclude content IDs</label>
                <input class="rf-input" id="rf-sitemap-exclude" name="sitemap_exclude_ids" type="text" value="<?php echo esc_attr($rf_meta['sitemap_exclude_ids']); ?>" placeholder="e.g. 12, 48, 103">
                <div class="rf-field-hint">Comma-separated posts or pages to leave out of the sitemap.</div>
            </div>
        </div>

        <div class="rf-grid-2" style="gap:24px;margin-top:6px;">
            <div>
                <div class="rf-card-header" style="padding:0;border:0;display:block;margin-bottom:6px;">
                    <h3 class="rf-card-title" style="font-size:14px;">Post types</h3>
                    <p class="rf-card-sub">Choose which content types appear in the sitemap.</p>
                </div>
                <div style="max-height:340px;overflow:auto;">
                    <?php if (!empty($rf_type_options)) : ?>
                        <?php foreach ($rf_type_options as $rf_type_key => $rf_type_label) : ?>
                            <label class="rf-check-row"><input type="checkbox" name="sitemap_include_types[]" value="<?php echo esc_attr($rf_type_key); ?>" <?php checked(in_array($rf_type_key, $rf_selected_types, true)); ?>><span><strong><?php echo esc_html($rf_type_label); ?></strong><small><?php echo esc_html($rf_type_key); ?></small></span></label>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="rf-text-muted">No public post types found.</p>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <div class="rf-card-header" style="padding:0;border:0;display:block;margin-bottom:6px;">
                    <h3 class="rf-card-title" style="font-size:14px;">Taxonomies & authors</h3>
                    <p class="rf-card-sub">Choose which taxonomy archives are included.</p>
                </div>
                <div style="max-height:340px;overflow:auto;">
                    <label class="rf-check-row"><input type="checkbox" name="sitemap_taxonomies" value="1" <?php checked($rf_meta['sitemap_taxonomies'], '1'); ?>><span><strong>Include taxonomies</strong><small>Master switch for taxonomy archives.</small></span></label>
                    <label class="rf-check-row"><input type="checkbox" name="sitemap_users" value="1" <?php checked($rf_meta['sitemap_users'], '1'); ?>><span><strong>Include author archives</strong><small>Expose the user/author sitemap provider.</small></span></label>
                    <?php if (!empty($rf_tax_options)) : ?>
                        <?php foreach ($rf_tax_options as $rf_tax_key => $rf_tax_label) : ?>
                            <label class="rf-check-row"><input type="checkbox" name="sitemap_include_taxonomies[]" value="<?php echo esc_attr($rf_tax_key); ?>" <?php checked(in_array($rf_tax_key, $rf_selected_taxes, true)); ?>><span><strong><?php echo esc_html($rf_tax_label); ?></strong><small><?php echo esc_html($rf_tax_key); ?></small></span></label>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="rf-text-muted">No public taxonomies found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="rf-note-box" style="margin-top:16px;">
            <div class="rf-note-title">Status</div>
            <div class="rf-note-text">
                Detected source: <strong><?php echo esc_html($rf_sitemap_source); ?></strong>.
                <?php echo $rf_sitemaps_available ? 'WordPress sitemap API is available.' : 'WordPress sitemap API was not detected.'; ?>
                Settings apply to WordPress virtual sitemap output.
            </div>
        </div>
    </div>
    <?php else : ?>
    <div class="rf-notice info rf-mb-24"><i data-lucide="info"></i><span>Sitemap settings are hidden. Enable the <strong>Sitemap</strong> module in <a class="rf-link" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-modules')); ?>">Modules</a> to manage them here.</span></div>
    <?php endif; ?>

    <div class="rf-form-actions">
        <button class="rf-btn rf-btn-primary" type="submit"><i data-lucide="save"></i><span>Save Global Meta</span></button>
    </div>
</form>
