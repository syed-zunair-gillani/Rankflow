<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Image SEO <span class="rf-badge-demo"><i data-lucide="flask-conical"></i> Demo data</span></h1>
        <p class="rf-page-sub">Find images missing ALT text and generate optimized descriptions with AI.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-primary" type="button" data-demo-action="Bulk AI ALT generation will connect via server."><i data-lucide="sparkles"></i><span>Generate ALT Text (Bulk)</span></button>
    </div>
</div>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="images"></i></div></div><div class="rf-metric-label">Total Images</div><div class="rf-metric-value">64</div><div class="rf-metric-meta">In media library</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon red"><i data-lucide="image-off"></i></div></div><div class="rf-metric-label">Missing ALT Text</div><div class="rf-metric-value">14</div><div class="rf-metric-meta">Needs attention</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="badge-check"></i></div></div><div class="rf-metric-label">Optimized</div><div class="rf-metric-value">50</div><div class="rf-metric-meta">Have ALT text</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="sparkles"></i></div></div><div class="rf-metric-label">AI Suggestions</div><div class="rf-metric-value">14</div><div class="rf-metric-meta">Ready to review</div></div>
</div>

<div class="rf-card rf-card-pad">
    <div class="rf-card-header">
        <div><h3 class="rf-card-title">Media Library Images</h3><p class="rf-card-sub">Review and apply ALT text suggestions. (Demo list)</p></div>
        <select class="rf-select"><option>Missing ALT only</option><option>All images</option><option>Optimized</option></select>
    </div>
    <div class="rf-table-wrap">
        <table class="rf-table">
            <thead><tr><th>Image</th><th>File</th><th>Current ALT</th><th>AI Suggested ALT</th><th>Action</th></tr></thead>
            <tbody>
                <tr>
                    <td><div style="width:52px;min-width:52px;height:40px;border-radius:8px;background:linear-gradient(135deg,#E9E5FA,#DCEBFF);display:flex;align-items:center;justify-content:center;color:#6545E8;"><i data-lucide="image" style="width:18px;height:18px;"></i></div></td>
                    <td class="rf-keyword-cell">seo-dashboard-hero.png</td>
                    <td><span class="rf-badge red">Missing</span></td>
                    <td style="white-space:normal;min-width:260px;">WordPress SEO dashboard showing keyword rankings and site health score</td>
                    <td><button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-demo-action="Will apply to media library when connected.">Apply</button></td>
                </tr>
                <tr>
                    <td><div style="width:52px;min-width:52px;height:40px;border-radius:8px;background:linear-gradient(135deg,#EAF8F1,#DCEBFF);display:flex;align-items:center;justify-content:center;color:#1FAD66;"><i data-lucide="image" style="width:18px;height:18px;"></i></div></td>
                    <td class="rf-keyword-cell">content-optimization.png</td>
                    <td><span class="rf-badge red">Missing</span></td>
                    <td style="white-space:normal;min-width:260px;">Content editor with AI SEO suggestions and readability checklist</td>
                    <td><button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-demo-action="Will apply to media library when connected.">Apply</button></td>
                </tr>
                <tr>
                    <td><div style="width:52px;min-width:52px;height:40px;border-radius:8px;background:linear-gradient(135deg,#FFF6E6,#FDECEC);display:flex;align-items:center;justify-content:center;color:#D98A00;"><i data-lucide="image" style="width:18px;height:18px;"></i></div></td>
                    <td class="rf-keyword-cell">team-photo.jpg</td>
                    <td><span class="rf-badge red">Missing</span></td>
                    <td style="white-space:normal;min-width:260px;">Team collaborating around a laptop in a modern office</td>
                    <td><button class="rf-btn rf-btn-secondary rf-btn-sm" type="button" data-demo-action="Will apply to media library when connected.">Apply</button></td>
                </tr>
                <tr>
                    <td><div style="width:52px;min-width:52px;height:40px;border-radius:8px;background:linear-gradient(135deg,#F0EDFF,#EAF2FF);display:flex;align-items:center;justify-content:center;color:#2684FF;"><i data-lucide="image" style="width:18px;height:18px;"></i></div></td>
                    <td class="rf-keyword-cell">blog-featured.jpg</td>
                    <td><span class="rf-badge green">Set</span></td>
                    <td style="white-space:normal;min-width:260px;">Blogger planning keyword strategy on a laptop</td>
                    <td><span class="rf-badge green">Optimized</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

