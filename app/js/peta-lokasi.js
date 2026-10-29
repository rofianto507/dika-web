// Peta pemilih lokasi (Leaflet + OpenStreetMap), pengganti Mapbox.
// Dipakai di form mitra: membaca dan mengisi input #latitude dan #longitude.
// Penanda bisa digeser, atau klik peta untuk memindahkannya.
(function () {
	var elPeta = document.getElementById('map');
	var inLat = document.getElementById('latitude');
	var inLng = document.getElementById('longitude');
	if (!elPeta || !inLat || !inLng || typeof L === 'undefined') {
		return;
	}

	var LOKASI_BAWAAN = [-8.1724, 113.7]; // Jember, dipakai bila koordinat belum diisi
	var lat = parseFloat(inLat.value);
	var lng = parseFloat(inLng.value);
	var adaKoordinat = isFinite(lat) && isFinite(lng) && !(lat === 0 && lng === 0);
	var awal = adaKoordinat ? [lat, lng] : LOKASI_BAWAAN;

	function simpan(ll) {
		inLat.value = ll.lat.toFixed(7);
		inLng.value = ll.lng.toFixed(7);
	}

	var peta = L.map(elPeta).setView(awal, 15);
	L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
		// Server tile OSM menolak permintaan tanpa Referer ("Access blocked"), sedangkan situs ini
		// memakai Referrer-Policy same-origin. Untuk tile saja, kirim asal situs (tanpa path halaman).
		referrerPolicy: 'strict-origin-when-cross-origin',
		attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
	}).addTo(peta);

	var penanda = L.marker(awal, { draggable: true })
		.addTo(peta)
		.bindPopup('<b>Lokasi usaha</b><br>Geser penanda atau klik peta untuk memindahkan.');

	penanda.on('dragend', function () {
		simpan(penanda.getLatLng());
	});
	peta.on('click', function (e) {
		penanda.setLatLng(e.latlng);
		simpan(e.latlng);
	});

	if (!adaKoordinat) {
		simpan(L.latLng(awal));
	}
})();
