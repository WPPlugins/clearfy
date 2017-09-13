<?php
	/**
	 * Factory Pages
	 *
	 * @author Paul Kashtanoff <paul@byonepress.com>, Webcraftic <wordpress.webraftic@gmail.com>
	 * @copyright (c) 2013, OnePress Ltd, (c) 2017 Webcraftic Ltd
	 *
	 * @package core
	 * @since 1.0.0
	 */

	// module provides function only for the admin area
	if( !is_admin() )
		return;

	if( defined('FACTORY_PAGES_321_LOADED') )
		return;
	define('FACTORY_PAGES_321_LOADED', true);

	define('FACTORY_PAGES_321_DIR', dirname(__FILE__));
	define('FACTORY_PAGES_321_URL', plugins_url(null, __FILE__));

	if( !defined('FACTORY_FLAT_ADMIN') )
		define('FACTORY_FLAT_ADMIN', true);

	require(FACTORY_PAGES_321_DIR . '/pages.php');
	require(FACTORY_PAGES_321_DIR . '/includes/page.class.php');
	require(FACTORY_PAGES_321_DIR . '/includes/admin-page.class.php');