<?php
/**
 * Booster Sweeper - Asset Cleanup WordPress Plugin Manager
 * @category Optimization
 * @package  Booster_Sweeper
 * @author   MaxPressy <webmaster@maxpressy.com>
 * @license  GPL v2 or later
 * @link     https://maxpressy.com
 *
 * @wordpress-plugin
 * Plugin Name:         Booster Sweeper
 * Plugin URI:          https://maxpressy.com/booster-sweeper/asset-cleanup-wordpress-plugin-manager/
 * Description:         Boost the Website speed by sweeping assets your pages do not need!
 * Version:             1.0.9
 * Requires at least:   6.7
 * Requires PHP:        8.0
 *
 * Author:              MaxPressy
 * Author URI:          https://maxpressy.com
 * License:             GPL v2 or later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:         booster_sweeper
 * Domain Path:         /languages
 */

if (! defined('ABSPATH')) {
    exit;
}

// Plugin data (getting plugin version, name, etc.)
if (! function_exists('get_plugin_data')) {
    include_once ABSPATH .'wp-admin/includes/plugin.php';
}
$plugin_data = get_plugin_data(__FILE__, true, false);

// Define constants for plugin name and version.
define('BOOSTER_SWEEPER', ($plugin_data && $plugin_data['Name']) ? $plugin_data['Name'] : 'Booster Sweeper');
define('BOOSTER_SWEEPER_VERSION', ($plugin_data && $plugin_data['Version']) ? $plugin_data['Version'] : '1.0.0');

/**
 * Include other PHP files with functions and features of the plugin.
 */
require_once 'classes/init.php';
require_once 'classes/resources.php';
require_once 'clean-html.php';
require_once 'admin/admin-init.php';
