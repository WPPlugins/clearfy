<?php
	/**
	 * Plugin Name: Clearfy - disable unused features
	 * Plugin URI: https://wordpress.org/plugins/clearfy/
	 * Description: Disable the rest api, emojis, rss, xml-rpc, revision. Remove Yoast SEO Comments, reduce HTTP requests, heartbeat and revision control.
	 * Author: Webcraftic <wordpress.webraftic@gmail.com>
	 * Version: 1.0.9
	 * Text Domain: сlearfy
	 * Domain Path: /languages/
	 */

	if( defined('WBCR_CLR_PLUGIN_ACTIVE') ) {
		return;
	}
	define('WBCR_CLR_PLUGIN_ACTIVE', true);

	define('WBCR_CLR_PLUGIN_DIR', dirname(__FILE__));
	define('WBCR_CLR_PLUGIN_BASE', plugin_basename(__FILE__));
	define('WBCR_CLR_PLUGIN_URL', plugins_url(null, __FILE__));


	

	// creating a plugin via the factory
	require_once(WBCR_CLR_PLUGIN_DIR . '/libs/factory/core/boot.php');

	add_action('plugins_loaded', 'wbcr_clearfy_plugin_init');

	function wbcr_clearfy_plugin_init()
	{
		global $wbcr_clearfy_plugin;

		// Localization plugin
		load_plugin_textdomain('clearfy', false, basename(dirname(__FILE__)) . '/languages/');

		$wbcr_clearfy_plugin = new Factory325_Plugin(__FILE__, array(
			'name' => 'wbcr_clearfy',
			'title' => __('Clearfy - disable unused features', 'clearfy'),
			'version' => '1.0.9',
			'host' => 'wordpress.org'
		));

		// requires factory modules
		$wbcr_clearfy_plugin->load(array(
			array('libs/factory/bootstrap', 'factory_bootstrap_329', 'admin'),
			array('libs/factory/font-awesome', 'factory_fontawesome_320', 'admin'),
			array('libs/factory/forms', 'factory_forms_328', 'admin'),
			array('libs/factory/notices', 'factory_notices_323', 'admin'),
			array('libs/factory/pages', 'factory_pages_321', 'admin')
		));

		require(WBCR_CLR_PLUGIN_DIR . '/includes/functions.php');

		// loading other files
		if( is_admin() ) {
			require(WBCR_CLR_PLUGIN_DIR . '/admin/boot.php');
		}

		require(WBCR_CLR_PLUGIN_DIR . '/includes/class.core.php');
		new WbcrClearfy_Plugin();
	}

	/**
	 * Activates the plugin.
	 *
	 * TThe activation hook has to be registered before loading the plugin.
	 * The deactivateion hook can be registered in any place (currently in the file plugin.class.php).
	 */
	/*function wbcr_clearfy_plugin_activation()
	{
		if( !current_user_can('activate_plugins') ) {
			wp_die(__('You do not have sufficient permissions to activate plugins for this site.'));
		}

		wbcr_clearfy_plugin_init();

		global $wbcr_clearfy_plugin;
		$wbcr_clearfy_plugin->activate();
	}

	register_activation_hook(__FILE__, 'wbcr_clearfy_plugin_activation');*/