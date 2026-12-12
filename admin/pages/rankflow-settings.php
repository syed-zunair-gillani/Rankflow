<?php
if (!defined('ABSPATH')) {
    exit;
}

$rf_defaults = [
    'website_name' => get_bloginfo('name'),
    'default_country' => 'United States',
    'default_language' => 'English',
    'show_editor_sidebar' => '1',
    'server_url' => 'http://127.0.0.1:8000',
    'gsc_property' => '',
    'gsc_connected' => '0',
    'gsc_connected_at' => '',
    'gsc_last_sync' => '',
    'gsc_last_sync_status' => '',
    'ai_provider' => 'Auto (Recommended)',
    'ai_tone' => 'Professional',
    'auto_internal_links' => '1',
    'license_key' => '',
    'license_status' => 'free',
];
$rf_saved = get_option('rankflow_settings', []);
if (!is_array($rf_saved)) {
    $rf_saved = [];
}
$rf_settings = array_merge($rf_defaults, array_intersect_key($rf_saved, $rf_defaults));
$rf_notice = '';
$rf_notice_type = 'success';
$rf_active_tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'general';
if (isset($_GET['rf_notice']) && $_GET['rf_notice'] !== '') {
    $rf_notice = sanitize_text_field(wp_unslash($_GET['rf_notice']));
    $rf_notice_type = (isset($_GET['rf_notice_type']) && sanitize_key(wp_unslash($_GET['rf_notice_type'])) === 'warn') ? 'warn' : 'success';
    $rf_active_tab = 'google';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rankflow_settings_action'])) {
    $rf_action = sanitize_key(wp_unslash($_POST['rankflow_settings_action']));
    $rf_nonce = isset($_POST['rankflow_settings_nonce']) ? sanitize_text_field(wp_unslash($_POST['rankflow_settings_nonce'])) : '';
    if (!current_user_can('manage_options') || !wp_verify_nonce($rf_nonce, 'rankflow_settings_save')) {
        $rf_notice = 'Unable to save settings.';
        $rf_notice_type = 'warn';
    } else {
        if ($rf_action === 'save_general') {
            $rf_settings['website_name'] = sanitize_text_field(wp_unslash($_POST['website_name'] ?? $rf_settings['website_name']));
            $rf_settings['default_country'] = sanitize_text_field(wp_unslash($_POST['default_country'] ?? $rf_settings['default_country']));
            $rf_settings['default_language'] = sanitize_text_field(wp_unslash($_POST['default_language'] ?? $rf_settings['default_language']));
            $rf_settings['show_editor_sidebar'] = isset($_POST['show_editor_sidebar']) ? '1' : '0';
            update_option('rankflow_settings', $rf_settings, false);
            $rf_notice = 'General settings saved.';
            $rf_active_tab = 'general';
        } elseif ($rf_action === 'save_api') {
            $rf_settings['server_url'] = esc_url_raw(trim((string) wp_unslash($_POST['server_url'] ?? '')));
            update_option('rankflow_settings', $rf_settings, false);
            $rf_notice = 'API settings saved.';
            $rf_active_tab = 'api';
        } elseif ($rf_action === 'save_ai') {
            $rf_settings['ai_provider'] = sanitize_text_field(wp_unslash($_POST['ai_provider'] ?? $rf_settings['ai_provider']));
            $rf_settings['ai_tone'] = sanitize_text_field(wp_unslash($_POST['ai_tone'] ?? $rf_settings['ai_tone']));
            $rf_settings['auto_internal_links'] = isset($_POST['auto_internal_links']) ? '1' : '0';
            update_option('rankflow_settings', $rf_settings, false);
            $rf_notice = 'AI settings saved.';
            $rf_active_tab = 'ai';
        } elseif ($rf_action === 'save_license') {
            $rf_settings['license_key'] = sanitize_text_field(wp_unslash($_POST['license_key'] ?? ''));
            update_option('rankflow_settings', $rf_settings, false);
            $rf_notice = 'License key saved.';
            $rf_active_tab = 'license';
        }
    }
}
$rf_allowed_tabs = ['general', 'api', 'google', 'ai', 'license'];
if (!in_array($rf_active_tab, $rf_allowed_tabs, true)) {
    $rf_active_tab = 'general';
}

$rf_gsc_connected = ($rf_settings['gsc_connected'] === '1' && $rf_settings['gsc_property'] !== '');
$rf_gsc_status_label = $rf_gsc_connected ? 'Connected' : 'Not connected';
$rf_gsc_status_class = $rf_gsc_connected ? 'green' : 'orange';
$rf_site_host = wp_parse_url(home_url('/'), PHP_URL_HOST);
$rf_property_host = $rf_settings['gsc_property'] ? wp_parse_url($rf_settings['gsc_property'], PHP_URL_HOST) : '';
$rf_property_match = ($rf_property_host && $rf_site_host && strtolower($rf_property_host) === strtolower($rf_site_host));
?>
<div class="rf-page-header">
    <div>
        <h1 class="rf-page-title">Settings</h1>
        <p class="rf-page-sub">Manage RankFlow preferences, connections, and account settings.</p>
    </div>
    <div class="rf-page-actions">
        <span class="rf-text-muted" style="font-size:12px;font-weight:600;">Settings are saved locally in WordPress</span>
    </div>
</div>

<?php if ($rf_notice !== '') : ?>
    <div class="rf-notice <?php echo esc_attr($rf_notice_type === 'warn' ? 'warn' : 'success'); ?>" style="margin-bottom:20px;"><i data-lucide="<?php echo $rf_notice_type === 'warn' ? 'alert-triangle' : 'check-circle-2'; ?>"></i><span><?php echo esc_html($rf_notice); ?></span></div>
<?php endif; ?>

<div class="rf-settings-layout">
    <div class="rf-card rf-settings-nav" data-settings-nav>
        <button class="rf-settings-nav-item <?php echo $rf_active_tab === 'general' ? 'is-active' : ''; ?>" type="button" data-settings-target="general"><i data-lucide="sliders-horizontal"></i><span>General</span></button>
        <button class="rf-settings-nav-item <?php echo $rf_active_tab === 'api' ? 'is-active' : ''; ?>" type="button" data-settings-target="api"><i data-lucide="server"></i><span>API Connection</span></button>
        <button class="rf-settings-nav-item <?php echo $rf_active_tab === 'google' ? 'is-active' : ''; ?>" type="button" data-settings-target="google"><i data-lucide="plug"></i><span>Google Integrations</span></button>
        <button class="rf-settings-nav-item <?php echo $rf_active_tab === 'ai' ? 'is-active' : ''; ?>" type="button" data-settings-target="ai"><i data-lucide="sparkles"></i><span>AI Settings</span></button>
        <button class="rf-settings-nav-item <?php echo $rf_active_tab === 'license' ? 'is-active' : ''; ?>" type="button" data-settings-target="license"><i data-lucide="key-round"></i><span>License</span></button>
    </div>

    <div>
        <form method="post" class="rf-card rf-card-pad rf-settings-panel <?php echo $rf_active_tab === 'general' ? 'is-active' : ''; ?>" data-settings-panel="general">
            <?php wp_nonce_field('rankflow_settings_save', 'rankflow_settings_nonce'); ?>
            <input type="hidden" name="rankflow_settings_action" value="save_general">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">General</h3><p class="rf-card-sub">Basic plugin preferences.</p></div>
                <button class="rf-btn rf-btn-primary rf-btn-sm" type="submit"><i data-lucide="save"></i><span>Save</span></button>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Website name</div><div class="rf-setting-desc">Used in reports and dashboard context.</div></div>
                <div class="rf-setting-control"><input class="rf-input" type="text" name="website_name" value="<?php echo esc_attr($rf_settings['website_name']); ?>" style="max-width:320px;"></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Default country</div><div class="rf-setting-desc">Default location for keyword research.</div></div>
                <div class="rf-setting-control"><select class="rf-select rf-input" name="default_country" style="max-width:320px;">
                    <?php foreach (['United States','United Kingdom','Canada','Australia','India'] as $rf_country) : ?>
                        <option value="<?php echo esc_attr($rf_country); ?>" <?php selected($rf_settings['default_country'], $rf_country); ?>><?php echo esc_html($rf_country); ?></option>
                    <?php endforeach; ?>
                </select></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Default language</div><div class="rf-setting-desc">Default language for keyword and content analysis.</div></div>
                <div class="rf-setting-control"><select class="rf-select rf-input" name="default_language" style="max-width:320px;">
                    <?php foreach (['English','Spanish','French','German'] as $rf_lang) : ?>
                        <option value="<?php echo esc_attr($rf_lang); ?>" <?php selected($rf_settings['default_language'], $rf_lang); ?>><?php echo esc_html($rf_lang); ?></option>
                    <?php endforeach; ?>
                </select></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Show RankFlow in post editor</div><div class="rf-setting-desc">Enable the RankFlow sidebar in the Gutenberg editor.</div></div>
                <div class="rf-setting-control"><label class="rf-check-inline"><input type="checkbox" name="show_editor_sidebar" value="1" <?php checked($rf_settings['show_editor_sidebar'], '1'); ?>><span>Enabled</span></label></div>
            </div>
        </form>

        <form method="post" class="rf-card rf-card-pad rf-settings-panel <?php echo $rf_active_tab === 'api' ? 'is-active' : ''; ?>" data-settings-panel="api">
            <?php wp_nonce_field('rankflow_settings_save', 'rankflow_settings_nonce'); ?>
            <input type="hidden" name="rankflow_settings_action" value="save_api">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">API Connection</h3><p class="rf-card-sub">Connect this plugin to the RankFlow central server.</p></div>
                <span class="rf-badge <?php echo $rf_settings['server_url'] ? 'green' : 'orange'; ?>"><?php echo $rf_settings['server_url'] ? 'Configured' : 'Not connected'; ?></span>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">RankFlow server URL</div><div class="rf-setting-desc">The base URL for your RankFlow API server (configured later).</div></div>
                <div class="rf-setting-control"><input class="rf-input" type="url" name="server_url" value="<?php echo esc_attr($rf_settings['server_url'] ?: 'http://127.0.0.1:8000'); ?>" placeholder="http://127.0.0.1:8000" style="max-width:320px;"></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Connection status</div><div class="rf-setting-desc">Used by plugin features (GSC sync, future AI/audit endpoints).</div></div>
                <div class="rf-setting-control"><button class="rf-btn rf-btn-secondary" type="submit">Save URL</button></div>
            </div>
            <div class="rf-notice info" style="margin-top:18px;">
                <i data-lucide="info"></i>
                <div>Set this to your RankFlow Python backend (default <code>http://127.0.0.1:8000</code>). Start backend, then use Google Integrations &rarr; Sync Data.</div>
            </div>
        </form>

        <div class="rf-card rf-card-pad rf-settings-panel <?php echo $rf_active_tab === 'google' ? 'is-active' : ''; ?>" data-settings-panel="google">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">Google Integrations</h3><p class="rf-card-sub">Connect Google services for live search and keyword data.</p></div>
                <span class="rf-badge <?php echo esc_attr($rf_gsc_status_class); ?>"><?php echo esc_html($rf_gsc_status_label); ?></span>
            </div>

            <div class="rf-setting-row" style="align-items:flex-start;">
                <div style="flex:1;min-width:240px;">
                    <div class="rf-setting-label">Google Search Console</div>
                    <div class="rf-setting-desc">Connect a Search Console property for this site. RankFlow syncs metrics via the RankFlow Python backend.</div>

                    <?php if (!$rf_gsc_connected) : ?>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="margin-top:12px;max-width:520px;">
                            <?php wp_nonce_field('rankflow_gsc_connect'); ?>
                            <input type="hidden" name="action" value="rankflow_gsc_connect">
                            <input type="hidden" name="redirect_to" value="<?php echo esc_attr(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">
                            <label class="rf-label" for="rf-gsc-property">Property URL</label>
                            <input class="rf-input" id="rf-gsc-property" type="url" name="gsc_property" value="<?php echo esc_attr($rf_settings['gsc_property']); ?>" placeholder="<?php echo esc_attr(home_url('/')); ?>" required>
                            <div class="rf-field-hint">Use the exact site property URL (for example <code><?php echo esc_html(home_url('/')); ?></code>).</div>
                            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:14px;">
                                <a class="rf-btn rf-btn-secondary" href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer">Open GSC</a>
                                <button class="rf-btn rf-btn-primary" type="submit"><i data-lucide="plug"></i><span>Connect</span></button>
                            </div>
                        </form>
                    <?php else : ?>
                        <div style="margin-top:12px;max-width:520px;">
                            <label class="rf-label">Property URL</label>
                            <input class="rf-input" type="url" value="<?php echo esc_attr($rf_settings['gsc_property']); ?>" readonly>
                            <div class="rf-field-hint">
                                Connected<?php echo $rf_settings['gsc_connected_at'] ? ' on ' . esc_html(mysql2date('M j, Y H:i', $rf_settings['gsc_connected_at'])) : ''; ?>.
                                <?php if ($rf_property_host && !$rf_property_match) : ?><span style="color:#C77700;">Property host does not match this site (<?php echo esc_html($rf_site_host); ?>).</span><?php endif; ?>
                            </div>
                        </div>
                        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:14px;">
                            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                <?php wp_nonce_field('rankflow_gsc_sync'); ?>
                                <input type="hidden" name="action" value="rankflow_gsc_sync">
                                <input type="hidden" name="redirect_to" value="<?php echo esc_attr(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">
                                <button class="rf-btn rf-btn-primary" type="submit"><i data-lucide="refresh-cw"></i><span>Sync Data</span></button>
                            </form>
                            <a class="rf-btn rf-btn-secondary" href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer">Open GSC</a>
                            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                <?php wp_nonce_field('rankflow_gsc_disconnect'); ?>
                                <input type="hidden" name="action" value="rankflow_gsc_disconnect">
                                <input type="hidden" name="redirect_to" value="<?php echo esc_attr(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">
                                <button class="rf-btn rf-btn-secondary" type="submit">Disconnect</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($rf_gsc_connected) : ?>
                <?php $rf_metrics = get_option('rankflow_gsc_metrics', []); $rf_has_metrics = is_array($rf_metrics) && !empty($rf_metrics['clicks']); ?>
                <div class="rf-notice <?php echo $rf_has_metrics ? 'success' : 'info'; ?>" style="margin-top:0;">
                    <i data-lucide="<?php echo $rf_has_metrics ? 'check-circle-2' : 'info'; ?>"></i>
                    <div>
                        <?php if (!empty($rf_settings['gsc_last_sync'])) : ?>
                            Last synced: <?php echo esc_html(mysql2date('M j, Y H:i', $rf_settings['gsc_last_sync'])); ?>.
                        <?php else : ?>
                            Not synced yet.
                        <?php endif; ?>
                        <?php if ($rf_has_metrics) : ?>
                            Metrics loaded (<?php echo esc_html((string) ($rf_metrics['source'] ?? 'local')); ?>). Dashboard/Reports now use this data.
                        <?php else : ?>
                            Click <strong>Sync Data</strong> to load metrics.
                        <?php endif; ?>
                        <span class="rf-text-muted">Backend: <?php echo esc_html($rf_settings['server_url'] ?: 'http://127.0.0.1:8000'); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Google Ads API</div><div class="rf-setting-desc">Used for live keyword volume, CPC, and competition metrics via the RankFlow server.</div></div>
                <div class="rf-setting-control"><span class="rf-badge gray">Not configured</span></div>
            </div>
            <div class="rf-notice info" style="margin-top:18px;">
                <i data-lucide="info"></i>
                <div>Connect stores your GSC property locally. OAuth/data sync will be handled by the RankFlow backend when it is connected.</div>
            </div>
        </div>

        <form method="post" class="rf-card rf-card-pad rf-settings-panel <?php echo $rf_active_tab === 'ai' ? 'is-active' : ''; ?>" data-settings-panel="ai">
            <?php wp_nonce_field('rankflow_settings_save', 'rankflow_settings_nonce'); ?>
            <input type="hidden" name="rankflow_settings_action" value="save_ai">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">AI Settings</h3><p class="rf-card-sub">Configure AI behavior (applied when server is connected).</p></div>
                <button class="rf-btn rf-btn-primary rf-btn-sm" type="submit"><i data-lucide="save"></i><span>Save</span></button>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">AI provider</div><div class="rf-setting-desc">Provider selection is managed by the RankFlow server.</div></div>
                <div class="rf-setting-control"><select class="rf-select rf-input" name="ai_provider" style="max-width:320px;">
                    <?php foreach (['Auto (Recommended)','OpenAI','Google Gemini'] as $rf_provider) : ?>
                        <option value="<?php echo esc_attr($rf_provider); ?>" <?php selected($rf_settings['ai_provider'], $rf_provider); ?>><?php echo esc_html($rf_provider); ?></option>
                    <?php endforeach; ?>
                </select></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">AI writing tone</div><div class="rf-setting-desc">Default tone for generated titles and descriptions.</div></div>
                <div class="rf-setting-control"><select class="rf-select rf-input" name="ai_tone" style="max-width:320px;">
                    <?php foreach (['Professional','Friendly','Conversational','Bold'] as $rf_tone) : ?>
                        <option value="<?php echo esc_attr($rf_tone); ?>" <?php selected($rf_settings['ai_tone'], $rf_tone); ?>><?php echo esc_html($rf_tone); ?></option>
                    <?php endforeach; ?>
                </select></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Auto-suggest internal links</div><div class="rf-setting-desc">Show internal link suggestions in the editor sidebar.</div></div>
                <div class="rf-setting-control"><label class="rf-check-inline"><input type="checkbox" name="auto_internal_links" value="1" <?php checked($rf_settings['auto_internal_links'], '1'); ?>><span>Enabled</span></label></div>
            </div>
        </form>

        <form method="post" class="rf-card rf-card-pad rf-settings-panel <?php echo $rf_active_tab === 'license' ? 'is-active' : ''; ?>" data-settings-panel="license">
            <?php wp_nonce_field('rankflow_settings_save', 'rankflow_settings_nonce'); ?>
            <input type="hidden" name="rankflow_settings_action" value="save_license">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">License</h3><p class="rf-card-sub">Manage your RankFlow plan and license key.</p></div>
                <span class="rf-badge gray">Free plan</span>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">License key</div><div class="rf-setting-desc">Enter your license key to activate Pro features.</div></div>
                <div class="rf-setting-control" style="gap:10px;"><input class="rf-input" type="text" name="license_key" value="<?php echo esc_attr($rf_settings['license_key']); ?>" placeholder="RF-XXXX-XXXX-XXXX" style="max-width:240px;"><button class="rf-btn rf-btn-secondary" type="submit">Save Key</button></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Current plan</div><div class="rf-setting-desc">You are using the free UI preview. Upgrade to unlock AI features.</div></div>
                <div class="rf-setting-control"><a class="rf-btn rf-btn-primary" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-get-pro')); ?>">Upgrade to Pro</a></div>
            </div>
        </form>
    </div>
</div>

