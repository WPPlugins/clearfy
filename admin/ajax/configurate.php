<?php
	/**
	 * Ajax plugin configuration
	 * @author Webcraftic <wordpress.webraftic@gmail.com>
	 * @copyright (c) 2017 Webraftic Ltd
	 * @version 1.0
	 */

	function wbcr_clearfy_configurate_plugin()
	{
		check_ajax_referer('wbcr_clearfy_ajax_configurate_nonce', 'security');

		if( !current_user_can('manage_options') ) {
			echo json_encode(array('error' => __('You don\'t have enough capability to edit this information.', 'clearfy')));
			exit;
		}

		$mode_name = isset($_POST['mode'])
			? sanitize_text_field($_POST['mode'])
			: null;

		if( empty($mode_name) ) {
			return;
		}

		$allow_mods['recommended'] = array(
			'disable_json_rest_api',
			'disable_emoji',
			'remove_dns_prefetch',
			'remove_rsd_link',
			'remove_wlw_link',
			'remove_shortlink_link',
			'remove_adjacent_posts_link',
			'remove_recent_comments_style',
			'content_image_auto_alt',
			'comment_text_convert_links_pseudo',
			'pseudo_comment_author_link',
			'set_last_modified_headers',
			'if_modified_since_headers',
			'remove_last_item_breadcrumb_yoast',
			'yoast_remove_image_from_xml_sitemap',
			'yoast_remove_head_comment',
			'redirect_archives_date',
			'redirect_archives_author',
			'redirect_archives_tag',
			'attachment_pages_redirect',
			'remove_single_pagination_duplicate',
			'remove_replytocom',
			'remove_meta_generator',
			'protect_author_get',
			'change_login_errors',
			'remove_x_pingback',
			'remove_style_version',
			'remove_js_version'
		);

		$allow_mods['clear_code'] = array(
			'disable_json_rest_api',
			'disable_emoji',
			'remove_dns_prefetch',
			'remove_rsd_link',
			'remove_wlw_link',
			'remove_shortlink_link',
			'remove_adjacent_posts_link',
			'remove_recent_comments_style',
			'yoast_remove_image_from_xml_sitemap',
			'yoast_remove_head_comment',
			'remove_meta_generator',
			'remove_style_version',
			'remove_js_version'
		);

		$allow_mods['defence'] = array(
			'remove_meta_generator',
			'protect_author_get',
			'change_login_errors',
			'remove_x_pingback',
			'remove_style_version',
			'remove_js_version'
		);
		$allow_mods['seo_optimize'] = array(
			'content_image_auto_alt',
			'comment_text_convert_links_pseudo',
			'pseudo_comment_author_link',
			'set_last_modified_headers',
			'if_modified_since_headers',
			'remove_last_item_breadcrumb_yoast',
			'redirect_archives_date',
			'redirect_archives_author',
			'redirect_archives_tag',
			'attachment_pages_redirect',
			'remove_single_pagination_duplicate',
			'remove_replytocom',
		);

		$all_options = array(
			'remove_jquery_migrate',
			'disable_embeds',
			'disable_feed',
			'remove_url_from_comment_form',
			'remove_unnecessary_link_admin_bar',
			'remove_unnecessary_link_admin_bar',
			'revisions_disable',
			'revision_limit',
			'last_modified_exclude',
			'right_robots_txt',
			'robots_txt_text',
			'quick_mode',
			'html_minify',
			'redirect_from_http_to_https',
			'remove_style_version',
			'remove_js_version',
			'remove_version_exclude'
		);

		$all_options = array_unique(array_merge($all_options, $allow_mods['recommended'], $allow_mods['clear_code'], $allow_mods['defence'], $allow_mods['seo_optimize']), SORT_REGULAR);

		foreach($all_options as $opt_name) {
			delete_option('wbcr-clearfy_' . $opt_name);
			delete_option('wbcr-clearfy_' . $opt_name . '_is_active');
		}

		if( !isset($allow_mods[$mode_name]) && $mode_name != 'reset' ) {
			echo json_encode(array('error' => __('Undefinded mode.', 'clearfy')));
			exit;
		}

		if( $mode_name != 'reset' ) {
			foreach($allow_mods[$mode_name] as $option_name) {
				update_option('wbcr-clearfy_' . $option_name, 1);
			}

			update_option('wbcr-clearfy_quick_mode', $mode_name);
		}

		echo json_encode(array('status' => 'success'));
		exit;
	}

	add_action('wp_ajax_wbcr_clearfy_configurate', 'wbcr_clearfy_configurate_plugin');

