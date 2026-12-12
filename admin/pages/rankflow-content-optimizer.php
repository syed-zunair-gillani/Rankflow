<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Content Optimizer <span class="rf-badge-demo"><i data-lucide="flask-conical"></i> Demo data</span></h1>
        <p class="rf-page-sub">Select a post or page, review AI recommendations, and apply optimizations with control.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-secondary" type="button" data-demo-action="Bulk analysis will be available when connected."><i data-lucide="scan-search"></i><span>Analyze All</span></button>
    </div>
</div>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="file-text"></i></div></div><div class="rf-metric-label">Content Analyzed</div><div class="rf-metric-value">48</div><div class="rf-metric-meta">Posts & pages</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="circle-check"></i></div></div><div class="rf-metric-label">Optimized</div><div class="rf-metric-value">31</div><div class="rf-metric-meta">Score above 80</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="alert-triangle"></i></div></div><div class="rf-metric-label">Needs Work</div><div class="rf-metric-value">12</div><div class="rf-metric-meta">Score 50–79</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon red"><i data-lucide="circle-alert"></i></div></div><div class="rf-metric-label">Critical</div><div class="rf-metric-value">5</div><div class="rf-metric-meta">Score below 50</div></div>
</div>

<div class="rf-split">
    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Content</h3><p class="rf-card-sub">WordPress posts and pages (demo list).</p></div>
            <select class="rf-select"><option>All content</option><option>Posts</option><option>Pages</option><option>Needs optimization</option></select>
        </div>
        <div class="rf-table-wrap">
            <table class="rf-table">
                <thead><tr><th>Title</th><th>Focus Keyword</th><th>SEO</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <tr>
                        <td class="rf-keyword-cell">Complete Guide to WordPress SEO</td><td>wordpress seo</td>
                        <td><span class="rf-badge green">92</span></td><td><span class="rf-badge green">Optimized</span></td>
                        <td><button class="rf-link" type="button" data-modal-open data-modal-title="Optimize: Complete Guide to WordPress SEO" data-modal-sub="Review AI recommendations before applying changes.">View</button></td>
                    </tr>
                    <tr>
                        <td class="rf-keyword-cell">How to Choose an SEO Plugin</td><td>seo plugin</td>
                        <td><span class="rf-badge orange">64</span></td><td><span class="rf-badge orange">Needs work</span></td>
                        <td><button class="rf-link" type="button" data-modal-open data-modal-title="Optimize: How to Choose an SEO Plugin" data-modal-sub="Review AI recommendations before applying changes.">Optimize</button></td>
                    </tr>
                    <tr>
                        <td class="rf-keyword-cell">Image Optimization Best Practices</td><td>image seo</td>
                        <td><span class="rf-badge orange">58</span></td><td><span class="rf-badge orange">Needs work</span></td>
                        <td><button class="rf-link" type="button" data-modal-open data-modal-title="Optimize: Image Optimization Best Practices" data-modal-sub="Review AI recommendations before applying changes.">Optimize</button></td>
                    </tr>
                    <tr>
                        <td class="rf-keyword-cell">Internal Linking Strategy for Blogs</td><td>internal linking</td>
                        <td><span class="rf-badge red">41</span></td><td><span class="rf-badge red">Critical</span></td>
                        <td><button class="rf-link" type="button" data-modal-open data-modal-title="Optimize: Internal Linking Strategy for Blogs" data-modal-sub="Review AI recommendations before applying changes.">Optimize</button></td>
                    </tr>
                    <tr>
                        <td class="rf-keyword-cell">About Us</td><td>—</td>
                        <td><span class="rf-badge red">35</span></td><td><span class="rf-badge red">Critical</span></td>
                        <td><button class="rf-link" type="button" data-modal-open data-modal-title="Optimize: About Us" data-modal-sub="Review AI recommendations before applying changes.">Optimize</button></td>
                    </tr>
                    <tr>
                        <td class="rf-keyword-cell">WordPress Performance Checklist</td><td>wordpress performance</td>
                        <td><span class="rf-badge green">86</span></td><td><span class="rf-badge green">Optimized</span></td>
                        <td><button class="rf-link" type="button" data-modal-open data-modal-title="Optimize: WordPress Performance Checklist" data-modal-sub="Review AI recommendations before applying changes.">View</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Analysis Panel</h3><p class="rf-card-sub">Selected: <strong>How to Choose an SEO Plugin</strong></p></div>
            <span class="rf-badge orange">Score 64</span>
        </div>
        <div class="rf-field">
            <label class="rf-label">Focus keyword</label>
            <input class="rf-input" type="text" value="seo plugin">
        </div>
        <div class="rf-checklist" style="margin: 18px 0;">
            <div class="rf-check-item"><span class="rf-check-icon pass"><i data-lucide="check"></i></span><span>Focus keyword appears in SEO title</span></div>
            <div class="rf-check-item"><span class="rf-check-icon fail"><i data-lucide="x"></i></span><span>Meta description is missing (add 120–155 chars)</span></div>
            <div class="rf-check-item"><span class="rf-check-icon pass"><i data-lucide="check"></i></span><span>H1 heading is present</span></div>
            <div class="rf-check-item"><span class="rf-check-icon warn"><i data-lucide="minus"></i></span><span>Content length is 720 words (recommended 1200+)</span></div>
            <div class="rf-check-item"><span class="rf-check-icon fail"><i data-lucide="x"></i></span><span>2 images missing ALT text</span></div>
            <div class="rf-check-item"><span class="rf-check-icon warn"><i data-lucide="minus"></i></span><span>Add 2–3 internal links to related posts</span></div>
            <div class="rf-check-item"><span class="rf-check-icon pass"><i data-lucide="check"></i></span><span>URL slug is short and readable</span></div>
        </div>
        <div class="rf-notice info" style="margin-bottom:16px;">
            <i data-lucide="sparkles"></i>
            <div><strong>AI suggestion:</strong> Add the focus keyword in the first paragraph and include a comparison table for "best SEO plugin" modifiers.</div>
        </div>
        <div class="rf-flex" style="gap:10px; flex-wrap:wrap;">
            <button class="rf-btn rf-btn-primary" type="button" data-demo-action="AI optimization will run when server is connected."><i data-lucide="sparkles"></i><span>Optimize with AI</span></button>
            <button class="rf-btn rf-btn-secondary" type="button" data-demo-action="Apply will be available with editor integration.">Apply Selected</button>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="rf-modal-overlay" id="rf-modal">
    <div class="rf-modal" role="dialog" aria-modal="true" aria-label="Optimization details">
        <div class="rf-modal-header">
            <div>
                <div class="rf-modal-title" data-modal-title>Optimize Content</div>
                <div class="rf-modal-sub" data-modal-sub>Review AI recommendations before applying changes.</div>
            </div>
            <button class="rf-modal-close" type="button" data-modal-close aria-label="Close"><i data-lucide="x"></i></button>
        </div>
        <div class="rf-modal-body">
            <div class="rf-field"><label class="rf-label">Recommended SEO title</label><input class="rf-input" type="text" value="How to Choose an SEO Plugin for WordPress (2026 Guide)"></div>
            <div class="rf-field"><label class="rf-label">Recommended meta description</label><textarea class="rf-textarea" rows="3">Learn how to choose the best WordPress SEO plugin for your site. Compare features, performance, and AI tools to boost rankings with confidence.</textarea></div>
            <div class="rf-field" style="margin-bottom:0;"><label class="rf-label">Recommendations</label>
                <div class="rf-checklist">
                    <div class="rf-check-item"><span class="rf-check-icon warn"><i data-lucide="sparkles"></i></span><span>Add focus keyword to the first 100 words.</span></div>
                    <div class="rf-check-item"><span class="rf-check-icon warn"><i data-lucide="sparkles"></i></span><span>Include H2: "Key Features to Look For in an SEO Plugin".</span></div>
                    <div class="rf-check-item"><span class="rf-check-icon warn"><i data-lucide="sparkles"></i></span><span>Add internal links to 2 related posts.</span></div>
                </div>
            </div>
        </div>
        <div class="rf-modal-footer">
            <button class="rf-btn rf-btn-secondary" type="button" data-modal-close>Close</button>
            <button class="rf-btn rf-btn-primary" type="button" data-demo-action="Changes will be applicable in editor integration."><i data-lucide="check"></i><span>Apply Suggestions</span></button>
        </div>
    </div>
</div>
