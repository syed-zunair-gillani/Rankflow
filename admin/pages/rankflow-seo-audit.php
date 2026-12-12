<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">SEO Audit <span class="rf-badge-demo"><i data-lucide="flask-conical"></i> Demo data</span></h1>
        <p class="rf-page-sub">Scan your site for technical SEO issues and get clear actions to fix them.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-primary" type="button" data-demo-action="Site scan will run through the RankFlow server."><i data-lucide="play"></i><span>Scan Website</span></button>
    </div>
</div>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="files"></i></div></div><div class="rf-metric-label">Pages Scanned</div><div class="rf-metric-value">48</div><div class="rf-metric-meta">Last scan: Apr 10, 2026</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon red"><i data-lucide="circle-alert"></i></div></div><div class="rf-metric-label">Critical Issues</div><div class="rf-metric-value">3</div><div class="rf-metric-meta">Needs immediate attention</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="alert-triangle"></i></div></div><div class="rf-metric-label">Warnings</div><div class="rf-metric-value">9</div><div class="rf-metric-meta">Recommended fixes</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="circle-check"></i></div></div><div class="rf-metric-label">Passed Checks</div><div class="rf-metric-value">24</div><div class="rf-metric-meta">Looking good</div></div>
</div>

<div class="rf-split">
    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Audit Issues</h3><p class="rf-card-sub">Prioritized by impact.</p></div>
            <select class="rf-select"><option>All issues</option><option>Critical</option><option>Warnings</option><option>Passed</option></select>
        </div>
        <div class="rf-issue-list">
            <div class="rf-issue-row">
                <span class="rf-issue-sev critical"></span>
                <div><div class="rf-issue-title">Missing meta descriptions</div><div class="rf-issue-desc">5 pages are missing meta descriptions, which can reduce CTR from search results.</div></div>
                <div class="rf-issue-meta"><span class="rf-issue-count">5 pages</span><button class="rf-link" type="button" data-demo-action="Details view coming with backend.">View</button></div>
            </div>
            <div class="rf-issue-row">
                <span class="rf-issue-sev critical"></span>
                <div><div class="rf-issue-title">Broken internal links</div><div class="rf-issue-desc">2 internal links return 404 errors and should be updated or redirected.</div></div>
                <div class="rf-issue-meta"><span class="rf-issue-count">2 links</span><button class="rf-link" type="button" data-demo-action="Details view coming with backend.">View</button></div>
            </div>
            <div class="rf-issue-row">
                <span class="rf-issue-sev critical"></span>
                <div><div class="rf-issue-title">Duplicate SEO titles</div><div class="rf-issue-desc">2 pages share the same SEO title, which can confuse search engines.</div></div>
                <div class="rf-issue-meta"><span class="rf-issue-count">2 pages</span><button class="rf-link" type="button" data-demo-action="Details view coming with backend.">View</button></div>
            </div>
            <div class="rf-issue-row">
                <span class="rf-issue-sev warning"></span>
                <div><div class="rf-issue-title">Images missing ALT text</div><div class="rf-issue-desc">14 images do not have ALT attributes. Add descriptive ALT text for accessibility and image SEO.</div></div>
                <div class="rf-issue-meta"><span class="rf-issue-count">14 images</span><a class="rf-link" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-image-seo')); ?>">Fix</a></div>
            </div>
            <div class="rf-issue-row">
                <span class="rf-issue-sev warning"></span>
                <div><div class="rf-issue-title">Heading structure issues</div><div class="rf-issue-desc">3 pages skip heading levels (e.g., H2 to H4). Use a logical hierarchy.</div></div>
                <div class="rf-issue-meta"><span class="rf-issue-count">3 pages</span><button class="rf-link" type="button" data-demo-action="Details view coming with backend.">View</button></div>
            </div>
            <div class="rf-issue-row">
                <span class="rf-issue-sev warning"></span>
                <div><div class="rf-issue-title">Missing canonical URLs</div><div class="rf-issue-desc">4 pages have no canonical tag set.</div></div>
                <div class="rf-issue-meta"><span class="rf-issue-count">4 pages</span><button class="rf-link" type="button" data-demo-action="Details view coming with backend.">View</button></div>
            </div>
            <div class="rf-issue-row">
                <span class="rf-issue-sev pass"></span>
                <div><div class="rf-issue-title">XML sitemap detected</div><div class="rf-issue-desc">Your sitemap is accessible and contains 48 URLs.</div></div>
                <div class="rf-issue-meta"><span class="rf-badge green">Passed</span></div>
            </div>
            <div class="rf-issue-row">
                <span class="rf-issue-sev pass"></span>
                <div><div class="rf-issue-title">Robots.txt is valid</div><div class="rf-issue-desc">No blocking rules detected for important pages.</div></div>
                <div class="rf-issue-meta"><span class="rf-badge green">Passed</span></div>
            </div>
        </div>
    </div>

    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Audit Categories</h3><p class="rf-card-sub">Coverage overview.</p></div>
        </div>
        <div style="display:flex; flex-direction:column; gap:16px;">
            <div><div class="rf-flex-between" style="margin-bottom:8px;"><span style="font-size:13px;font-weight:600;">On-page SEO</span><span style="font-size:12px;color:#D94848;font-weight:700;">3 issues</span></div><div class="rf-progress"><div class="rf-progress-bar red" style="width:68%"></div></div></div>
            <div><div class="rf-flex-between" style="margin-bottom:8px;"><span style="font-size:13px;font-weight:600;">Links & crawlability</span><span style="font-size:12px;color:#D98A00;font-weight:700;">2 warnings</span></div><div class="rf-progress"><div class="rf-progress-bar orange" style="width:78%"></div></div></div>
            <div><div class="rf-flex-between" style="margin-bottom:8px;"><span style="font-size:13px;font-weight:600;">Images</span><span style="font-size:12px;color:#D98A00;font-weight:700;">1 warning</span></div><div class="rf-progress"><div class="rf-progress-bar orange" style="width:72%"></div></div></div>
            <div><div class="rf-flex-between" style="margin-bottom:8px;"><span style="font-size:13px;font-weight:600;">Technical</span><span style="font-size:12px;color:#179157;font-weight:700;">Passed</span></div><div class="rf-progress"><div class="rf-progress-bar green" style="width:96%"></div></div></div>
            <div><div class="rf-flex-between" style="margin-bottom:8px;"><span style="font-size:13px;font-weight:600;">Structured data</span><span style="font-size:12px;color:#179157;font-weight:700;">Passed</span></div><div class="rf-progress"><div class="rf-progress-bar green" style="width:92%"></div></div></div>
        </div>
        <div class="rf-notice warn" style="margin-top:22px;">
            <i data-lucide="shield-alert"></i>
            <div><strong>Note:</strong> This is a UI preview with sample audit results. Real scans will run on the RankFlow server.</div>
        </div>
    </div>
</div>
