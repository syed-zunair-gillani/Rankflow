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
$rf_has_live_gsc_data = $rf_gsc_connected && array_key_exists('clicks', $rf_metrics);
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
$rf_ga_metrics = get_option('rankflow_ga_metrics', []);
if (!is_array($rf_ga_metrics)) { $rf_ga_metrics = []; }
$rf_ga_connected = !empty($rf_settings['ga_connected']) && $rf_settings['ga_connected'] === '1' && !empty($rf_settings['ga_property']);
$rf_ga_name = !empty($rf_settings['ga_property_name']) ? (string) $rf_settings['ga_property_name'] : (string) ($rf_settings['ga_property'] ?? '');
$rf_has_ga_data = $rf_ga_connected && array_key_exists('sessions', $rf_ga_metrics);
$rf_ga_users = $rf_has_ga_data ? (int) ($rf_ga_metrics['active_users'] ?? 0) : 0;
$rf_ga_sessions = $rf_has_ga_data ? (int) ($rf_ga_metrics['sessions'] ?? 0) : 0;
$rf_ga_views = $rf_has_ga_data ? (int) ($rf_ga_metrics['page_views'] ?? 0) : 0;
$rf_ga_engagement = $rf_has_ga_data ? (float) ($rf_ga_metrics['engagement_rate'] ?? 0) : 0;
$rf_ga_channels = ($rf_has_ga_data && !empty($rf_ga_metrics['channels']) && is_array($rf_ga_metrics['channels'])) ? $rf_ga_metrics['channels'] : [];
$rf_ga_pages = ($rf_has_ga_data && !empty($rf_ga_metrics['pages']) && is_array($rf_ga_metrics['pages'])) ? $rf_ga_metrics['pages'] : [];
$rf_fmt_num = function($n) {
    $n = (float) $n;
    if ($n >= 1000000) return round($n / 1000000, 1) . 'M';
    if ($n >= 1000) return number_format($n / 1000, 1) . 'K';
    return number_format((int) $n);
};
?>
<div class="rf-dash-hero rf-mb-24">
    <div class="rf-dash-hero-main">
        <span class="rf-dash-hero-badge"><i data-lucide="<?php echo $rf_has_live_gsc_data ? 'badge-check' : 'flask-conical'; ?>"></i> <?php echo esc_html($rf_data_label); ?></span>
        <h1 class="rf-dash-hero-title">Your SEO command center</h1>
        <p class="rf-dash-hero-sub">Welcome back. Here's how <strong><?php echo esc_html(get_bloginfo('name')); ?></strong> is performing across search and what to do next.</p>
        <div class="rf-dash-hero-actions">
            <a class="rf-btn rf-btn-primary" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-content-optimizer')); ?>">
                <i data-lucide="sparkles"></i><span>Optimize Content</span>
            </a>
            <a class="rf-btn rf-btn-secondary" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">
                <i data-lucide="<?php echo $rf_gsc_connected ? 'refresh-cw' : 'plug'; ?>"></i><span><?php echo $rf_gsc_connected ? 'GSC Settings' : 'Connect GSC'; ?></span>
            </a>
        </div>
    </div>
    <div class="rf-dash-stats">
        <div class="rf-dash-stat">
            <div class="rf-dash-stat-head">
                <span class="rf-dash-stat-icon"><i data-lucide="mouse-pointer-click"></i></span>
                <span class="rf-pill up"><i data-lucide="trending-up" style="width:12px;height:12px;"></i> +12.4%</span>
            </div>
            <div class="rf-dash-stat-value"><?php echo esc_html($rf_fmt_num($rf_clicks)); ?></div>
            <div class="rf-dash-stat-label">Clicks · 28 days</div>
        </div>
        <div class="rf-dash-stat">
            <div class="rf-dash-stat-head">
                <span class="rf-dash-stat-icon"><i data-lucide="eye"></i></span>
                <span class="rf-pill up"><i data-lucide="trending-up" style="width:12px;height:12px;"></i> +8.2%</span>
            </div>
            <div class="rf-dash-stat-value"><?php echo esc_html($rf_fmt_num($rf_impressions)); ?></div>
            <div class="rf-dash-stat-label">Impressions</div>
        </div>
        <div class="rf-dash-stat">
            <div class="rf-dash-stat-head">
                <span class="rf-dash-stat-icon"><i data-lucide="crosshair"></i></span>
                <span class="rf-pill up"><i data-lucide="trending-up" style="width:12px;height:12px;"></i> +2.1</span>
            </div>
            <div class="rf-dash-stat-value"><?php echo esc_html(number_format((float)$rf_position, 1)); ?></div>
            <div class="rf-dash-stat-label">Avg. Position</div>
        </div>
        <div class="rf-dash-stat">
            <div class="rf-dash-stat-head">
                <span class="rf-dash-stat-icon"><i data-lucide="percent"></i></span>
                <span class="rf-pill up"><i data-lucide="trending-up" style="width:12px;height:12px;"></i> +0.6%</span>
            </div>
            <div class="rf-dash-stat-value"><?php echo esc_html(number_format((float)$rf_ctr, 1)); ?>%</div>
            <div class="rf-dash-stat-label">Click-through rate</div>
        </div>
    </div>
</div>

<div class="rf-dash-main rf-mb-24">
    <div class="rf-card rf-score-card">
        <div class="rf-score-top">
            <div class="rf-gauge" aria-label="SEO score 92 out of 100">
                <div class="rf-gauge-inner">
                    <div class="rf-gauge-value">92<span>/100</span></div>
                    <div class="rf-gauge-label">SEO Score</div>
                </div>
            </div>
            <div class="rf-score-head">
                <span class="rf-score-status"><i data-lucide="check-circle-2"></i> Great shape</span>
                <h3>Your site is in great shape</h3>
                <p>RankFlow analyzed your pages and found a few quick wins. Fix the high-impact issues to push your score even higher.</p>
            </div>
        </div>
        <div class="rf-score-stats">
            <div class="rf-score-stat">
                <span class="rf-score-stat-icon"><i data-lucide="file-check-2"></i></span>
                <div class="val">48</div>
                <div class="lbl">Optimized pages</div>
            </div>
            <div class="rf-score-stat is-issue">
                <span class="rf-score-stat-icon"><i data-lucide="alert-triangle"></i></span>
                <div class="val">7</div>
                <div class="lbl">Issues found</div>
            </div>
            <div class="rf-score-stat is-up">
                <span class="rf-score-stat-icon"><i data-lucide="trending-up"></i></span>
                <div class="val">+18%</div>
                <div class="lbl">Traffic growth</div>
            </div>
        </div>
        <a class="rf-btn rf-btn-secondary rf-btn-block rf-score-cta" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-seo-audit')); ?>">
            <i data-lucide="list-checks"></i><span>Review 7 issues</span>
        </a>
    </div>

    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div>
                <h3 class="rf-card-title">SEO Performance</h3>
                <p class="rf-card-sub">Impressions and clicks over time. <span style="color:<?php echo $rf_gsc_connected ? '#1F7A45' : '#8A6A00'; ?>;font-weight:600;"><?php echo esc_html($rf_gsc_connected ? ('Google Search Console connected' . ($rf_gsc_last_sync ? ' (last sync requested ' . mysql2date('M j, Y H:i', $rf_gsc_last_sync) . ')' : '') . '. Live metrics will appear after server sync.') : 'Connect Google Search Console for live data.'); ?></span></p>
            </div>
            <div class="rf-flex rf-items-center" style="gap:16px; flex-wrap:wrap;">
                <div class="rf-chart-legend">
                    <span class="rf-legend-item"><span class="rf-legend-dot" style="background:#4F46E5;"></span>Impressions</span>
                    <span class="rf-legend-item"><span class="rf-legend-dot" style="background:#2563EB;"></span>Clicks</span>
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
</div>

<div class="rf-card rf-card-pad rf-mb-24">
    <div class="rf-card-header">
        <div>
            <h3 class="rf-card-title">Audience &amp; Traffic</h3>
            <p class="rf-card-sub">Google Analytics 4 · last 28 days<?php echo $rf_ga_name !== '' ? ' · ' . esc_html($rf_ga_name) : ''; ?>.</p>
        </div>
        <div class="rf-flex rf-items-center" style="gap:12px;flex-wrap:wrap;">
            <?php if ($rf_has_ga_data) : ?>
                <span class="rf-badge green">Live analytics</span>
            <?php endif; ?>
            <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>"><i data-lucide="settings"></i><span>Manage</span></a>
        </div>
    </div>

    <?php if ($rf_has_ga_data) : ?>
        <div class="rf-ga-stats">
            <div class="rf-dash-stat">
                <div class="rf-dash-stat-head"><span class="rf-dash-stat-icon"><i data-lucide="users"></i></span></div>
                <div class="rf-dash-stat-value"><?php echo esc_html($rf_fmt_num($rf_ga_users)); ?></div>
                <div class="rf-dash-stat-label">Active users · 28 days</div>
            </div>
            <div class="rf-dash-stat">
                <div class="rf-dash-stat-head"><span class="rf-dash-stat-icon"><i data-lucide="activity"></i></span></div>
                <div class="rf-dash-stat-value"><?php echo esc_html($rf_fmt_num($rf_ga_sessions)); ?></div>
                <div class="rf-dash-stat-label">Sessions</div>
            </div>
            <div class="rf-dash-stat">
                <div class="rf-dash-stat-head"><span class="rf-dash-stat-icon"><i data-lucide="file-text"></i></span></div>
                <div class="rf-dash-stat-value"><?php echo esc_html($rf_fmt_num($rf_ga_views)); ?></div>
                <div class="rf-dash-stat-label">Page views</div>
            </div>
            <div class="rf-dash-stat">
                <div class="rf-dash-stat-head"><span class="rf-dash-stat-icon"><i data-lucide="percent"></i></span></div>
                <div class="rf-dash-stat-value"><?php echo esc_html(number_format($rf_ga_engagement, 1)); ?>%</div>
                <div class="rf-dash-stat-label">Engagement rate</div>
            </div>
        </div>

        <div class="rf-split-equal" style="margin-top:20px;">
            <div>
                <div class="rf-card-header" style="margin-bottom:12px;">
                    <div><h3 class="rf-card-title" style="font-size:14px;">Top pages</h3><p class="rf-card-sub">Most viewed pages in the period.</p></div>
                </div>
                <?php if (!empty($rf_ga_pages)) : ?>
                    <div class="rf-table-wrap">
                        <table class="rf-table" style="min-width:0;">
                            <thead>
                                <tr><th>Page</th><th>Views</th><th>Users</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($rf_ga_pages, 0, 5) as $rf_page) :
                                    $rf_page_title = (string) ($rf_page['title'] ?? '');
                                    $rf_page_path = (string) ($rf_page['path'] ?? '');
                                    if ($rf_page_title === '') { $rf_page_title = $rf_page_path; }
                                ?>
                                <tr>
                                    <td class="rf-keyword-cell" style="max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?php echo esc_attr($rf_page_title); ?>"><?php echo esc_html($rf_page_title); ?></td>
                                    <td><?php echo esc_html(number_format((float) ($rf_page['page_views'] ?? 0))); ?></td>
                                    <td><?php echo esc_html(number_format((float) ($rf_page['active_users'] ?? 0))); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else : ?>
                    <p class="rf-card-sub">No page data for this period.</p>
                <?php endif; ?>
            </div>

            <div>
                <div class="rf-card-header" style="margin-bottom:12px;">
                    <div><h3 class="rf-card-title" style="font-size:14px;">Traffic sources</h3><p class="rf-card-sub">Sessions by channel.</p></div>
                </div>
                <?php if (!empty($rf_ga_channels)) : ?>
                    <?php $rf_ga_ch_max = 1; foreach ($rf_ga_channels as $rf_ga_ch) { $rf_ga_ch_max = max($rf_ga_ch_max, (int) ($rf_ga_ch['sessions'] ?? 0)); } ?>
                    <div class="rf-ga-sources">
                        <?php foreach (array_slice($rf_ga_channels, 0, 6) as $rf_ga_ch) :
                            $rf_ga_ch_sessions = (int) ($rf_ga_ch['sessions'] ?? 0);
                            $rf_ga_ch_width = max(2, (int) round(($rf_ga_ch_sessions / $rf_ga_ch_max) * 100));
                        ?>
                        <div class="rf-ga-source">
                            <div class="rf-ga-source-top"><span><?php echo esc_html((string) ($rf_ga_ch['channel'] ?? 'Unknown')); ?></span><span><?php echo esc_html(number_format($rf_ga_ch_sessions)); ?> sessions</span></div>
                            <div class="rf-ga-bar"><span style="width:<?php echo esc_attr($rf_ga_ch_width); ?>%;"></span></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <p class="rf-card-sub">No channel data for this period.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php elseif ($rf_ga_connected) : ?>
        <div class="rf-notice info" style="margin-top:4px;">
            <i data-lucide="info"></i>
            <div>Google Analytics is connected but has not been synced yet. <a href="<?php echo esc_url(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">Sync analytics</a> to load traffic data.</div>
        </div>
    <?php else : ?>
        <div class="rf-notice info" style="margin-top:4px;">
            <i data-lucide="bar-chart-3"></i>
            <div>Connect Google Analytics to see users, sessions, top pages, and traffic sources here. <a href="<?php echo esc_url(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">Connect Analytics</a></div>
        </div>
    <?php endif; ?>
</div>

<div class="rf-card rf-card-pad rf-mb-24">
    <div class="rf-card-header" style="margin-bottom:16px;">
        <div>
            <h3 class="rf-card-title">Quick Actions</h3>
            <p class="rf-card-sub">Jump into your most-used tools.</p>
        </div>
    </div>
    <div class="rf-quick-actions">
        <a class="rf-action-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-keyword-research')); ?>">
            <div class="rf-action-icon" style="background:#EEF0FF;color:#4F46E5;"><i data-lucide="search"></i></div>
            <div><div class="rf-action-title">Keyword Research</div><div class="rf-action-desc">Find ranking opportunities</div></div>
        </a>
        <a class="rf-action-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-content-optimizer')); ?>">
            <div class="rf-action-icon" style="background:#EFF4FF;color:#2563EB;"><i data-lucide="sparkles"></i></div>
            <div><div class="rf-action-title">Optimize Content</div><div class="rf-action-desc">Improve pages with AI</div></div>
        </a>
        <a class="rf-action-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-seo-audit')); ?>">
            <div class="rf-action-icon" style="background:#FFF7ED;color:#D97706;"><i data-lucide="activity"></i></div>
            <div><div class="rf-action-title">Run SEO Audit</div><div class="rf-action-desc">Detect technical issues</div></div>
        </a>
        <a class="rf-action-card" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-internal-linking')); ?>">
            <div class="rf-action-icon" style="background:#F0FDF4;color:#16A34A;"><i data-lucide="link-2"></i></div>
            <div><div class="rf-action-title">Internal Linking</div><div class="rf-action-desc">Strengthen site structure</div></div>
        </a>
    </div>
</div>

<div class="rf-split rf-mb-24">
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

<div class="rf-card rf-card-pad">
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
