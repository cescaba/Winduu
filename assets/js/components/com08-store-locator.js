document.addEventListener('DOMContentLoaded', function () {
  const openModalSelector = '.modal-plus-control.is-open, .com14-modal-solicitar-catalogo.is-open, .modal-prestaciones.is-open, .modal-testimonial.is-open, .com08-store-locator__compare-modal.is-open';

  function syncGlobalModalState() {
    const hasOpenModal = !!document.querySelector(openModalSelector);
    document.body.classList.toggle('has-site-modal-open', hasOpenModal);
    document.body.style.overflow = hasOpenModal ? 'hidden' : '';
  }

  document.querySelectorAll('.com08-store-locator').forEach(function (section) {
    const mapId = section.dataset.mapId;
    const mapEl = mapId ? document.getElementById(mapId) : null;
    if (!mapEl || typeof L === 'undefined') return;

    const stores = parseStores(section.dataset.stores);
    const officialIconUrl = section.dataset.iconOficial || '';
    const authorizedIconUrl = section.dataset.iconAutorizado || '';
    const leftPanel = section.querySelector('.com08-store-locator__left');
    const resultsHeader = section.querySelector('.com08-store-locator__results-header');
    const resultsTitle = section.querySelector('.com08-store-locator__results-title');
    const resultsCount = section.querySelector('.com08-store-locator__results-count');
    const resultsDiv = section.querySelector('.com08-store-locator__results');
    const backBtn = section.querySelector('.com08-store-locator__back');
    const input = section.querySelector('.com08-store-locator__input');
    const clearBtn = section.querySelector('.com08-store-locator__clear');
    const useLocBtns = section.querySelectorAll('.com08-store-locator__use-location');
    const compareBtn = section.querySelector('.com08-store-locator__results-compare');
    const compareModalId = compareBtn ? compareBtn.getAttribute('data-compare-modal-target') : '';
    const compareModal = compareModalId ? document.getElementById(compareModalId) : null;
    const compareModalTabs = compareModal ? compareModal.querySelectorAll('[data-compare-card-tab]') : [];
    const compareModalCards = compareModal ? compareModal.querySelectorAll('[data-compare-card]') : [];

    let map;
    let initialBounds = null;
    let cityMarkers = [];
    let storeMarkers = [];
    let searchMarkers = [];
    let userMarker = null;
    let activeMarker = null;
    let resultHoverMarker = null;
    let resultHoverRestoreMarker = null;
    const zoomThreshold = 10;

    initMap();
    bindUI();

    function initMap() {
      map = L.map(mapEl, { scrollWheelZoom: false });
      L.tileLayer(
        'https://cartodb-basemaps-a.global.ssl.fastly.net/light_all/{z}/{x}/{y}{r}.png',
        {
          attribution:
            'Map tiles by <a href="https://carto.com/">Carto</a>, <a href="http://openstreetmap.org">OpenStreetMap</a> contributors',
          subdomains: 'abcd',
          maxZoom: 19,
        }
      ).addTo(map);

      if (stores.length) {
        initialBounds = L.latLngBounds(stores.map((s) => [s.lat, s.lon]));
        map.fitBounds(initialBounds, { padding: [40, 40] });
      } else {
        initialBounds = L.latLngBounds([
          [38.009583497628064, -5.478711188327547],
          [43.67492208656733, 2.7515014615628473],
        ]);
        map.fitBounds(initialBounds);
      }

      displayCityMarkers();
      map.on('zoomend', handleZoom);
      map.on('click', function () {
        setActiveMarker(null);
      });
    }

    function bindUI() {
      if (input) {
        input.addEventListener('input', function () {
          toggleClear();
        });

        input.addEventListener('keydown', function (event) {
          if (event.key !== 'Enter') return;
          event.preventDefault();
          const q = input.value.trim();
          if (q.length > 2) searchStores(q);
          else resetSearch();
        });
      }

      if (clearBtn) {
        clearBtn.addEventListener('click', function () {
          if (!input) return;
          input.value = '';
          input.focus();
          resetSearch();
          toggleClear();
        });
      }

      if (useLocBtns && useLocBtns.length) {
        useLocBtns.forEach((btn) => {
          btn.addEventListener('click', function () {
            if (!navigator.geolocation) return;
            navigator.geolocation.getCurrentPosition(
              function (pos) {
                const { latitude, longitude } = pos.coords;
                const withDistance = stores
                  .map((s) => ({
                    ...s,
                    _distance: haversine(latitude, longitude, s.lat, s.lon),
                  }))
                  .sort((a, b) => a._distance - b._distance);

                const nearest = withDistance.slice(0, 5);
                displayResults(nearest, { fitBounds: false });

                if (userMarker) userMarker.remove();
                userMarker = L.circleMarker([latitude, longitude], {
                  radius: 6,
                  color: '#1d1c1b',
                  fillColor: '#b3ff03',
                  fillOpacity: 1,
                }).addTo(map);

                map.setView([latitude, longitude], 12);
              },
              function () {
                resetSearch();
              }
            );
          });
        });
      }

      if (backBtn) {
        backBtn.addEventListener('click', function () {
          if (input) input.value = '';
          resetSearch();
          toggleClear();
        });
      }

      if (compareBtn && compareModal) {
        compareBtn.addEventListener('click', function () {
          openCompareModal();
        });
      }

      if (compareModal) {
        compareModalTabs.forEach(function (tab) {
          tab.addEventListener('click', function () {
            setActiveCompareCard(this.getAttribute('data-compare-card-tab'));
          });
        });

        compareModal.querySelectorAll('[data-compare-modal-close]').forEach(function (element) {
          element.addEventListener('click', function () {
            closeCompareModal();
          });
        });

        document.addEventListener('keydown', function (event) {
          if (event.key === 'Escape' && compareModal.classList.contains('is-open')) {
            closeCompareModal();
          }
        });
      }
    }

    function openCompareModal() {
      if (!compareModal) return;
      setActiveCompareCard('official');
      compareModal.classList.add('is-open');
      compareModal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('has-com08-compare-modal-open');
      syncGlobalModalState();
    }

    function closeCompareModal() {
      if (!compareModal) return;
      compareModal.classList.remove('is-open');
      compareModal.setAttribute('aria-hidden', 'true');

      if (!document.querySelector('.com08-store-locator__compare-modal.is-open')) {
        document.body.classList.remove('has-com08-compare-modal-open');
      }
      syncGlobalModalState();
    }

    function setActiveCompareCard(cardName) {
      if (!compareModal) return;

      compareModalTabs.forEach(function (tab) {
        const isActive = tab.getAttribute('data-compare-card-tab') === cardName;
        tab.classList.toggle('is-active', isActive);
        tab.setAttribute('aria-pressed', isActive ? 'true' : 'false');
      });

      compareModalCards.forEach(function (card) {
        const isActive = card.getAttribute('data-compare-card') === cardName;
        card.classList.toggle('is-active', isActive);
      });
    }

    function displayCityMarkers() {
      activeMarker = null;
      clearMarkers(storeMarkers);
      clearMarkers(searchMarkers);
      clearMarkers(cityMarkers);

      const cityGroups = {};
      stores.forEach((s) => {
        if (!cityGroups[s.city]) {
          cityGroups[s.city] = { count: 0, lat: s.lat, lon: s.lon, stores: [] };
        }
        cityGroups[s.city].count++;
        cityGroups[s.city].stores.push(s);
      });

      Object.keys(cityGroups).forEach((city) => {
        const group = cityGroups[city];
        const customIcon = L.divIcon({
          className: 'custom-marker',
          html: `<div class="circle-marker">${group.count}</div>`,
          iconSize: [36, 36],
          iconAnchor: [18, 18],
        });
        const marker = L.marker([group.lat, group.lon], { icon: customIcon }).addTo(map);
        marker.on('click', () => {
          setActiveMarker(marker);
          displayResults(group.stores);
          displayStoreMarkers(group.stores);
          if (group.stores.length === 1) {
            map.setView([group.stores[0].lat, group.stores[0].lon], 15);
          } else {
            map.fitBounds(group.stores.map((s) => [s.lat, s.lon]), { padding: [40, 40] });
          }
        });
        cityMarkers.push(marker);
      });

      setActiveMarker(null);
    }

    function displayStoreMarkers(list) {
      activeMarker = null;
      clearResultHoverState();
      clearMarkers(cityMarkers);
      clearMarkers(searchMarkers);
      clearMarkers(storeMarkers);
      list.forEach((s) => {
        const markerOptions = {};
        const storeIcon = getStoreIcon(s);
        if (storeIcon) {
          markerOptions.icon = storeIcon;
        }
        const marker = L.marker([s.lat, s.lon], markerOptions).addTo(map);
        marker.__storeKey = getStoreKey(s);
        marker.on('click', () => {
          setActiveMarker(marker);
        });
        storeMarkers.push(marker);
      });

      setActiveMarker(null);
    }

    function displaySearchMarkers(list) {
      activeMarker = null;
      clearResultHoverState();
      clearMarkers(cityMarkers);
      clearMarkers(storeMarkers);
      clearMarkers(searchMarkers);
      list.forEach((s) => {
        const markerOptions = {};
        const storeIcon = getStoreIcon(s);
        if (storeIcon) {
          markerOptions.icon = storeIcon;
        }
        const marker = L.marker([s.lat, s.lon], markerOptions).addTo(map);
        marker.__storeKey = getStoreKey(s);
        marker.on('click', () => {
          setActiveMarker(marker);
        });
        searchMarkers.push(marker);
      });

      setActiveMarker(null);
    }

    function clearMarkers(arr) {
      arr.forEach((m) => m.remove());
      arr.length = 0;
    }

    function setActiveMarker(marker) {
      activeMarker = marker;
      const visibleMarkers = [...cityMarkers, ...storeMarkers, ...searchMarkers];

      visibleMarkers.forEach((item) => {
        const element = item.getElement();
        if (!element) return;

        if (!activeMarker || item === activeMarker) {
          element.classList.remove('is-dimmed');
          return;
        }

        element.classList.add('is-dimmed');
      });
    }

    function getStoreIcon(store) {
      const iconUrl = getStoreIconUrl(store);

      if (!iconUrl) return null;

      return L.icon({
        iconUrl,
        iconSize: [36, 36],
        iconAnchor: [18, 18],
        popupAnchor: [0, -18],
      });
    }

    function getStoreIconUrl(store) {
      const storeType = (store?.distribuidora || '').toString().trim().toLowerCase();

      if (storeType === 'oficiales') {
        return officialIconUrl;
      }

      if (storeType === 'autorizados') {
        return authorizedIconUrl;
      }

      return '';
    }

    function handleZoom() {
      const z = map.getZoom();
      if (z > zoomThreshold) displayStoreMarkers(stores);
      else displayCityMarkers();
      clearMarkers(searchMarkers);
      clearResultHoverState();
    }

    function setResultsHeader(list) {
      if (!leftPanel) return;
      if (list.length > 0) {
        leftPanel.classList.add('has-results');
        const cities = [...new Set(list.map((r) => r.city))];
        resultsTitle.textContent = cities.length === 1 ? `${cities[0]}, España` : 'España';
        resultsCount.textContent = `Resultados (${list.length})`;
      } else {
        leftPanel.classList.remove('has-results');
        resultsTitle.textContent = '';
        resultsCount.textContent = '';
      }
    }

    function displayResults(list, options = { fitBounds: true }) {
      if (!resultsDiv) return;
      resultsDiv.innerHTML = '';
      setResultsHeader(list);

      if (list.length === 0) {
        displayCityMarkers();
        return;
      }

      list.forEach((store) => {
        const el = document.createElement('div');
        el.className = 'com08-store-locator__result';
        const distanceText = store.distance || store._distance ? `${Math.round(store.distance || store._distance)} km` : '';
        const storeIconUrl = getStoreIconUrl(store);
        const isOfficialStore = (store.distribuidora || '').toString().trim().toLowerCase() === 'oficiales';
        const storeUrl = isOfficialStore && store.link ? store.link : '';
        const addressMarkup = storeUrl
          ? `<a class="com08-store-locator__result-link" href="${storeUrl}">
            <span class="com08-store-locator__result-name">${store.address}</span>
          </a>`
          : `<span class="com08-store-locator__result-name">${store.address}</span>`;
        const postalCodeMarkup = storeUrl
          ? `<a class="com08-store-locator__result-link" href="${storeUrl}">
            <span class="com08-store-locator__result-address">${store.postal_code}</span>
          </a>`
          : `<span class="com08-store-locator__result-address">${store.postal_code}</span>`;
        const countryMarkup = storeUrl
          ? `<a class="com08-store-locator__result-link" href="${storeUrl}">
            <span class="com08-store-locator__result-address">España</span>
          </a>`
          : `<span class="com08-store-locator__result-address">España</span>`;
        const arrowMarkup = storeUrl
          ? `<a class="com08-store-locator__result-more" href="${storeUrl}"><span aria-hidden="true"><svg class="icon-arrow-right" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M1.58594 6.41797H18.2526"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
        stroke-linejoin="round"/>
  <path d="M12.5859 0.750652L18.2526 6.41732L12.5859 12.084"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
        stroke-linejoin="round"/>
</svg>
</span></a>`
          : '';
        el.innerHTML = `
          ${storeIconUrl ? `<img class="com08-store-locator__result-icon" src="${storeIconUrl}" alt="" aria-hidden="true">` : ''}
          <span class="com08-store-locator__result-city">${store.name}</span><br>
          ${addressMarkup}<br>
          ${postalCodeMarkup}<br>
          ${countryMarkup}<br>
          ${distanceText ? `<span class="com08-store-locator__result-distance">${distanceText}</span><br>` : ''}
          ${arrowMarkup}
        `;
        el.addEventListener('mouseenter', function () {
          setHoveredResultMarker(store);
        });
        el.addEventListener('mouseleave', function () {
          clearResultHoverState();
        });
        el.addEventListener('focusin', function () {
          setHoveredResultMarker(store);
        });
        el.addEventListener('focusout', function () {
          clearResultHoverState();
        });
        el.addEventListener('click', function () {
          map.setView([store.lat, store.lon], 15);
        });
        resultsDiv.appendChild(el);
      });

      if (options.fitBounds !== false) {
        if (list.length === 1) {
          map.setView([list[0].lat, list[0].lon], 15);
        } else {
          map.fitBounds(list.map((s) => [s.lat, s.lon]), { padding: [40, 40] });
        }
      }
      displaySearchMarkers(list);
    }

    function searchStores(query) {
      const q = query.toLowerCase();
      const filtered = stores.filter((s) => {
        return (
          (s.city && s.city.toLowerCase().includes(q)) ||
          (s.postal_code && s.postal_code.toString() === query) ||
          (s.address && s.address.toLowerCase().includes(q)) ||
          (s.name && s.name.toLowerCase().includes(q))
        );
      });
      displayResults(filtered);
    }

    function resetSearch() {
      if (resultsDiv) resultsDiv.innerHTML = '';
      setResultsHeader([]);
      clearResultHoverState();
      activeMarker = null;
      displayCityMarkers();
      if (userMarker) {
        userMarker.remove();
        userMarker = null;
      }
      if (initialBounds) {
        map.fitBounds(initialBounds, { padding: [40, 40] });
      }
    }

    function toggleClear() {
      if (!clearBtn || !input) return;
      clearBtn.style.display = input.value ? 'block' : 'none';
    }

    function getStoreKey(store) {
      return [store.link || '', store.name || '', store.lat || '', store.lon || ''].join('|');
    }

    function findMarkerForStore(store) {
      const storeKey = getStoreKey(store);
      return [...storeMarkers, ...searchMarkers].find(function (marker) {
        return marker.__storeKey === storeKey;
      }) || null;
    }

    function setHoveredResultMarker(store) {
      const marker = findMarkerForStore(store);
      if (!marker) return;

      if (!resultHoverMarker) {
        resultHoverRestoreMarker = activeMarker;
      }

      resultHoverMarker = marker;
      setActiveMarker(marker);
    }

    function clearResultHoverState() {
      if (!resultHoverMarker && !resultHoverRestoreMarker) return;

      const markerToRestore = resultHoverRestoreMarker && map.hasLayer(resultHoverRestoreMarker)
        ? resultHoverRestoreMarker
        : null;

      resultHoverMarker = null;
      resultHoverRestoreMarker = null;
      setActiveMarker(markerToRestore);
    }
  });
});

function parseStores(raw) {
  try {
    const data = JSON.parse(raw || '[]');
    return Array.isArray(data) ? data : [];
  } catch (e) {
    return [];
  }
}

function haversine(lat1, lon1, lat2, lon2) {
  const toRad = (v) => (v * Math.PI) / 180;
  const R = 6371;
  const dLat = toRad(lat2 - lat1);
  const dLon = toRad(lon2 - lon1);
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
      Math.sin(dLon / 2) * Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return R * c;
}
