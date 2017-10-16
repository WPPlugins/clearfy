<?php

	/**
	 * The page Settings.
	 *
	 * @since 1.0.0
	 */
	class WbcrClr_UpdatesPage extends WbcrClr_Page {

		/**
		 * The id of the page in the admin menu.
		 *
		 * Mainly used to navigate between pages.
		 * @see FactoryPages321_AdminPage
		 *
		 * @since 1.0.0
		 * @var string
		 */
		public $id = "updates";

		//public $internal = false;

		public function __construct(Factory325_Plugin $plugin)
		{
			parent::__construct($plugin);

			$this->menuTitle = __('Header cleaning', 'clearfy');
		}

		/**
		 * Shows the description above the options.
		 *
		 * @since 1.0.0
		 * @return void
		 */
		/*public function _showHeader()
		{
			?>
			<div class="wbcr-clearfy-header">
				<?php _e('On this settings page, you can optimize the source code of the page.', 'clearfy') ?>
			</div>
		<?php
		}*/

		/**
		 * Permalinks options.
		 *
		 * @since 1.0.0
		 * @return mixed[]
		 */
		public function getOptions()
		{
			$options = array();

			/*$options[] = array(
				'type' => 'html',
				'html' => array($this, '_showHeader')
			);*/

			$options[] = array(
				'type' => 'dropdown',
				'name' => 'plugin_updates',
				'way' => 'buttons',
				'title' => __('Plugin Updates', 'clearfy'),
				'data' => array(
					array('enable_plugin_monual_updates', __('Monual updates', 'clearfy')),
					array('enable_plugin_auto_updates', __('Enable auto updates', 'clearfy')),
					array('disable_plugin_updates', __('Disable updates', 'clearfy'))
				),
				'layout' => array('hint-type' => 'icon', 'hint-icon-color' => 'grey'),
				'hint' => __('You can disable all plugin updates or choose manual or automatic update mode.', 'clearfy'),
				'default' => 'enable_plugin_monual_updates'
			);

			$options[] = array(
				'type' => 'dropdown',
				'name' => 'theme_updates',
				'way' => 'buttons',
				'title' => __('Theme Updates', 'clearfy'),
				'data' => array(
					array('enable_theme_monual_updates', __('Monual updates', 'clearfy')),
					array('enable_theme_auto_updates', __('Enable auto updates', 'clearfy')),
					array('disable_theme_updates', __('Disable updates', 'clearfy'))
				),
				'layout' => array('hint-type' => 'icon', 'hint-icon-color' => 'grey'),
				'hint' => __('You can disable all themes updates or choose manual or automatic update mode.', 'clearfy'),
				'default' => 'enable_theme_monual_updates'
			);

			$options[] = array(
				'type' => 'checkbox',
				'way' => 'buttons',
				'name' => 'auto_tran_update',
				'title' => __('Disable Automatic Translation Updates', 'clearfy'),
				//'layout' => array('hint-type' => 'icon', 'hint-icon-color' => 'grey'),
				//'hint' => __('', 'clearfy') . '<br><br><b>Clearfy: </b>' . __('', 'clearfy'),
				'default' => false,
			);
			$options[] = array(
				'type' => 'dropdown',
				'name' => 'wp_update_core',
				'title' => __('WordPress Core Updates', 'clearfy'),
				'data' => array(
					array('disable_core_updates', __('Disable updates', 'clearfy')),
					array('disable_core_auto_updates', __('Disable auto updates', 'clearfy')),
					array('allow_minor_core_auto_updates', __('Allow minor auto updates', 'clearfy')),
					array('allow_major_core_auto_updates', __('Allow major auto updates', 'clearfy')),
					array('allow_dev_core_auto_updates', __('Allow development auto updates', 'clearfy'))
				),
				'layout' => array('hint-type' => 'icon', 'hint-icon-color' => 'grey'),
				'hint' => __('You can disable all core WordPress updates, or disable only automatic updates. Also you can select the update mode. By default (minor)', 'clearfy') . '<br>-' . __('Major - automatically update to major releases (e.g., 4.1, 4.2, 4.3).', 'clearfy') . '<br>-' . __('Minor - automatically update to minor releases (e.g., 4.1.1, 4.1.2, 4.1.3)..', 'clearfy') . '<br>-' . __('Development - update automatically to Bleeding Edge releases.', 'clearfy'),
				'default' => 'allow_minor_core_auto_updates'
			);

			$options[] = array(
				'type' => 'checkbox',
				'way' => 'buttons',
				'name' => 'enable_update_vcs',
				'title' => __('Enable updates for VCS Installations', 'clearfy'),
				'layout' => array('hint-type' => 'icon', 'hint-icon-color' => 'grey'),
				'hint' => __('Enable Automatic Updates even if a VCS folder (.git, .hg, .svn) was found in the WordPress directory', 'clearfy'),
				'default' => false,
			);

			/*$options[] = array(
				'type' => 'separator',
				'cssClass' => 'factory-separator-dashed'
			);

			$options[] = array(
				'type' => 'html',
				'html' => array($this, '_showFormButton')
			);*/

			$formOptions = array();

			$formOptions[] = array(
				'type' => 'form-group',
				'items' => $options,
				//'cssClass' => 'postbox'
			);

			return apply_filters('wbcr_clr_seo_form_options', $formOptions);
		}
	}

	FactoryPages321::register($wbcr_clearfy_plugin, 'WbcrClr_UpdatesPage');
