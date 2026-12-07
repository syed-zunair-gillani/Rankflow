<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Keyword Research <span class="rf-badge-demo"><i data-lucide="flask-conical"></i> Demo data</span></h1>
        <p class="rf-page-sub">Discover high-value keywords, analyze difficulty, and find ranking opportunities.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-secondary" type="button" data-demo-action="Export will be available with live data."><i data-lucide="download"></i><span>Export CSV</span></button>
        <button class="rf-btn rf-btn-primary" type="button" data-demo-action="Save list will be available when connected."><i data-lucide="bookmark"></i><span>Save Keywords</span></button>
    </div>
</div>

<div class="rf-card rf-card-pad rf-mb-24">
    <div class="rf-search-bar">
        <div class="rf-field grow">
            <label class="rf-label" for="rf-kw-input">Keyword</label>
            <input class="rf-input" id="rf-kw-input" type="text" placeholder="e.g. wordpress seo plugin" value="wordpress seo plugin">
        </div>
        <div class="rf-field">
            <label class="rf-label" for="rf-kw-country">Country</label>
            <select class="rf-select rf-input" id="rf-kw-country">
                <option selected>United States</option>
                <option>United Kingdom</option>
                <option>Canada</option>
                <option>Australia</option>
                <option>India</option>
                <option>Germany</option>
            </select>
        </div>
        <div class="rf-field">
            <label class="rf-label" for="rf-kw-lang">Language</label>
            <select class="rf-select rf-input" id="rf-kw-lang">
                <option selected>English</option>
                <option>Spanish</option>
                <option>French</option>
                <option>German</option>
            </select>
        </div>
        <div class="rf-field" style="flex:0 0 auto; min-width:auto;">
            <label class="rf-label">&nbsp;</label>
            <button class="rf-btn rf-btn-primary" type="button" data-demo-action="Live keyword research connects via RankFlow server."><i data-lucide="search"></i><span>Search Keywords</span></button>
        </div>
    </div>
    <div class="rf-filter-bar" data-chip-group>
        <span class="rf-filter-label">Quick filters:</span>
        <button class="rf-chip is-active" data-chip-all="true" type="button">All keywords</button>
        <button class="rf-chip" type="button">Low difficulty</button>
        <button class="rf-chip" type="button">High volume</button>
        <button class="rf-chip" type="button">Long-tail</button>
        <button class="rf-chip" type="button">Questions</button>
        <span style="margin-left:auto;"></span>
        <select class="rf-select" aria-label="Search intent filter">
            <option>All intents</option>
            <option>Informational</option>
            <option>Commercial</option>
            <option>Transactional</option>
            <option>Navigational</option>
        </select>
        <select class="rf-select" aria-label="Sort by">
            <option>Sort: Volume</option>
            <option>Sort: Difficulty</option>
            <option>Sort: CPC</option>
        </select>
    </div>
</div>

<div class="rf-grid-4 rf-mb-24">
    <div class="rf-card rf-metric-card">
        <div class="rf-metric-top"><div class="rf-metric-icon purple"><i data-lucide="search"></i></div></div>
        <div class="rf-metric-label">Keyword Ideas</div>
        <div class="rf-metric-value">128</div>
        <div class="rf-metric-meta">For "wordpress seo plugin"</div>
    </div>
    <div class="rf-card rf-metric-card">
        <div class="rf-metric-top"><div class="rf-metric-icon blue"><i data-lucide="bar-chart-2"></i></div></div>
        <div class="rf-metric-label">Avg. Volume</div>
        <div class="rf-metric-value">3.2K</div>
        <div class="rf-metric-meta">Monthly searches (demo)</div>
    </div>
    <div class="rf-card rf-metric-card">
        <div class="rf-metric-top"><div class="rf-metric-icon green"><i data-lucide="gauge"></i></div></div>
        <div class="rf-metric-label">Avg. Difficulty</div>
        <div class="rf-metric-value">34</div>
        <div class="rf-metric-meta">Moderate competition</div>
    </div>
    <div class="rf-card rf-metric-card">
        <div class="rf-metric-top"><div class="rf-metric-icon orange"><i data-lucide="dollar-sign"></i></div></div>
        <div class="rf-metric-label">Avg. CPC</div>
        <div class="rf-metric-value">$4.20</div>
        <div class="rf-metric-meta">USD (demo)</div>
    </div>
</div>

<div class="rf-card rf-card-pad">
    <div class="rf-card-header">
        <div>
            <h3 class="rf-card-title">Keyword Results</h3>
            <p class="rf-card-sub">Showing results for <strong>"wordpress seo plugin"</strong>. Metrics are sample data for UI preview.</p>
        </div>
        <div class="rf-flex rf-items-center" style="gap:10px;">
            <span class="rf-text-muted" style="font-size:12px;font-weight:600;">8 results</span>
        </div>
    </div>
    <div class="rf-table-wrap">
        <table class="rf-table">
            <thead>
                <tr>
                    <th>Keyword</th>
                    <th>Volume</th>
                    <th>Difficulty</th>
                    <th>CPC</th>
                    <th>Intent</th>
                    <th>Competition</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="rf-keyword-cell">wordpress seo plugin</td>
                    <td>12,100</td>
                    <td><div class="rf-kd"><span class="rf-kd-val" style="color:#D94848;">72</span><div class="rf-kd-bar"><div class="rf-kd-fill hard" style="width:72%"></div></div></div></td>
                    <td>$6.40</td>
                    <td><span class="rf-badge blue">Commercial</span></td>
                    <td><span class="rf-badge red">High</span></td>
                    <td><button class="rf-link" type="button" data-demo-action="Saved (demo).">Save</button></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">best seo plugin for wordpress</td>
                    <td>8,100</td>
                    <td><div class="rf-kd"><span class="rf-kd-val" style="color:#D98A00;">58</span><div class="rf-kd-bar"><div class="rf-kd-fill med" style="width:58%"></div></div></div></td>
                    <td>$5.20</td>
                    <td><span class="rf-badge blue">Commercial</span></td>
                    <td><span class="rf-badge orange">Medium</span></td>
                    <td><button class="rf-link" type="button" data-demo-action="Saved (demo).">Save</button></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">ai seo tools for wordpress</td>
                    <td>2,900</td>
                    <td><div class="rf-kd"><span class="rf-kd-val" style="color:#179157;">28</span><div class="rf-kd-bar"><div class="rf-kd-fill easy" style="width:28%"></div></div></div></td>
                    <td>$4.80</td>
                    <td><span class="rf-badge blue">Commercial</span></td>
                    <td><span class="rf-badge green">Low</span></td>
                    <td><button class="rf-link" type="button" data-demo-action="Saved (demo).">Save</button></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">how to improve wordpress seo</td>
                    <td>4,400</td>
                    <td><div class="rf-kd"><span class="rf-kd-val" style="color:#D98A00;">45</span><div class="rf-kd-bar"><div class="rf-kd-fill med" style="width:45%"></div></div></div></td>
                    <td>$2.10</td>
                    <td><span class="rf-badge purple">Informational</span></td>
                    <td><span class="rf-badge orange">Medium</span></td>
                    <td><button class="rf-link" type="button" data-demo-action="Saved (demo).">Save</button></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">wordpress meta description plugin</td>
                    <td>1,300</td>
                    <td><div class="rf-kd"><span class="rf-kd-val" style="color:#179157;">22</span><div class="rf-kd-bar"><div class="rf-kd-fill easy" style="width:22%"></div></div></div></td>
                    <td>$3.60</td>
                    <td><span class="rf-badge blue">Commercial</span></td>
                    <td><span class="rf-badge green">Low</span></td>
                    <td><button class="rf-link" type="button" data-demo-action="Saved (demo).">Save</button></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">seo checklist for wordpress website</td>
                    <td>2,400</td>
                    <td><div class="rf-kd"><span class="rf-kd-val" style="color:#179157;">31</span><div class="rf-kd-bar"><div class="rf-kd-fill easy" style="width:31%"></div></div></div></td>
                    <td>$1.90</td>
                    <td><span class="rf-badge purple">Informational</span></td>
                    <td><span class="rf-badge green">Low</span></td>
                    <td><button class="rf-link" type="button" data-demo-action="Saved (demo).">Save</button></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">wordpress schema markup plugin</td>
                    <td>1,900</td>
                    <td><div class="rf-kd"><span class="rf-kd-val" style="color:#D98A00;">39</span><div class="rf-kd-bar"><div class="rf-kd-fill med" style="width:39%"></div></div></div></td>
                    <td>$4.10</td>
                    <td><span class="rf-badge blue">Commercial</span></td>
                    <td><span class="rf-badge orange">Medium</span></td>
                    <td><button class="rf-link" type="button" data-demo-action="Saved (demo).">Save</button></td>
                </tr>
                <tr>
                    <td class="rf-keyword-cell">what is on page seo in wordpress</td>
                    <td>1,600</td>
                    <td><div class="rf-kd"><span class="rf-kd-val" style="color:#179157;">19</span><div class="rf-kd-bar"><div class="rf-kd-fill easy" style="width:19%"></div></div></div></td>
                    <td>$0.90</td>
                    <td><span class="rf-badge purple">Informational</span></td>
                    <td><span class="rf-badge green">Low</span></td>
                    <td><button class="rf-link" type="button" data-demo-action="Saved (demo).">Save</button></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="rf-notice demo" style="margin-top:18px;">
        <i data-lucide="info"></i>
        <div><strong>Demo preview:</strong> Keyword metrics shown here are sample UI data. Live volume, CPC, and difficulty will come from connected providers through the RankFlow server.</div>
    </div>
</div>
