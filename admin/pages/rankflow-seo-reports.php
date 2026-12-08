<?php if (!defined('ABSPATH')) { exit; }
$rf_settings = get_option('rankflow_settings', []);
if (!is_array($rf_settings)) { $rf_settings = []; }
$rf_gsc_connected = !empty($rf_settings['gsc_connected']) && $rf_settings['gsc_connected'] === '1' && !empty($rf_settings['gsc_property']);
$rf_server_url = !empty($rf_settings['server_url']) ? (string) $rf_settings['server_url'] : '';
$rf_has_live_gsc_data = false;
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
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="mouse-pointer-click"></i></div><span class="rf-pill up">+12.4%</span></div><div class="rf-metric-label">Organic Clicks</div><div class="rf-metric-value">12.8K</div><div class="rf-metric-meta">Last 28 days</div></div>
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
                    <tr><td class="rf-keyword-cell">wordpress seo plugin</td><td>1,240</td><td>3</td><td><span class="rf-trend up"><i data-lucide="trending-up"></i> +2</span></td></tr>
                    <tr><td class="rf-keyword-cell">ai content optimization</td><td>980</td><td>5</td><td><span class="rf-trend up"><i data-lucide="trending-up"></i> +4</span></td></tr>
                    <tr><td class="rf-keyword-cell">keyword research tool</td><td>760</td><td>8</td><td><span class="rf-trend up"><i data-lucide="trending-up"></i> +1</span></td></tr>
                    <tr><td class="rf-keyword-cell">internal linking seo</td><td>410</td><td>15</td><td><span class="rf-trend down"><i data-lucide="trending-down"></i> -2</span></td></tr>
                </tbody>
            </table>
        </div>
        <div class="rf-notice <?php echo $rf_gsc_connected ? 'success' : 'info'; ?>" style="margin-top:18px;">
            <i data-lucide="<?php echo $rf_gsc_connected ? 'check-circle-2' : 'info'; ?>"></i>
            <div><?php if ($rf_gsc_connected) : ?>Google Search Console is connected for <strong><?php echo esc_html((string) ($rf_settings['gsc_property'] ?? '')); ?></strong>.<?php echo $rf_server_url ? ' Live metrics will load after the RankFlow server sync endpoint is enabled.' : ' Add the RankFlow server URL in Settings to fetch live GSC metrics.'; ?><?php else : ?>Connect Google Search Console to replace demo metrics with live search performance data.<?php endif; ?></div>
        </div>
    </div>
</div>

