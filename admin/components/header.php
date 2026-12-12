<?php
if (!defined('ABSPATH')) {
    exit;
}
$site_name = get_bloginfo('name');
$initials = strtoupper(substr($site_name, 0, 1));
?>
<header class="rf-header">
    <div class="rf-header-left">
        <div class="rf-logo-mark">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <defs>
                    <linearGradient id="rfLogoG" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#8B6FF2"/>
                        <stop offset="100%" stop-color="#2684FF"/>
                    </linearGradient>
                </defs>
                <path d="M4 18h3v-6H4v6zm6.5 0h3V6h-3v12zM17 18h3v-9h-3v9z" fill="url(#rfLogoG)"/>
                <path d="M5 9l5-5 4 4 5-5" stroke="url(#rfLogoG)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="rf-brand">
            <span class="rf-brand-name">RankFlow</span>
            <span class="rf-brand-tag">AI SEO Optimizer</span>
        </div>
        <span class="rf-version-pill">v<?php echo esc_html(RANKFLOW_VERSION); ?></span>
    </div>
    <div class="rf-header-right">
        <div class="rf-site-badge" title="<?php echo esc_attr(home_url()); ?>">
            <span class="rf-site-dot"></span>
            <span class="rf-site-name"><?php echo esc_html($site_name); ?></span>
        </div>
        <div class="rf-connection-pill is-demo">
            <span class="rf-conn-dot"></span>
            <span>Demo Mode</span>
        </div>
        <button class="rf-btn rf-btn-primary rf-btn-sm" type="button" onclick="window.location.href='<?php echo esc_url(admin_url('admin.php?page=rankflow-get-pro')); ?>'">
            <i data-lucide="zap"></i><span>Upgrade to Pro</span>
        </button>
        <div class="rf-avatar" aria-label="Account"><?php echo esc_html($initials); ?></div>
    </div>
</header>
