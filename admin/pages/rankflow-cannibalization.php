<?php
if (!defined('ABSPATH')) {
    exit;
}

$rf_types = RankFlow_Cannibalization::get_types();
$rf_data = RankFlow_Cannibalization::scan();
?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Cannibalization</h1>
        <p class="rf-page-sub">Detect pages where the same keyword appears in the title, description and slug, so you can consolidate content and avoid diluted rankings.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-primary" type="button" id="rf-cann-rescan"><i data-lucide="refresh-cw"></i><span>Re-scan Content</span></button>
    </div>
</div>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="files"></i></div></div><div class="rf-metric-label">Pages Scanned</div><div class="rf-metric-value" id="rf-cann-scanned"><?php echo esc_html(number_format_i18n($rf_data['scanned'])); ?></div><div class="rf-metric-meta">Posts, pages and drafts</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="layers"></i></div></div><div class="rf-metric-label">Conflicts</div><div class="rf-metric-value" id="rf-cann-conflicts"><?php echo esc_html(number_format_i18n($rf_data['conflict_count'])); ?></div><div class="rf-metric-meta">Shared keyword pairs</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon red"><i data-lucide="alert-triangle"></i></div></div><div class="rf-metric-label">High Risk</div><div class="rf-metric-value" id="rf-cann-high"><?php echo esc_html(number_format_i18n($rf_data['high_risk'])); ?></div><div class="rf-metric-meta">Strong topic overlap</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="tags"></i></div></div><div class="rf-metric-label">Shared Topics</div><div class="rf-metric-value" id="rf-cann-topics"><?php echo esc_html(number_format_i18n($rf_data['topic_count'])); ?></div><div class="rf-metric-meta">Keywords appearing across pages</div></div>
</div>

<div class="rf-notice <?php echo $rf_data['conflict_count'] > 0 ? 'warn' : 'success'; ?> rf-mb-24" id="rf-cann-notice">
    <?php if ($rf_data['conflict_count'] > 0) : ?>
        <i data-lucide="alert-triangle"></i><span><?php echo esc_html(number_format_i18n($rf_data['conflict_count'])); ?> potential keyword conflicts detected. Review the highest-risk pairs first.</span>
    <?php else : ?>
        <i data-lucide="check-circle-2"></i><span>No keyword conflicts detected across your published content.</span>
    <?php endif; ?>
</div>

<div class="rf-card rf-card-pad" id="rf-cannibalization" data-nonce="<?php echo esc_attr(RankFlow_Cannibalization::nonce()); ?>">
    <div class="rf-card-header">
        <div><h3 class="rf-card-title">Keyword Conflicts</h3><p class="rf-card-sub">Only pairs where the shared keyword appears in the title, description and slug of both pages are shown.</p></div>
    </div>

    <div class="rf-inline-filter rf-mb-24" style="gap:10px;">
        <div class="rf-field" style="margin-bottom:0;flex:1;min-width:200px;">
            <input class="rf-input" type="search" id="rf-cann-search" placeholder="Search pages or keywords..." aria-label="Search conflicts">
        </div>
        <select class="rf-select" id="rf-cann-risk" aria-label="Filter by risk">
            <option value="all">All risk levels</option>
            <option value="high">High risk</option>
            <option value="medium">Medium risk</option>
        </select>
        <select class="rf-select" id="rf-cann-type" aria-label="Filter by content type">
            <option value="all">All types</option>
            <?php foreach ($rf_types as $rf_type_name => $rf_type_label) : ?>
                <option value="<?php echo esc_attr($rf_type_name); ?>"><?php echo esc_html($rf_type_label); ?></option>
            <?php endforeach; ?>
        </select>
        <select class="rf-select" id="rf-cann-sort" aria-label="Sort conflicts">
            <option value="shared">Sort: Shared keywords</option>
            <option value="similarity">Sort: Similarity</option>
        </select>
    </div>

    <div class="rf-table-wrap">
        <table class="rf-table">
            <thead><tr><th>Shared Topic</th><th>Competing Pages</th><th>Similarity</th><th>Risk</th><th>Action</th></tr></thead>
            <tbody id="rf-cann-tbody"></tbody>
        </table>
    </div>
    <div class="rf-table-footer">
        <div class="rf-text-muted" style="font-size:12px;font-weight:600;" id="rf-cann-showing">Showing 0 of 0 conflicts</div>
        <div class="rf-pagination">
            <button class="rf-page-link" type="button" id="rf-cann-prev">Previous</button>
            <span class="rf-page-current" id="rf-cann-page">Page 1 of 1</span>
            <button class="rf-page-link" type="button" id="rf-cann-next">Next</button>
        </div>
    </div>
</div>

<script type="application/json" id="rf-cann-data"><?php echo wp_json_encode($rf_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
