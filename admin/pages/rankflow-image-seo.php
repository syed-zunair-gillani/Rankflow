<?php if (!defined('ABSPATH')) { exit; }

$rf_filter = isset($_GET['rf_img_filter']) ? sanitize_key(wp_unslash($_GET['rf_img_filter'])) : 'all';
$allowed_filters = ['all', 'missing', 'optimized'];
if (!in_array($rf_filter, $allowed_filters, true)) {
    $rf_filter = 'all';
}

$rf_per_page = 20;
$rf_paged = isset($_GET['paged']) ? max(1, absint($_GET['paged'])) : 1; // reserved for pagination

$rf_query_args = [
    'post_type'      => 'attachment',
    'post_mime_type' => 'image',
    'post_status'    => 'inherit',
    'posts_per_page' => $rf_per_page,
    'paged'          => $rf_paged,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'fields'         => 'ids',
    'no_found_rows'  => false,
];

if ($rf_filter === 'missing') {
    $rf_query_args['meta_query'] = [
        'relation' => 'OR',
        ['key' => '_wp_attachment_image_alt', 'compare' => 'NOT EXISTS'],
        ['key' => '_wp_attachment_image_alt', 'value' => '', 'compare' => '='],
    ];
} elseif ($rf_filter === 'optimized') {
    $rf_query_args['meta_query'] = [
        ['key' => '_wp_attachment_image_alt', 'value' => '', 'compare' => '!='],
    ];
}

$rf_images_query = new WP_Query($rf_query_args);
$rf_image_ids = $rf_images_query->posts;

global $wpdb;
$rf_total_images = (int) $wpdb->get_var(
    "SELECT COUNT(ID)
     FROM {$wpdb->posts}
     WHERE post_type = 'attachment'
       AND post_status = 'inherit'
       AND post_mime_type LIKE 'image/%'"
);
$rf_missing_images = (int) $wpdb->get_var(
    "SELECT COUNT(p.ID)
     FROM {$wpdb->posts} p
     LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_wp_attachment_image_alt'
     WHERE p.post_type = 'attachment'
       AND p.post_status = 'inherit'
       AND p.post_mime_type LIKE 'image/%'
       AND (pm.meta_value IS NULL OR pm.meta_value = '')"
);
$rf_optimized_images = max(0, $rf_total_images - $rf_missing_images);
$rf_total_pages = max(1, (int) $rf_images_query->max_num_pages);

$rf_base_url = admin_url('admin.php?page=rankflow-image-seo');
$rf_filter_url = function ($filter) use ($rf_base_url) {
    return add_query_arg(['rf_img_filter' => $filter], $rf_base_url);
};
?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Image SEO</h1>
        <p class="rf-page-sub">Find images missing ALT text and generate optimized descriptions with AI.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-primary" type="button" data-demo-action="Bulk AI ALT generation will connect via server."><i data-lucide="sparkles"></i><span>Generate ALT Text (Bulk)</span></button>
    </div>
</div>

<?php if (isset($_GET['rf_img_saved'])) : ?>
<div class="rf-notice success rf-mb-24"><i data-lucide="check-circle"></i><span>ALT text updated successfully.</span></div>
<?php endif; ?>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="images"></i></div></div><div class="rf-metric-label">Total Images</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_total_images)); ?></div><div class="rf-metric-meta">In media library</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon red"><i data-lucide="image-off"></i></div></div><div class="rf-metric-label">Missing ALT Text</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_missing_images)); ?></div><div class="rf-metric-meta">Needs attention</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="badge-check"></i></div></div><div class="rf-metric-label">Optimized</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_optimized_images)); ?></div><div class="rf-metric-meta">Have ALT text</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="sparkles"></i></div></div><div class="rf-metric-label">AI Suggestions</div><div class="rf-metric-value"><?php echo esc_html(number_format_i18n($rf_missing_images)); ?></div><div class="rf-metric-meta">Ready when AI is connected</div></div>
</div>

<div class="rf-card rf-card-pad">
    <div class="rf-card-header">
        <div><h3 class="rf-card-title">Media Library Images</h3><p class="rf-card-sub">Showing <?php echo esc_html(number_format_i18n(count($rf_image_ids))); ?> of <?php echo esc_html(number_format_i18n((int) $rf_images_query->found_posts)); ?> images.</p></div>
        <form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>" class="rf-inline-filter">
            <input type="hidden" name="page" value="rankflow-image-seo">
            <label class="rf-filter-label" for="rf-img-filter" style="margin-right:8px;">Filter</label>
            <select class="rf-select" id="rf-img-filter" name="rf_img_filter" onchange="this.form.submit()">
                <option value="all" <?php selected($rf_filter, 'all'); ?>>All images</option>
                <option value="missing" <?php selected($rf_filter, 'missing'); ?>>Missing ALT only</option>
                <option value="optimized" <?php selected($rf_filter, 'optimized'); ?>>Optimized</option>
            </select>
        </form>
    </div>
    <div class="rf-table-wrap">
        <table class="rf-table">
            <thead><tr><th>Image</th><th>File</th><th>Current ALT</th><th>AI Suggested ALT</th><th>Action</th></tr></thead>
            <tbody>
                <?php if (!empty($rf_image_ids)) : ?>
                    <?php foreach ($rf_image_ids as $rf_image_id) :
                        $rf_alt = trim((string) get_post_meta($rf_image_id, '_wp_attachment_image_alt', true));
                        $rf_file = (string) get_post_meta($rf_image_id, '_wp_attached_file', true);
                        $rf_filename = $rf_file ? wp_basename($rf_file) : get_the_title($rf_image_id);
                        $rf_thumb = wp_get_attachment_image($rf_image_id, [64, 64], false, ['class' => 'rf-media-thumb']);
                        $rf_edit_link = get_edit_post_link($rf_image_id, '');
                        $rf_has_alt = $rf_alt !== '';
                        $rf_suggested = $rf_has_alt ? $rf_alt : __('AI suggestion will appear here when connected.', 'rankflow');
                    ?>
                    <tr>
                        <td>
                            <div class="rf-media-thumb-wrap">
                                <?php if ($rf_thumb) : ?>
                                    <?php echo $rf_thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                <?php else : ?>
                                    <div class="rf-media-thumb-fallback"><i data-lucide="image"></i></div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="rf-keyword-cell">
                            <?php if ($rf_edit_link) : ?>
                                <a class="rf-link" href="<?php echo esc_url($rf_edit_link); ?>"><?php echo esc_html($rf_filename); ?></a>
                            <?php else : ?>
                                <?php echo esc_html($rf_filename); ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($rf_has_alt) : ?>
                                <span class="rf-badge green">Set</span>
                                <div class="rf-alt-preview"><?php echo esc_html($rf_alt); ?></div>
                            <?php else : ?>
                                <span class="rf-badge red">Missing</span>
                            <?php endif; ?>
                        </td>
                        <td style="white-space:normal;min-width:260px;">
                            <?php if ($rf_has_alt) : ?>
                                <span class="rf-text-muted"><?php echo esc_html($rf_suggested); ?></span>
                            <?php else : ?>
                                <span class="rf-text-muted"><?php echo esc_html($rf_suggested); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-alt-open data-alt-id="<?php echo esc_attr($rf_image_id); ?>" data-alt-filename="<?php echo esc_attr($rf_filename); ?>" data-alt-value="<?php echo esc_attr($rf_alt); ?>"><i data-lucide="pencil"></i><span>Update</span></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5">
                            <div class="rf-empty-state">
                                <div class="rf-empty-icon"><i data-lucide="image-off"></i></div>
                                <div class="rf-empty-title">No images found</div>
                                <p class="rf-empty-desc">No images match this filter. Try a different filter or upload images to the Media Library.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="rf-table-footer">
        <div class="rf-text-muted" style="font-size:12px;font-weight:600;">
            Page <?php echo esc_html(number_format_i18n($rf_paged)); ?> of <?php echo esc_html(number_format_i18n($rf_total_pages)); ?>
        </div>
        <div class="rf-pagination-muted">Pagination will be added next.</div>
    </div>
</div>

<div class="rf-modal-overlay" id="rf-alt-modal">
    <div class="rf-modal" role="dialog" aria-modal="true" aria-label="Update ALT text">
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="rf-alt-form">
            <?php wp_nonce_field('rankflow_update_image_alt'); ?>
            <input type="hidden" name="action" value="rankflow_update_image_alt">
            <input type="hidden" name="attachment_id" id="rf-alt-id" value="">
            <div class="rf-modal-header">
                <div>
                    <div class="rf-modal-title">Update ALT text</div>
                    <div class="rf-modal-sub" id="rf-alt-filename">Describe the image for search engines and screen readers.</div>
                </div>
                <button class="rf-modal-close" type="button" data-alt-close aria-label="Close"><i data-lucide="x"></i></button>
            </div>
            <div class="rf-modal-body">
                <div class="rf-field" style="margin-bottom:0;">
                    <label class="rf-label" for="rf-alt-text">ALT text</label>
                    <textarea class="rf-textarea" id="rf-alt-text" name="alt_text" rows="4" placeholder="Describe what is shown in the image..."></textarea>
                    <div class="rf-field-hint">Keep it concise and descriptive. Leave empty to clear the ALT text.</div>
                </div>
            </div>
            <div class="rf-modal-footer">
                <button class="rf-btn rf-btn-secondary" type="button" data-alt-ai><i data-lucide="sparkles"></i><span>AI optimized</span></button>
                <button class="rf-btn rf-btn-primary" type="submit"><i data-lucide="check"></i><span>Update</span></button>
            </div>
        </form>
    </div>
</div>

