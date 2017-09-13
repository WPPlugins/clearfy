<?php

	/**
	 * The page Settings.
	 *
	 * @since 1.0.0
	 */
	class WbcrClr_AdditionallyPage extends WbcrClr_Page {

		/**
		 * The id of the page in the admin menu.
		 *
		 * Mainly used to navigate between pages.
		 * @see FactoryPages321_AdminPage
		 *
		 * @since 1.0.0
		 * @var string
		 */
		public $id = "additionally";

		public function __construct(Factory325_Plugin $plugin)
		{
			parent::__construct($plugin);

			$this->menuTitle = __('Advanced', 'clearfy');
		}

		/**
		 * Shows the description above the options.
		 *
		 * @since 1.0.0
		 * @return void
		 */
		public function _showHeader()
		{
			?>
			<div class="wbcr-clearfy-header">
				<?php _e('This page contains additional settings, usually not listed in the recommended list.', 'clearfy') ?>
			</div>
		<?php
		}

		/**
		 * Permalinks options.
		 *
		 * @since 1.0.0
		 * @return mixed[]
		 */
		public function getOptions()
		{
			$options = array();

			$options[] = array(
				'type' => 'html',
				'html' => array($this, '_showHeader')
			);

			$options[] = array(
				'type' => 'checkbox',
				'way' => 'buttons',
				'name' => 'disable_feed',
				'title' => __('Disable RSS feeds', 'clearfy'),
				'hint' => __('By default, WordPress generates all types of different RSS feeds for your site. While RSS feeds can be useful if you are running a blog, businesses might not always utilize these. Not every site out there has a blog.', 'clearfy') . '<br><b>Clearfy: </b>' . sprintf(__('Removes a link to the RSS-feed from the %s section, closes and puts the redirect from all RSS-feeds.', 'clearfy'), '&lt;head&gt;'),
				'default' => false
			);

			$options[] = array(
				'type' => 'checkbox',
				'way' => 'buttons',
				'name' => 'remove_url_from_comment_form',
				'title' => __('Remove field "site" in comment form', 'clearfy'),
				'hint' => __('Tired of spam in the comments? Do visitors leave "blank" comments for the sake of a link to their site?', 'clearfy') . '<br><b>Clearfy: </b>' . __('Removes the "Site" field from the comment form.', 'clearfy') . '<br>--<br><span style="color:#dd2b19"> *' . __('Works with the standard comment form, if the form is manually written in your theme-it probably will not work!', 'clearfy') . '</span>',
				'default' => false
			);

			$options[] = array(
				'type' => 'checkbox',
				'way' => 'buttons',
				'name' => 'remove_unnecessary_link_admin_bar',
				'title' => __('Removes links to wordpress.org site from the admin bar', 'clearfy'),
				'hint' => __('The first item in the toolbar goes wordpress logo and external links to wordpress.org, WP forums and documentation.', 'clearfy') . '<br><b>Clearfy</b>: ' . __('Removes all links to wordpress.org from the toolbar.', 'clearfy'),
				'default' => false
			);

			$options[] = array(
				'type' => 'html',
				'html' => '<div class="wbcr-clearfy-group-header">' . '<strong>' . __('Revisions', 'clearfy') . '</strong>' . '<p>' . __('Editorial (or revision) in WordPress are long-standing. They allow you to save a backup copy of the record or page whenever a change is made, and then view all versions with the ability to restore any of them.', 'clearfy') . '</p>' . '</div>'
			);

			$options[] = array(
				'type' => 'checkbox',
				'way' => 'buttons',
				'name' => 'revisions_disable',
				'title' => __('Disable revision', 'clearfy'),
				'default' => false
			);

			$check_config_revisions = file_get_contents(ABSPATH . '/wp-config.php');
			$is_use_revision_constants = false;
			if( !empty($check_config_revisions) && preg_match('/define(.+?)WP_POST_REVISIONS/', $check_config_revisions) ) {
				$is_use_revision_constants = true;
			}

			$options[] = array(
				'type' => 'integer',
				'name' => 'revision_limit',
				'title' => __('Limit Post Revisions', 'clearfy'),
				'hint' => __('WordPress automatically saves revisions when you are working on posts and pages. These can begin to add up pretty quick. By default, there is no limit in place. We have seen posts with over 1,000 revisions. Multiply this by 50 pages and suddenly you have over 50,000 revisions sitting in your database. The problem with this is that you will most likely never use them and they can start slowing down your database as well as using disk space.
So we recommend either disabling or limiting your revisions. ', 'clearfy') . ($is_use_revision_constants
						? '<br>--<br><span style="color:#dd2b19">' . __('Warning! In the wp-config.php file, a constant WP_POST_REVISIONS is found, it determines the number of revisions. Delete it so you can change this value through the admin panel.', 'clearfy') . ' </span>'
						: ''),
				'default' => ''
			);

			$options[] = array(
				'type' => 'separator',
				'cssClass' => 'factory-separator-dashed'
			);

			$options[] = array(
				'type' => 'html',
				'html' => array($this, '_showFormButton')
			);

			$formOptions = array();

			$formOptions[] = array(
				'type' => 'form-group',
				'items' => $options,
				//'cssClass' => 'postbox'
			);

			return apply_filters('wbcr_clr_general_form_options', $formOptions);
		}
	}

	FactoryPages321::register($wbcr_clearfy_plugin, 'WbcrClr_AdditionallyPage');
