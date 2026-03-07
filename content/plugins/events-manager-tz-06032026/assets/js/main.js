(function () {
	'use strict';

	const AJAX_URL = window.emData?.ajaxUrl || '';

	const $defaultColor = '#4361ee';
	const $activeColor = '#e63946';

	let ymapInstance = null;
	let placemarksMap = {};   // { postId: { placemark, coords:[lat,lng] } }
	let activeId = null;
	let sortCol = 'date';
	let sortDir = 'asc';

	const mapSticky = document.getElementById('em-map-sticky');
	const tbody = document.getElementById('em-tbody');
	const loadMoreBtn = document.getElementById('em-load-more');
	const spinner = document.getElementById('em-spinner');

	/**
	 * entry point
	 */
	document.addEventListener('DOMContentLoaded', function () {
		/**
		 * run main listeners
		 */
		tableClicksHandler();
		tableSorting();
		loadMoreEvents();

		// keep map at the top
		if (typeof ymaps === 'undefined') {
			if (mapSticky) mapSticky.style.display = 'none';
			return;
		}

		// init map
		ymaps.ready(initMap);
	});

	/**
	 * Yandex map initialization
	 */
	function initMap() {
		ymapInstance = new ymaps.Map('em-ymap', {
			center: [55.7522, 37.6156],
			zoom: 10,
			controls: [],
		}, {
			suppressMapOpenBlock: true,
			suppressObsoleteBrowserNotifier: true,
		});

		ymapInstance.controls.add('zoomControl', {position: {right: 10, top: 10}});

		// disable scroll over the map
		ymapInstance.behaviors.disable('scrollZoom');

		// set markers to the map
		addMarkersFromDOM(getRowsFromDOM());
		fitBounds();
	}

	/**
	 * getting coords from table rows "data" attributes
	 * @return {{id: number, title, place, lat: number, lng: number}[]|*[]}
	 */
	function getRowsFromDOM() {
		if (!tbody) return [];
		return Array.from(tbody.querySelectorAll('.em-row')).map(function (row) {
			return {
				id: parseInt(row.dataset.id, 10),
				title: row.dataset.title || '',
				place: row.dataset.place || '',
				lat: parseFloat(row.dataset.lat),
				lng: parseFloat(row.dataset.lng),
			};
		});
	}

	/**
	 * Add markers { id, title, place, lat, lng }
	 * */
	function addMarkersFromDOM(list) {
		list.forEach(function (ev) {
			// skip if already added marker of have no coords
			if (placemarksMap[ev.id]) return;
			if (isNaN(ev.lat) || isNaN(ev.lng)) return;

			createPlacemark(ev, [ev.lat, ev.lng]);
		});
	}

	function createPlacemark(ev, coords) {
		const pm = new ymaps.Placemark(coords, {
			hintContent: ev.title,
			balloonContent: `<strong>${esc(ev.title)}</strong>${ev.place} ? <br>📍 ${esc(ev.place)} : ''`,
		}, {
			preset: 'islands#icon',
			iconColor: $defaultColor,
		});

		pm.events.add('click', function () {
			setActive(ev.id, 'map');
		});
		ymapInstance.geoObjects.add(pm);
		placemarksMap[ev.id] = {placemark: pm, coords: coords};
	}

	/**
	 * map positioning
	 */
	function fitBounds() {
		const ids = Object.keys(placemarksMap);
		if (!ids.length || !ymapInstance) return;

		if (ids.length === 1) {
			ymapInstance.setCenter(placemarksMap[ids[0]].coords, 13);
			return;
		}

		let minLat = 90, maxLat = -90;
		let minLng = 180, maxLng = -180;

		ids.forEach(function (id) {
			const [lat, lng] = placemarksMap[id].coords;

			minLat = Math.min(minLat, lat);
			maxLat = Math.max(maxLat, lat);
			minLng = Math.min(minLng, lng);
			maxLng = Math.max(maxLng, lng);
		});

		ymapInstance.setBounds(
			[[minLat, minLng], [maxLat, maxLng]],
			{checkZoomRange: true, zoomMargin: 60}
		).catch(function () {
			ymapInstance.setCenter(
				[(minLat + maxLat) / 2, (minLng + maxLng) / 2], 10
			);
		});
	}

	/**
	 * Synchronise map`s marker and row activation
	 * @param id
	 * @param source
	 */
	function setActive(id, source) {
		if (activeId !== null) deactivate(activeId);
		activeId = id;

		const row = tbody && tbody.querySelector('[data-id="' + id + '"]');
		if (row) {
			row.classList.add('em-row--active');
			if (source === 'map') row.scrollIntoView({behavior: 'smooth', block: 'nearest'});
		}

		if (placemarksMap[id]) {
			placemarksMap[id].placemark.options.set('iconColor', $activeColor);
			if (source === 'list' && ymapInstance) {
				ymapInstance.setCenter(placemarksMap[id].coords, 14, {duration: 350});
			}
		}
	}

	/**
	 * Synchronise map`s marker and row deactivate
	 * @param id
	 */
	function deactivate(id) {
		const row = tbody && tbody.querySelector(`[data-id="${id}"]`);
		if (row) row.classList.remove('em-row--active');
		if (placemarksMap[id]) {
			placemarksMap[id].placemark.options.set('iconColor', $defaultColor);
		}
		activeId = null;
	}

	/**
	 * Rows action handler
	 */
	function tableClicksHandler() {
		if (!tbody) return;

		tbody.addEventListener('click', function (e) {
			const row = e.target.closest('.em-row');
			if (!row) return;
			const id = parseInt(row.dataset.id, 10);
			if (id === activeId) {
				deactivate(id);
			} else {
				setActive(id, 'list');
			}
		});

		tbody.addEventListener('keydown', function (e) {
			if (e.key !== 'Enter' && e.key !== ' ') return;
			const row = e.target.closest('.em-row');
			if (!row) return;
			e.preventDefault();
			setActive(parseInt(row.dataset.id, 10), 'list');
		});
	}

	/**
	 * Sorting region
	 */
	function tableSorting() {
		document.querySelectorAll('.em-th-sortable').forEach(function (th) {
			th.addEventListener('click', function () {
				const col = th.dataset.col;
				if (col === sortCol) {
					sortDir = sortDir === 'asc' ? 'desc' : 'asc';
				} else {
					sortCol = col;
					sortDir = 'asc';
				}
				updateSortUI();
				sortTable();
			});
		});
		updateSortUI();
	}

	function updateSortUI() {
		document.querySelectorAll('.em-th-sortable').forEach(function (th) {
			if (th.dataset.col === sortCol) {
				th.dataset.dir = sortDir;
				th.setAttribute('aria-sort', sortDir === 'asc' ? 'ascending' : 'descending');
			} else {
				th.dataset.dir = '';
				th.setAttribute('aria-sort', 'none');
			}
		});
	}

	function sortTable() {
		if (!tbody) return;
		const rows = Array.from(tbody.querySelectorAll('.em-row'));
		rows.sort(function (a, b) {
			const va = (a.dataset[sortCol] || '').toLowerCase();
			const vb = (b.dataset[sortCol] || '').toLowerCase();
			const c = va < vb ? -1 : va > vb ? 1 : 0;
			return sortDir === 'asc' ? c : -c;
		});
		rows.forEach(function (r) {
			tbody.appendChild(r);
		});
	}

	/**
	 * Load more
	 */
	function loadMoreEvents() {
		if (!loadMoreBtn) return;

		loadMoreBtn.addEventListener('click', function () {
			const offset = parseInt(loadMoreBtn.dataset.offset, 10) || 0;
			const perPage = parseInt(loadMoreBtn.dataset.perPage, 10) || 3;
			const nonce = loadMoreBtn.dataset.nonce || '';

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
				.then(function (r) {
					if (!r.ok) throw new Error(r.status);
					return r.json();
				})
				.then(function (data) {
					if (!data.success) throw new Error(data.data?.message || 'Error');

					if (data.data.html && tbody) {
						tbody.insertAdjacentHTML('beforeend', data.data.html);
						sortTable();
					}

					if (ymapInstance && data.data.events && data.data.events.length) {
						addMarkersFromDOM(data.data.events);
						fitBounds();
					}

					loadMoreBtn.dataset.offset = data.data.offset;
					if (!data.data.has_more) loadMoreBtn.style.display = 'none';
				})
				.catch(function (error) {
					console.error('[Events-manager]', error);
				})
				.finally(function () {
					loadMoreBtn.disabled = false;
					if (spinner) spinner.style.display = 'none';
				});
		});
	}

	function esc(s) {
		return String(s)
			.replace(/&/g, '&amp;').replace(/</g, '&lt;')
			.replace(/>/g, '&gt;').replace(/"/g, '&quot;');
	}

})();
