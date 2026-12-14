<?php
require 'koneksi.php';
wajib_login();

function hitung($koneksi, $sql)
{
    $hasil = mysqli_query($koneksi, $sql);
    $baris = $hasil ? mysqli_fetch_row($hasil) : [0];
    return (int) ($baris[0] ?? 0);
}
$total_data   = hitung($koneksi, 'SELECT COUNT(*) FROM peminjaman');
$total_unit   = hitung($koneksi, 'SELECT COALESCE(SUM(jumlah),0) FROM peminjaman');
$total_baik   = hitung($koneksi, "SELECT COUNT(*) FROM peminjaman WHERE kondisi = 'Baik'");
$total_kalib  = hitung($koneksi, "SELECT COUNT(*) FROM peminjaman WHERE kondisi = 'Perlu Kalibrasi'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - SIM-LAB</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php render_header('dashboard'); ?>

  <main class="container">
    <div class="page-head">
      <p class="eyebrow">Portal asisten laboratorium</p>
      <h1 id="judul-halaman">Dashboard peminjaman</h1>
      <p class="sub"><?= e(NAMA_LAB) ?> mencatat setiap alat yang keluar dan kembali. Baca <a href="#tata-tertib">tata tertib peminjaman</a> sebelum mencatat data baru.</p>
    </div>

    <section class="hero card">
      <img src="assets/logo-simlab.svg" alt="Logo SIM-LAB" width="96" height="96">
      <div>
        <h2>Halo, <?= e($_SESSION['nama']) ?></h2>
        <p>Catat peminjaman baru atau cek alat yang masih perlu kalibrasi.</p>
        <a class="btn btn-merah" href="tambah.php"><?= ikon('plus') ?>Catat peminjaman</a>
        <a class="btn btn-garis" href="index.php">Lihat semua data</a>
      </div>
    </section>

    <section class="grid-stat" aria-label="Ringkasan peminjaman">
      <article class="card card-stat">
        <span class="badge badge-biru">Semua</span>
        <h3>Total peminjaman</h3>
        <p class="angka"><?= $total_data ?></p>
      </article>
      <article class="card card-stat">
        <span class="badge badge-biru">Unit</span>
        <h3>Total unit dipinjam</h3>
        <p class="angka"><?= $total_unit ?></p>
      </article>
      <article class="card card-stat">
        <span class="badge badge-hijau">Baik</span>
        <h3>Kondisi baik</h3>
        <p class="angka"><?= $total_baik ?></p>
      </article>
      <article class="card card-stat">
        <span class="badge badge-merah">Perhatian</span>
        <h3>Perlu kalibrasi</h3>
        <p class="angka"><?= $total_kalib ?></p>
      </article>
    </section>

    <section id="jadwal-piket">
      <article class="card">
        <h2>Jadwal piket asisten laboratorium</h2>
        <div class="tabel-wrap">
          <table class="tabel tabel-jadwal">
            <thead>
              <tr>
                <th rowspan="2">Hari</th>
                <th colspan="2">Jam Operasional</th>
                <th rowspan="2">Penanggung Jawab</th>
              </tr>
              <tr>
                <th>Sesi Pagi</th>
                <th>Sesi Siang</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Senin</td>
                <td rowspan="3">08:00 - 11:30 WIB</td>
                <td rowspan="3">13:00 - 16:00 WIB</td>
                <td rowspan="3">Asisten Divisi Jaringan</td>
              </tr>
              <tr><td>Selasa</td></tr>
              <tr><td>Rabu</td></tr>
              <tr>
                <td>Kamis</td>
                <td rowspan="2">08:00 - 11:00 WIB</td>
                <td rowspan="2">13:30 - 16:00 WIB</td>
                <td rowspan="2">Asisten Divisi Pemrograman</td>
              </tr>
              <tr><td>Jumat</td></tr>
            </tbody>
            <tfoot>
              <tr><td colspan="4">Catatan: Peminjaman di luar jam operasional wajib izin Kepala Lab.</td></tr>
            </tfoot>
          </table>
        </div>
      </article>
    </section>

    <section id="tata-tertib">
      <h2>Tata tertib dan kategori alat</h2>
      <aside class="info-box">
        <h3>Tata tertib peminjaman</h3>
        <ol class="daftar">
          <li>Peminjam wajib menunjukkan kartu mahasiswa.</li>
          <li>Alat dicek bersama asisten sebelum dibawa.</li>
          <li>Peminjaman hanya pada jam operasional lab.</li>
          <li>Kerusakan atau kehilangan menjadi tanggung jawab peminjam.</li>
          <li>Alat dikembalikan lengkap dengan perlengkapannya.</li>
        </ol>
      </aside>
      <aside class="info-box">
        <h3>Kategori alat</h3>
        <ul class="daftar">
          <?php foreach (ambil_kategori() as $kat): ?>
            <li><?= e($kat) ?></li>
          <?php endforeach; ?>
        </ul>
        <p><a href="https://www.unila.ac.id" target="_blank" rel="noopener">Situs Universitas Lampung</a></p>
      </aside>
      <div class="clear"></div>
    </section>
  </main>

  <?php render_footer(); ?>
</body>
</html>
