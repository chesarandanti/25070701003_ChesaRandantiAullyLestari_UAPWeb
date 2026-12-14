/* script.js - konfirmasi hapus, tampil/sembunyi password, ringkasan langsung pada form */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-konfirmasi]').forEach(function (el) {
    el.addEventListener('click', function (event) {
      if (!window.confirm(el.getAttribute('data-konfirmasi'))) {
        event.preventDefault();
      }
    });
  });

  document.querySelectorAll('[data-lihat-password]').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
      var input = document.getElementById(tombol.getAttribute('data-lihat-password'));
      input.type = (input.type === 'password') ? 'text' : 'password';
    });
  });

  function sambung(idInput, idTeks, cadangan) {
    var input = document.getElementById(idInput);
    var teks = document.getElementById(idTeks);
    if (!input || !teks) { return; }
    input.addEventListener('input', function () {
      teks.textContent = input.value.trim() || cadangan;
    });
  }
  sambung('nama_alat', 'pv-nama', 'Nama alat');
  sambung('kode_alat', 'pv-kode', 'Kode alat');

  var kategori = document.getElementById('kategori');
  var pvKategori = document.getElementById('pv-kategori');
  if (kategori && pvKategori) {
    kategori.addEventListener('change', function () {
      pvKategori.textContent = kategori.value || 'Kategori belum dipilih';
    });
  }
  var pvKondisi = document.getElementById('pv-kondisi');
  document.querySelectorAll('input[name="kondisi"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
      if (pvKondisi) {
        pvKondisi.textContent = radio.value;
        pvKondisi.className = 'chip ' + (radio.value === 'Baik' ? 'chip-biru' : 'chip-merah');
      }
    });
  });
});
