<?php
/**
 * Fired during plugin activation.
 *
 * Contains everything that should happen the moment an admin
 * clicks "Activate" on the Plugins page.
 *
 * @package    EasyTrainingManagement
 * @subpackage EasyTrainingManagement/includes
 * @since      1.0.0
 */


defined('ABSPATH') || exit;

/**
 * Handles all plugin activation logic.
 *
 * We use a class with a static method (instead of a plain function) because:
 * 1. It namespaces the code — `ETM_Activator::activate()` is clearly ours.
 * 2. It avoids polluting the global function namespace.
 * 3. It matches the pattern WordPress expects for OOP plugin architecture.
 *
 * @since 1.0.0
 */

class ETM_Activator {
	/**
     * Runs all activation tasks.
     *
     * Called exactly once when the admin clicks "Activate".
     * If this method throws an error, the plugin will NOT activate.
     *
     * @since  1.0.0
     * @return void
     */

	public static function activate() : void {
		// ── 1. Enforce minimum PHP version ──────────────────────────────────
        // We check again here (even though we checked in the main file)
        // because register_activation_hook runs in a slightly different
        // context where our constants might not be available in edge cases.
		if(version_compare(PHP_VERSION, ETM_MIN_PHP_VERSION,'<')){
			// deactivate_plugins() — turns the plugin back off immediately.
			deactivate_plugins( ETM_PLUGIN_BASENAME );

			// wp_die() — shows a fatal error page and stops WordPress dead.
            // We use it here (instead of a notice) because activation is a
            // critical moment — better to fail loudly than silently.
			wp_die(
				sprintf(
					/* translators: %s: Required PHP version number */
					esc_html__('You are running PHP version %s. The Easy Training Management plugin requires PHP version %s or higher.',
					'easy-training-management'),
					esc_html( PHP_VERSION ),
					esc_html( ETM_MIN_PHP_VERSION )
					),
					esc_html__('Plugin Activation Error', 'easy-training-management'),
					['back_link' => true]
			);
		}

		// ── 2. Enforce minimum WordPress version ─────────────────────────────
		if(version_compare(get_bloginfo( 'version' ), ETM_MIN_WP_VERSION,'<')){
			deactivate_plugins(ETM_PLUGIN_BASENAME);
			wp_die(
				sprintf(
					/* translators: %s: Required WordPress version number */
					esc_html__('Easy Training Management requires WordPress version %s or higher. Please update WordPress, then try activating again.',
                        'easy-training-management'),
						esc_html( ETM_MIN_WP_VERSION )
				),
				esc_html__('Plugin Activation Error', 'easy-training-management'),
				['back_link' => true]
			);
		}

		// ── 3. Record the installed version ──────────────────────────────────
        // We store the current version in the database.
        // In future steps, we'll compare this value to ETM_VERSION to know
        // whether a database upgrade routine needs to run (migration system).
        // This is how professional plugins handle updates without data loss.
		update_option( 'etm_version', ETM_VERSION );

		// ── 4. Record the activation date ─────────────────────────────────────
        // Only set this ONCE — we don't overwrite it on re-activation.
        // Useful for: "How long has this plugin been installed?" in dashboards.
		if(!get_option( 'etm_activation_date' )){
			update_option( 'etm_activation_date', current_time('mysql') );
		}

		// ── 5. Flag that rewrite rules need flushing ──────────────────────────
        // When we register custom post types or custom URL structures later,
        // WordPress needs to rebuild its URL routing table (rewrite rules).
        // We set a flag here; the actual flush happens in etm_run() on the
        // next page load. (Flushing directly in activation is unreliable.)
		update_option('etm_flush_rewrite_rules', true);

		// ── Coming in Step 9: Database table creation ─────────────────────────
        // self::create_tables();
	}
}