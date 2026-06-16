<?php
/**
 * Plugin Name: Easy Training Management
 * Plugin URI:        http://easy-training-management.local/easy-training-management
 * Description: A plugin to manage training sessions, trainers, and attendees.
 * Version: 1.0
 * Author: Amit Kumar Marndi
 * Author URI:        http://easy-training-management.local/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       easy-training-management
 * Domain Path:       /languages
 * Requires at least: 5.0
 * Requires PHP:      7.0
 * WC requires at least: 3.0
 * 
 */

// ============================================================================
// SECURITY: If WordPress hasn't loaded, someone is accessing this file directly.
// We exit immediately. This protects against direct URL access like:
// http://easy-training-management.local//wp-content/plugins/easy-training-management/easy-training-management.php
// ============================================================================

defined( 'ABSPATH' ) || exit;

// ============================================================================
// PLUGIN CONSTANTS
// We define these once here so every other file can use them reliably.
// Constants are like unchangeable global variables — they're set once and
// available everywhere PHP runs in this request.
// ============================================================================

/** Current plugin version. Bump this with every release. */
define('ETM_VERSION', '1.0.0');

/** Absolute path to the plugin directory, with trailing slash.
 *  Example: /var/www/html/wp-content/plugins/easy-training-management/
 */
define('ETM_PLUGIN_DIR',plugin_dir_path(__FILE__));

/** Full URL to the plugin directory, with trailing slash.
 *  Example: https://yoursite.com/wp-content/plugins/easy-training-management/
 */
define('ETM_PLUGIN_URL', plugin_dir_url(__FILE__));

/** The main plugin file path — needed for activation/deactivation hooks. */
define('ETM_PLUGIN_FILE', __FILE__);

/** Plugin basename — used internally by WordPress.
 *  Example: easy-training-management/easy-training-management.php
 */
define('ETM_PLUGIN_BASENAME', plugin_basename(__FILE__));

/** Minimum required PHP version. */
define('ETM_MIN_PHP_VERSION', '8.0');

/** Minimum required WordPress version. */
define('ETM_MIN_WP_VERSION', '6.0');

// ============================================================================
// REQUIREMENTS CHECK
// Before loading anything, confirm the server environment is compatible.
// We check BEFORE loading other files because those files might use PHP 8
// features that would cause a fatal error on PHP 7.
// ============================================================================

/**
 * Checks if the server meets the plugin's minimum requirements.
 *
 * @since  1.0.0
 * @return bool True if requirements are met, false otherwise.
 */

function etm_meets_requirements() : bool {

	if(version_compare(PHP_VERSION, ETM_MIN_PHP_VERSION, '<')){
		return false;
	}
	if(version_compare(get_bloginfo('version'),ETM_MIN_WP_VERSION,'<')){
		return false;
	}
	return true;
}

/**
 * Displays an admin notice when requirements are not met.
 * This shows a red error box at the top of every admin page.
 *
 * @since  1.0.0
 * @return void
 */

function etm_requirements_notice() : void {
	$message = sprintf(
		/* translators: 1: Plugin name  2: Required PHP  3: Required WordPress */
		esc_html__( 
			'%1$s requires PHP %2$s+ and WordPress %3$s+. Your environment does not meet these requirements. Please ask your host to upgrade.',
			'easy-training-management'
			),
		'<strong>Easy Training Management</strong>',
		esc_html(ETM_MIN_PHP_VERSION),
		esc_html(ETM_MIN_WP_VERSION),
	);
	echo '<div class="notice notice-error"><p>'
	.wp_kses( $message,['strong'=> []])
	.'</p></div>';
}

// If requirements are NOT met: show admin notice and stop loading the plugin.
if ( ! etm_meets_requirements() ) {
	add_action('admin_notices', 'etm_requirements_notice' );
	return;// Stop executing this file — nothing below this line runs.
}


// ============================================================================
// LOAD CORE CLASSES
// Now that we know the environment is safe, load our foundational classes.
// We use require_once (not require, include, or include_once) because:
//   - "require" = fatal error if file missing (good — we NEED these files)
//   - "_once"   = won't load the same file twice (prevents class redeclaration)
// ============================================================================
require_once ETM_PLUGIN_DIR . 'includes/class-etm-activator.php';
require_once ETM_PLUGIN_DIR . 'includes/class-etm-deactivator.php';

// ============================================================================
// ACTIVATION & DEACTIVATION HOOKS
// These fire at specific moments in the plugin's lifecycle.
//
// ACTIVATION  → runs ONCE when admin clicks "Activate" in Plugins list
// DEACTIVATION → runs ONCE when admin clicks "Deactivate" in Plugins list
//
// These are NOT regular WordPress hooks — they're special lifecycle events.
// They MUST be registered in the main plugin file (not in included files)
// because WordPress looks for them here specifically.
// ============================================================================
register_activation_hook( ETM_PLUGIN_FILE, ['ETM_Activator', 'activate'] );
register_deactivation_hook( ETM_PLUGIN_FILE, ['ETM_Deactivator', 'deactivate'] );

// ============================================================================
// MAIN PLUGIN BOOTSTRAP
// We hook our startup function to 'plugins_loaded'.
//
// WHY plugins_loaded and not just run code at the bottom of this file?
// Because 'plugins_loaded' fires AFTER all active plugins have been loaded,
// meaning we can safely interact with other plugins or WordPress core.
// Running code directly at the bottom of this file is too early — WordPress
// core hooks and other plugin APIs may not be available yet.
// ============================================================================

/**
 * Initializes the plugin after all plugins have loaded.
 *
 * This function will grow as we build each module.
 * In Step 3 it will instantiate our Core class.
 *
 * @since  1.0.0
 * @return void
 */

function etm_run() : void {
	// Load text domain for translations (i18n)
    // This tells WordPress where to find our .po/.mo translation files.
	load_plugin_textdomain( 'easy-training-management', 
	false,
	dirname(ETM_PLUGIN_BASENAME).'/languages' );
	// ── Coming in Step 3: Core class initialization ──
    // $core = ETM_Core::get_instance();
    // $core->run();
}

add_action( 'plugins_loaded','etm_run');