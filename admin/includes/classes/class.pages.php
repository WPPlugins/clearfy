<?php

	/**
	 * Page template class
	 * Author: Webcraftic <wordpress.webraftic@gmail.com>
	 * Version: 1.0.0
	 */
	class WbcrClr_Page extends FactoryPages321_AdminPage {

		/**
		 * The id of the page in the admin menu.
		 *
		 * Mainly used to navigate between pages.
		 * @see FactoryPages321_AdminPage
		 *
		 * @since 1.0.0
		 * @var string
		 */

		protected $_pages = array();

		public $customTarget = true;

		public $menuTarget = 'options-general.php';

		public $internal = true;

		public function __construct(Factory325_Plugin $plugin)
		{
			parent::__construct($plugin);

			$this->_pages = array(
				'quick_start' => array(
					'type' => 'page', // page, options
					'url' => admin_url('options-general.php?page=quick_start-' . $plugin->pluginName),
					'title' => '<span class="dashicons dashicons-performance"></span> ' . __('Quick start', 'clearfy')
				),
				'code_clean' => array(
					'type' => 'options', // page, options
					'url' => admin_url('options-general.php?page=code_clean-' . $plugin->pluginName),
					'title' => '<span class="dashicons dashicons-editor-code"></span> ' . __('Code cleaning', 'clearfy')
				),
				'updates' => array(
					'type' => 'options', // page, options
					'url' => admin_url('options-general.php?page=updates-' . $plugin->pluginName),
					'title' => '<span class="dashicons dashicons-download"></span> ' . __('All site Updates', 'clearfy')
				),
				'privacy' => array(
					'type' => 'options', // page, options
					'url' => admin_url('options-general.php?page=privacy-' . $plugin->pluginName),
					'title' => '<span class="dashicons dashicons-hidden"></span> ' . __('Privacy Settings', 'clearfy')
				),
				'seo' => array(
					'type' => 'options',
					'url' => admin_url('options-general.php?page=seo-' . $plugin->pluginName),
					'title' => '<span class="dashicons dashicons-star-filled"></span> ' . __('SEO', 'clearfy')
				),
				'double_pages' => array(
					'type' => 'options',
					'url' => admin_url('options-general.php?page=double_pages-' . $plugin->pluginName),
					'title' => '<span class="dashicons dashicons-admin-page"></span> ' . __('Duplicate pages', 'clearfy')
				),
				'defence' => array(
					'type' => 'options',
					'url' => admin_url('options-general.php?page=defence-' . $plugin->pluginName),
					'title' => '<span class="dashicons dashicons-shield-alt"></span> ' . __('Defence', 'clearfy')
				),
				'widgets' => array(
					'type' => 'options',
					'url' => admin_url('options-general.php?page=widgets-' . $plugin->pluginName),
					'title' => '<span class="dashicons dashicons-networking"></span> ' . __('Widgets', 'clearfy')
				),
				'additionally' => array(
					'type' => 'options',
					'url' => admin_url('options-general.php?page=additionally-' . $plugin->pluginName),
					'title' => '<span class="dashicons dashicons-list-view"></span> ' . __('Advanced', 'clearfy')
				)
				/*'support' => array(
					'type' => 'page',
					'url' => admin_url('options-general.php?page=support-' . $plugin->pluginName),
					'title' => __('Support', 'clearfy')
				),*/
			);

			foreach($this->_pages as $screen => $page) {
				$this->_pages[$screen]['url'] = add_query_arg(array('wbcr_clr_screen' => $screen), $page['url']);
			}
		}

		/**
		 * Requests assets (js and css) for the page.
		 *
		 * @see FactoryPages321_AdminPage
		 *
		 * @since 1.0.0
		 * @return void
		 */
		public function assets($scripts, $styles)
		{

			$this->scripts->request('jquery');

			$this->scripts->request(array(
				'control.checkbox',
				'control.dropdown',
				'bootstrap.tooltip',
				'holder.more-link',
				'bootstrap.tab',
			), 'bootstrap');

			$this->styles->request(array(
				'bootstrap.core',
				'bootstrap.form-group',
				'bootstrap.separator',
				'bootstrap.tab',
				'holder.more-link',
				'control.dropdown',
				'control.checkbox'
			), 'bootstrap');

			$this->styles->add(WBCR_CLR_PLUGIN_URL . '/admin/assets/css/general.css');
		}

		/**
		 * Shows a page or options
		 *
		 * @sinve 1.0.0
		 * @return void
		 */
		public function indexAction()
		{
			$screen = isset($_GET['wbcr_clr_screen'])
				? sanitize_text_field($_GET['wbcr_clr_screen'])
				: 'quick_start';

			if( !isset($this->_pages[$screen]) ) {
				$screen = 'quick_start';
			}

			if( 'options' === $this->_pages[$screen]['type'] ) {
				$this->showOptions($screen);
			} else {
				$this->showPage($screen);
			}
		}

		protected function showNav($screen)
		{
			?>
			<ul class="wbcr-clearfy-left-nav-tab">
				<?php foreach($this->_pages as $pageScreen => $page) { ?>
				<li class="wbcr-clearfy-nav-tab <?php if( $pageScreen === $screen ) {
					echo 'wbcr-clearfy-active-tab';
				} ?>"><a href="<?php echo $page['url'] ?>" id="general-tab"><?php echo $page['title'] ?></a>
					</li><?php } ?>
			</ul>
		<?php
		}

		protected function showHeader($pageTitle = true, $showSaveButton = true)
		{
			global $wbcr_clearfy_plugin
			?>
			<div class="wbcr-clearfy-dashboard-header">
				<div class="wbcr-clearfy-header-logo"><? _e('Clearfy', 'clearfy'); ?>
					<span class="version"><?= $wbcr_clearfy_plugin->version ?> </span>
					<?php if( $pageTitle ): ?><span class="dash">—</span><?php endif; ?>
				</div>
				<?php if( $pageTitle ): ?>
					<div class="wbcr-clearfy-header-title">
						<h2>Page: <?= $this->menuTitle ?></h2>
					</div>
				<?php endif; ?>
				<?php if( $showSaveButton ): ?>
					<div class="wbcr-clearfy-control">
					<input name="save-action" class="wbcr-clearfy-type-save" type="submit" value="<? _e('Save settings', 'clearfy'); ?>">
					<?php wp_nonce_field('wbcr_clearfy_save_action', 'wbcr_clearfy_save'); ?>
					</div><?php endif; ?>
			</div>
		<?php
		}

		protected function showBottomSidebar()
		{
			?>
			<div class="row">
			<div class="wbcr-clearfy-top-sidebar">
				<div class="col-sm-4">
					<div class="wbcr-clearfy-sidebar-widget">
						<ul>
							<li>
								<span class="wbcr-clearfy-hint-icon-simple wbcr-clearfy-simple-red"><i class="fa fa-question" aria-hidden="true"></i></span>
								- <?php _e('A neutral setting that can not harm your site, but you must be sure that you need to use it.', 'clearfy'); ?>
							</li>
							<li>
								<span class="wbcr-clearfy-hint-icon-simple wbcr-clearfy-simple-grey"><i class="fa fa-question" aria-hidden="true"></i></span>
								- <?php _e('When set this option, you must be careful. Plugins and themes may depend on this function. You must be sure that you can disable this feature for the site.', 'clearfy'); ?>
							</li>
							<li>
								<span class="wbcr-clearfy-hint-icon-simple wbcr-clearfy-simple-green"><i class="fa fa-question" aria-hidden="true"></i></span>
								- <?php _e('Absolutely safe setting, We recommend to use.', 'clearfy'); ?>
							</li>
						</ul>
						----------<br>

						<p><?php _e('Hover to the icon to get help for the feature you selected.', 'clearfy'); ?></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="wbcr-clearfy-sidebar-widget">
						<p>
							<strong><?php _e('Do you want the plugin to improved and update?', 'clearfy'); ?></strong>
						</p>

						<p><?php _e('Help the author, leave a review on wordpress.org. Thanks to feedback, I will know that the plugin is really useful to you and is needed.', 'clearfy'); ?></p>

						<p><?php _e('And also write your ideas on how to extend or improve the plugin.', 'clearfy'); ?></p>

						<p>
							<i class="wbcr-clearfy-icon-5stars"></i>
							<a href="https://goo.gl/tETE2X" title="Go rate us" target="_blank">
								<strong><?php _e('Go rate us and push ideas', 'clearfy'); ?></strong>
							</a>
						</p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="wbcr-clearfy-sidebar-widget">
						<p>
							<strong><?php _e('Donation for plug-in development', 'clearfy'); ?></strong>
						</p>

						<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
							<input type="hidden" name="cmd" value="_s-xclick">
							<input type="hidden" name="hosted_button_id" value="VDX7JNTQPNPFW">
							<input type="image" src="https://www.paypalobjects.com/en_US/GB/i/btn/btn_donateCC_LG.gif" border="0" name="submit" alt="PayPal – The safer, easier way to pay online!">
						</form>
					</div>
				</div>
			</div>
		<?php
		}

		protected function showOptions($screen)
		{

			$form = new FactoryForms328_Form(array(
				'scope' => 'wbcr-clearfy',
				'name' => "$screen-options"
			), $this->plugin);

			$form->setProvider(new FactoryForms328_OptionsValueProvider(array(
				'scope' => 'wbcr-clearfy'
			)));

			$options = $this->getOptions();

			if( isset($options[0]) && isset($options[0]['items']) && is_array($options[0]['items']) ) {
				foreach($options[0]['items'] as $key => $value) {
					if( in_array($value['type'], array('checkbox', 'textarea', 'integer', 'textbox', 'dropdown')) ) {
						$options[0]['items'][$key]['layout']['column-left'] = '6';
						$options[0]['items'][$key]['layout']['column-right'] = '6';
					}
				}
			}

			$form->add($options);

			if( isset($_POST['save-action']) && wp_verify_nonce($_POST['wbcr_clearfy_save'], 'wbcr_clearfy_save_action') ) {

				if( !current_user_can('manage_options') ) {
					wp_die(__('You do not have permission to edit page.', 'clearfy'));
					exit;
				}

				$get_modes = get_option('wbcr-clearfy_quick_modes', array());
				$mods_count = sizeof($get_modes);

				if( !empty($get_modes) ) {
					$group_options = WbcrClr_Option::getAllOptions();
					$controls = $form->getControls();

					foreach($controls as $control) {
						$values = $control->getValuesToSave();
						foreach($values as $keyToSave => $valueToSave) {
							foreach($group_options as $option) {
								if( $keyToSave == $option->getName() ) {
									foreach($get_modes as $mode_key => $mode_name) {
										if( $option->hasGroup($mode_name) ) {
											$option_value = $option->getValue($mode_name);
											if( !empty($option_value) ) {
												if( $option_value != $valueToSave ) {
													unset($get_modes[$mode_key]);
												}
											} else {
												if( is_numeric($valueToSave) && 0 === intval($valueToSave) ) {
													unset($get_modes[$mode_key]);
												}
											}
										}
									}
								}
							}
						}
					}

					if( $mods_count != sizeof($get_modes) ) {
						if( empty($get_modes) ) {
							delete_option('wbcr-clearfy_quick_modes');
						} else {
							update_option('wbcr-clearfy_quick_modes', $get_modes);
						}
					}
				}

				$form->save();

				$redirectArgs = apply_filters('wbcr_clearfy_' . $screen . '_options', array(
					'wbcr_clr_screen' => $screen,
					'wbcr_saved' => 1
				));

				$this->redirectToAction('index', $redirectArgs);
			}


			?>
			<div id="WBCR" class="wrap">
				<div class="factory-bootstrap-329 factory-fontawesome-320">
					<div class="wbcr-clr-options wbcr-clr-options-<?php echo $screen ?> ">
						<div class="wbcr-clearfy-left-navigation-bar">
							<?php $this->showNav($screen) ?>
						</div>
						<form method="post" class="form-horizontal">
							<?php $this->showHeader(); ?>
							<?php if( isset($_GET['wbcr_saved']) ) { ?>
								<div id="message" class="alert alert-success" style="margin-top:-40px;margin-bottom:40px;">
									<p><?php _e('The settings have been updated successfully!', 'clearfy') ?></p>
								</div>
							<?php } ?>
							<?php $form->html(); ?>
						</form>
					</div>
					<?php $this->showBottomSidebar(); ?>
				</div>
			</div>
			</div>
		<?php
		}

		protected function showPage($screen)
		{
			?>
			<div id="WBCR" class="wrap">
				<div class="factory-bootstrap-329 factory-fontawesome-320">
					<div class="wbcr-clr-page factory-bootstrap-329 factory-fontawesome-320">
						<div class="wbcr-clearfy-left-navigation-bar">
							<?php $this->showNav($screen) ?>
						</div>
						<?php $this->showHeader(false, false); ?>
						<?php $this->showPageContent() ?>
					</div>
					<?php $this->showBottomSidebar(); ?>
				</div>
			</div>
		<?php
		}

		/*public function _showFormButton()
		{
			?>
			<div class="form-group factory-control-buttons">
				<div class="control-group">
					<?php wp_nonce_field('wbcr_clearfy_save_action', 'wbcr_clearfy_save'); ?>
					<input name="save-action" class="btn btn-primary" type="submit" value="<?php _e('Save changes', 'clearfy') ?>"/>
					<input type="hidden" name="wbcr_clr_options_submit" value="1"/>
				</div>
			</div>
		<?php
		}*/

		public function getPageUrl($screen)
		{
			return isset($this->_pages[$screen]['url'])
				? $this->_pages[$screen]['url']
				: null;
		}
	}

