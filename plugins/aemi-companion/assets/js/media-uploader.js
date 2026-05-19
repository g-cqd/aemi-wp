/**
 * Reused media-uploader script for the OG and Twitter image fields.
 *
 * Activates any `.aemi-companion-media-button` whose
 * `data-target` selector points to an input that should receive
 * the chosen attachment URL.
 *
 * @package AemiCompanion
 */
(function () {
	'use strict';

	function init(button) {
		button.addEventListener('click', function (event) {
			event.preventDefault();
			var target = button.getAttribute('data-target');
			if (!target || typeof wp === 'undefined' || !wp.media) {
				return;
			}
			var frame = wp.media({
				button: { text: 'Use this file' },
				multiple: false,
			});
			frame.on('select', function () {
				var attachment = frame.state().get('selection').first().toJSON();
				var field = document.querySelector(target);
				if (field && attachment && attachment.url) {
					field.value = attachment.url;
				}
			});
			frame.open();
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		var buttons = document.querySelectorAll('.aemi-companion-media-button');
		Array.prototype.forEach.call(buttons, init);
	});
})();
