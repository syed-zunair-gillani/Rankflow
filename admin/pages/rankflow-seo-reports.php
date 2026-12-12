<?php if (!defined('ABSPATH')) { exit; }
$rf_settings = get_option('rankflow_settings', []);
if (!is_array($rf_settings)) { $rf_settings = []; }
$rf_metrics = get_option('rankflow_gsc_metrics', []);
if (!is_array($rf_metrics)) { $rf_metrics = []; }
$rf_gsc_connected = !empty($rf_settings['gsc_connected']) && $rf_settings['gsc_connected'] === '1' && !empty($rf_settings['gsc_property']);
$rf_server_url = !empty($rf_settings['server_url']) ? (string) $rf_settings['server_url'] : '';
$rf_has_live_gsc_data = $rf_gsc_connected && !empty($rf_metrics['clicks']);
$rf_clicks = $rf_has_live_gsc_data ? (int) $rf_metrics['clicks'] : 12800;
$rf_impressions = $rf_has_live_gsc_data ? (int) $rf_metrics['impressions'] : 284500;
$rf_ctr = $rf_has_live_gsc_data ? (float) $rf_metrics['ctr'] : 4.5;
$rf_position = $rf_has_live_gsc_data ? (float) $rf_metrics['position'] : 14.2;
$rf_top_queries = ($rf_has_live_gsc_data && !empty($rf_metrics['top_queries']) && is_array($rf_metrics['top_queries'])) ? $rf_metrics['top_queries'] : [
    ['query'=>'wordpress seo plugin','clicks'=>1240,'position'=>3],
    ['query'=>'ai content optimization','clicks'=>980,'position'=>5],
    ['query'=>'keyword research tool','clicks'=>760,'position'=>8],
    ['query'=>'internal linking seo','clicks'=>410,'position'=>15],
];
$rf_fmt_num = function($n){ $n=(float)$n; if($n>=1000000) return round($n/1000000,1).'M'; if($n>=1000) return number_format($n/1000,1).'K'; return number_format((int)$n); };
?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">SEO Reports <span class="rf-badge-demo"><i data-lucide="<?php echo $rf_has_live_gsc_data ? 'badge-check' : 'flask-conical'; ?>"></i> <?php echo esc_html($rf_has_live_gsc_data ? 'Live GSC data' : ($rf_gsc_connected ? 'GSC connected (demo metrics)' : 'Demo data')); ?></span></h1>
        <p class="rf-page-sub">Track SEO progress, performance trends, and export reports for stakeholders.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-secondary" type="button" data-demo-action="CSV export will be available with live data."><i data-lucide="download"></i><span>Export CSV</span></button>
        <button class="rf-btn rf-btn-primary" type="button" data-demo-action="PDF export will be available with live data."><i data-lucide="file-down"></i><span>Export PDF</span></button>
    </div>
</div>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="gauge"></i></div><span class="rf-pill up">+6 pts</span></div><div class="rf-metric-label">SEO Health</div><div class="rf-metric-value">92</div><div class="rf-metric-meta">Up from 86 last month</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="mouse-pointer-click"></i></div><span class="rf-pill up">+12.4%</span></div><div class="rf-metric-label">Organic Clicks</div><div class="rf-metric-value"><?php echo esc_html($rf_fmt_num($rf_clicks)); ?></div><div class="rf-metric-meta">Last 28 days<?php echo $rf_has_live_gsc_data ? ' (GSC)' : ''; ?></div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="key-round"></i></div><span class="rf-pill up">+18</span></div><div class="rf-metric-label">Keywords in Top 10</div><div class="rf-metric-value">34</div><div class="rf-metric-meta">Growing steadily</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="list-checks"></i></div><span class="rf-pill down">-5</span></div><div class="rf-metric-label">Open Issues</div><div class="rf-metric-value">12</div><div class="rf-metric-meta">Down from 17</div></div>
</div>

<div class="rf-split">
    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Content Optimization History</h3><p class="rf-card-sub">Recent optimization activity (demo).</p></div>
        </div>
        <div class="rf-table-wrap">
            <table class="rf-table">
                <thead><tr><th>Page</th><th>Previous</th><th>Current</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                    <tr><td class="rf-keyword-cell">Complete Guide to WordPress SEO</td><td>78</td><td><span class="rf-text-green rf-fw-700">92</span></td><td>Apr 10, 2026</td><td><span class="rf-badge green">Improved</span></td></tr>
                    <tr><td class="rf-keyword-cell">WordPress Performance Checklist</td><td>71</td><td><span class="rf-text-green rf-fw-700">86</span></td><td>Apr 8, 2026</td><td><span class="rf-badge green">Improved</span></td></tr>
                    <tr><td class="rf-keyword-cell">How to Choose an SEO Plugin</td><td>64</td><td><span class="rf-fw-700" style="color:#D98A00;">64</span></td><td>Apr 6, 2026</td><td><span class="rf-badge orange">Pending</span></td></tr>
                    <tr><td class="rf-keyword-cell">Internal Linking Strategy for Blogs</td><td>52</td><td><span class="rf-text-red rf-fw-700">41</span></td><td>Apr 2, 2026</td><td><span class="rf-badge red">Declined</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Top Keyword Performance</h3><p class="rf-card-sub">Best movers this period (<?php echo $rf_has_live_gsc_data ? 'GSC' : 'demo'; ?>).</p></div>
        </div>
        <div class="rf-table-wrap">
            <table class="rf-table">
                <thead><tr><th>Keyword</th><th>Clicks</th><th>Pos.</th><th>Change</th></tr></thead>
                <tbody>
                    <?php foreach (array_slice($rf_top_queries, 0, 4) as $rf_i => $rf_q): $rf_tr = $rf_i===3?'down':'up'; $rf_tl = $rf_i===0?'+2':($rf_i===1?'+4':($rf_i===2?'+1':'-2')); $rf_ti = $rf_tr==='up'?'trending-up':'trending-down'; ?>
                    <tr><td class="rf-keyword-cell"><?php echo esc_html((string)($rf_q['query'] ?? '')); ?></td><td><?php echo esc_html(number_format((float)($rf_q['clicks'] ?? 0))); ?></td><td><?php echo esc_html(number_format((float)($rf_q['position'] ?? 0),1)); ?></td><td><span class="rf-trend <?php echo esc_attr($rf_tr); ?>"><i data-lucide="<?php echo esc_attr($rf_ti); ?>"></i> <?php echo esc_html($rf_tl); ?></span></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="rf-notice <?php echo $rf_gsc_connected ? 'success' : 'info'; ?>" style="margin-top:18px;">
            <i data-lucide="<?php echo $rf_gsc_connected ? 'check-circle-2' : 'info'; ?>"></i>
            <div><?php if ($rf_gsc_connected) : ?>Google Search Console is connected for <strong><?php echo esc_html((string) ($rf_settings['gsc_property'] ?? '')); ?></strong>.<?php echo $rf_server_url ? ' Live metrics will load after the RankFlow server sync endpoint is enabled.' : ' Add the RankFlow server URL in Settings to fetch live GSC metrics.'; ?><?php else : ?>Connect Google Search Console to replace demo metrics with live search performance data.<?php endif; ?></div>
        </div>
    </div>
</div>

