<?php
if (!defined('ABSPATH')) {
    exit;
}
$nav_items = RankFlow_Admin::get_nav_items();
$current = isset($current) ? $current : 'rankflow-dashboard';
?>
<aside class="rf-sidebar">
    <nav class="rf-nav" aria-label="RankFlow navigation">
        <?php foreach ($nav_items as $slug => $item) :
            $is_active = $current === $slug;
            $is_pro = $slug === 'rankflow-get-pro';
            $url = admin_url('admin.php?page=' . $slug);
        ?>
        <a class="rf-nav-item <?php echo $is_active ? 'is-active' : ''; ?> <?php echo $is_pro ? 'is-pro' : ''; ?>" href="<?php echo esc_url($url); ?>">
            <span class="rf-nav-icon"><i data-lucide="<?php echo esc_attr($item['icon']); ?>"></i></span>
            <span class="rf-nav-label"><?php echo esc_html($item['label']); ?></span>
            <?php if ($is_pro) : ?><span class="rf-pro-badge">PRO</span><?php endif; ?>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="rf-sidebar-foot">
        <div class="rf-sidebar-card">
            <div class="rf-sidebar-card-icon"><i data-lucide="sparkles"></i></div>
            <div class="rf-sidebar-card-title">AI-Powered SEO</div>
            <p>Connect RankFlow server to unlock real AI analysis.</p>
            <a class="rf-btn rf-btn-ghost-light rf-btn-block" href="<?php echo esc_url(admin_url('admin.php?page=rankflow-settings')); ?>">Connect Server</a>
        </div>
    </div>
</aside>
