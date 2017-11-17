<?php
	/**
	 * Plugin Name: Webcraftic Updates manager
	 * Plugin URI: https://wordpress.org/plugins/update-services/
	 * Description: Manage all your WordPress updates, automatic updates, logs, and loads more.
	 * Author: Webcraftic <wordpress.webraftic@gmail.com>
	 * Version: 1.0.0
	 * Text Domain: update-services
	 * Domain Path: /languages/
	 */

	if( defined('WBCR_UPM_PLUGIN_ACTIVE') || (defined('WBCR_CLEARFY_PLUGIN_ACTIVE') && !defined('LOADING_UPDATE_SERVICES_AS_ADDON')) ) {
		function wbcr_upm_admin_notice_error()
		{
			?>
			<div class="notice notice-error">
				<p><?php _e('We found that you have the "Clearfy - disable unused features" plugin installed, this plugin already has update manager functions, so you can deactivate plugin "Update manager"!'); ?></p>
			</div>
		<?php
		}

		add_action('admin_notices', 'wbcr_upm_admin_notice_error');

		return;
	} else {

		define('WBCR_UPM_PLUGIN_ACTIVE', true);

		define('WBCR_UPM_PLUGIN_DIR', dirname(__FILE__));
		define('WBCR_UPM_PLUGIN_BASE', plugin_basename(__FILE__));
		define('WBCR_UPM_PLUGIN_URL', plugins_url(null, __FILE__));

		

		if( !defined('LOADING_UPDATE_SERVICES_AS_ADDON') ) {
			require_once(WBCR_UPM_PLUGIN_DIR . '/libs/factory/core/boot.php');
		}

		function wbcr_upm_plugin_init()
		{
			global $wbcr_update_services_plugin;

			// Localization plugin
			load_plugin_textdomain('update-services', false, dirname(WBCR_UPM_PLUGIN_BASE) . '/languages/');

			if( defined('LOADING_UPDATE_SERVICES_AS_ADDON') ) {
				//return;
				global $wbcr_clearfy_plugin;
				$wbcr_update_services_plugin = $wbcr_clearfy_plugin;
			} else {

				$wbcr_update_services_plugin = new Factory326_Plugin(__FILE__, array(
					'name' => 'wbcr_update_services',
					'title' => __('Webcraftic Updates Manager', 'update-services'),
					'version' => '1.0.0',
					'host' => 'wordpress.org',
					'url' => 'https://wordpress.org/plugins/update-services/',
					'assembly' => 'free',
					'updates' => WBCR_UPM_PLUGIN_DIR . '/updates/'
				));

				// requires factory modules
				$wbcr_update_services_plugin->load(array(
					array('libs/factory/bootstrap', 'factory_bootstrap_330', 'admin'),
					array('libs/factory/forms', 'factory_forms_329', 'admin'),
					array('libs/factory/pages', 'factory_pages_322', 'admin'),
					array('libs/factory/font-awesome', 'factory_pages_322', 'admin'),
					array('libs/factory/clearfy', 'factory_clearfy_101', 'admin')
				));
			}

			// loading other files
			if( is_admin() ) {
				require(WBCR_UPM_PLUGIN_DIR . '/admin/boot.php');
				require(WBCR_UPM_PLUGIN_DIR . '/includes/classes/class.configurate-updates.php');

				new WbcrUpm_ConfigUpdates($wbcr_update_services_plugin);
			}
		}

		if( defined('LOADING_UPDATE_SERVICES_AS_ADDON') ) {
			wbcr_upm_plugin_init();
		} else {
			add_action('plugins_loaded', 'wbcr_upm_plugin_init');
		}
	}