<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Settings</h1>
        <p class="rf-page-sub">Manage RankFlow preferences, connections, and account settings.</p>
    </div>
    <div class="rf-page-actions">
        <button class="rf-btn rf-btn-primary" type="button" data-demo-action="Settings will be saved when backend functionality is enabled."><i data-lucide="save"></i><span>Save Changes</span></button>
    </div>
</div>

<div class="rf-settings-layout">
    <div class="rf-card rf-settings-nav" data-settings-nav>
        <button class="rf-settings-nav-item is-active" type="button" data-settings-target="general"><i data-lucide="sliders-horizontal"></i><span>General</span></button>
        <button class="rf-settings-nav-item" type="button" data-settings-target="api"><i data-lucide="server"></i><span>API Connection</span></button>
        <button class="rf-settings-nav-item" type="button" data-settings-target="google"><i data-lucide="plug"></i><span>Google Integrations</span></button>
        <button class="rf-settings-nav-item" type="button" data-settings-target="ai"><i data-lucide="sparkles"></i><span>AI Settings</span></button>
        <button class="rf-settings-nav-item" type="button" data-settings-target="license"><i data-lucide="key-round"></i><span>License</span></button>
    </div>

    <div>
        <div class="rf-card rf-card-pad rf-settings-panel is-active" data-settings-panel="general">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">General</h3><p class="rf-card-sub">Basic plugin preferences.</p></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Website name</div><div class="rf-setting-desc">Used in reports and dashboard context.</div></div>
                <div class="rf-setting-control"><input class="rf-input" type="text" value="<?php echo esc_attr(get_bloginfo('name')); ?>" style="max-width:320px;"></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Default country</div><div class="rf-setting-desc">Default location for keyword research.</div></div>
                <div class="rf-setting-control"><select class="rf-select rf-input" style="max-width:320px;"><option selected>United States</option><option>United Kingdom</option><option>Canada</option><option>Australia</option><option>India</option></select></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Default language</div><div class="rf-setting-desc">Default language for keyword and content analysis.</div></div>
                <div class="rf-setting-control"><select class="rf-select rf-input" style="max-width:320px;"><option selected>English</option><option>Spanish</option><option>French</option><option>German</option></select></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Show RankFlow in post editor</div><div class="rf-setting-desc">Enable the RankFlow sidebar in the Gutenberg editor.</div></div>
                <div class="rf-setting-control"><button class="rf-toggle on" type="button" aria-label="Toggle"></button></div>
            </div>
        </div>

        <div class="rf-card rf-card-pad rf-settings-panel" data-settings-panel="api">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">API Connection</h3><p class="rf-card-sub">Connect this plugin to the RankFlow central server.</p></div>
                <span class="rf-badge orange">Not connected</span>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">RankFlow server URL</div><div class="rf-setting-desc">The base URL for your RankFlow API server (configured later).</div></div>
                <div class="rf-setting-control"><input class="rf-input" type="url" placeholder="https://api.rankflow.ai" style="max-width:320px;"></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Connection status</div><div class="rf-setting-desc">Server connection is required for live AI analysis and data.</div></div>
                <div class="rf-setting-control"><button class="rf-btn rf-btn-secondary" type="button" data-demo-action="Connection will be available in a future update.">Connect</button></div>
            </div>
            <div class="rf-notice info" style="margin-top:18px;">
                <i data-lucide="info"></i>
                <div>This UI preview has no backend functionality. API communication will be added when the Django server is ready.</div>
            </div>
        </div>

        <div class="rf-card rf-card-pad rf-settings-panel" data-settings-panel="google">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">Google Integrations</h3><p class="rf-card-sub">Connect Google services for live search and keyword data.</p></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Google Search Console</div><div class="rf-setting-desc">Import real clicks, impressions, CTR, and position data.</div></div>
                <div class="rf-setting-control"><button class="rf-btn rf-btn-secondary" type="button" data-demo-action="Google connection will be available in a future update.">Connect</button></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Google Ads API</div><div class="rf-setting-desc">Used for live keyword volume, CPC, and competition metrics via the RankFlow server.</div></div>
                <div class="rf-setting-control"><span class="rf-badge gray">Not configured</span></div>
            </div>
        </div>

        <div class="rf-card rf-card-pad rf-settings-panel" data-settings-panel="ai">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">AI Settings</h3><p class="rf-card-sub">Configure AI behavior (applied when server is connected).</p></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">AI provider</div><div class="rf-setting-desc">Provider selection is managed by the RankFlow server.</div></div>
                <div class="rf-setting-control"><select class="rf-select rf-input" style="max-width:320px;"><option selected>Auto (Recommended)</option><option>OpenAI</option><option>Google Gemini</option></select></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">AI writing tone</div><div class="rf-setting-desc">Default tone for generated titles and descriptions.</div></div>
                <div class="rf-setting-control"><select class="rf-select rf-input" style="max-width:320px;"><option selected>Professional</option><option>Friendly</option><option>Conversational</option><option>Bold</option></select></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Auto-suggest internal links</div><div class="rf-setting-desc">Show internal link suggestions in the editor sidebar.</div></div>
                <div class="rf-setting-control"><button class="rf-toggle on" type="button" aria-label="Toggle"></button></div>
            </div>
        </div>

        <div class="rf-card rf-card-pad rf-settings-panel" data-settings-panel="license">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">License</h3><p class="rf-card-sub">Manage your RankFlow plan and license key.</p></div>
                <span class="rf-badge gray">Free plan</span>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">License key</div><div class="rf-setting-desc">Enter your license key to activate Pro features.</div></div>
                <div class="rf-setting-control" style="gap:10px;"><input class="rf-input" type="text" placeholder="RF-XXXX-XXXX-XXXX" style="max-width:240px;"><button class="rf-btn rf-btn-secondary" type="button" data-demo-action="License activation will be available in a future update.">Activate</button></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Current plan</div><div class="rf-setting-desc">You are using the free UI preview. Upgrade to unlock AI features.</div></div>
                <div class="rf-setting-control"><a class="rf-btn rf-btn-primary" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-get-pro')); ?>">Upgrade to Pro</a></div>
            </div>
        </div>
    </div>
</div>
