<?php
	
	/**
	 * This class configures the parameters advanced
	 * @author Webcraftic <wordpress.webraftic@gmail.com>
	 * @copyright (c) 2017 Webraftic Ltd
	 * @version 1.0
	 */
	class WbcrClearfy_ConfigAdvanced extends WbcrClearfy_Configurate {
		
		public function registerActionsAndFilters()
		{
			if( $this->getOption('remove_url_from_comment_form') ) {
				add_filter('comment_form_default_fields', array($this, 'removeUrlFromCommentForm'));
			}

			if( $this->getOption('remove_unnecessary_link_admin_bar') ) {
				add_action('wp_before_admin_bar_render', array($this, 'removeUnnecessaryLinkAdminBar'));
			}
			if( $this->getOption('revision_limit') && is_numeric($this->getOption('revision_limit')) || $this->getOption('revisions_disable') ) {
				add_filter('wp_revisions_to_keep', array($this, 'clearfyRevisionsToKeep'), 10, 2);
			}

			add_action('widgets_init', array($this, 'unregisterDefaultWidgets'), 11);
		}

		// unregister all widgets
		public function unregisterDefaultWidgets()
		{
			if( $this->getOption('remove_unneeded_widget_page') ) {
				unregister_widget('WP_Widget_Pages');
			}
			if( $this->getOption('remove_unneeded_widget_calendar') ) {
				unregister_widget('WP_Widget_Calendar');
			}
			if( $this->getOption('remove_unneeded_widget_tag_cloud') ) {
				unregister_widget('WP_Widget_Tag_Cloud');
			}
			if( $this->getOption('remove_unneeded_widget_archives') ) {
				unregister_widget('WP_Widget_Archives');
			}
			if( $this->getOption('remove_unneeded_widget_links') ) {
				unregister_widget('WP_Widget_Links');
			}
			if( $this->getOption('remove_unneeded_widget_meta') ) {
				unregister_widget('WP_Widget_Meta');
			}
			if( $this->getOption('remove_unneeded_widget_search') ) {
				unregister_widget('WP_Widget_Search');
			}
			if( $this->getOption('remove_unneeded_widget_text') ) {
				unregister_widget('WP_Widget_Text');
			}
			if( $this->getOption('remove_unneeded_widget_categories') ) {
				unregister_widget('WP_Widget_Categories');
			}
			if( $this->getOption('remove_unneeded_widget_recent_posts') ) {
				unregister_widget('WP_Widget_Recent_Posts');
			}
			if( $this->getOption('remove_unneeded_widget_text') ) {
				unregister_widget('WP_Widget_Recent_Comments');
			}
			if( $this->getOption('remove_unneeded_widget_rss') ) {
				unregister_widget('WP_Widget_RSS');
			}
			if( $this->getOption('remove_unneeded_widget_menu') ) {
				unregister_widget('WP_Nav_Menu_Widget');
			}
			if( $this->getOption('remove_unneeded_widget_twenty_eleven_ephemera') ) {
				unregister_widget('Twenty_Eleven_Ephemera_Widget');
			}
		}

		/**
		 * Remove url field from comment form
		 *
		 * @param $fields
		 * @return mixed
		 */

		public function removeUrlFromCommentForm($fields)
		{
			if( isset($fields['url']) ) {
				unset($fields['url']);
			}

			return $fields;
		}

		/**
		 * Deleted unnecessary link in admin bar

		 */

		public function removeUnnecessaryLinkAdminBar()
		{
			if( !is_user_logged_in() ) {
				return;
			}

			global $wp_admin_bar;

			$wp_admin_bar->remove_menu('wp-logo');
			$wp_admin_bar->remove_menu('about');
			$wp_admin_bar->remove_menu('wporg');
			$wp_admin_bar->remove_menu('documentation');
			$wp_admin_bar->remove_menu('support-forums');
			$wp_admin_bar->remove_menu('feedback');
			$wp_admin_bar->remove_menu('view-site');
		}

		/**
		 * Revisions limit
		 *
		 * @since     0.9.5
		 */

		public function clearfyRevisionsToKeep($num, $post)
		{
			if( $this->getOption('revision_limit', null) && is_numeric($this->getOption('revision_limit', null)) ) {
				$num = $this->getOption('revision_limit', 0);
			}

			if( $this->getOption('revisions_disable') ) {
				$num = 0;
			}

			return $num;
		}
	}