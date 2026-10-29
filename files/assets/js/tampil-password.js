/*
 * Ikon mata (tampilkan/sembunyikan) otomatis untuk semua kolom <input type="password">.
 * Tidak membungkus input (agar selector floating-label di halaman login tetap jalan):
 * tombol diletakkan absolut di dalam elemen induk input, lalu diposisikan mengikuti input.
 */
(function () {
	'use strict';

	var UKURAN = 32;
	var MATA = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
	var MATA_CORET = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

	function pasang(input) {
		if (input.getAttribute('data-tampil-password') === '1') {
			return;
		}
		input.setAttribute('data-tampil-password', '1');

		var induk = input.parentNode;
		if (window.getComputedStyle(induk).position === 'static') {
			induk.style.position = 'relative';
		}
		input.style.paddingRight = (UKURAN + 12) + 'px';

		var tombol = document.createElement('button');
		tombol.type = 'button';
		tombol.className = 'tombol-tampil-password';
		tombol.setAttribute('aria-label', 'Tampilkan password');
		tombol.setAttribute('aria-pressed', 'false');
		tombol.title = 'Tampilkan password';
		tombol.innerHTML = MATA;
		tombol.style.cssText = 'position:absolute;width:' + UKURAN + 'px;height:' + UKURAN + 'px;padding:0;margin:0;' +
			'border:0;background:transparent;color:#6c757d;cursor:pointer;display:flex;align-items:center;justify-content:center;' +
			'z-index:5;line-height:1;';
		induk.appendChild(tombol);

		function posisi() {
			var tinggi = input.offsetHeight;
			if (tinggi > 0) {
				// diukur dari kotak input (bukan dari tepi induk yang bisa punya padding kolom)
				tombol.style.top = (input.offsetTop + (tinggi - UKURAN) / 2) + 'px';
				tombol.style.left = (input.offsetLeft + input.offsetWidth - UKURAN - 6) + 'px';
			}
		}
		posisi();
		// input di modal tersembunyi baru punya ukuran saat tampil, dan ukuran bisa berubah saat layar diputar
		if (window.ResizeObserver) {
			new ResizeObserver(posisi).observe(input);
		}
		window.addEventListener('resize', posisi);

		tombol.addEventListener('click', function () {
			var tampil = input.type === 'password';
			input.type = tampil ? 'text' : 'password';
			tombol.innerHTML = tampil ? MATA_CORET : MATA;
			tombol.setAttribute('aria-pressed', tampil ? 'true' : 'false');
			var label = tampil ? 'Sembunyikan password' : 'Tampilkan password';
			tombol.setAttribute('aria-label', label);
			tombol.title = label;
			input.focus();
		});
		// jangan biarkan password terlihat bila form dikirim lalu halaman dimuat ulang dari cache
		if (input.form) {
			input.form.addEventListener('submit', function () {
				input.type = 'password';
			});
		}
	}

	function mulai() {
		var daftar = document.querySelectorAll('input[type="password"]');
		for (var i = 0; i < daftar.length; i++) {
			pasang(daftar[i]);
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', mulai);
	} else {
		mulai();
	}
})();
