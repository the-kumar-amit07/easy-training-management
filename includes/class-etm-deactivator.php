<?php
/**
 * Fired during plugin deactivation.
 *
 * ⚠️  IMPORTANT DISTINCTION:
 *
 *   DEACTIVATION  = Plugin turned off.  Data is PRESERVED.
 *   UNINSTALLATION = Plugin deleted.    Data is REMOVED.  (handled by uninstall.php later)
 *
 * Think of deactivation like putting a car in the garage — the car still exists,
 * all your stuff is still in it, you're just not driving it right now.
 * Uninstallation is selling the car AND clearing out everything inside it.
 *
 * Because of this distinction, we NEVER delete database tables or user data
 * on deactivation. We only clean up runtime things like rewrite rules and cron jobs.
 *
 * @package    EasyTrainingManagement
 * @subpackage EasyTrainingManagement/includes
 * @since      1.0.0
 */

defined('ABSPATH') || exit;

/**
 * Handles all plugin deactivation logic.
 *
 * @since 1.0.0
 */

class ETM_Deactivator {
	/**
     * Runs all deactivation cleanup tasks.
     *
     * Called exactly once when the admin clicks "Deactivate".
     *
     * @since  1.0.0
     * @return void
     */
	public static function deactivate () : void {
		// ── 1. Flush rewrite rules ──────────────────────────────────────────
        // Our plugin will register custom URL patterns (e.g., /etm-courses/).
        // When deactivated, those URL patterns no longer exist.
        // flush_rewrite_rules() rebuilds WordPress's routing table,
        // removing our custom patterns so visitors don't get 404 errors.
		flush_rewrite_rules();

		// ── 2. Clear scheduled cron events ─────────────────────────────────
        // In later steps we'll schedule background tasks (e.g., daily attendance
        // reminders). When the plugin is off, those tasks should not run.
        // We'll uncomment these as we add each scheduled event.
		wp_clear_scheduled_hook( 'etm_daily_attendance_reminder' );
		wp_clear_scheduled_hook('etm_weekly_report_generation');

		// ── 3. Debug logging (development only) ────────────────────────────
        // This only runs when WP_DEBUG is true (your local development env).
        // NEVER shows to users on a production site.
		if(defined('WP_DEBUG') && WP_DEBUG){
			error_log(
				'ETM Debug: Plugin deactivated at ' . current_time( 'mysql' )
			);
		}
	}
}