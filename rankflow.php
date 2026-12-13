<?php
/**
 * Plugin Name: RankFlow – AI SEO Optimizer
 * Plugin URI: https://rankflow.ai
 * Description: Smarter SEO. Better Rankings. Powered by AI. A premium AI-powered SEO plugin for WordPress.
 * Version: 1.0.0
 * Author: RankFlow
 * Author URI: https://rankflow.ai
 * License: GPL-2.0+
 * Text Domain: rankflow
 * Requires at least: 6.0
 * Requires PHP: 8.1
 */

if (!defined('ABSPATH')) {
    exit;
}

define('RANKFLOW_VERSION', '1.0.0');
define('RANKFLOW_PLUGIN_FILE', __FILE__);
define('RANKFLOW_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('RANKFLOW_PLUGIN_URL', plugin_dir_url(__FILE__));

if (!defined('RANKFLOW_BACKEND_URL')) {
    define('RANKFLOW_BACKEND_URL', 'http://localhost:8000');
}
if (!defined('RANKFLOW_API_KEY')) {
    define('RANKFLOW_API_KEY', '3c4aac65cb7aec06377ece203e22b567af6df83097a060bfcb9498d4bcde21d4');
}

require_once RANKFLOW_PLUGIN_DIR . 'includes/class-admin.php';
require_once RANKFLOW_PLUGIN_DIR . 'includes/class-assets.php';
require_once RANKFLOW_PLUGIN_DIR . 'includes/class-global-meta.php';
require_once RANKFLOW_PLUGIN_DIR . 'includes/class-gsc.php';
require_once RANKFLOW_PLUGIN_DIR . 'includes/class-modules.php';
require_once RANKFLOW_PLUGIN_DIR . 'includes/class-llms-txt.php';
require_once RANKFLOW_PLUGIN_DIR . 'includes/class-cannibalization.php';

function rankflow_init() {
    $admin = new RankFlow_Admin();
    $admin->init();

    $assets = new RankFlow_Assets();
    $assets->init();

    $global_meta = new RankFlow_Global_Meta();
    $global_meta->init();

    $gsc = new RankFlow_GSC();
    $gsc->init();

    $modules = new RankFlow_Modules();
    $modules->init();

    $llms_txt = new RankFlow_LLMS_Txt();
    $llms_txt->init();

    $cannibalization = new RankFlow_Cannibalization();
    $cannibalization->init();
}
add_action('plugins_loaded', 'rankflow_init');
