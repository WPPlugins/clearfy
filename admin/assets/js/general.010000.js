/**
 * General
 * @author Webcraftic <wordpress.webraftic@gmail.com>
 * @copyright (c) 10.09.2017, Webcraftic
 * @version 1.0
 */


(function($) {
	'use strict';

	$(document).ready(function() {
		var errorContanier = $('.wbcr-clearfy-switch-error-message'),
			defaultErrorMessage = errorContanier.text();

		$('.wbcr-clearfy-switch').click(function() {
			var self = $(this);

			$('.wbcr-clearfy-switch').removeClass('wbcr-clearfy-edit');
			self.addClass('wbcr-clearfy-edit');
			return false;
		});

		$('.wbcr-clearfy-confirm-button-cancel').click(function() {
			$(this).closest('.wbcr-clearfy-switch').removeClass('wbcr-clearfy-edit');
			return false;
		});

		$('.wbcr-clearfy-confirm-button-accept').click(function() {
			var self = $(this), switcher = $(this).closest('.wbcr-clearfy-switch'),
				modeName = switcher.data('mode');

			if( !modeName ) {
				return;
			}

			switcher.addClass('wbcr-clearfy-loading');

			if( wbcr_clearfy_ajax === undefined ) {
				console.log('Undefinded wbcr_clearfy_ajax object.');
				return;
			}

			var ajaxUrl = wbcr_clearfy_ajax ? wbcr_clearfy_ajax.ajaxurl : ajaxurl;

			$.ajax(ajaxurl, {
				type: 'post',
				dataType: 'json',
				data: {
					action: 'wbcr_clearfy_configurate',
					mode: modeName,
					security: wbcr_clearfy_ajax.ajax_nonce
				},
				success: function(data, textStatus, jqXHR) {
					switcher.removeClass('wbcr-clearfy-edit')
						.removeClass('wbcr-clearfy-loading');

					if( !data || data.error ) {

						if( data ) {

							console.log(data.error);
							if( !errorContanier.is(':visible') ) {
								errorContanier.html(defaultErrorMessage + '<br>' + data.error);
							}
						}

						if( !errorContanier.is(':visible') ) {
							errorContanier.fadeIn(600).delay(10000).fadeOut(600);
						}
						return;
					}

					$('.wbcr-clearfy-switch').removeClass('wbcr-clearfy-active');

					if( modeName != 'reset' ) {
						switcher.addClass('wbcr-clearfy-active');
					}

					$('.wbcr-clearfy-switch-success-message').fadeIn(600).delay(3000).fadeOut(600);

				}
			});

		});

	});

})(jQuery);
