<?php

	/**
	 * Impressive page themplate class
	 * Author: Webcraftic <wordpress.webraftic@gmail.com>
	 * Version: 1.0.0
	 */
	abstract class FactoryPages322_ImpressiveThemplate extends FactoryPages322_AdminPage {

		/**
		 * The id of the page in the admin menu.
		 *
		 * Mainly used to navigate between pages.
		 * @see FactoryPages322_AdminPage
		 *
		 * @since 1.0.0
		 * @var string
		 */

		//public $menuTarget = 'options-general.php';

		public $internal = true;

		public $type = 'options';

		public $page_menu_dashicon = null;

		public $page_menu_position = 10;

		public $show_page_title = true;

		public function __construct(Factory326_Plugin $plugin)
		{

			$this->menuIcon = FACTORY_PAGES_322_URL . '/templates/assets/img/webcraftic-plugin-icon.png';

			parent::__construct($plugin);

			global $factory_impressive_page_menu;

			$dashicon = (!empty($this->page_menu_dashicon))
				? ' ' . $this->page_menu_dashicon
				: '';

			$this->titlePluginActionLink = __('Settings', 'factory_pages_322');

			$factory_impressive_page_menu[$plugin->pluginName][$this->getResultId()] = array(
				'type' => $this->type, // page, options
				'url' => $this->getBaseUrl(),
				'title' => '<span class="dashicons' . $dashicon . '"></span> ' . $this->getMenuTitle(),
				'position' => $this->page_menu_position
			);
		}

		public function __call($name, $arguments)
		{
			if( substr($name, 0, 3) == 'get' ) {
				$called_method_name = 'show' . substr($name, 3);
				if( method_exists($this, $called_method_name) ) {
					ob_start();

					$this->$called_method_name($arguments);
					$content = ob_get_contents();
					ob_end_clean();

					return $content;
				}
			}

			return null;
		}

		/**
		 * Requests assets (js and css) for the page.
		 *
		 * @see FactoryPages322_AdminPage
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

			$this->styles->add(FACTORY_PAGES_322_URL . '/templates/assets/css/impressive.page.template.css');
		}


		public function getMenuTitle()
		{
			return $this->menuTitle;
		}

		public function getPageTitle()
		{
			return $this->getMenuTitle();
		}

		public function getPluginTitle()
		{
			return $this->plugin->pluginTitle;
		}

		public function getPageUrl()
		{
			return $this->getBaseUrl();
		}

		/**
		 * Get options with namespace
		 * @param $option_name
		 * @param bool $default
		 * @return mixed|void
		 */
		public function getOption($option_name, $default = false)
		{
			return get_option($this->plugin->pluginName . '_' . $option_name, $default);
		}

		protected function getBaseUrl()
		{
			$resultId = $this->getResultId();

			if( $this->menuTarget ) {
				return add_query_arg(array('page' => $resultId), admin_url($this->menuTarget));
			} else {
				return add_query_arg(array('page' => $resultId), admin_url('admin.php'));
			}
		}

		/**
		 * Shows a page or options
		 *
		 * @sinve 1.0.0
		 * @return void
		 */
		public function indexAction()
		{
			global $factory_impressive_page_menu;

			if( 'options' === $factory_impressive_page_menu[$this->plugin->pluginName][$this->getResultId()]['type'] ) {
				$this->showOptions();
			} else {
				$this->showPage();
			}
		}

		public function warningNotice()
		{
			if( WP_CACHE ) {
				$this->printWarningNotice(__("It seems that a caching/performance plugin is active on this site. Please manually invalidate that plugin's cache after making any changes to the settings below.", 'factory_pages_322'));
			}
		}

		public function printWarningNotice($message)
		{
			echo '<div class="alert alert-warning wbcr-factory-warning-notice"><p>' . $message . '</p></div>';
		}

		protected function showActionsNotice()
		{
			$notices = array(
				array(
					'conditions' => array(
						$this->plugin->pluginName . '_saved' => '1'
					),
					'type' => 'success',
					'message' => __('The settings have been updated successfully!', 'factory_pages_322')
				)
			);

			$notices = apply_filters('wbcr_factory_imppage_actions_notice', $notices);

			foreach($notices as $key => $notice) {
				$show_message = true;

				if( isset($notice['conditions']) && !empty($notice['conditions']) ) {
					foreach($notice['conditions'] as $condition_name => $value) {
						if( !isset($_REQUEST[$condition_name]) || $_REQUEST[$condition_name] != $value ) {
							$show_message = false;
						}
					}
				}
				if( !$show_message ) {
					continue;
				}

				$notice_type = isset($notice['type'])
					? $notice['type']
					: 'success';
				?>
				<div id="message" class="alert alert-<?= $notice_type ?>" style="margin-top:-40px;margin-bottom:40px;">
					<p><?= $notice['message'] ?></p>
				</div>
			<?php
			}
		}

		protected function showPageMenu()
		{
			global $factory_impressive_page_menu;

			function factory_page_menu_sort($a, $b)
			{
				return $a['position'] < $b['position'];
			}

			uasort($factory_impressive_page_menu[$this->plugin->pluginName], 'factory_page_menu_sort');

			?>
			<ul>
				<?php foreach($factory_impressive_page_menu[$this->plugin->pluginName] as $pageScreen => $page) { ?>
				<li class="wbcr-factory-nav-tab <?php if( $pageScreen === $this->getResultId() ) {
					echo 'wbcr-factory-active-tab';
				} ?>">
					<a href="<?php echo $page['url'] ?>" id="<?= $this->getResultId() ?>-tab"><?php echo $page['title'] ?></a>
					</li><?php } ?>
			</ul>
		<?php
		}

		protected function showHeader()
		{
			?>
			<div class="wbcr-factory-page-header">
				<div class="wbcr-factory-header-logo"><?= $this->getPluginTitle(); ?>
					<span class="version"><?= $this->plugin->version ?> </span>
					<?php if( $this->show_page_title ): ?><span class="dash">—</span><?php endif; ?>
				</div>
				<?php if( $this->show_page_title ): ?>
					<div class="wbcr-factory-header-title">
						<h2><?php _e('Page') ?>: <?= $this->getPageTitle() ?></h2>
					</div>
				<?php endif; ?>
				<?php if( $this->type == 'options' ): ?>
					<div class="wbcr-factory-control">
					<input name="<?= $this->plugin->pluginName ?>_save_action" class="wbcr-factory-type-save" type="submit" value="<? _e('Save settings', 'factory_pages_322'); ?>">
					<?php wp_nonce_field('wbcr_factory_save_action', 'wbcr_factory_save'); ?>
					</div><?php endif; ?>
			</div>
		<?php
		}

		protected function showBottomSidebar()
		{
			$widgets = apply_filters('wbcr_factory_imppage_bottom_sidebar_widgets', array(
				'info_widget' => $this->getInfoWidget(),
				'rating_widget' => $this->getRatingWidget(),
				'donate_widget' => $this->getDonateWidget()
			), $this->id);

			if( empty($widgets) ) {
				return;
			}
			?>
			<div class="row">
			<div class="wbcr-factory-top-sidebar">
				<?php foreach($widgets as $widget_content): ?>
					<div class="col-sm-4">
						<?= $widget_content ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php
		}

		protected function showOptions()
		{
			global $factory_impressive_page_menu;

			$form = new FactoryForms329_Form(array(
				'scope' => $this->plugin->pluginName,
				'name' => $this->getResultId() . "-options"
			), $this->plugin);

			$form->setProvider(new FactoryForms329_OptionsValueProvider(array(
				'scope' => $this->plugin->pluginName
			)));

			$options = $this->getOptions();

			if( isset($options[0]) && isset($options[0]['items']) && is_array($options[0]['items']) ) {

				array_unshift($options[0]['items'], array(
					'type' => 'html',
					'html' => array($this, 'warningNotice')
				));

				foreach($options[0]['items'] as $key => $value) {
					if( in_array($value['type'], array(
						'checkbox',
						'textarea',
						'integer',
						'textbox',
						'dropdown',
						'list'
					)) ) {
						$options[0]['items'][$key]['layout']['column-left'] = '6';
						$options[0]['items'][$key]['layout']['column-right'] = '6';
					}
				}
			}

			$form->add($options);

			if( isset($_POST[$this->plugin->pluginName . '_save_action']) && isset($_POST['wbcr_factory_save']) ) {

				if( !wp_verify_nonce($_POST['wbcr_factory_save'], 'wbcr_factory_save_action') || !current_user_can('manage_options') ) {
					wp_die(__('You do not have permission to edit page.', 'factory_pages_322'));
					exit;
				}

				//todo: hook factory_impressive_page_before_save is deprecated
				factory_326_do_action_deprecated('factory_impressive_page_before_save', array($form), '1.1.3', 'wbcr_factory_imppage_before_save');
				do_action('wbcr_factory_imppage_before_save', $form);

				$form->save();

				//todo: hook factory_impressive_page_saved is deprecated
				factory_326_do_action_deprecated('factory_impressive_page_saved', array($form), '1.1.3', 'wbcr_factory_imppage_saved');
				do_action('wbcr_factory_imppage_saved', $form);

				$this->redirectToAction('index', array(
					$this->plugin->pluginName . '_saved' => 1
				));
			}

			?>
			<div id="WBCR" class="wrap">
				<div class="wbcr-factory-impressive-page-template-000 factory-bootstrap-330 factory-fontawesome-321">
					<div class="wbcr-factory-options wbcr-factory-options-<?= $this->id ?>">
						<div class="wbcr-factory-left-navigation-bar">
							<?php $this->showPageMenu() ?>
						</div>
						<?php
							$min_height = sizeof($factory_impressive_page_menu[$this->plugin->pluginName]) * 69;
						?>
						<div class="wbcr-factory-page-inner-wrap" style="min-height:<?= $min_height ?>px">
							<form method="post" class="form-horizontal">
								<?php $this->showHeader(); ?>
								<?php $this->showActionsNotice(); ?>
								<?php $form->html(); ?>
							</form>
						</div>
					</div>
					<div class="clearfix"></div>
					<?php $this->showBottomSidebar(); ?>
				</div>
			</div>
			</div>
		<?php
		}

		protected function showPage()
		{
			?>
			<div id="WBCR" class="wrap">
				<div class="wbcr-factory-impressive-page-template-000 factory-bootstrap-330 factory-fontawesome-321">
					<div class="wbcr-factory-page wbcr-factory-page-<?= $this->id ?>">
						<?php $this->showHeader(); ?>

						<div class="wbcr-factory-left-navigation-bar">
							<?php $this->showPageMenu() ?>
						</div>
						<div class="wbcr-factory-page-inner-wrap">
							<?php $this->showPageContent() ?>
						</div>
					</div>
					<div class="clearfix"></div>
					<?php $this->showBottomSidebar(); ?>
				</div>
			</div>
		<?php
		}


		public function showInfoWidget()
		{
			?>
			<div class="wbcr-factory-sidebar-widget">
				<ul>
					<li>
						<span class="wbcr-factory-hint-icon-simple wbcr-factory-simple-red"><i class="fa fa-question" aria-hidden="true"></i></span>
						- <?php _e('A neutral setting that can not harm your site, but you must be sure that you need to use it.', 'factory_pages_322'); ?>
					</li>
					<li>
						<span class="wbcr-factory-hint-icon-simple wbcr-factory-simple-grey"><i class="fa fa-question" aria-hidden="true"></i></span>
						- <?php _e('When set this option, you must be careful. Plugins and themes may depend on this function. You must be sure that you can disable this feature for the site.', 'factory_pages_322'); ?>
					</li>
					<li>
						<span class="wbcr-factory-hint-icon-simple wbcr-factory-simple-green"><i class="fa fa-question" aria-hidden="true"></i></span>
						- <?php _e('Absolutely safe setting, We recommend to use.', 'factory_pages_322'); ?>
					</li>
				</ul>
				----------<br>

				<p><?php _e('Hover to the icon to get help for the feature you selected.', 'factory_pages_322'); ?></p>
			</div>
		<?php
		}

		public function showRatingWidget(array $args)
		{
			if( !isset($args[0]) || empty($args[0]) ) {
				$page_url = "https://goo.gl/tETE2X";
			} else {
				$page_url = $args[0];
			}

			?>
			<div class="wbcr-factory-sidebar-widget">
				<p>
					<strong><?php _e('Do you want the plugin to improved and update?', 'factory_pages_322'); ?></strong>
				</p>

				<p><?php _e('Help the author, leave a review on wordpress.org. Thanks to feedback, I will know that the plugin is really useful to you and is needed.', 'factory_pages_322'); ?></p>

				<p><?php _e('And also write your ideas on how to extend or improve the plugin.', 'factory_pages_322'); ?></p>

				<p>
					<i class="wbcr-factory-icon-5stars"></i>
					<a href="<?= $page_url ?>" title="Go rate us" target="_blank">
						<strong><?php _e('Go rate us and push ideas', 'factory_pages_322'); ?></strong>
					</a>
				</p>
			</div>
		<?php
		}

		public function showDonateWidget()
		{
			?>
			<div class="wbcr-factory-sidebar-widget">
				<p>
					<strong><?php _e('Donation for plug-in development', 'factory_pages_322'); ?></strong>
				</p>

				<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
					<input type="hidden" name="cmd" value="_s-xclick">
					<input type="hidden" name="hosted_button_id" value="VDX7JNTQPNPFW">
					<input type="image" src="https://www.paypalobjects.com/en_US/GB/i/btn/btn_donateCC_LG.gif" border="0" name="submit" alt="PayPal – The safer, easier way to pay online!">
				</form>
			</div>
		<?php
		}

		/**
		 * Shows the html block with a confirmation dialog.
		 *
		 * @sinve 1.0.0
		 * @return void
		 */
		public function confirmPageTemplate($data)
		{
			?>
			<div id="WBCR" class="wrap">
				<div class="wbcr-factory-impressive-page-template-000 factory-bootstrap-330 factory-fontawesome-321">
					<div id="wbcr-factory-confirm-dialog">
						<h2><?php echo $data['title'] ?></h2>

						<p class="wbcr-factory-confirm-description"><?php echo $data['description'] ?></p>

						<?php if( isset($data['hint']) ): ?>
							<p class="wbcr-factory-confirm-hint"><?php echo $data['hint'] ?></p>
						<?php endif; ?>

						<div class='wbcr-factory-confirm-actions'>
							<?php foreach($data['actions'] as $action) { ?>
								<a href='<?php echo $action['url'] ?>' class='<?php echo $action['class'] ?>'>
									<?php echo $action['title'] ?>
								</a>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		<?php
		}

		public function actionAdminHead()
		{
			$resultId = $this->getResultId();

			if( !empty($this->menuIcon) ) {

				if( preg_match('/\\\f\d{3}/', $this->menuIcon) ) {
					$iconCode = $this->menuIcon;
				} else {
					$iconUrl = str_replace('~/', $this->plugin->pluginUrl . '/', $this->menuIcon);
				}
			}

			?>
			<style type="text/css" media="screen">
				<?php if ( !empty($iconUrl) ) { ?>

				a.current.menu-top.toplevel_page_<?php echo $resultId ?> {
					background: #1b1b1b !important;
					color: #fff !important;
				}

				a.toplevel_page_<?php echo $resultId ?> .wp-menu-image {
					background: url('<?php echo $iconUrl ?>') no-repeat 15px 2px !important;
				}

				<?php } ?>

				a.toplevel_page_<?php echo $resultId ?> .wp-menu-image:before {
					content: "<?php echo !empty($iconCode) ? $iconCode : ''; ?>" !important;
				}
			</style>
			<?php

			if( $this->internal ) {
				?>
				<style type="text/css" media="screen">
					li.toplevel_page_<?php echo $resultId ?> {
						display: none;
					}
				</style>
			<?php
			}
		}
	}

