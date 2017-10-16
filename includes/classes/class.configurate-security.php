<?php
	
	/**
	 * This class configures security settings
	 * @author Webcraftic <wordpress.webraftic@gmail.com>
	 * @copyright (c) 2017 Webraftic Ltd
	 * @version 1.0
	 */
	class WbcrClearfy_ConfigSecurity extends WbcrClearfy_Configurate {
		
		public function registerActionsAndFilters()
		{
			if( $this->getOption('change_login_errors') ) {
				add_filter('login_errors', array($this, 'changeLoginErrors'));
			}
			
			if( $this->getOption('remove_x_pingback') ) {
				add_filter('template_redirect', array($this, 'removeXPingbackHeaders'));
				add_filter('wp_headers', array($this, 'removeXPingback'));

				add_action('template_redirect', array($this, 'linkRelBufferStart'), -1);
				add_action('get_header', array($this, 'linkRelBufferStart'));
				add_action('wp_head', array($this, 'linkRelBufferEnd'), 999);
			}

			if( $this->getOption('protect_author_get') ) {
				add_action('wp', array($this, 'protectAuthorGet'));
			}
		}

		/**
		 * Change login error message
		 *
		 * @return string
		 */

		public function changeLoginErrors()
		{
			return __('<strong>ERROR</strong>: Wrong login or password', 'clearfy');
		}

		/**
		 * Remove X-Pingback
		 * https://github.com/nickyurov/

		 */

		public function removeXPingback($headers)
		{
			unset($headers['X-Pingback']);

			return $headers;
		}

		public function removeXPingbackHeaders($headers)
		{
			if( function_exists('header_remove') ) {
				header_remove('X-Pingback');
				header_remove('Server');
			}
		}

		//https://wordpress.stackexchange.com/questions/158700/how-to-remove-pingback-from-head

		public function linkRelBufferCallback($buffer)
		{
			$buffer = preg_replace('/(<link.*?rel=("|\')pingback("|\').*?href=("|\')(.*?)("|\')(.*?)?\/?>|<link.*?href=("|\')(.*?)("|\').*?rel=("|\')pingback("|\')(.*?)?\/?>)/i', '', $buffer);

			return $buffer;
		}

		public function linkRelBufferStart()
		{
			ob_start(array($this, "linkRelBufferCallback"));
		}

		public function linkRelBufferEnd()
		{
			ob_flush();
		}

		/**
		 * Protect author get
		 */

		public function protectAuthorGet()
		{
			if( isset($_GET['author']) && !is_admin() ) {
				wp_redirect(home_url(), 301);

				die();
			}
		}
	}