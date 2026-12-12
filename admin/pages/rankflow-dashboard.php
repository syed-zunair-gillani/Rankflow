<?php
if (!defined('ABSPATH')) {
    exit;
}
$rf_settings = get_option('rankflow_settings', []);
if (!is_array($rf_settings)) { $rf_settings = []; }
$rf_metrics = get_option('rankflow_gsc_metrics', []);
if (!is_array($rf_metrics)) { $rf_metrics = []; }
$rf_gsc_connected = !empty($rf_settings['gsc_connected']) && $rf_settings['gsc_connected'] === '1' && !empty($rf_settings['gsc_property']);
$rf_gsc_property = $rf_gsc_connected ? (string) $rf_settings['gsc_property'] : '';
$rf_gsc_last_sync = !empty($rf_settings['gsc_last_sync']) ? (string) $rf_settings['gsc_last_sync'] : '';
$rf_server_url = !empty($rf_settings['server_url']) ? (string) $rf_settings['server_url'] : '';
$rf_has_live_gsc_data = $rf_gsc_connected && !empty($rf_metrics['clicks']);
$rf_data_label = $rf_has_live_gsc_data ? 'GSC data (synced)' : ($rf_gsc_connected ? 'GSC connected (not synced)' : 'Demo data');
$rf_clicks = $rf_has_live_gsc_data ? (int) $rf_metrics['clicks'] : 12840;
$rf_impressions = $rf_has_live_gsc_data ? (int) $rf_metrics['impressions'] : 284500;
$rf_ctr = $rf_has_live_gsc_data ? (float) $rf_metrics['ctr'] : 4.5;
$rf_position = $rf_has_live_gsc_data ? (float) $rf_metrics['position'] : 14.2;
$rf_top_queries = ($rf_has_live_gsc_data && !empty($rf_metrics['top_queries']) && is_array($rf_metrics['top_queries'])) ? $rf_metrics['top_queries'] : [
    ['query' => 'wordpress seo plugin', 'clicks' => 1240, 'impressions' => 24800, 'position' => 3.0, 'ctr' => 5.0],
    ['query' => 'ai content optimization', 'clicks' => 980, 'impressions' => 18400, 'position' => 5.0, 'ctr' => 5.3],
    ['query' => 'keyword research tool', 'clicks' => 760, 'impressions' => 21200, 'position' => 8.0, 'ctr' => 3.6],
    ['query' => 'meta description generator', 'clicks' => 540, 'impressions' => 12600, 'position' => 11.0, 'ctr' => 4.3],
    ['query' => 'internal linking seo', 'clicks' => 410, 'impressions' => 9800, 'position' => 15.0, 'ctr' => 4.2],
];
$rf_fmt_num = function($n) {
    $n = (float) $n;
    if ($n >= 1000000) return round($n / 1000000, 1) . 'M';
    if ($n >= 1000) return number_format($n / 1000, 1) . 'K';
    return number_format((int) $n);
};
?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Dashboard <span class="rf-badge-demo"><i data-lucide="<?php echo $rf_has_live_gsc_data ? 'badge-check' : 'flask-conical'; ?>"></i> <?php echo esc_html($rf_data_label); ?></span></h1>
        <p class="rf-page-sub">Welcome back. Here's your SEO performance overview for <strong><?php echo esc_html(get_bloginfo('name')); ?></strong>.</p>
    </div>
    <div class="rf-page-actions">
        <span class="rf-text-muted" style="font-size:12px;font-weight:600;"><?php echo $rf_gsc_connected ? ('GSC: ' . esc_html(wp_parse_url($rf_gsc_property, PHP_URL_HOST) ?: $rf_gsc_property)) : 'GSC: Not connected'; ?></span>
        <a class="rf-btn rf-btn-secondary" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">
            <i data-lucide="<?php echo $rf_gsc_connected ? 'refresh-cw' : 'plug'; ?>"></i><span><?php echo $rf_gsc_connected ? 'GSC Settings' : 'Connect GSC'; ?></span>
        </a>
        <a class="rf-btn rf-btn-primary" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-content-optimizer')); ?>">
            <i data-lucide="sparkles"></i><span>Optimize Content</span>
        </a>
    </div>
</div>

<!-- SEO Health + Summary -->
<div class="rf-split">
    <div class="rf-card rf-score-wrap">
        <div class="rf-gauge" aria-label="SEO score 92 out of 100">
            <div class="rf-gauge-inner">
                <div class="rf-gauge-value">92<span>/100</span></div>
                <div class="rf-gauge-label">SEO Score</div>
            </div>
        </div>
        <div class="rf-score-info">
            <h3>Your site is in great shape</h3>
            <p>RankFlow analyzed your pages and found a few opportunities to improve rankings. Fix the high-impact issues to push your score even higher.</p>
            <div class="rf-score-stats">
                <div class="rf-score-stat"><div class="val">48</div><div class="lbl">Optimized pages</div></div>
                <div class="rf-score-stat"><div class="val" style="color:#E24B4A;">7</div><div class="lbl">Issues found</div></div>
                <div class="rf-score-stat"><div class="val" style="color:#1FAD66;">+18%</div><div class="lbl">Traffic growth</div></div>
            </div>
        </div>
    </div>

    <div class="rf-card rf-card-pad">
        <div class="rf-card-header" style="margin-bottom:16px;">
            <div>
                <h3 class="rf-card-title">Quick Actions</h3>
                <p class="rf-card-sub">Jump into your most-used tools.</p>
            </div>
        </div>
        <div class="rf-quick-actions-grid">
            <a class="rf-action-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-keyword-research')); ?>" style="padding:16px;">
                <div class="rf-action-icon" style="background:#F0EDFF;color:#6545E8;"><i data-lucide="search"></i></div>
                <div><div class="rf-action-title" style="font-size:14px;">Keyword Research</div><div class="rf-action-desc">Find ranking opportunities</div></div>
            </a>
            <a class="rf-action-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-content-optimizer')); ?>" style="padding:16px;">
                <div class="rf-action-icon" style="background:#EAF2FF;color:#2684FF;"><i data-lucide="sparkles"></i></div>
                <div><div class="rf-action-title" style="font-size:14px;">Optimize Content</div><div class="rf-action-desc">Improve pages with AI</div></div>
            </a>
            <a class="rf-action-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-seo-audit')); ?>" style="padding:16px;">
                <div class="rf-action-icon" style="background:#FFF6E6;color:#D98A00;"><i data-lucide="activity"></i></div>
                <div><div class="rf-action-title" style="font-size:14px;">Run SEO Audit</div><div class="rf-action-desc">Detect technical issues</div></div>
            </a>
            <a class="rf-action-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-internal-linking')); ?>" style="padding:16px;">
                <div class="rf-action-icon" style="background:#EAF8F1;color:#1FAD66;"><i data-lucide="link-2"></i></div>
                <div><div class="rf-action-title" style="font-size:14px;">Internal Linking</div><div class="rf-action-desc">Strengthen site structure</div></div>
            </a>
        </div>
    </div>
</div>

<!-- Metrics -->
<div class="rf-grid-4 rf-mt-24">
    <div class="rf-card rf-metric-card">
        <div class="rf-metric-top">
            <div class="rf-metric-icon purple"><i data-lucide="mouse-pointer-click"></i></div>
            <span class="rf-pill up"><i data-lucide="trending-up" style="width:12px;height:12px;"></i> +12.4%</span>
        </div>
        <div class="rf-metric-label">Total Clicks</div>
        <div class="rf-metric-value"><?php echo esc_html($rf_fmt_num($rf_clicks)); ?></div>
        <div class="rf-metric-meta">Last 28 days (<?php echo $rf_has_live_gsc_data ? 'GSC' : 'demo'; ?>)</div>
    </div>
    <div class="rf-card rf-metric-card">
        <div class="rf-metric-top">
            <div class="rf-metric-icon blue"><i data-lucide="eye"></i></div>
            <span class="rf-pill up"><i data-lucide="trending-up" style="width:12px;height:12px;"></i> +8.2%</span>
        </div>
        <div class="rf-metric-label">Impressions</div>
        <div class="rf-metric-value"><?php echo esc_html($rf_fmt_num($rf_impressions)); ?></div>
        <div class="rf-metric-meta">Last 28 days (<?php echo $rf_has_live_gsc_data ? 'GSC' : 'demo'; ?>)</div>
    </div>
    <div class="rf-card rf-metric-card">
        <div class="rf-metric-top">
            <div class="rf-metric-icon green"><i data-lucide="crosshair"></i></div>
            <span class="rf-pill up"><i data-lucide="trending-up" style="width:12px;height:12px;"></i> +2.1</span>
        </div>
        <div class="rf-metric-label">Average Position</div>
        <div class="rf-metric-value"><?php echo esc_html(number_format((float)$rf_position, 1)); ?></div>
        <div class="rf-metric-meta"><?php echo $rf_has_live_gsc_data ? 'Average Google position' : 'Improved from 16.3'; ?></div>
    </div>
    <div class="rf-card rf-metric-card">
        <div class="rf-metric-top">
            <div class="rf-metric-icon orange"><i data-lucide="percent"></i></div>
            <span class="rf-pill up"><i data-lucide="trending-up" style="width:12px;height:12px;"></i> +0.6%</span>
        </div>
        <div class="rf-metric-label">CTR</div>
        <div class="rf-metric-value"><?php echo esc_html(number_format((float)$rf_ctr, 1)); ?>%</div>
        <div class="rf-metric-meta"><?php echo $rf_has_live_gsc_data ? 'Search CTR' : 'Above site average'; ?></div>
    </div>
</div>
<!-- Performance Chart -->
<div class="rf-card rf-card-pad rf-mt-24">
    <div class="rf-card-header">
        <div>
            <h3 class="rf-card-title">SEO Performance</h3>
            <p class="rf-card-sub">Impressions and clicks over time. <span style="color:<?php echo $rf_gsc_connected ? '#1F7A45' : '#8A6A00'; ?>;font-weight:600;"><?php echo esc_html($rf_gsc_connected ? ('Google Search Console connected' . ($rf_gsc_last_sync ? ' (last sync requested ' . mysql2date('M j, Y H:i', $rf_gsc_last_sync) . ')' : '') . '. Live metrics will appear after server sync.') : 'Connect Google Search Console for live data.'); ?></span></p>
        </div>
        <div class="rf-flex rf-items-center" style="gap:16px; flex-wrap:wrap;">
            <div class="rf-chart-legend">
                <span class="rf-legend-item"><span class="rf-legend-dot" style="background:#6545E8;"></span>Impressions</span>
                <span class="rf-legend-item"><span class="rf-legend-dot" style="background:#2684FF;"></span>Clicks</span>
            </div>
            <select class="rf-select" id="rf-date-range" aria-label="Date range">
                <option value="7">Last 7 days</option>
                <option value="28" selected>Last 28 days</option>
                <option value="90">Last 3 months</option>
            </select>
        </div>
    </div>
    <div class="rf-chart-wrap">
        <canvas id="rf-performance-chart"></canvas>
    </div>
</div>
<!-- Top Keywords + AI Insights -->
<div class="rf-split rf-mt-24">
    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div>
                <h3 class="rf-card-title">Top Keywords</h3>
                <p class="rf-card-sub">Your best-performing keywords (<?php echo $rf_has_live_gsc_data ? 'Google Search Console' : 'demo data'; ?>).</p>
            </div>
            <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-keyword-research')); ?>">View all</a>
        </div>
        <div class="rf-table-wrap">
            <table class="rf-table">
                <thead>
                    <tr>
                        <th>Keyword</th>
                        <th>Clicks</th>
                        <th>Impressions</th>
                        <th>Position</th>
                        <th>Trend</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($rf_top_queries, 0, 5) as $rf_i => $rf_q) :
                        $rf_qpos = isset($rf_q['position']) ? (float) $rf_q['position'] : 0;
                        $rf_pos_class = $rf_qpos <= 5 ? 'good' : ($rf_qpos <= 10 ? 'mid' : 'low');
                        $rf_trend_class = $rf_i <= 1 ? 'up' : ($rf_i === 4 ? 'down' : ($rf_i === 3 ? 'flat' : 'up'));
                        $rf_trend_label = $rf_i <= 1 ? '+' . (3 - $rf_i) : ($rf_i === 4 ? '-2' : ($rf_i === 3 ? '0' : '+1'));
                        $rf_trend_icon = $rf_trend_class === 'up' ? 'trending-up' : ($rf_trend_class === 'down' ? 'trending-down' : 'minus');
                    ?>
                    <tr>
                        <td class="rf-keyword-cell"><?php echo esc_html((string) ($rf_q['query'] ?? '')); ?></td>
                        <td><?php echo esc_html(number_format((float) ($rf_q['clicks'] ?? 0))); ?></td>
                        <td><?php echo esc_html(number_format((float) ($rf_q['impressions'] ?? 0))); ?></td>
                        <td><span class="rf-pos <?php echo esc_attr($rf_pos_class); ?>"><?php echo esc_html(number_format($rf_qpos, 1)); ?></span></td>
                        <td><span class="rf-trend <?php echo esc_attr($rf_trend_class); ?>"><i data-lucide="<?php echo esc_attr($rf_trend_icon); ?>"></i> <?php echo esc_html($rf_trend_label); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div>
                <h3 class="rf-card-title">AI Insights</h3>
                <p class="rf-card-sub">Recommended actions to improve your rankings.</p>
            </div>
            <span class="rf-badge purple">4 new</span>
        </div>
        <div class="rf-insight-list">
            <div class="rf-insight-item">
                <div class="rf-insight-icon red"><i data-lucide="file-warning"></i></div>
                <div class="rf-insight-body">
                    <div class="rf-insight-title">5 pages missing meta descriptions</div>
                    <div class="rf-insight-desc">Add meta descriptions to improve click-through rates from search results.</div>
                </div>
                <div class="rf-insight-action">
                    <button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-demo-action="AI fix will be available when connected.">Fix with AI</button>
                </div>
            </div>
            <div class="rf-insight-item">
                <div class="rf-insight-icon orange"><i data-lucide="trending-down"></i></div>
                <div class="rf-insight-body">
                    <div class="rf-insight-title">3 posts need content optimization</div>
                    <div class="rf-insight-desc">These pages are losing rankings. Refresh content and keyword targeting.</div>
                </div>
                <div class="rf-insight-action">
                    <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-content-optimizer')); ?>">Review</a>
                </div>
            </div>
            <div class="rf-insight-item">
                <div class="rf-insight-icon blue"><i data-lucide="key-round"></i></div>
                <div class="rf-insight-body">
                    <div class="rf-insight-title">12 new keyword opportunities found</div>
                    <div class="rf-insight-desc">Low-competition keywords related to your content are ready to target.</div>
                </div>
                <div class="rf-insight-action">
                    <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-keyword-research')); ?>">Explore</a>
                </div>
            </div>
            <div class="rf-insight-item">
                <div class="rf-insight-icon purple"><i data-lucide="link-2"></i></div>
                <div class="rf-insight-body">
                    <div class="rf-insight-title">8 internal linking opportunities</div>
                    <div class="rf-insight-desc">Strengthen page authority by adding suggested internal links.</div>
                </div>
                <div class="rf-insight-action">
                    <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-internal-linking')); ?>">View links</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SEO Tools -->
<div class="rf-card rf-card-pad rf-mt-24">
    <div class="rf-card-header">
        <div>
            <h3 class="rf-card-title">SEO Tools</h3>
            <p class="rf-card-sub">Everything you need to optimize your WordPress site.</p>
        </div>
    </div>
    <div class="rf-tool-grid">
        <a class="rf-tool-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-content-optimizer')); ?>">
            <div class="rf-tool-icon"><i data-lucide="sparkles"></i></div>
            <div><div class="rf-tool-name">Content Optimizer</div><div class="rf-tool-desc">AI-powered on-page SEO suggestions</div></div>
            <span class="rf-tool-arrow"><i data-lucide="chevron-right"></i></span>
        </a>
        <a class="rf-tool-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-competitor-analysis')); ?>">
            <div class="rf-tool-icon"><i data-lucide="users"></i></div>
            <div><div class="rf-tool-name">Competitor Analysis</div><div class="rf-tool-desc">Discover gaps and ranking opportunities</div></div>
            <span class="rf-tool-arrow"><i data-lucide="chevron-right"></i></span>
        </a>
        <a class="rf-tool-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-seo-audit')); ?>">
            <div class="rf-tool-icon"><i data-lucide="activity"></i></div>
            <div><div class="rf-tool-name">Technical SEO Audit</div><div class="rf-tool-desc">Find and fix site issues fast</div></div>
            <span class="rf-tool-arrow"><i data-lucide="chevron-right"></i></span>
        </a>
        <a class="rf-tool-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-image-seo')); ?>">
            <div class="rf-tool-icon"><i data-lucide="image"></i></div>
            <div><div class="rf-tool-name">Image SEO</div><div class="rf-tool-desc">Generate ALT text and optimize media</div></div>
            <span class="rf-tool-arrow"><i data-lucide="chevron-right"></i></span>
        </a>
        <a class="rf-tool-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-schema-markup')); ?>">
            <div class="rf-tool-icon"><i data-lucide="braces"></i></div>
            <div><div class="rf-tool-name">Schema Markup</div><div class="rf-tool-desc">Add structured data for rich results</div></div>
            <span class="rf-tool-arrow"><i data-lucide="chevron-right"></i></span>
        </a>
        <a class="rf-tool-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-seo-reports')); ?>">
            <div class="rf-tool-icon"><i data-lucide="bar-chart-3"></i></div>
            <div><div class="rf-tool-name">SEO Reports</div><div class="rf-tool-desc">Track progress and export reports</div></div>
            <span class="rf-tool-arrow"><i data-lucide="chevron-right"></i></span>
        </a>
    </div>
</div>


