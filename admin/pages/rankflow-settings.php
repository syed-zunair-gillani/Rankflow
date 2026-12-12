<?php
if (!defined('ABSPATH')) {
    exit;
}

$rf_defaults = [
    'website_name' => get_bloginfo('name'),
    'default_country' => 'United States',
    'default_language' => 'English',
    'show_editor_sidebar' => '1',
    'server_url' => defined('RANKFLOW_BACKEND_URL') ? RANKFLOW_BACKEND_URL : 'http://localhost:8000',
    'api_key' => defined('RANKFLOW_API_KEY') ? RANKFLOW_API_KEY : '',
    'gsc_property' => '',
    'gsc_connected' => '0',
    'gsc_connected_at' => '',
    'gsc_last_sync' => '',
    'gsc_last_sync_status' => '',
    'ga_property' => '',
    'ga_property_name' => '',
    'ga_connected' => '0',
    'ga_connected_at' => '',
    'ga_last_sync' => '',
    'ga_last_sync_status' => '',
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
            $rf_settings['api_key'] = sanitize_text_field(wp_unslash($_POST['api_key'] ?? ''));
            update_option('rankflow_settings', $rf_settings, false);
            delete_transient('rankflow_backend_status');
            delete_transient('rankflow_backend_sites');
            delete_transient('rankflow_backend_ga_properties');
            $rf_notice = 'API connection settings saved.';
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
$rf_ga_connected = ($rf_settings['ga_connected'] === '1' && $rf_settings['ga_property'] !== '');
$rf_gsc_status_label = $rf_gsc_connected ? 'Connected' : 'Not connected';
$rf_gsc_status_class = $rf_gsc_connected ? 'green' : 'orange';
$rf_site_host = wp_parse_url(home_url('/'), PHP_URL_HOST);
$rf_property_host = $rf_settings['gsc_property'] ? wp_parse_url($rf_settings['gsc_property'], PHP_URL_HOST) : '';
$rf_property_match = ($rf_property_host && $rf_site_host && strtolower($rf_property_host) === strtolower($rf_site_host));

if (isset($_GET['rf_refresh'])) {
    delete_transient('rankflow_backend_status');
    delete_transient('rankflow_backend_sites');
    delete_transient('rankflow_backend_ga_properties');
}

$rf_gsc = new RankFlow_GSC();
$rf_backend_status = get_transient('rankflow_backend_status');
if (!is_array($rf_backend_status)) {
    $rf_status_res = $rf_gsc->auth_status($rf_settings);
    $rf_backend_status = [
        'ok' => !empty($rf_status_res['ok']),
        'connected' => !empty($rf_status_res['connected']),
        'error' => (string) ($rf_status_res['error'] ?? ''),
    ];
    set_transient('rankflow_backend_status', $rf_backend_status, 30);
}
$rf_backend_online = !empty($rf_backend_status['ok']);
$rf_google_connected = !empty($rf_backend_status['connected']);
$rf_backend_error = (string) ($rf_backend_status['error'] ?? '');
$rf_google_tab_url = admin_url('admin.php?page=rankflow-settings&tab=google');
$rf_return_url = add_query_arg(['rf_refresh' => '1', 'rf_google_connected' => '1'], $rf_google_tab_url);
$rf_connect_url = $rf_gsc->connect_url($rf_settings, $rf_return_url);

$rf_sites = [];
$rf_sites_error = '';
if ($rf_active_tab === 'google' && $rf_backend_online && $rf_google_connected) {
    $rf_sites_cache = get_transient('rankflow_backend_sites');
    if (!is_array($rf_sites_cache)) {
        $rf_sites_res = $rf_gsc->sites($rf_settings);
        $rf_sites_cache = [
            'ok' => !empty($rf_sites_res['ok']),
            'error' => (string) ($rf_sites_res['error'] ?? ''),
            'sites' => is_array($rf_sites_res['sites'] ?? null) ? $rf_sites_res['sites'] : [],
        ];
        set_transient('rankflow_backend_sites', $rf_sites_cache, 60);
    }
    $rf_sites = is_array($rf_sites_cache['sites'] ?? null) ? $rf_sites_cache['sites'] : [];
    $rf_sites_error = (string) ($rf_sites_cache['error'] ?? '');
}

$rf_ga_properties = [];
$rf_ga_properties_error = '';
if ($rf_active_tab === 'google' && $rf_backend_online && $rf_google_connected) {
    $rf_ga_cache = get_transient('rankflow_backend_ga_properties');
    if (!is_array($rf_ga_cache)) {
        $rf_ga_res = $rf_gsc->analytics_properties($rf_settings);
        $rf_ga_cache = [
            'ok' => !empty($rf_ga_res['ok']),
            'error' => (string) ($rf_ga_res['error'] ?? ''),
            'properties' => is_array($rf_ga_res['properties'] ?? null) ? $rf_ga_res['properties'] : [],
        ];
        set_transient('rankflow_backend_ga_properties', $rf_ga_cache, 60);
    }
    $rf_ga_properties = is_array($rf_ga_cache['properties'] ?? null) ? $rf_ga_cache['properties'] : [];
    $rf_ga_properties_error = (string) ($rf_ga_cache['error'] ?? '');
}

if (!$rf_gsc_connected && $rf_google_connected && isset($_GET['rf_google_connected']) && !empty($rf_sites)) {
    $rf_auto_property = $rf_gsc->match_property($rf_sites, home_url('/'));
    if ($rf_auto_property === '' && count($rf_sites) === 1) {
        $rf_auto_property = (string) ($rf_sites[0]['url'] ?? '');
    }
    if ($rf_auto_property !== '') {
        $rf_auto_result = $rf_gsc->sync_and_store($rf_auto_property, $rf_settings);
        if (!empty($rf_auto_result['ok'])) {
            $rf_settings = RankFlow_GSC::get_settings();
            $rf_gsc_connected = ($rf_settings['gsc_connected'] === '1' && $rf_settings['gsc_property'] !== '');
            $rf_gsc_status_label = $rf_gsc_connected ? 'Connected' : 'Not connected';
            $rf_gsc_status_class = $rf_gsc_connected ? 'green' : 'orange';
            $rf_property_host = $rf_settings['gsc_property'] ? wp_parse_url($rf_settings['gsc_property'], PHP_URL_HOST) : '';
            $rf_property_match = ($rf_property_host && $rf_site_host && strtolower($rf_property_host) === strtolower($rf_site_host));
            delete_transient('rankflow_backend_status');
            $rf_notice = 'Google connected. Property "' . $rf_auto_property . '" synced successfully.';
            $rf_notice_type = 'success';
        }
    }
}

if (!$rf_ga_connected && $rf_google_connected && isset($_GET['rf_google_connected']) && !empty($rf_ga_properties)) {
    $rf_auto_ga = $rf_gsc->match_analytics_property($rf_ga_properties, home_url('/'));
    if ($rf_auto_ga === '' && count($rf_ga_properties) === 1) {
        $rf_auto_ga = (string) ($rf_ga_properties[0]['property'] ?? '');
    }
    if ($rf_auto_ga !== '') {
        $rf_auto_ga_name = '';
        foreach ($rf_ga_properties as $rf_ga_item) {
            if ((string) ($rf_ga_item['property'] ?? '') === $rf_auto_ga) {
                $rf_auto_ga_name = (string) ($rf_ga_item['display_name'] ?? '');
                break;
            }
        }
        $rf_auto_ga_result = $rf_gsc->sync_analytics_and_store($rf_auto_ga, $rf_auto_ga_name, $rf_settings);
        if (!empty($rf_auto_ga_result['ok'])) {
            $rf_settings = RankFlow_GSC::get_settings();
            $rf_ga_connected = ($rf_settings['ga_connected'] === '1' && $rf_settings['ga_property'] !== '');
            delete_transient('rankflow_backend_ga_properties');
            if ($rf_notice === '') {
                $rf_notice = 'Google Analytics connected' . ($rf_auto_ga_name !== '' ? ' ("' . $rf_auto_ga_name . '")' : '') . ' and traffic data synced.';
                $rf_notice_type = 'success';
            }
        }
    }
}

$rf_gsc_status_label = ($rf_google_connected || $rf_gsc_connected) ? 'Connected' : 'Not connected';
$rf_gsc_status_class = ($rf_google_connected || $rf_gsc_connected) ? 'green' : 'orange';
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
                <div><h3 class="rf-card-title">API Connection</h3><p class="rf-card-sub">Connect this plugin to your RankFlow backend server.</p></div>
                <span class="rf-badge <?php echo $rf_backend_online ? 'green' : 'orange'; ?>"><?php echo $rf_backend_online ? 'Online' : 'Offline'; ?></span>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">RankFlow backend URL</div><div class="rf-setting-desc">Base URL of the Django backend (default set by <code>RANKFLOW_BACKEND_URL</code>).</div></div>
                <div class="rf-setting-control"><input class="rf-input" type="url" name="server_url" value="<?php echo esc_attr($rf_settings['server_url'] ?: 'http://localhost:8000'); ?>" placeholder="http://localhost:8000" style="max-width:320px;"></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">API key</div><div class="rf-setting-desc">Must match <code>RANKFLOW_API_KEY</code> in the backend <code>.env</code>.</div></div>
                <div class="rf-setting-control"><input class="rf-input" type="password" name="api_key" value="<?php echo esc_attr($rf_settings['api_key']); ?>" placeholder="Enter backend API key" autocomplete="off" style="max-width:320px;"></div>
            </div>
            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Backend status</div><div class="rf-setting-desc">Verifies the server URL and API key, then checks the Google connection.</div></div>
                <div class="rf-setting-control" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                    <span class="rf-badge <?php echo $rf_backend_online ? 'green' : 'orange'; ?>"><?php echo $rf_backend_online ? ($rf_google_connected ? 'Google connected' : 'Google not connected') : 'Unreachable'; ?></span>
                    <button class="rf-btn rf-btn-primary rf-btn-sm" type="submit"><i data-lucide="save"></i><span>Save connection</span></button>
                    <a class="rf-btn rf-btn-secondary rf-btn-sm" href="<?php echo esc_url(add_query_arg('rf_refresh', '1', admin_url('admin.php?page=rankflow-settings&tab=api'))); ?>">Recheck</a>
                </div>
            </div>
            <?php if (!$rf_backend_online && $rf_backend_error !== '') : ?>
                <div class="rf-notice warn" style="margin-top:18px;">
                    <i data-lucide="alert-triangle"></i>
                    <div><?php echo esc_html($rf_backend_error); ?></div>
                </div>
            <?php endif; ?>
            <div class="rf-notice info" style="margin-top:18px;">
                <i data-lucide="info"></i>
                <div>Start the backend, keep its URL and API key in sync here, then open <strong>Google Integrations</strong> to connect a Search Console property.</div>
            </div>
        </form>

        <div class="rf-card rf-card-pad rf-settings-panel <?php echo $rf_active_tab === 'google' ? 'is-active' : ''; ?>" data-settings-panel="google">
            <div class="rf-card-header" style="margin-bottom:0; padding-bottom:18px; border-bottom:1px solid #F0F1F5;">
                <div><h3 class="rf-card-title">Google Integrations</h3><p class="rf-card-sub">Connect Google services for live search and keyword data.</p></div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <span class="rf-badge <?php echo esc_attr($rf_gsc_status_class); ?>"><?php echo esc_html($rf_gsc_status_label); ?></span>
                    <?php if ($rf_google_connected) : ?>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="margin:0;">
                            <?php wp_nonce_field('rankflow_gsc_logout'); ?>
                            <input type="hidden" name="action" value="rankflow_gsc_logout">
                            <input type="hidden" name="redirect_to" value="<?php echo esc_attr($rf_google_tab_url); ?>">
                            <button class="rf-btn rf-btn-secondary rf-btn-sm" type="submit"><i data-lucide="log-out"></i><span>Logout</span></button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="rf-notice <?php echo $rf_backend_online ? ($rf_google_connected ? 'success' : 'info') : 'warn'; ?>" style="margin-top:18px;">
                <i data-lucide="<?php echo $rf_backend_online ? ($rf_google_connected ? 'check-circle-2' : 'info') : 'alert-triangle'; ?>"></i>
                <div>
                    <?php if (!$rf_backend_online) : ?>
                        Backend unreachable at <code><?php echo esc_html($rf_settings['server_url'] ?: 'http://localhost:8000'); ?></code>. Start the Django backend and confirm the API key in <strong>API Connection</strong>.
                    <?php elseif (!$rf_google_connected) : ?>
                        Backend online, but no Google account is linked yet. Authorize Google to load your Search Console properties.
                    <?php else : ?>
                        Backend online and Google account connected.
                    <?php endif; ?>
                    <a href="<?php echo esc_url(add_query_arg('rf_refresh', '1', admin_url('admin.php?page=rankflow-settings&tab=google'))); ?>" style="margin-left:6px;">Recheck</a>
                </div>
            </div>

            <div class="rf-setting-row" style="align-items:flex-start;">
                <div style="flex:1;min-width:240px;">
                    <div class="rf-setting-desc">Select the property to sync. Data is pulled live from the RankFlow backend.</div>

                    <?php if (!$rf_gsc_connected) : ?>
                        <?php if ($rf_backend_online && $rf_google_connected) : ?>
                            <?php if (!empty($rf_sites)) : ?>
                                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="margin-top:12px;max-width:520px;">
                                    <?php wp_nonce_field('rankflow_gsc_connect'); ?>
                                    <input type="hidden" name="action" value="rankflow_gsc_connect">
                                    <input type="hidden" name="redirect_to" value="<?php echo esc_attr($rf_google_tab_url); ?>">
                                    <label class="rf-label" for="rf-gsc-property">Property</label>
                                    <select class="rf-select rf-input" id="rf-gsc-property" name="gsc_property" required>
                                        <option value="">Select a Search Console property…</option>
                                        <?php foreach ($rf_sites as $rf_site) : ?>
                                            <option value="<?php echo esc_attr($rf_site['url']); ?>" <?php selected($rf_settings['gsc_property'], $rf_site['url']); ?>><?php echo esc_html($rf_site['url']); ?><?php echo $rf_site['permission'] !== '' ? ' — ' . esc_html($rf_site['permission']) : ''; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:14px;">
                                        <button class="rf-btn rf-btn-primary" type="submit"><i data-lucide="plug"></i><span>Connect &amp; Sync</span></button>
                                        <a class="rf-btn rf-btn-secondary" href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer">Open GSC</a>
                                    </div>
                                </form>
                            <?php else : ?>
                                <div class="rf-notice warn" style="margin-top:12px;width:100%;">
                                    <i data-lucide="alert-triangle"></i>
                                    <div>
                                        <?php if ($rf_sites_error !== '') : ?>
                                            Could not load your Search Console properties: <?php echo esc_html($rf_sites_error); ?>
                                        <?php else : ?>
                                            No verified Search Console properties were found for the connected Google account. Add and verify your site in Search Console, then reload.
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:14px;">
                                    <a class="rf-btn rf-btn-secondary" href="<?php echo esc_url(add_query_arg('rf_refresh', '1', $rf_google_tab_url)); ?>"><i data-lucide="refresh-cw"></i><span>Reload properties</span></a>
                                    <a class="rf-btn rf-btn-secondary" href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer">Open GSC</a>
                                </div>
                            <?php endif; ?>
                        <?php else : ?>
                            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:14px;">
                                <a class="rf-btn rf-btn-primary" href="<?php echo esc_url($rf_connect_url); ?>"><i data-lucide="log-in"></i><span>Connect Google</span></a>
                            </div>
                            <div class="rf-field-hint">You'll be sent to Google to authorize, then returned here automatically and connected.</div>
                        <?php endif; ?>
                    <?php else : ?>
                        <div style="margin-top:12px;max-width:520px;">
                            <label class="rf-label">Property</label>
                            <input class="rf-input" type="text" value="<?php echo esc_attr($rf_settings['gsc_property']); ?>" readonly>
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
                <?php $rf_metrics = get_option('rankflow_gsc_metrics', []); $rf_has_metrics = is_array($rf_metrics) && array_key_exists('clicks', $rf_metrics); ?>
                <div class="rf-notice <?php echo $rf_has_metrics ? 'success' : 'info'; ?>" style="margin-top:0;">
                    <i data-lucide="<?php echo $rf_has_metrics ? 'check-circle-2' : 'info'; ?>"></i>
                    <div>
                        <?php if (!empty($rf_settings['gsc_last_sync'])) : ?>
                            Last synced: <?php echo esc_html(mysql2date('M j, Y H:i', $rf_settings['gsc_last_sync'])); ?>.
                        <?php else : ?>
                            Not synced yet.
                        <?php endif; ?>
                        <?php if ($rf_has_metrics) : ?>
                            Metrics loaded (<?php echo esc_html((string) ($rf_metrics['source'] ?? 'local')); ?>). Dashboard now uses this live data.
                        <?php else : ?>
                            Click <strong>Sync Data</strong> to load metrics.
                        <?php endif; ?>
                        <span class="rf-text-muted">Backend: <?php echo esc_html($rf_settings['server_url'] ?: 'http://localhost:8000'); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <div style="margin-top:20px;padding-top:20px;border-top:1px solid #F0F1F5;">
                <div class="rf-card-header" style="margin-bottom:0;padding-bottom:6px;">
                    <div>
                        <h3 class="rf-card-title" style="font-size:15px;">Google Analytics</h3>
                        <p class="rf-card-sub">Live 28-day traffic: users, sessions, and top pages.</p>
                    </div>
                    <span class="rf-badge <?php echo $rf_ga_connected ? 'green' : 'orange'; ?>"><?php echo $rf_ga_connected ? 'Connected' : 'Not connected'; ?></span>
                </div>

                <?php if (!$rf_backend_online || !$rf_google_connected) : ?>
                    <div class="rf-notice info" style="margin-top:6px;width:100%;">
                        <i data-lucide="info"></i>
                        <div>Connect your Google account above to load Google Analytics 4 properties.</div>
                    </div>
                <?php elseif ($rf_ga_connected) : ?>
                    <div style="margin-top:6px;max-width:520px;">
                        <label class="rf-label">Property</label>
                        <input class="rf-input" type="text" value="<?php echo esc_attr($rf_settings['ga_property_name'] !== '' ? $rf_settings['ga_property_name'] : $rf_settings['ga_property']); ?>" readonly>
                        <div class="rf-field-hint">
                            <?php if (!empty($rf_settings['ga_last_sync'])) : ?>Last synced <?php echo esc_html(mysql2date('M j, Y H:i', $rf_settings['ga_last_sync'])); ?>.<?php else : ?>Not synced yet.<?php endif; ?>
                        </div>
                        <div class="rf-field-hint">Traffic stats are shown on the <a href="<?php echo esc_url(admin_url('admin.php?page=rankflow-dashboard')); ?>">Dashboard</a>.</div>
                    </div>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                            <?php wp_nonce_field('rankflow_ga_sync'); ?>
                            <input type="hidden" name="action" value="rankflow_ga_sync">
                            <input type="hidden" name="redirect_to" value="<?php echo esc_attr(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">
                            <button class="rf-btn rf-btn-primary" type="submit"><i data-lucide="refresh-cw"></i><span>Sync Analytics</span></button>
                        </form>
                        <a class="rf-btn rf-btn-secondary" href="https://analytics.google.com" target="_blank" rel="noopener noreferrer">Open Analytics</a>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                            <?php wp_nonce_field('rankflow_ga_disconnect'); ?>
                            <input type="hidden" name="action" value="rankflow_ga_disconnect">
                            <input type="hidden" name="redirect_to" value="<?php echo esc_attr(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">
                            <button class="rf-btn rf-btn-secondary" type="submit">Disconnect</button>
                        </form>
                    </div>
                <?php elseif (!empty($rf_ga_properties)) : ?>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="margin-top:6px;max-width:520px;">
                        <?php wp_nonce_field('rankflow_ga_connect'); ?>
                        <input type="hidden" name="action" value="rankflow_ga_connect">
                        <input type="hidden" name="redirect_to" value="<?php echo esc_attr(admin_url('admin.php?page=rankflow-settings&tab=google')); ?>">
                        <label class="rf-label" for="rf-ga-property">Property</label>
                        <select class="rf-select rf-input" id="rf-ga-property" name="ga_property" required>
                            <option value="">Select a Google Analytics 4 property…</option>
                            <?php foreach ($rf_ga_properties as $rf_ga_prop) : ?>
                                <option value="<?php echo esc_attr($rf_ga_prop['property']); ?>" <?php selected($rf_settings['ga_property'], $rf_ga_prop['property']); ?>><?php echo esc_html($rf_ga_prop['display_name']); ?><?php echo $rf_ga_prop['account'] !== '' ? ' — ' . esc_html($rf_ga_prop['account']) : ''; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:14px;">
                            <button class="rf-btn rf-btn-primary" type="submit"><i data-lucide="line-chart"></i><span>Connect Analytics</span></button>
                            <a class="rf-btn rf-btn-secondary" href="<?php echo esc_url(add_query_arg('rf_refresh', '1', $rf_google_tab_url)); ?>"><i data-lucide="refresh-cw"></i><span>Reload properties</span></a>
                        </div>
                    </form>
                <?php else : ?>
                    <div class="rf-notice warn" style="margin-top:6px;width:100%;">
                        <i data-lucide="alert-triangle"></i>
                        <div>
                            <?php if ($rf_ga_properties_error !== '') : ?>
                                Could not load Analytics properties: <?php echo esc_html($rf_ga_properties_error); ?>
                            <?php else : ?>
                                No Google Analytics 4 properties were found for the connected Google account. Make sure the account has access to a GA4 property, then reload.
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="margin-top:14px;">
                        <a class="rf-btn rf-btn-secondary" href="<?php echo esc_url(add_query_arg('rf_refresh', '1', $rf_google_tab_url)); ?>"><i data-lucide="refresh-cw"></i><span>Reload properties</span></a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="rf-setting-row">
                <div><div class="rf-setting-label">Google Ads API</div><div class="rf-setting-desc">Used for live keyword volume, CPC, and competition metrics via the RankFlow backend.</div></div>
                <div class="rf-setting-control"><span class="rf-badge gray">Not configured</span></div>
            </div>
            <div class="rf-notice info" style="margin-top:18px;">
                <i data-lucide="info"></i>
                <div>Google authorization and live data requests run on the backend. The plugin only stores the synced metrics and your property selection.</div>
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

