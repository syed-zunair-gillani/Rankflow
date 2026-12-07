<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Competitor Analysis <span class="rf-badge-demo"><i data-lucide="flask-conical"></i> Demo data</span></h1>
        <p class="rf-page-sub">Compare domains, discover keyword gaps, and find opportunities your competitors rank for.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-secondary" type="button" data-demo-action="Export will be available with live data."><i data-lucide="download"></i><span>Export</span></button>
    </div>
</div>

<div class="rf-card rf-card-pad rf-mb-24">
    <div class="rf-search-bar">
        <div class="rf-field grow">
            <label class="rf-label" for="rf-comp-domain">Competitor domain</label>
            <input class="rf-input" id="rf-comp-domain" type="text" placeholder="e.g. competitor.com" value="example-seo.com">
        </div>
        <div class="rf-field" style="flex:0 0 auto; min-width:auto;">
            <label class="rf-label">&nbsp;</label>
            <button class="rf-btn rf-btn-primary" type="button" data-demo-action="Competitor analysis will connect via RankFlow server."><i data-lucide="plus"></i><span>Add Competitor</span></button>
        </div>
    </div>
    <div class="rf-notice demo" style="margin-top:16px;">
        <i data-lucide="info"></i>
        <div><strong>Demo preview:</strong> Competitor metrics below are sample data for UI demonstration only.</div>
    </div>
</div>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="globe"></i></div></div><div class="rf-metric-label">Competitors Tracked</div><div class="rf-metric-value">3</div><div class="rf-metric-meta">Domains in this project</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="key-round"></i></div></div><div class="rf-metric-label">Shared Keywords</div><div class="rf-metric-value">86</div><div class="rf-metric-meta">Keywords you both rank for</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="target"></i></div></div><div class="rf-metric-label">Keyword Gaps</div><div class="rf-metric-value">142</div><div class="rf-metric-meta">Opportunities to target</div></div>
    <div class="rf-card rf-metric-card"><div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="trending-up"></i></div></div><div class="rf-metric-label">Your Advantage</div><div class="rf-metric-value">24</div><div class="rf-metric-meta">Keywords you lead on</div></div>
</div>

<div class="rf-split">
    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Competitor Overview</h3><p class="rf-card-sub">Estimated performance comparison (demo).</p></div>
        </div>
        <div class="rf-table-wrap">
            <table class="rf-table">
                <thead><tr><th>Domain</th><th>Organic Keywords</th><th>Traffic Est.</th><th>Top 10</th><th>Overlap</th></tr></thead>
                <tbody>
                    <tr><td class="rf-keyword-cell">example-seo.com</td><td>3,420</td><td>24.5K</td><td>312</td><td><span class="rf-badge orange">42%</span></td></tr>
                    <tr><td class="rf-keyword-cell">ranktools.io</td><td>2,180</td><td>15.2K</td><td>198</td><td><span class="rf-badge blue">31%</span></td></tr>
                    <tr><td class="rf-keyword-cell">seowizard.app</td><td>1,540</td><td>9.8K</td><td>124</td><td><span class="rf-badge green">18%</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="rf-card rf-card-pad">
        <div class="rf-card-header">
            <div><h3 class="rf-card-title">Content Gap Opportunities</h3><p class="rf-card-sub">Keywords competitors rank for, but you don't.</p></div>
        </div>
        <div class="rf-table-wrap">
            <table class="rf-table">
                <thead><tr><th>Keyword</th><th>Volume</th><th>Difficulty</th><th>Competitor Pos.</th></tr></thead>
                <tbody>
                    <tr><td class="rf-keyword-cell">wordpress seo checklist</td><td>2,400</td><td><span class="rf-badge green">Easy</span></td><td><span class="rf-pos good">4</span></td></tr>
                    <tr><td class="rf-keyword-cell">schema markup wordpress</td><td>1,900</td><td><span class="rf-badge orange">Medium</span></td><td><span class="rf-pos good">6</span></td></tr>
                    <tr><td class="rf-keyword-cell">best meta description length</td><td>3,100</td><td><span class="rf-badge green">Easy</span></td><td><span class="rf-pos mid">9</span></td></tr>
                    <tr><td class="rf-keyword-cell">ai seo content writer</td><td>1,600</td><td><span class="rf-badge orange">Medium</span></td><td><span class="rf-pos mid">7</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
