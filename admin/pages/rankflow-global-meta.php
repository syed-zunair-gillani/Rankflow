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
    'robots_txt_enabled' => '0',
    'robots_txt_content' => "User-agent: *\nAllow: /\n\nSitemap: " . home_url('/wp-sitemap.xml'),
    'sitemap_enabled' => '1',
    'sitemap_posts' => '1',
    'sitemap_pages' => '1',
    'sitemap_users' => '0',
    'sitemap_taxonomies' => '1',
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
        $rf_meta['robots_txt_enabled'] = isset($_POST['robots_txt_enabled']) ? '1' : '0';
        $rf_meta['robots_txt_content'] = sanitize_textarea_field(wp_unslash($_POST['robots_txt_content'] ?? ''));
        $rf_meta['sitemap_enabled'] = isset($_POST['sitemap_enabled']) ? '1' : '0';
        $rf_meta['sitemap_posts'] = isset($_POST['sitemap_posts']) ? '1' : '0';
        $rf_meta['sitemap_pages'] = isset($_POST['sitemap_pages']) ? '1' : '0';
        $rf_meta['sitemap_users'] = isset($_POST['sitemap_users']) ? '1' : '0';
        $rf_meta['sitemap_taxonomies'] = isset($_POST['sitemap_taxonomies']) ? '1' : '0';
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
$rf_sitemap_url = home_url('/wp-sitemap.xml');
$rf_robots_url = home_url('/robots.txt');
$rf_robots_file = ABSPATH . 'robots.txt';
$rf_physical_robots = file_exists($rf_robots_file);
$rf_sitemaps_available = function_exists('wp_sitemaps_get_server');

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

    <div class="rf-split-equal rf-mb-24">
        <div class="rf-card rf-card-pad">
            <div class="rf-card-header">
                <div><h3 class="rf-card-title">Robots.txt</h3><p class="rf-card-sub">Manage the virtual robots.txt output WordPress serves.</p></div>
                <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url($rf_robots_url); ?>" target="_blank" rel="noopener noreferrer"><i data-lucide="external-link"></i><span>Open robots.txt</span></a>
            </div>
            <label class="rf-check-row"><input type="checkbox" name="robots_txt_enabled" value="1" <?php checked($rf_meta['robots_txt_enabled'], '1'); ?>><span><strong>Enable custom robots.txt</strong><small>Override WordPress's virtual robots.txt content with the text below.</small></span></label>
            <div class="rf-field" style="margin-top:12px;margin-bottom:0;">
                <label class="rf-label" for="rf-robots-txt">Robots.txt content</label>
                <textarea class="rf-textarea rf-code-textarea" id="rf-robots-txt" name="robots_txt_content" rows="8"><?php echo esc_textarea($rf_meta['robots_txt_content']); ?></textarea>
                <div class="rf-field-hint">Served at <code><?php echo esc_html($rf_robots_url); ?></code>. <?php echo $rf_physical_robots ? 'A physical robots.txt file exists in the site root and may override this.' : 'No physical robots.txt file detected in site root.'; ?></div>
            </div>
        </div>

        <div class="rf-card rf-card-pad">
            <div class="rf-card-header">
                <div><h3 class="rf-card-title">Sitemap</h3><p class="rf-card-sub">Control WordPress core sitemap output and included content.</p></div>
                <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url($rf_sitemap_url); ?>" target="_blank" rel="noopener noreferrer"><i data-lucide="external-link"></i><span>Open sitemap</span></a>
            </div>
            <label class="rf-check-row"><input type="checkbox" name="sitemap_enabled" value="1" <?php checked($rf_meta['sitemap_enabled'], '1'); ?>><span><strong>Enable XML sitemap</strong><small>Use WordPress core sitemaps (<?php echo esc_html($rf_sitemap_url); ?>).</small></span></label>
            <label class="rf-check-row"><input type="checkbox" name="sitemap_posts" value="1" <?php checked($rf_meta['sitemap_posts'], '1'); ?>><span><strong>Include posts / custom post types</strong><small>Include post-type sitemap providers.</small></span></label>
            <label class="rf-check-row"><input type="checkbox" name="sitemap_pages" value="1" <?php checked($rf_meta['sitemap_pages'], '1'); ?>><span><strong>Include pages</strong><small>Pages are part of post-type sitemaps (kept as a setting for clarity).</small></span></label>
            <label class="rf-check-row"><input type="checkbox" name="sitemap_taxonomies" value="1" <?php checked($rf_meta['sitemap_taxonomies'], '1'); ?>><span><strong>Include taxonomies</strong><small>Categories, tags, and public taxonomies.</small></span></label>
            <label class="rf-check-row"><input type="checkbox" name="sitemap_users" value="1" <?php checked($rf_meta['sitemap_users'], '1'); ?>><span><strong>Include author archives</strong><small>Expose user/author sitemap provider.</small></span></label>
            <div class="rf-note-box" style="margin-top:14px;">
                <div class="rf-note-title">Status</div>
                <div class="rf-note-text"><?php echo $rf_sitemaps_available ? 'WordPress core sitemap API detected.' : 'WordPress core sitemap API not detected.'; ?> Changes apply to WordPress virtual sitemap/robots output.</div>
            </div>
        </div>
    </div>

    <div class="rf-form-actions">
        <button class="rf-btn rf-btn-primary" type="submit"><i data-lucide="save"></i><span>Save Global Meta</span></button>
    </div>
</form>
