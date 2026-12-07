<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Internal Linking <span class="rf-badge-demo"><i data-lucide="flask-conical"></i> Demo data</span></h1>
        <p class="rf-page-sub">Discover smart internal link opportunities to strengthen your site structure and rankings.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-primary" type="button" data-demo-action="Link analysis will run via RankFlow server."><i data-lucide="sparkles"></i><span>Analyze Links</span></button>
    </div>
</div>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="link-2"></i></div></div><div class="rf-metric-label">Suggestions</div><div class="rf-metric-value">18</div><div class="rf-metric-meta">New opportunities found</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="check-circle-2"></i></div></div><div class="rf-metric-label">Applied</div><div class="rf-metric-value">24</div><div class="rf-metric-meta">Links added this month</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="unlink"></i></div></div><div class="rf-metric-label">Orphan Pages</div><div class="rf-metric-value">4</div><div class="rf-metric-meta">Pages with no internal links</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="network"></i></div></div><div class="rf-metric-label">Avg. Links / Page</div><div class="rf-metric-value">3.2</div><div class="rf-metric-meta">Recommended: 3–5</div></div>
</div>

<div class="rf-card rf-card-pad">
    <div class="rf-card-header">
        <div><h3 class="rf-card-title">Link Suggestions</h3><p class="rf-card-sub">Review and approve suggestions. RankFlow never changes content without your approval.</p></div>
        <div class="rf-flex" style="gap:10px;">
            <button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-demo-action="Bulk approve will be available with backend.">Approve Selected</button>
        </div>
    </div>
    <div class="rf-table-wrap">
        <table class="rf-table">
            <thead><tr><th>Source Page</th><th>Suggested Anchor Text</th><th>Destination Page</th><th>Reason</th><th>Action</th></tr></thead>
            <tbody>
                <tr>
                    <td class="rf-keyword-cell">How to Choose an SEO Plugin</td>
                    <td><span class="rf-badge purple">WordPress SEO guide</span></td>
                    <td>Complete Guide to WordPress SEO</td>
                    <td class="rf-text-muted" style="white-space:normal;min-width:200px;">Topically related; strengthens pillar page.</td>
                    <td><div class="rf-flex" style="gap:8px;"><button class="rf-btn rf-btn-success-soft rf-btn-sm" type="button" data-demo-action="Will apply when connected.">Approve</button><button class="rf-btn rf-btn-secondary rf-btn-sm" type="button">Ignore</button></div></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">Image Optimization Best Practices</td>
                    <td><span class="rf-badge purple">image ALT text tips</span></td>
                    <td>WordPress Performance Checklist</td>
                    <td class="rf-text-muted" style="white-space:normal;min-width:200px;">Relevant context found in paragraph 3.</td>
                    <td><div class="rf-flex" style="gap:8px;"><button class="rf-btn rf-btn-success-soft rf-btn-sm" type="button" data-demo-action="Will apply when connected.">Approve</button><button class="rf-btn rf-btn-secondary rf-btn-sm" type="button">Ignore</button></div></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">Internal Linking Strategy for Blogs</td>
                    <td><span class="rf-badge purple">SEO audit checklist</span></td>
                    <td>Complete Guide to WordPress SEO</td>
                    <td class="rf-text-muted" style="white-space:normal;min-width:200px;">Orphan page can pass authority to pillar.</td>
                    <td><div class="rf-flex" style="gap:8px;"><button class="rf-btn rf-btn-success-soft rf-btn-sm" type="button" data-demo-action="Will apply when connected.">Approve</button><button class="rf-btn rf-btn-secondary rf-btn-sm" type="button">Ignore</button></div></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">About Us</td>
                    <td><span class="rf-badge purple">our WordPress services</span></td>
                    <td>WordPress Performance Checklist</td>
                    <td class="rf-text-muted" style="white-space:normal;min-width:200px;">Page has no outgoing internal links.</td>
                    <td><div class="rf-flex" style="gap:8px;"><button class="rf-btn rf-btn-success-soft rf-btn-sm" type="button" data-demo-action="Will apply when connected.">Approve</button><button class="rf-btn rf-btn-secondary rf-btn-sm" type="button">Ignore</button></div></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
