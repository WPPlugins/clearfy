<?php
	
	/**
	 * Core plugin
	 * @author Webcraftic <wordpress.webraftic@gmail.com>
	 * @copyright (c) 2017 Webraftic Ltd
	 * @version 1.0
	 */
	class WbcrClearfy_Plugin {
		
		public function __construct()
		{
			
			if( $this->getOption('comment_text_convert_links_pseudo') || $this->getOption('remove_url_from_comment_form') ) {
				add_action('wp_head', array($this, 'addPseudoLinkStyle'));
				add_action('wp_footer', array($this, 'addPseudoLinkScripts'));
			}
			
			if( $this->getOption('disable_emoji') ) {
				add_action('init', array($this, 'disableEmojis'));
			}

			if( $this->getOption('remove_jquery_migrate') ) {
				add_filter('wp_default_scripts', array($this, 'removeJqueryMigrate'));
			}
			if( $this->getOption('disable_embeds') ) {
				add_action('init', array($this, 'disableEmbeds'), 9999);
			}
			
			if( $this->getOption('disable_json_rest_api') ) {
				add_action('init', array($this, 'removeRestApi'));
			}
			
			if( $this->getOption('remove_recent_comments_style') ) {
				add_action('widgets_init', array($this, 'removeRecentCommentsStyle'));
			}
			
			if( $this->getOption('content_image_auto_alt') ) {
				add_filter('the_content', array($this, 'contentImageAutoAlt'));
			}
			
			if( $this->getOption('comment_text_convert_links_pseudo') ) {
				add_filter('comment_text', array($this, 'commentTextConvertLinksPseudo'));
			}
			
			if( $this->getOption('pseudo_comment_author_link') ) {
				add_filter('get_comment_author_link', array($this, 'pseudoCommentAuthorLink'), 100, 3);
			}
			
			if( $this->getOption('right_robots_txt') ) {
				add_filter('robots_txt', array($this, 'rightRobotsTxt'));
			}

			if( $this->getOption('remove_last_item_breadcrumb_yoast') ) {
				add_filter('wpseo_breadcrumb_single_link', array($this, 'removeLastItemBreadcrumbYoast'));
			}
			
			if( $this->getOption('attachment_pages_redirect') ) {
				add_action('template_redirect', array($this, 'attachmentPagesRedirect'));
			}
			
			if( $this->getOption('remove_single_pagination_duplicate') ) {
				add_action('template_redirect', array($this, 'removeSinglePaginationDuplicate'));
			}
			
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
			
			if( $this->getOption('disable_feed') ) {
				$this->disableFeed();
			}
			
			if( $this->getOption('remove_url_from_comment_form') ) {
				add_filter('comment_form_default_fields', array($this, 'removeUrlFromCommentForm'));
			}
			
			if( $this->getOption('remove_unnecessary_link_admin_bar') ) {
				add_action('wp_before_admin_bar_render', array($this, 'removeUnnecessaryLinkAdminBar'));
			}
			if( $this->getOption('revision_limit') && is_numeric($this->getOption('revision_limit')) || $this->getOption('revisions_disable') ) {
				add_filter('wp_revisions_to_keep', array($this, 'clearfyRevisionsToKeep'), 10, 2);
			}
			
			if( $this->getOption('set_last_modified_headers') ) {
				add_action('template_redirect', array($this, 'setLastModifiedHeaders'));
			}
			
			if( $this->getOption('protect_author_get') ) {
				add_action('wp', array($this, 'protectAuthorGet'));
			}
			
			if( $this->getOption('yoast_remove_image_from_xml_sitemap') ) {
				$this->yoastRemoveImageFromXmlSitemap();
			}
			
			if( $this->getOption('yoast_remove_head_comment') ) {
				add_action('init', array($this, 'yoastRemoveHeadComment'));
			}

			if( $this->getOption('remove_replytocom') ) {
				add_action('template_redirect', array($this, 'removeReplytocomRedirect'), 1);
				add_filter('comment_reply_link', array($this, 'removeReplytocomLink'));
			}

			if( $this->getOption('html_minify') ) {
				add_action('init', array($this, 'htmlCompressor'));
			}

			if( $this->getOption('redirect_from_http_to_https') ) {
				add_action('init', array($this, 'redirectFromHttpToHttps'));
			}

			/**
			 * Priority set to 9999. Higher numbers correspond with later execution.
			 * Hook into the style loader and remove the version information.
			 */

			if( $this->getOption('remove_style_version') ) {
				add_filter('style_loader_src', array($this, 'hideWordpressVersionInScript'), 9999, 2);
			}

			/**
			 * Hook into the script loader and remove the version information.
			 */

			if( $this->getOption('remove_js_version') ) {
				add_filter('script_loader_src', array($this, 'hideWordpressVersionInScript'), 9999, 2);
			}
			
			$this->remove_tags_from_head();

			add_action('wp', array($this, 'redirectArchives'));
		}
		
		public function addPseudoLinkStyle()
		{
			echo '<style>';
			echo '.wbcr-clearfy-pseudo-link {color: #008acf;cursor: pointer;text-decoration: underline;}.wbcr-clearfy-pseudo-link:hover {text-decoration: none;}';
			echo '</style>';
		}
		
		
		public function addPseudoLinkScripts()
		{
			echo '<script type="text/javascript">';
			echo 'jQuery(function($) {$(document).on("click", ".wbcr-clearfy-pseudo-link", function(){window.open($(this).data("uri"));});});';
			echo '</script>';
		}
		
		/**
		 * Disable Emojis
		 * URI: https://geek.hellyer.kiwi/plugins/disable-emojis/
		 * Version: 1.5.1
		 * Author: Ryan Hellyer
		 * Author URI: https://geek.hellyer.kiwi/
		 * License: GPL2
		 */
		
		public function disableEmojis()
		{
			remove_action('wp_head', 'print_emoji_detection_script', 7);
			remove_action('admin_print_scripts', 'print_emoji_detection_script');
			remove_action('wp_print_styles', 'print_emoji_styles');
			remove_action('admin_print_styles', 'print_emoji_styles');
			remove_filter('the_content_feed', 'wp_staticize_emoji');
			remove_filter('comment_text_rss', 'wp_staticize_emoji');
			remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
			add_filter('tiny_mce_plugins', array($this, 'disableEmojisTinymce'));
		}
		
		/**
		 * Filter function used to remove the tinymce emoji plugin.
		 *
		 * @param    array $plugins
		 * @return   array Difference betwen the two arrays
		 */
		
		public function disableEmojisTinymce($plugins)
		{
			if( is_array($plugins) ) {
				
				return array_diff($plugins, array('wpemoji'));
			} else {
				
				return array();
			}
		}
		
		/**
		 * Disable JSON API
		 * http://wp-kama.ru/question/kak-polnostyu-otklyuchit-rest-api-vvedennyj-v-wp-4-4
		 */
		
		public function removeRestApi()
		{
			
			// Disabled REST API
			add_filter('rest_enabled', '__return_false');

			// Add redirect except contact form and post request
			if( (preg_match('#^/wp-json/(oembed|)#i', $_SERVER['REQUEST_URI']) || preg_match('#^/wp-json$#i', $_SERVER['REQUEST_URI'])) && (!preg_match('#^/wp-json/contact-form-7/#', $_SERVER['REQUEST_URI']) || $_SERVER['REQUEST_METHOD'] !== 'POST') ) {
				wp_redirect(get_option('siteurl'), 301);
				die();
			}
			
			// Disabled REST API filters
			remove_action('xmlrpc_rsd_apis', 'rest_output_rsd');
			remove_action('wp_head', 'rest_output_link_wp_head', 10, 0);
			remove_action('template_redirect', 'rest_output_link_header', 11, 0);
			remove_action('auth_cookie_malformed', 'rest_cookie_collect_status');
			remove_action('auth_cookie_expired', 'rest_cookie_collect_status');
			remove_action('auth_cookie_bad_username', 'rest_cookie_collect_status');
			remove_action('auth_cookie_bad_hash', 'rest_cookie_collect_status');
			remove_action('auth_cookie_valid', 'rest_cookie_collect_status');
			remove_filter('rest_authentication_errors', 'rest_cookie_check_errors', 100);
			
			// Disabled REST API events
			remove_action('init', 'rest_api_init');
			remove_action('rest_api_init', 'rest_api_default_filters', 10, 1);
			
			// Disabled Embeds which are used in Rest api
			remove_action('rest_api_init', 'wp_oembed_register_route');
			remove_filter('rest_pre_serve_request', '_oembed_rest_pre_serve_request', 10, 4);
			remove_action('wp_head', 'wp_oembed_add_discovery_links');
		}
		
		/**
		 * Remove styles for .recentcomments a
		 * .recentcomments a{display:inline !important;padding:0 !important;margin:0 !important;}
		 * https://github.com/nickyurov/
		 */
		
		public function removeRecentCommentsStyle()
		{
			
			global $wp_widget_factory;
			
			remove_action('wp_head', array(
				$wp_widget_factory->widgets['WP_Widget_Recent_Comments'],
				'recent_comments_style'
			));
		}
		
		/**
		 * Add post title in image alt attribute
		 *
		 * @param $content
		 * @return mixed
		 */
		
		public function contentImageAutoAlt($content)
		{
			
			global $post;
			
			$pattern = array(' alt=""', ' alt=\'\'');
			
			$replacement = array(
				' alt="' . esc_attr($post->post_title) . '"',
				' alt=\'' . esc_attr($post->post_title) . '\''
			);
			
			$content = str_replace($pattern, $replacement, $content);
			
			return $content;
		}
		
		/**
		 * Convert links in comment text into span pseudo links
		 *
		 * @param $comment_text
		 * @return mixed
		 */
		
		public function commentTextConvertLinksPseudo($comment_text)
		{
			
			return $this->convertLinksPseudo($comment_text);
		}
		
		/**
		 * Convert links into span pseudo links
		 *
		 * @param $text
		 * @return mixed
		 */
		
		public function convertLinksPseudo($text)
		{

			return preg_replace_callback('/<a[^>]+href=[\'"](https?:\/\/[^"\']+)[\'"][^>]+>(.*?)<\/a>/i', array(
				$this,
				'replaceLinks'
			), $text);
		}

		public function replaceLinks($matches)
		{
			if( $matches[1] == get_home_url() ) {
				return $matches[0];
			}

			return '<span class="wbcr-clearfy-pseudo-link" data-uri="' . $matches[1] . '" > ' . $matches[2] . '</span>';
		}

		/**
		 * Convert author link to pseudo link
		 *
		 * @return string
		 */

		public function pseudoCommentAuthorLink($return, $author, $comment_ID)
		{
			$url = get_comment_author_url($comment_ID);
			$author = get_comment_author($comment_ID);

			if( empty($url) || 'http://' == $url ) {
				$return = $author;
			} else {
				$return = '<span class="wbcr-clearfy-pseudo-link" data-uri="' . $url . '">' . $author . '</span>';
			}

			return $return;
		}

		/**
		 * Add directories to virtual robots.txt file

		 */

		public function rightRobotsTxt($output)
		{
			if( $this->getOption('robots_txt_text') ) {
				return $this->getOption('robots_txt_text');
			}

			return wbcr_clearfy_get_right_robot_txt();
		}

		/**
		 * Remove last item from breadcrumbs SEO by YOAST
		 * http://www.wpdiv.com/remove-post-title-yoast-seo-plugin-breadcrumb/

		 */

		public function removeLastItemBreadcrumbYoast($link_output)
		{

			if( strpos($link_output, 'breadcrumb_last') !== false ) {
				$link_output = '';
			}

			return $link_output;
		}

		/**
		 * Attachment pages redirect
		 */

		public function attachmentPagesRedirect()
		{

			global $post;
			if( is_attachment() ) {
				if( isset($post->post_parent) && ($post->post_parent != 0) ) {
					wp_redirect(get_permalink($post->post_parent), 301);
				} else {
					wp_redirect(home_url(), 301);
				}
				exit;
			}
		}

		/**
		 * Remove single pagination duplicate
		 */

		public function removeSinglePaginationDuplicate()
		{

			if( is_singular() && !is_front_page() ) {

				global $post, $page;

				$num_pages = substr_count($post->post_content, '<!--nextpage-->') + 1;

				if( $page > $num_pages || $page == 1 ) {

					wp_redirect(get_permalink($post->ID));

					exit;
				}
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
		 * Disable feeds

		 */

		public function disableFeed()
		{
			//Remove feed links from the <head> section

			remove_action('wp_head', 'feed_links_extra', 3);
			remove_action('wp_head', 'feed_links', 2);

			//Redirect feed URLs to home page

			add_action('do_feed', array($this, 'disableFeedRedirect'), 1);
			add_action('do_feed_rdf', array($this, 'disableFeedRedirect'), 1);
			add_action('do_feed_rss', array($this, 'disableFeedRedirect'), 1);
			add_action('do_feed_rss2', array($this, 'disableFeedRedirect'), 1);
			add_action('do_feed_atom', array($this, 'disableFeedRedirect'), 1);
		}

		public function disableFeedRedirect()
		{
			// if GET param - remove and redirect
			if( isset($_GET['feed']) ) {
				wp_redirect(esc_url_raw(remove_query_arg('feed')), 301);

				exit;
			}

			// if beauty permalink - remove and redirect
			if( get_query_var('feed') !== 'old' ) {

				set_query_var('feed', '');
			}

			redirect_canonical();

			wp_redirect(get_option('siteurl'), 301);

			die();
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

		/**
		 * Set last modified to all posts and archives
		 */

		public function setLastModifiedHeaders()
		{
			global $wp;
			$last_modified_exclude = $this->getOption('last_modified_exclude');
			$last_modified_exclude_exp = explode(PHP_EOL, $last_modified_exclude);

			$current_url = home_url(add_query_arg(array(), $wp->request));

			foreach($last_modified_exclude_exp as $expr) {
				if( !empty($expr) && strpos(urldecode($current_url), $expr) !== false ) {
					return;
				}
			}
			if( (defined('DOING_AJAX') && DOING_AJAX) || (defined('XMLRPC_REQUEST') && XMLRPC_REQUEST) || (defined('REST_REQUEST') && REST_REQUEST) || (is_admin()) ) {
				return;
			}
			$last_modified = '';
			/**
			 * If posts, pages, custom post types
			 */
			if( is_singular() ) {
				global $post;
				if( !isset($post->post_modified_gmt) ) {
					return;
				}
				$post_time = strtotime($post->post_modified_gmt);
				$modified_time = $post_time;
				/**
				 * If we have comment set new modified date
				 */
				if( (int)$post->comment_count > 0 ) {
					$comments = get_comments(array(
						'post_id' => $post->ID,
						'number' => '1',
						'status' => 'approve',
						'orderby' => 'comment_date_gmt',
					));
					if( !empty($comments) && isset($comments[0]) ) {
						$comment_time = strtotime($comments[0]->comment_date_gmt);
						if( $comment_time > $post_time ) {
							$modified_time = $comment_time;
						}
					}
				}
				$last_modified = str_replace('+0000', 'GMT', gmdate('r', $modified_time));
			}
			/**
			 * If any archives: categories, tags, taxonomy terms, post type archives
			 */
			if( is_archive() || is_home() ) {
				global $posts;
				if( empty($posts) ) {
					return;
				}
				$post = $posts[0];
				if( !isset($post->post_modified_gmt) ) {
					return;
				}
				$post_time = strtotime($post->post_modified_gmt);
				$modified_time = $post_time;
				$last_modified = str_replace('+0000', 'GMT', gmdate('r', $modified_time));
			}

			/**
			 * If headers already sent - do nothing
			 */

			if( headers_sent() ) {
				return;
			}

			if( !empty($last_modified) && !empty($modified_time) ) {

				header('Last-Modified: ' . $last_modified);

				if( $this->getOption('if_modified_since_headers') && !is_user_logged_in() ) {

					if( isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) && strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE']) >= $modified_time ) {

						$protocol = (isset($_SERVER['SERVER_PROTOCOL'])
							? $_SERVER['SERVER_PROTOCOL']
							: 'HTTP/1.0');

						header($protocol . ' 304 Not Modified');
					}
				}
			}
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

		/**
		 * Remove yoast comment

		 */

		public function yoastRemoveHeadComment()
		{
			if( defined('WPSEO_VERSION') && !is_admin() ) {
				add_action('get_header', array($this, 'yoastRemoveHeadCommentStart'));
				add_action('wp_head', array($this, 'yoastRemoveHeadCommentEnd'), 999);
			}
		}

		public function yoastRemoveHeadCommentStart()
		{
			ob_start(array($this, 'yoastRemoveHeadCommentRemove'));
		}

		public function yoastRemoveHeadCommentEnd()
		{
			ob_end_flush();
		}

		public function yoastRemoveHeadCommentRemove($html)
		{
			return preg_replace('/^<!--.*?[Yy]oast.*?-->$/mi', '', $html);
		}

		/**
		 * Remove unnecessary tags from head

		 */

		public function remove_tags_from_head()
		{

			if( $this->getOption('remove_meta_generator') ) {
				remove_action('wp_head', 'wp_generator');
				add_filter('the_generator', '__return_empty_string');
			}

			if( $this->getOption('remove_dns_prefetch') ) {
				remove_action('wp_head', 'wp_resource_hints', 2);
			}

			if( $this->getOption('remove_rsd_link') ) {
				remove_action('wp_head', 'rsd_link');
			}

			if( $this->getOption('remove_wlw_link') ) {
				remove_action('wp_head', 'wlwmanifest_link');
			}

			if( $this->getOption('remove_adjacent_posts_link') ) {
				remove_action('wp_head', 'adjacent_posts_rel_link', 10, 0);
			}

			if( $this->getOption('remove_adjacent_posts_link') ) {
				remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
			}

			if( $this->getOption('remove_shortlink_link') ) {
				remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
				remove_action('template_redirect', 'wp_shortlink_header', 11, 0);
			}
		}

		/**
		 * Redirect archives author, date, tags
		 */

		public function redirectArchives()
		{

			if( $this->getOption('redirect_archives_author') ) {
				if( is_author() && !is_admin() ) {
					wp_redirect(home_url(), 301);

					die();
				}
			}

			if( $this->getOption('redirect_archives_date') ) {
				if( is_date() && !is_admin() ) {
					wp_redirect(home_url(), 301);

					die();
				}
			}

			if( $this->getOption('redirect_archives_tag') ) {
				if( is_tag() && !is_admin() ) {
					wp_redirect(home_url(), 301);

					die();
				}
			}
		}

		/**
		 * Remove replytocom
		 */
		public function removeReplytocomRedirect()
		{
			if( isset($_GET['replytocom']) && is_singular() ) {
				$post_url = get_permalink($GLOBALS['post']->ID);
				$comment_id = sanitize_text_field($_GET['replytocom']);
				$query_string = remove_query_arg('replytocom', sanitize_text_field($_SERVER['QUERY_STRING']));

				if( !empty($query_string) ) {
					$post_url .= '?' . $query_string;
				}
				$post_url .= '#comment-' . $comment_id;

				wp_redirect($post_url, 301);
				die();
			}

			return false;
		}

		public function removeReplytocomLink($link)
		{
			return preg_replace('`href=(["\'])(?:.*(?:\?|&|&#038;)replytocom=(\d+)#respond)`', 'href=$1#comment-$2', $link);
		}

		/**
		 * Remove <image:image> from sitemap
		 */
		public function yoastRemoveImageFromXmlSitemap()
		{
			add_filter('wpseo_xml_sitemap_img', '__return_false');
			add_filter('wpseo_sitemap_url', array($this, 'yoastRemoveImageFromXmlClean'), 10, 2);
		}

		public function yoastRemoveImageFromXmlClean($output, $url)
		{
			$output = preg_replace('/<image:image[^>]*?>.*?<\/image:image>/si', '', $output);

			return $output;
		}

		// Remove jQuery Migrate
		public function removeJqueryMigrate(&$scripts)
		{
			if( !is_admin() ) {
				$scripts->remove('jquery');
				$scripts->add('jquery', false, array('jquery-core'), '1.12.4');
			}
		}

		// Disable Embeds
		public function disableEmbeds()
		{
			global $wp;
			$wp->public_query_vars = array_diff($wp->public_query_vars, array('embed',));
			remove_action('rest_api_init', 'wp_oembed_register_route');
			add_filter('embed_oembed_discover', '__return_false');
			remove_filter('oembed_dataparse', 'wp_filter_oembed_result', 10);
			remove_action('wp_head', 'wp_oembed_add_discovery_links');
			remove_action('wp_head', 'wp_oembed_add_host_js');
			add_filter('tiny_mce_plugins', 'disableEmbedsTinyMcePlugin');
			add_filter('rewrite_rules_array', 'disableEmbedsRewrites');
			remove_filter('pre_oembed_result', 'wp_filter_pre_oembed_result', 10);
		}

		public function disableEmbedsTinyMcePlugin($plugins)
		{
			return array_diff($plugins, array('wpembed'));
		}

		public function disableEmbedsRewrites($rules)
		{
			foreach($rules as $rule => $rewrite) {
				if( false !== strpos($rewrite, 'embed=true') ) {
					unset($rules[$rule]);
				}
			}

			return $rules;
		}

		public function htmlCompressor()
		{
			ob_start(array($this, 'htmlCompressorMain'));
		}

		public function htmlCompressorMain($data)
		{
			return wbcr_clearfy_minify_html_output($data);
		}

		public function redirectFromHttpToHttps()
		{
			if( is_ssl() ) {
				return;
			}
			if( 0 === strpos($_SERVER['REQUEST_URI'], 'http') ) {
				wp_redirect(set_url_scheme($_SERVER['REQUEST_URI'], 'https'), 301);
			} else {
				wp_redirect('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], 301);
			}
			die();
		}


		/**
		 * Remove wp version from any enqueued scripts
		 * @param string $target_url
		 * @return string
		 */
		public function hideWordpressVersionInScript($src, $handle)
		{
			if( is_admin() ) {
				return $src;
			}

			$filename_arr = explode('?', basename($src));
			$exclude_file_list = $this->getOption('remove_version_exclude', '');
			$exclude_files_arr = array_map('trim', explode(PHP_EOL, $exclude_file_list));

			if( strpos($src, 'ver=') && !in_array(str_replace('?' . $filename_arr[1], '', $src), $exclude_files_arr, true) ) {
				$src = remove_query_arg('ver', $src);
			}

			return $src;
		}


		/**
		 * Get options with namespace
		 * @param $option_name
		 * @param bool $default
		 * @return mixed|void
		 */
		public function getOption($option_name, $default = false)
		{
			return get_option('wbcr-clearfy_' . $option_name, $default);
		}
	}