(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const esc = s => String(s || '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const cfg = window.tdMapConfig || {};
  const LBL = cfg.labels || {};
  const ORIGIN = cfg.origin || { lat: 30.4711, lng: -8.8778, label: 'Taroudant' };

  const CAT_COLORS = {
    patrimoine: '#a64e32', 'archeologie-histoire': '#8a5a9e',
    'culture-terroir': '#c0821f', 'culture-art': '#c0821f', 'marches-savoir-faire': '#b46b18',
    montagnes: '#3f5d7a', 'parcs-reserves': '#2f7d4f',
    'nature-lacs': '#1f7fa8', 'nature-oasis': '#2f8a63',
    'villages-vallees': '#5f7a4f', 'villages-villes': '#7a6a45'
  };
  const ICON_PATHS = {
    landmark: '<path d="M12 2.5 3 7.5v2h18v-2l-9-5zM4 11v8H2v2h20v-2h-2v-8h-2v8h-4v-8h-2v8H6v-8H4z"/>',
    mountain: '<path d="M3 20h18l-6.4-11-3.6 5.8-2.2-3.1L3 20zm11.2-6.6L17.6 18h-4.2l.8-4.6z"/>',
    droplet: '<path d="M12 2.7c3.3 4.2 6.4 7.6 6.4 11.5A6.4 6.4 0 0 1 12 20.6a6.4 6.4 0 0 1-6.4-6.4c0-3.9 3.1-7.3 6.4-11.5zm0 15.7a4.2 4.2 0 0 0 4.2-4.2c0-2.2-1.6-4.5-4.2-7.6-2.6 3.1-4.2 5.4-4.2 7.6A4.2 4.2 0 0 0 12 18.4z"/>',
    leaf: '<path d="M20.5 3.5C10.5 3.2 4 8.4 4 17.2c0 .9.1 1.9.4 2.8h2.1c-.3-.7-.4-1.5-.4-2.3 0-1.5.3-2.9.9-4.1C9.3 9.2 13.4 6.8 20.5 3.5zm-1.4 2.3c-5 2.9-8.4 5.6-10.2 9.8 3.4-3.4 7.3-5.6 12-7.3-1.4 6-4.5 9.9-9.7 10.9 6.5 1.2 11.3-4.2 11.3-11.2 0-.8-.1-1.5-.2-2.2h-3.2z"/>',
    star: '<path d="M12 2.2l2.9 6.4 7 .7-5.3 4.7 1.6 6.9L12 17.3l-6.2 3.6 1.6-6.9L2.1 9.3l7-.7L12 2.2z"/>',
    shop: '<path d="M7 7.5V6.5a5 5 0 0 1 10 0v1h3.2l-1 12.2H4.8L3.8 7.5H7zm2 0h6V6.5a3 3 0 0 0-6 0v1z"/>',
    home: '<path d="M12 3 2.5 11h3v9h5.2v-5.8h2.6V20h5.2v-9h3L12 3z"/>',
    bed: '<path d="M3 18V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v11M3 14h18M7 9.5h3a1.5 1.5 0 0 1 1.5 1.5V14H5.5v-3A1.5 1.5 0 0 1 7 9.5z"/>',
    bike: '<circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17l4-8h5l3 8M9 5h4M14 9l3-4h4"/>'
  };
  const ICON_KEYS = {
    'patrimoine': 'landmark', 'archeologie-histoire': 'landmark',
    'montagnes': 'mountain', 'parcs-reserves': 'mountain',
    'nature-lacs': 'droplet', 'nature-oasis': 'leaf',
    'culture-terroir': 'leaf', 'culture-art': 'star', 'marches-savoir-faire': 'shop',
    'villages-vallees': 'home', 'villages-villes': 'home',
    'hotel': 'bed', 'riad': 'home', 'maison-hotes': 'home', 'gite-rural': 'home',
    'auberge': 'bed', 'residence': 'home', 'refuge': 'home', 'ecolodge': 'leaf', 'camping': 'home',
    'aventure': 'mountain', 'sports': 'bike', 'famille': 'leaf', 'experiences-locales': 'shop', 'gastronomie': 'shop'
  };
  const TYPE_COLORS = { destination: '#a64e32', stay: '#2f7d4f', activity: '#c0821f' };
  const TYPE_LABELS = { destination: 'Destination', stay: 'Hébergement', activity: 'Activité' };
  const HERITAGE_CATS = ['patrimoine', 'archeologie-histoire', 'culture-terroir', 'culture-art', 'culture', 'marches-savoir-faire'];
  const NATURE_CATS = ['montagnes', 'parcs-reserves', 'nature-lacs', 'nature-oasis', 'nature', 'aventure', 'sports', 'famille', 'villages-vallees'];
  const colorFor = (slug, type) => (type && TYPE_COLORS[type]) || CAT_COLORS[slug] || '#a64e32';
  const iconKeyFor = slug => ICON_KEYS[slug] || 'star';
  function matchesType(d, type) {
    if (!type || type === 'all') return true;
    if (type === 'heritage') return d.type === 'destination' || d.type === 'activity' ? HERITAGE_CATS.includes(d.category_slug) : false;
    if (type === 'nature') return d.type === 'destination' || d.type === 'activity' ? NATURE_CATS.includes(d.category_slug) : false;
    if (type === 'services') return d.type === 'stay' || (d.type === 'activity' && !!d.provider);
    return d.type === type;
  }

  function fmtDuration(min) {
    min = parseInt(min, 10) || 0;
    if (!min) return '';
    if (min < 60) return min + ' min';
    return Math.floor(min / 60) + ' h ' + String(min % 60).padStart(2, '0');
  }
  function baseLayers() {
    return {
      plan: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
      }),
      sat: L.layerGroup([
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 18, attribution: 'Imagerie &copy; Esri, Maxar, Earthstar Geographics' }),
        L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', { maxZoom: 18, opacity: 0.9 })
      ]),
      relief: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
        maxZoom: 17,
        attribution: '&copy; OpenStreetMap, SRTM · Style &copy; OpenTopoMap (CC-BY-SA)'
      })
    };
  }
  function setupMap(el, opts) {
    const map = L.map(el, Object.assign({ zoomControl: true, attributionControl: true }, opts));
    const layers = baseLayers();
    layers.plan.addTo(map);
    addLayerSwitch(map, layers, 'plan');
    addFullscreen(map);
    return { map, layers };
  }
  function addLayerSwitch(map, layers, active) {
    const Ctl = L.Control.extend({
      options: { position: 'topright' },
      onAdd() {
        const div = L.DomUtil.create('div', 'td-layer-switch');
        div.setAttribute('role', 'group');
        div.setAttribute('aria-label', LBL.layers || 'Fond de carte');
        [['plan', LBL.plan || 'Plan'], ['sat', LBL.satellite || 'Satellite'], ['relief', LBL.relief || 'Relief']].forEach(([key, label]) => {
          const b = L.DomUtil.create('button', key === active ? 'is-active' : '', div);
          b.type = 'button';
          b.textContent = label;
          b.setAttribute('aria-pressed', key === active ? 'true' : 'false');
          L.DomEvent.disableClickPropagation(b);
          b.addEventListener('click', () => {
            Object.keys(layers).forEach(k => { if (map.hasLayer(layers[k])) map.removeLayer(layers[k]); });
            layers[key].addTo(map);
            div.querySelectorAll('button').forEach(x => { x.classList.remove('is-active'); x.setAttribute('aria-pressed', 'false'); });
            b.classList.add('is-active');
            b.setAttribute('aria-pressed', 'true');
          });
        });
        L.DomEvent.disableClickPropagation(div);
        L.DomEvent.disableScrollPropagation(div);
        return div;
      }
    });
    new Ctl().addTo(map);
  }
  function addFullscreen(map) {
    const Ctl = L.Control.extend({
      options: { position: 'topright' },
      onAdd() {
        const div = L.DomUtil.create('div', 'leaflet-bar td-map-btns');
        const b = L.DomUtil.create('button', 'td-map-btn', div);
        b.type = 'button';
        b.title = LBL.fullscreen || 'Plein écran';
        b.setAttribute('aria-label', LBL.fullscreen || 'Plein écran');
        b.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h6v2H6v4H4V4zm10 0h6v6h-2V6h-4V4zM4 14h2v4h4v2H4v-6zm14 0h2v6h-6v-2h4v-4z"/></svg>';
        L.DomEvent.disableClickPropagation(div);
        L.DomEvent.disableScrollPropagation(div);
        b.addEventListener('click', () => {
          const cont = map.getContainer();
          const target = cont.closest('.detail-map-shell') || cont.closest('.map-layout') || cont;
          const fsEl = document.fullscreenElement || document.webkitFullscreenElement;
          if (!fsEl) {
            const req = target.requestFullscreen || target.webkitRequestFullscreen;
            if (req) { try { req.call(target); } catch (e) { /* ignore */ } }
          } else if (document.exitFullscreen || document.webkitExitFullscreen) {
            (document.exitFullscreen || document.webkitExitFullscreen).call(document);
          }
        });
        document.addEventListener('fullscreenchange', () => setTimeout(() => map.invalidateSize(), 120));
        return div;
      }
    });
    new Ctl().addTo(map);
  }
  function addLocate(map) {
    const Ctl = L.Control.extend({
      options: { position: 'topright' },
      onAdd() {
        const div = L.DomUtil.create('div', 'leaflet-bar td-map-btns');
        const b = L.DomUtil.create('button', 'td-map-btn', div);
        b.type = 'button';
        b.title = LBL.locate || 'Ma position';
        b.setAttribute('aria-label', LBL.locate || 'Ma position');
        b.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8zm8.9 3A9 9 0 0 0 13 3.1V1h-2v2.1A9 9 0 0 0 3.1 11H1v2h2.1A9 9 0 0 0 11 20.9V23h2v-2.1a9 9 0 0 0 7.9-7.9H23v-2h-2.1zM12 19a7 7 0 1 1 0-14 7 7 0 0 1 0 14z"/></svg>';
        L.DomEvent.disableClickPropagation(div);
        b.addEventListener('click', () => {
          if (!navigator.geolocation) { b.classList.add('is-error'); return; }
          b.classList.add('is-loading');
          navigator.geolocation.getCurrentPosition(pos => {
            b.classList.remove('is-loading');
            const ll = [pos.coords.latitude, pos.coords.longitude];
            const g = L.layerGroup([
              L.circle(ll, { radius: Math.min(pos.coords.accuracy || 250, 4000), color: '#2563eb', weight: 1, fillColor: '#2563eb', fillOpacity: 0.08, interactive: false }),
              L.circleMarker(ll, { radius: 7, color: '#fff', weight: 3, fillColor: '#2563eb', fillOpacity: 1 })
            ]).addTo(map);
            g.bindPopup ? g.bindPopup('<strong>' + esc(LBL.locate || 'Ma position') + '</strong>') : null;
            map.setView(ll, 11);
            if (g.getLayers && g.getLayers()[1]) g.getLayers()[1].bindPopup('<strong>' + esc(LBL.locate || 'Ma position') + '</strong>').openPopup();
          }, () => { b.classList.remove('is-loading'); b.classList.add('is-error'); setTimeout(() => b.classList.remove('is-error'), 1800); });
        });
        return div;
      }
    });
    new Ctl().addTo(map);
  }
  function markerIcon(slug, type) {
    const color = colorFor(slug, type);
    const key = type === 'stay' ? 'bed' : (type === 'activity' ? 'bike' : iconKeyFor(slug));
    return L.divIcon({
      className: 'td-marker-wrap',
      html: '<span class="td-marker" style="--m:' + color + '"><svg viewBox="0 0 24 24" aria-hidden="true">' + (ICON_PATHS[key] || ICON_PATHS.star) + '</svg></span>',
      iconSize: [34, 42], iconAnchor: [17, 40], popupAnchor: [0, -36]
    });
  }
  function clusterGroup(small) {
    if (typeof L.markerClusterGroup !== 'function') return L.layerGroup();
    return L.markerClusterGroup({
      showCoverageOnHover: false, maxClusterRadius: small ? 42 : 50, spiderfyOnMaxZoom: true,
      iconCreateFunction: cluster => L.divIcon({
        className: 'td-cluster-wrap',
        html: '<span class="td-cluster">' + cluster.getChildCount() + '</span>',
        iconSize: [44, 44]
      })
    });
  }
  function fit(map, bounds, opts) {
    if (bounds && bounds.isValid()) map.fitBounds(bounds, Object.assign({ padding: [42, 42], maxZoom: 12 }, opts || {}));
  }
  async function loadBoundary(map) {
    if (!cfg.boundary) return null;
    try {
      const r = await fetch(cfg.boundary, { headers: { Accept: 'application/json' } });
      if (!r.ok) return null;
      const geo = await r.json();
      return L.geoJSON(geo, {
        style: { color: '#34483b', weight: 2, dashArray: '7 6', opacity: 0.85, fillColor: '#34483b', fillOpacity: 0.045 },
        interactive: false
      }).addTo(map);
    } catch (e) { return null; }
  }
  function popupHtml(d) {
    const typeLabel = TYPE_LABELS[d.type] || 'Destination';
    const meta = [typeLabel, d.category, d.location].filter(Boolean).map(esc).join(' · ');
    const route = d.route_distance_km ? '<span class="td-popup-km">' + esc(d.route_distance_km) + ' km · ' + esc(fmtDuration(d.route_duration_min)) + ' de Taroudant</span>' : '';
    const extra = [];
    if (d.type === 'stay' && d.phone) extra.push('<span class="td-popup-fact">☎ ' + esc(d.phone) + '</span>');
    if (d.type === 'activity' && d.duration) extra.push('<span class="td-popup-fact">◷ ' + esc(d.duration) + '</span>');
    if (d.verification && d.verification !== 'verified') extra.push('<span class="td-popup-fact">' + (d.verification === 'secondary' ? 'À recouper' : 'À confirmer') + '</span>');
    return '<div class="td-popup td-popup-' + esc(d.type || 'destination') + '">' +
      (d.image ? '<div class="td-popup-media"><img src="' + esc(d.image) + '" alt="" loading="lazy"></div>' : '') +
      '<div class="td-popup-body">' + (meta ? '<small class="td-popup-kicker">' + meta + '</small>' : '') +
      '<h3>' + esc(d.title) + '</h3>' +
      (d.excerpt ? '<p>' + esc(d.excerpt) + '</p>' : '') + route +
      (extra.length ? '<div class="td-popup-extra">' + extra.join('') + '</div>' : '') +
      '<div class="td-popup-actions"><a class="td-popup-btn" href="' + esc(d.url) + '">' + (d.type === 'destination' ? 'Découvrir' : 'Voir la fiche') + ' →</a>' +
      (d.route_url ? '<a class="td-popup-link" href="' + esc(d.route_url) + '" target="_blank" rel="noopener">Itinéraire ↗</a>' : '') +
      '</div></div></div>';
  }

  /* ── 1. Full tourism map ─────────────────────────────────────────── */
  function initTourismMap() {
    const el = $('#td-tourism-map');
    if (!el || !window.L) return;
    const { map } = setupMap(el, { scrollWheelZoom: false, center: [30.47, -8.88], zoom: 8, minZoom: 6 });
    addLocate(map);
    let cluster = clusterGroup(false);
    cluster.addTo(map);
    const markers = new Map();
    let items = [];
    let boundary = null;
    loadBoundary(map).then(layer => {
      if (layer && !items.length) fit(map, layer.getBounds(), { padding: [30, 30] });
      boundary = layer;
    });
    async function loadItems() {
      const status = $('#td-map-status');
      if (status) status.textContent = LBL.loading || 'Chargement…';
      try {
        const params = new URLSearchParams();
        const comm = $('#td-map-commune')?.value || '';
        const zone = $('#td-map-zone')?.value || '';
        const cat = $('#td-map-category')?.value || '';
        const type = $('#td-map-type')?.value || 'all';
        if (comm) params.set('commune', comm);
        if (zone) params.set('zone', zone);
        if (cat && ['all', 'destination', 'stay', 'activity'].includes(type)) params.set('category', cat);
        const url = cfg.endpoint + (params.toString() ? '?' + params.toString() : '');
        const r = await fetch(url, { headers: { Accept: 'application/json' } });
        if (!r.ok) throw new Error('Map request failed');
        items = await r.json();
        render();
      } catch (e) {
        if (status) status.textContent = LBL.error || 'Erreur de chargement';
      }
    }
    function render() {
      const query = ($('#td-map-search')?.value || '').toLocaleLowerCase();
      const type = $('#td-map-type')?.value || 'all';
      const cat = $('#td-map-category')?.value || '';
      const comm = $('#td-map-commune')?.value || '';
      const zone = $('#td-map-zone')?.value || '';
      const filtered = items.filter(d =>
        matchesType(d, type) &&
        (!query || `${d.title} ${d.excerpt} ${d.location} ${d.zone} ${d.category} ${d.commune}`.toLocaleLowerCase().includes(query)) &&
        (!cat || d.category_slug === cat) && (!comm || d.commune_slug === comm) && (!zone || d.zone_slug === zone));
      cluster.clearLayers();
      markers.clear();
      const list = $('#td-map-results');
      const carousel = $('#td-map-carousel');
      if (list) list.replaceChildren();
      if (carousel) carousel.replaceChildren();
      filtered.forEach(d => {
        const marker = L.marker([d.latitude, d.longitude], { icon: markerIcon(String(d.category_slug || '').toLowerCase(), d.type), title: d.title }).bindPopup(popupHtml(d), { maxWidth: 290, minWidth: 240 });
        markers.set(String(d.id), marker);
        marker.on('click', () => highlight(d.id));
        cluster.addLayer(marker);
        if (list) {
          const b = document.createElement('button');
          b.type = 'button'; b.className = 'map-result'; b.dataset.id = d.id;
          b.innerHTML = (d.image ? '<img class="map-result-thumb" src="' + esc(d.image) + '" alt="" loading="lazy">' : '<span class="map-result-thumb map-result-placeholder" aria-hidden="true">' + esc(String(d.title).charAt(0)) + '</span>') +
            '<span class="map-result-copy"><strong>' + esc(d.title) + '</strong><small>' + esc([TYPE_LABELS[d.type] || 'Destination', d.category, d.commune].filter(Boolean).join(' · ')) + '</small>' +
            (d.route_distance_km ? '<em>' + esc(d.route_distance_km) + ' km de Taroudant</em>' : '') + '</span>';
          b.addEventListener('click', () => selectDestination(d, marker));
          list.appendChild(b);
        }
        if (carousel) {
          const card = document.createElement('article');
          card.className = 'map-carousel-card'; card.dataset.id = d.id;
          card.innerHTML = (d.image ? '<img src="' + esc(d.image) + '" alt="" loading="lazy">' : '<div class="map-carousel-placeholder"><span>' + esc(String(d.title).split(' ').slice(0, 3).join(' ')) + '</span></div>') +
            '<div class="map-carousel-copy"><small>' + esc([TYPE_LABELS[d.type] || 'Destination', d.category || d.commune || d.zone].filter(Boolean).join(' · ')) + '</small><h4>' + esc(d.title) + '</h4><p>' + esc(d.excerpt) + '</p>' +
            '<div class="map-carousel-actions"><button type="button" class="map-carousel-select">Voir sur la carte</button><a href="' + esc(d.url) + '">Découvrir →</a></div></div>';
          card.querySelector('button').addEventListener('click', () => selectDestination(d, marker));
          carousel.appendChild(card);
        }
      });
      const status = $('#td-map-status');
      if (status) status.textContent = filtered.length ? filtered.length + ' résultat' + (filtered.length === 1 ? '' : 's') + ' affiché' + (filtered.length === 1 ? '' : 's') + '.' : (LBL.empty || 'Aucun résultat pour ces filtres.');
      if (filtered.length === 1) {
        const only = filtered[0];
        map.setView([only.latitude, only.longitude], 11, { animate: true });
        const m = markers.get(String(only.id));
        if (m) setTimeout(() => { if (cluster.zoomToShowLayer) cluster.zoomToShowLayer(m, () => m.openPopup()); else m.openPopup(); }, 250);
      } else if (filtered.length) {
        fit(map, L.featureGroup([...markers.values()]).getBounds(), { maxZoom: 10 });
      } else if (boundary) {
        fit(map, boundary.getBounds(), { padding: [30, 30] });
      }
    }
    function selectDestination(d, marker) {
      const target = typeof marker.getLatLng === 'function' ? marker.getLatLng() : L.latLng(d.latitude, d.longitude);
      highlight(d.id);
      const open = () => {
        if (marker._map) { marker.openPopup(); return; }
        if (cluster.zoomToShowLayer) cluster.zoomToShowLayer(marker, () => marker.openPopup());
        else { map.setView(target, 13, { animate: false }); marker.openPopup(); }
      };
      if (cluster.zoomToShowLayer) cluster.zoomToShowLayer(marker, () => { map.setView(target, Math.max(map.getZoom(), 12), { animate: false }); marker.openPopup(); });
      else map.setView(target, 13, { animate: false });
      setTimeout(open, 500);
    }
    function highlight(id) {
      document.querySelectorAll('.map-result,.map-carousel-card').forEach(x => x.classList.toggle('is-active', x.dataset.id === String(id)));
      const sid = CSS.escape(String(id));
      document.querySelector('.map-result[data-id="' + sid + '"]')?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
      document.querySelector('.map-carousel-card[data-id="' + sid + '"]')?.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
    }
    $('#td-map-search')?.addEventListener('input', render);
    ['category', 'commune', 'zone'].forEach(key => $('#td-map-' + key)?.addEventListener('change', render));
    $('#td-map-type')?.addEventListener('change', loadItems);
    $('#td-map-reset')?.addEventListener('click', () => {
      const s = $('#td-map-search'); if (s) s.value = '';
      ['type', 'category', 'commune', 'zone'].forEach(key => { const input = $('#td-map-' + key); if (input) input.value = key === 'type' ? 'all' : ''; });
      loadItems();
    });
    $('#td-map-view')?.addEventListener('click', e => {
      const layout = document.querySelector('.map-layout');
      const list = layout?.classList.toggle('is-list');
      e.currentTarget.setAttribute('aria-pressed', String(!!list));
      e.currentTarget.textContent = list ? 'Afficher la carte' : 'Afficher la liste';
      setTimeout(() => map.invalidateSize(), 80);
    });
    el.addEventListener('click', () => map.scrollWheelZoom.enable(), { once: true });
    el.addEventListener('mouseleave', () => map.scrollWheelZoom.disable());
    loadItems();
  }

  /* ── 2. Single destination route map ─────────────────────────────── */
  function initSingleMap() {
    const el = document.querySelector('.td-map[data-single-lat]');
    if (!el || !window.L) return;
    const lat = Number(el.dataset.singleLat);
    const lng = Number(el.dataset.singleLng);
    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
    const { map } = setupMap(el, { scrollWheelZoom: false, center: [lat, lng], zoom: 10, minZoom: 5 });
    let pts = [];
    try { pts = JSON.parse(el.dataset.routePoints || '[]'); } catch (e) { pts = []; }
    const bounds = L.latLngBounds([[lat, lng]]);
    if (Array.isArray(pts) && pts.length > 1) {
      const latlngs = pts.map(p => [p[1], p[0]]);
      const line = L.polyline(latlngs, { color: '#ffffff', weight: 9, opacity: 0.95, lineCap: 'round', lineJoin: 'round' }).addTo(map);
      const route = L.polyline(latlngs, { color: '#1a73e8', weight: 5, opacity: 0.95, lineCap: 'round', lineJoin: 'round', className: 'td-route-line' }).addTo(map);
      route.bringToFront();
      bounds.extend(line.getBounds());
      const originIcon = L.divIcon({
        className: 'td-origin-wrap',
        html: '<span class="td-origin-dot"></span><span class="td-origin-label">' + esc(ORIGIN.label || 'Taroudant') + '</span>',
        iconSize: [26, 26], iconAnchor: [13, 13], popupAnchor: [0, -10]
      });
      L.marker([ORIGIN.lat, ORIGIN.lng], { icon: originIcon, title: LBL.origin || 'Départ : Taroudant', zIndexOffset: 400 })
        .addTo(map)
        .bindPopup('<strong>' + esc(LBL.origin || 'Départ : Taroudant') + '</strong><br><small>Centre de Taroudant</small>');
      fit(map, bounds, { paddingTopLeft: [46, 56], paddingBottomRight: [46, 56] });
    } else {
      const ring = L.circle([lat, lng], { radius: 1500, color: '#a64e32', weight: 1.5, dashArray: '5 5', fillColor: '#a64e32', fillOpacity: 0.08, interactive: false }).addTo(map);
      map.fitBounds(ring.getBounds(), { padding: [40, 40] });
    }
    const cat = String(el.dataset.singleCategory || '').toLowerCase();
    const singleType = el.dataset.singleType || 'destination';
    const markerIconObj = L.divIcon({
      className: 'td-marker-wrap td-marker-dest',
      html: '<span class="td-marker" style="--m:' + colorFor(cat, singleType) + '"><svg viewBox="0 0 24 24" aria-hidden="true">' + (ICON_PATHS[singleType === 'stay' ? 'bed' : singleType === 'activity' ? 'bike' : iconKeyFor(cat)] || ICON_PATHS.star) + '</svg></span>',
      iconSize: [38, 46], iconAnchor: [19, 44], popupAnchor: [0, -40]
    });
    const title = el.dataset.singleTitle || (LBL.destination || 'Destination');
    L.marker([lat, lng], { icon: markerIconObj, title: title, zIndexOffset: 500 }).addTo(map)
      .bindPopup('<strong>' + esc(title) + '</strong><br><small>' + esc(el.dataset.singleCommune || 'Province de Taroudant') + '</small>', { closeButton: false });
    el.addEventListener('click', () => map.scrollWheelZoom.enable(), { once: true });
    el.addEventListener('mouseleave', () => map.scrollWheelZoom.disable());
  }

  /* ── 3. Homepage mini-map ────────────────────────────────────────── */
  function initHomeMap() {
    const el = document.querySelector('[data-home-map]');
    if (!el || !window.L) return;
    const { map } = setupMap(el, { scrollWheelZoom: false, center: [30.47, -8.88], zoom: 8, minZoom: 6, zoomControl: false });
    L.control.zoom({ position: 'topleft' }).addTo(map);
    const cluster = clusterGroup(true);
    cluster.addTo(map);
    let boundaryBounds = null;
    loadBoundary(map).then(layer => {
      if (layer) boundaryBounds = layer.getBounds();
      fit(map, boundaryBounds, { padding: [24, 24] });
    });
    fetch(cfg.endpoint, { headers: { Accept: 'application/json' } })
      .then(r => r.ok ? r.json() : Promise.reject())
      .then(items => {
        items.forEach(d => {
          const m = L.marker([d.latitude, d.longitude], { icon: markerIcon(String(d.category_slug || '').toLowerCase(), d.type), title: d.title }).bindPopup(popupHtml(d), { maxWidth: 280, minWidth: 230 });
          cluster.addLayer(m);
        });
        if (items.length && boundaryBounds) {
          const all = L.featureGroup(cluster.getLayers ? cluster.getLayers() : []).getBounds();
          if (all.isValid()) fit(map, boundaryBounds, { padding: [24, 24] });
        }
      })
      .catch(() => {});
    el.addEventListener('click', () => map.scrollWheelZoom.enable(), { once: true });
    el.addEventListener('mouseleave', () => map.scrollWheelZoom.disable());
  }

  document.addEventListener('DOMContentLoaded', () => {
    if (!window.L) return;
    initTourismMap();
    initSingleMap();
    initHomeMap();
  });
})();
