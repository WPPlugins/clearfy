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
					'title' => __('Quick start', 'clearfy')
				),
				'general' => array(
					'type' => 'options', // page, options
					'url' => admin_url('options-general.php?page=general-' . $plugin->pluginName),
					'title' => __('General', 'clearfy')
				),
				'seo' => array(
					'type' => 'options',
					'url' => admin_url('options-general.php?page=seo-' . $plugin->pluginName),
					'title' => __('SEO', 'clearfy')
				),
				'double_pages' => array(
					'type' => 'options',
					'url' => admin_url('options-general.php?page=double_pages-' . $plugin->pluginName),
					'title' => __('Duplicate pages', 'clearfy')
				),
				'defence' => array(
					'type' => 'options',
					'url' => admin_url('options-general.php?page=defence-' . $plugin->pluginName),
					'title' => __('Defence', 'clearfy')
				),
				'additionally' => array(
					'type' => 'options',
					'url' => admin_url('options-general.php?page=additionally-' . $plugin->pluginName),
					'title' => __('Advanced', 'clearfy')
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

			$this->styles->add(WBCR_CLR_PLUGIN_URL . '/admin/assets/css/general.00002.css');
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
			<h2 class="nav-tab-wrapper">
				<?php foreach($this->_pages as $pageScreen => $page) { ?>
					<a href="<?php echo $page['url'] ?>" class="nav-tab <?php if( $pageScreen === $screen ) {
						echo 'nav-tab-active';
					} ?>" id="general-tab"><?php echo $page['title'] ?></a><?php } ?>
			</h2>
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
			$form->add($options);

			if( isset($_POST['save-action']) && wp_verify_nonce($_POST['wbcr_clearfy_save'], 'wbcr_clearfy_save_action') ) {

				if( !current_user_can('manage_options') ) {
					wp_die(__('You do not have permission to edit page.', 'clearfy'));
					exit;
				}

				$form->save();

				$redirectArgs = apply_filters('onp_hmwp_' . $screen . '_options', array(
					'wbcr_clr_screen' => $screen,
					'wbcr_saved' => 1
				));

				$this->redirectToAction('index', $redirectArgs);
			}


			?>
			<div id="WBCR" class="wrap">
				<div class="factory-bootstrap-329 factory-fontawesome-320">
					<h2><? _e('Clearfy - disable unused features', 'clearfy'); ?></h2>

					<?php if( isset($_GET['wbcr_saved']) ) { ?>
						<div id="message" class="alert alert-success">
							<p><?php _e('The settings have been updated successfully!', 'clearfy') ?></p>
						</div>
					<?php } ?>

					<?php $this->showNav($screen) ?>

					<div class="wbcr-clr-options wbcr-clr-options-<?php echo $screen ?> ">
						<form method="post" class="form-horizontal">
							<?php $form->html(); ?>
						</form>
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
					<h2><? _e('Clearfy - disable unused features', 'clearfy'); ?></h2>

					<?php $this->showNav($screen) ?>
					<?php $this->showPageContent() ?>
				</div>
			</div>
		<?php
		}

		public function _showFormButton()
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
		}

		public function getPageUrl($screen)
		{
			return isset($this->_pages[$screen]['url'])
				? $this->_pages[$screen]['url']
				: null;
		}
	}

