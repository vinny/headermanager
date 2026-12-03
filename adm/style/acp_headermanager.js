document.addEventListener('DOMContentLoaded', function() {
	'use strict';

	var selects = document.querySelectorAll('.hm-forum-select');
	selects.forEach(function(select) {
		select.addEventListener('change', function() {
			var previewId = this.getAttribute('data-preview-id');
			var img = document.getElementById(previewId);
			if (img) {
				var selectedOption = this.options[this.selectedIndex];
				var url = selectedOption ? selectedOption.getAttribute('data-url') : '';
				if (url) {
					img.src = url;
					img.classList.remove('hm-hidden');
				} else {
					img.src = '';
					img.classList.add('hm-hidden');
				}
			}
		});
	});
});
