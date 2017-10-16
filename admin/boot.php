<?php
	/**
	 * Admin boot
	 * @author Webcraftic <alex.kovalevv@gmail.com>
	 * @copyright Webcraftic 25.05.2017
	 * @version 1.0
	 */

	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/includes/classes/class.option.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/includes/classes/class.group.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/includes/classes/class.pages.php');

	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/activation.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/pages/quick-start.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/pages/code-clean.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/pages/privacy.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/pages/updates.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/pages/seo.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/pages/double-pages.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/pages/defence.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/pages/widgets.php');
	require_once(WBCR_CLR_PLUGIN_DIR . '/admin/pages/additionally.php');

	if( isset($_REQUEST['action']) && $_REQUEST['action'] == 'wbcr_clearfy_configurate' ) {
		require(WBCR_CLR_PLUGIN_DIR . '/admin/ajax/configurate.php');
	}

	if( isset($_REQUEST['action']) && $_REQUEST['action'] == 'wbcr_clearfy_import_settings' ) {
		require(WBCR_CLR_PLUGIN_DIR . '/admin/ajax/import-settings.php');
	}

	/**
	 * Checking and using additional import
	 */
	function wbcr_clearfy_admin_init()
	{
		wbcr_clearfy_import_old_options();
	}

	add_action('init', 'wbcr_clearfy_admin_init');

	/**
	 * Add settings link in plugins list
	 *
	 * @param $links
	 * @return mixed
	 */
	function wbcr_add_settings_link($links)
	{
		global $wbcr_clearfy_plugin;
		$settings_link = '<a href="' . admin_url('options-general.php?page=quick_start-' . $wbcr_clearfy_plugin->pluginName) . '">' . __('Settings') . '</a>';
		array_unshift($links, $settings_link);

		return $links;
	}

	// plugin settings link
	add_filter("plugin_action_links_" . WBCR_CLR_PLUGIN_BASE, 'wbcr_add_settings_link');



