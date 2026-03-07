(function () {
	'use strict';

	const AJAX_URL = window.emData?.ajaxUrl || '';
	console.log('AJAX_URL', AJAX_URL)
	console.log('window.emData', window.emData)
	const tbody = document.getElementById('em-tbody');
	const loadMoreBtn = document.getElementById('em-load-more');
	const spinner = document.getElementById('em-spinner');


	document.addEventListener('DOMContentLoaded', function () {
		loadMoreEvents();
	});

	function loadMoreEvents() {


		if (!loadMoreBtn) return;

		loadMoreBtn.addEventListener('click', function () {
			const offset = parseInt(loadMoreBtn.dataset.offset, 10);
			const perPage = parseInt(loadMoreBtn.dataset.perPage, 10);
			const nonce = loadMoreBtn.dataset.nonce;

			console.log('loadMoreBtn', nonce)
			loadMoreBtn.disabled = true;
			if (spinner) spinner.style.display = 'inline-block';

			fetch(AJAX_URL, {
				method: 'POST',
				headers: {'Content-Type': 'application/x-www-form-urlencoded'},
				body: new URLSearchParams({
					action: 'em_load_more',
					nonce: nonce,
					offset: offset,
					per_page: perPage,
				}).toString(),
			})
				.then(function (response) {

					if (!response.ok) throw new Error(response.status);
					console.log('response', response)
					return response.json();
				})
				.then(function (data) {


					if (!data.success) throw new Error(data.data?.message || 'Error');

					if (data.data.html && tbody) {
						tbody.insertAdjacentHTML('beforeend', data.data.html);
						sortTable();
					}

					loadMoreBtn.dataset.offset = data.data.offset;
					if (!data.data.has_more) loadMoreBtn.style.display = 'none';
				})
				.catch(function (error) {
					console.error('[events-manager]', error);
				})
				.finally(function () {
					loadMoreBtn.disabled = false;
					if (spinner) spinner.style.display = 'none';
				});
		});
	}

})();
