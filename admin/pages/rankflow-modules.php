<?php
if (!defined('ABSPATH')) {
    exit;
}

$rf_groups = class_exists('RankFlow_Modules') ? RankFlow_Modules::get_groups() : [];
$rf_modules = class_exists('RankFlow_Modules') ? RankFlow_Modules::get_modules() : [];

$rf_notice = '';
$rf_notice_type = 'success';
if (isset($_POST['rankflow_modules_action'], $_POST['rankflow_modules_slug'], $_POST['rankflow_modules_nonce'])) {
    $rf_action = sanitize_key(wp_unslash($_POST['rankflow_modules_action']));
    $rf_slug = sanitize_key(wp_unslash($_POST['rankflow_modules_slug']));
    $rf_nonce = sanitize_text_field(wp_unslash($_POST['rankflow_modules_nonce']));
    if (!current_user_can('manage_options') || !wp_verify_nonce($rf_nonce, 'rankflow_modules_toggle_' . $rf_slug)) {
        $rf_notice = 'Unable to update module setting.';
        $rf_notice_type = 'warn';
    } elseif (isset($rf_modules[$rf_slug]) && in_array($rf_action, ['enable', 'disable'], true)) {
        RankFlow_Modules::set_enabled($rf_slug, $rf_action === 'enable');
        $rf_modules = RankFlow_Modules::get_modules();
        $rf_notice = $rf_action === 'enable' ? 'Module enabled.' : 'Module disabled.';
        $rf_notice_type = 'success';
    }
}

$rf_total = count($rf_modules);
$rf_active = 0;
foreach ($rf_modules as $rf_module) {
    if (($rf_module['enabled'] ?? '0') === '1') {
        $rf_active++;
    }
}
$rf_inactive = $rf_total - $rf_active;
$rf_group_count = count($rf_groups);
?>
<div class="rf-module-hero rf-mb-24">
    <div class="rf-module-hero-content">
        <span class="rf-module-hero-badge"><i data-lucide="blocks"></i> RankFlow Modules</span>
        <h1 class="rf-module-hero-title">Power up your SEO</h1>
        <p class="rf-module-hero-sub">Switch features on or off to tailor RankFlow to your site. Changes are saved locally in WordPress.</p>
    </div>
    <div class="rf-module-hero-stats">
        <div class="rf-module-stat"><span class="rf-module-stat-value"><?php echo esc_html(number_format_i18n($rf_total)); ?></span><span class="rf-module-stat-label">Total</span></div>
        <div class="rf-module-stat"><span class="rf-module-stat-value"><?php echo esc_html(number_format_i18n($rf_active)); ?></span><span class="rf-module-stat-label">Active</span></div>
        <div class="rf-module-stat"><span class="rf-module-stat-value"><?php echo esc_html(number_format_i18n($rf_inactive)); ?></span><span class="rf-module-stat-label">Inactive</span></div>
        <div class="rf-module-stat"><span class="rf-module-stat-value"><?php echo esc_html(number_format_i18n($rf_group_count)); ?></span><span class="rf-module-stat-label">Groups</span></div>
    </div>
</div>

<?php if ($rf_notice !== '') : ?>
    <div class="rf-notice <?php echo esc_attr($rf_notice_type === 'warn' ? 'warn' : 'success'); ?> rf-mb-24" style="margin-bottom:20px;"><i data-lucide="<?php echo $rf_notice_type === 'warn' ? 'alert-triangle' : 'check-circle-2'; ?>"></i><span><?php echo esc_html($rf_notice); ?></span></div>
<?php endif; ?>

<?php foreach ($rf_groups as $rf_group_key => $rf_group) :
    $rf_group_modules = array_filter($rf_modules, function ($module) use ($rf_group_key) {
        return ($module['group'] ?? '') === $rf_group_key;
    });
    if (empty($rf_group_modules)) {
        continue;
    }
    $rf_group_enabled = 0;
    foreach ($rf_group_modules as $rf_group_module) {
        if (($rf_group_module['enabled'] ?? '0') === '1') {
            $rf_group_enabled++;
        }
    }
    $rf_group_all = $rf_group_enabled === count($rf_group_modules);
?>
    <div class="rf-module-group">
        <div class="rf-module-group-head">
            <span class="rf-module-group-dot <?php echo esc_attr($rf_group_key); ?>"></span>
            <div class="rf-module-group-text">
                <h3><?php echo esc_html($rf_group['label']); ?></h3>
                <p><?php echo esc_html($rf_group['desc']); ?></p>
            </div>
            <span class="rf-module-group-count <?php echo $rf_group_all ? 'is-full' : ''; ?>"><?php echo esc_html($rf_group_enabled . ' / ' . count($rf_group_modules)); ?></span>
        </div>
        <div class="rf-schema-grid">
            <?php foreach ($rf_group_modules as $rf_slug => $rf_module) :
                $rf_enabled = ($rf_module['enabled'] ?? '0') === '1';
            ?>
                <div class="rf-module-card <?php echo $rf_enabled ? 'is-active' : 'is-inactive'; ?>" data-group="<?php echo esc_attr($rf_group_key); ?>">
                    <div class="rf-module-card-top">
                        <div class="rf-module-icon"><i data-lucide="<?php echo esc_attr($rf_module['icon']); ?>"></i></div>
                        <span class="rf-module-status <?php echo $rf_enabled ? 'on' : 'off'; ?>"><?php echo $rf_enabled ? 'Active' : 'Inactive'; ?></span>
                    </div>
                    <div class="rf-module-name"><?php echo esc_html($rf_module['label']); ?></div>
                    <div class="rf-module-desc"><?php echo esc_html($rf_module['desc']); ?></div>
                    <div class="rf-module-foot">
                        <form method="post" class="rf-inline-form">
                            <?php wp_nonce_field('rankflow_modules_toggle_' . $rf_slug, 'rankflow_modules_nonce'); ?>
                            <input type="hidden" name="rankflow_modules_slug" value="<?php echo esc_attr($rf_slug); ?>">
                            <input type="hidden" name="rankflow_modules_action" value="<?php echo $rf_enabled ? 'disable' : 'enable'; ?>">
                            <button class="rf-module-action <?php echo $rf_enabled ? 'is-disable' : 'is-enable'; ?>" type="submit">
                                <i data-lucide="<?php echo $rf_enabled ? 'power-off' : 'power'; ?>"></i>
                                <span><?php echo $rf_enabled ? 'Disable' : 'Enable'; ?></span>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>
