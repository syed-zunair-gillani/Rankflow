<?php
if (!defined('ABSPATH')) {
    exit;
}

$rf_schema_types = [
    'article' => [
        'label' => 'Article',
        'icon' => 'file-text',
        'desc' => 'For news articles and editorial content.',
        'auto_active' => (int) wp_count_posts('post')->publish > 0,
        'meta' => 'Applies to posts',
    ],
    'blogposting' => [
        'label' => 'BlogPosting',
        'icon' => 'newspaper',
        'desc' => 'For blog posts and guides.',
        'auto_active' => (int) wp_count_posts('post')->publish > 0,
        'meta' => 'Applies to posts',
    ],
    'organization' => [
        'label' => 'Organization',
        'icon' => 'building-2',
        'desc' => 'Business details, logo, and social profiles.',
        'auto_active' => true,
        'meta' => 'Site-wide',
    ],
    'person' => [
        'label' => 'Person',
        'icon' => 'user',
        'desc' => 'Author and profile information.',
        'auto_active' => count(get_users(['capability' => 'edit_posts', 'fields' => 'ID', 'number' => 1])) > 0,
        'meta' => 'Authors',
    ],
    'product' => [
        'label' => 'Product',
        'icon' => 'package',
        'desc' => 'Product details, price, and availability.',
        'auto_active' => post_type_exists('product') && (int) wp_count_posts('product')->publish > 0,
        'meta' => 'WooCommerce products',
    ],
    'localbusiness' => [
        'label' => 'LocalBusiness',
        'icon' => 'map-pin',
        'desc' => 'Local business name, address, and hours.',
        'auto_active' => false,
        'meta' => 'Manual setup',
    ],
    'breadcrumblist' => [
        'label' => 'BreadcrumbList',
        'icon' => 'navigation',
        'desc' => 'Breadcrumb navigation for search results.',
        'auto_active' => (int) wp_count_posts('page')->publish > 0,
        'meta' => 'Pages & posts',
    ],
    'faqpage' => [
        'label' => 'FAQPage',
        'icon' => 'help-circle',
        'desc' => 'FAQ rich results for question pages.',
        'auto_active' => false,
        'meta' => 'Manual setup',
    ],
];

$rf_saved_schema = get_option('rankflow_schema_settings', []);
if (!is_array($rf_saved_schema)) {
    $rf_saved_schema = [];
}

$rf_notice = '';
$rf_notice_type = 'success';
if (isset($_POST['rankflow_schema_action'], $_POST['rankflow_schema_type'], $_POST['rankflow_schema_nonce'])) {
    $rf_action = sanitize_key(wp_unslash($_POST['rankflow_schema_action']));
    $rf_type = sanitize_key(wp_unslash($_POST['rankflow_schema_type']));
    $rf_nonce = sanitize_text_field(wp_unslash($_POST['rankflow_schema_nonce']));
    if (!current_user_can('manage_options') || !wp_verify_nonce($rf_nonce, 'rankflow_schema_toggle_' . $rf_type)) {
        $rf_notice = 'Unable to update schema setting.';
        $rf_notice_type = 'warn';
    } elseif (isset($rf_schema_types[$rf_type]) && in_array($rf_action, ['enable', 'disable'], true)) {
        $rf_saved_schema[$rf_type] = ($rf_action === 'enable');
        update_option('rankflow_schema_settings', $rf_saved_schema, false);
        $rf_notice = $rf_action === 'enable' ? 'Schema type enabled.' : 'Schema type disabled.';
        $rf_notice_type = 'success';
    }
}

$rf_post_types = array_values(array_filter(get_post_types(['public' => true], 'names'), function ($pt) {
    return !in_array($pt, ['attachment'], true);
}));
$rf_public_posts = 0;
foreach ($rf_post_types as $rf_pt) {
    $rf_counts_obj = wp_count_posts($rf_pt);
    if ($rf_counts_obj && isset($rf_counts_obj->publish)) {
        $rf_public_posts += (int) $rf_counts_obj->publish;
    }
}

$rf_site_name = trim((string) get_bloginfo('name'));
$rf_logo_id = (int) get_theme_mod('custom_logo');
$rf_has_logo = $rf_logo_id > 0;
$rf_warnings = 0;
if ($rf_site_name === '') {
    $rf_warnings++;
}
if (!$rf_has_logo) {
    $rf_warnings++;
}

$rf_active_count = 0;
$rf_items = [];
foreach ($rf_schema_types as $rf_key => $rf_schema) {
    $rf_active = array_key_exists($rf_key, $rf_saved_schema) ? (bool) $rf_saved_schema[$rf_key] : (bool) $rf_schema['auto_active'];
    $rf_items[$rf_key] = [
        'label' => $rf_schema['label'],
        'icon' => $rf_schema['icon'],
        'desc' => $rf_schema['desc'],
        'meta' => $rf_schema['meta'],
        'active' => $rf_active,
    ];
    if ($rf_active) {
        $rf_active_count++;
    }
}

$rf_pages_marked = 0;
if (!empty($rf_items['article']['active']) || !empty($rf_items['blogposting']['active'])) {
    $rf_post_count_obj = wp_count_posts('post');
    $rf_pages_marked += $rf_post_count_obj ? (int) $rf_post_count_obj->publish : 0;
}
if (!empty($rf_items['breadcrumblist']['active'])) {
    $rf_page_count_obj = wp_count_posts('page');
    $rf_pages_marked += $rf_page_count_obj ? (int) $rf_page_count_obj->publish : 0;
}
if (!empty($rf_items['product']['active']) && post_type_exists('product')) {
    $rf_product_count_obj = wp_count_posts('product');
    $rf_pages_marked += $rf_product_count_obj ? (int) $rf_product_count_obj->publish : 0;
}
if (!empty($rf_items['organization']['active'])) {
    $rf_pages_marked = max($rf_pages_marked, $rf_public_posts);
}
$rf_supported = count($rf_items);
?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Schema Markup</h1>
        <p class="rf-page-sub">Add structured data to help search engines understand your content and enable rich results.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-secondary" type="button" data-demo-action="Schema validation will run when connected."><i data-lucide="badge-check"></i><span>Validate Schema</span></button>
    </div>
</div>

<?php if ($rf_notice !== '') : ?>
    <div class="rf-notice <?php echo esc_attr($rf_notice_type === 'warn' ? 'warn' : 'success'); ?> rf-mb-24" style="margin-bottom:20px;"><i data-lucide="<?php echo $rf_notice_type === 'warn' ? 'alert-triangle' : 'check-circle-2'; ?>"></i><span><?php echo esc_html($rf_notice); ?></span></div>
<?php endif; ?>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="braces"></i></div></div><div class="rf-metric-label">Schema Types</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_supported)); ?></div><div class="rf-metric-meta">Supported types</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="circle-check"></i></div></div><div class="rf-metric-label">Active</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_active_count)); ?></div><div class="rf-metric-meta">Currently enabled</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="file-code"></i></div></div><div class="rf-metric-label">Pages Marked</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_pages_marked)); ?></div><div class="rf-metric-meta">Estimated from active types</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="alert-triangle"></i></div></div><div class="rf-metric-label">Warnings</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_warnings)); ?></div><div class="rf-metric-meta"><?php echo $rf_warnings ? 'Review site details' : 'No basic issues detected'; ?></div></div>
</div>

<div class="rf-card rf-card-pad">
    <div class="rf-card-header">
        <div><h3 class="rf-card-title">Schema Types</h3><p class="rf-card-sub">Enable and configure structured data for your site. Settings are saved locally.</p></div>
    </div>
    <div class="rf-schema-grid">
        <?php foreach ($rf_items as $rf_key => $rf_item) : ?>
            <div class="rf-schema-card">
                <div class="rf-schema-icon"><i data-lucide="<?php echo esc_attr($rf_item['icon']); ?>"></i></div>
                <div class="rf-schema-name"><?php echo esc_html($rf_item['label']); ?></div>
                <div class="rf-schema-desc"><?php echo esc_html($rf_item['desc']); ?></div>
                <div class="rf-schema-meta"><?php echo esc_html($rf_item['meta']); ?></div>
                <div class="rf-schema-foot">
                    <?php if ($rf_item['active']) : ?>
                        <span class="rf-badge green">Active</span>
                    <?php else : ?>
                        <span class="rf-badge gray">Inactive</span>
                    <?php endif; ?>
                    <form method="post" class="rf-inline-form">
                        <?php wp_nonce_field('rankflow_schema_toggle_' . $rf_key, 'rankflow_schema_nonce'); ?>
                        <input type="hidden" name="rankflow_schema_type" value="<?php echo esc_attr($rf_key); ?>">
                        <input type="hidden" name="rankflow_schema_action" value="<?php echo $rf_item['active'] ? 'disable' : 'enable'; ?>">
                        <button class="rf-link" type="submit"><?php echo $rf_item['active'] ? 'Disable' : 'Enable'; ?></button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>



