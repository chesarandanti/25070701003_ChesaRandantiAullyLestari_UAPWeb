<?php
require 'koneksi.php';
wajib_login();

$cari     = trim($_GET['cari'] ?? '');
$f_kat    = $_GET['kategori'] ?? '';
$f_kond   = $_GET['kondisi'] ?? '';

$sql    = 'SELECT * FROM peminjaman WHERE 1=1';
$tipe   = '';
$param  = [];

if ($cari !== '') {
    $sql   .= ' AND (kode_alat LIKE ? OR nama_alat LIKE ? OR kategori LIKE ?)';
    $like   = '%' . $cari . '%';
    $tipe  .= 'sss';
    array_push($param, $like, $like, $like);
}
/* Bonus: filter berdasarkan kategori dan kondisi (parameter GET) */
if ($f_kat !== '' && in_array($f_kat, $daftar_kategori, true)) {
    $sql   .= ' AND kategori = ?';
    $tipe  .= 's';
    $param[] = $f_kat;
}
if ($f_kond !== '' && in_array($f_kond, $daftar_kondisi, true)) {
    $sql   .= ' AND kondisi = ?';
    $tipe  .= 's';
    $param[] = $f_kond;
}
$sql .= ' ORDER BY id DESC';

$stmt = mysqli_prepare($koneksi, $sql);
if ($tipe !== '') {
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$flash = ambil_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Peminjaman - SIM-LAB</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php render_header('index'); ?>

  <main class="container">
    <div class="page-head">
      <p class="eyebrow">Portal asisten laboratorium</p>
      <h1 id="judul-halaman">Data peminjaman alat</h1>
      <p class="sub">Cari, saring, ubah, atau hapus catatan peminjaman alat praktikum.</p>
    </div>
    <section>
      <?php if ($flash !== ''): ?><div class="alert alert-sukses"><?= e($flash) ?></div><?php endif; ?>

      <article class="card">
        <form action="index.php" method="GET" class="form-cari">
          <fieldset>
            <legend>Cari dan saring data</legend>
            <div class="baris-cari">
              <input type="search" name="cari" placeholder="Cari kode, nama, atau kategori alat" value="<?= e($cari) ?>" aria-label="Kata kunci pencarian">
              <select name="kategori" aria-label="Filter kategori">
                <option value="">Semua kategori</option>
                <?php foreach (ambil_kategori() as $kat): ?>
                  <option value="<?= e($kat) ?>" <?= $f_kat === $kat ? 'selected' : '' ?>><?= e($kat) ?></option>
                <?php endforeach; ?>
              </select>
              <select name="kondisi" aria-label="Filter kondisi">
                <option value="">Semua kondisi</option>
                <?php foreach ($daftar_kondisi as $k): ?>
                  <option value="<?= e($k) ?>" <?= $f_kond === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn btn-biru">Terapkan</button>
              <a href="index.php" class="btn btn-garis">Reset</a>
            </div>
          </fieldset>
        </form>
      </article>

      <article class="card">
        <div class="judul-tabel">
          <h2>Daftar peminjaman</h2>
          <a class="btn btn-merah" href="tambah.php"><?= ikon('plus') ?>Tambah data</a>
        </div>
        <div class="tabel-wrap">
          <table class="tabel tabel-data">
            <thead>
              <tr>
                <th>No</th><th>Kode</th><th>Nama alat</th><th>Kategori</th><th>Jumlah</th>
                <th>Kondisi</th><th>Perlengkapan</th><th>Tanggal</th><th>Jam</th><th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
              <tr>
                <td><?= nomor_urut() ?></td>
                <td><?= e($row['kode_alat']) ?></td>
                <td><?= e($row['nama_alat']) ?></td>
                <td><?= e($row['kategori']) ?></td>
                <td><?= (int) $row['jumlah'] ?></td>
                <td><span class="<?= $row['kondisi'] === 'Baik' ? 'pill-baik' : 'pill-kalibrasi' ?>"><?= e($row['kondisi']) ?></span></td>
                <td><?= e($row['perlengkapan'] ?: '-') ?></td>
                <td><?= e(date('d/m/Y', strtotime($row['tanggal_pinjam']))) ?></td>
                <td><?= e(substr($row['jam_pinjam'], 0, 5)) ?></td>
                <td class="aksi">
                  <a class="btn btn-biru btn-kecil" href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
                  <a class="btn btn-merah btn-kecil" href="hapus.php?id=<?= (int) $row['id'] ?>" data-konfirmasi="Yakin ingin menghapus data <?= e($row['nama_alat']) ?>?">Hapus</a>
                </td>
              </tr>
              <?php endwhile; ?>
              <?php if (mysqli_num_rows($hasil) === 0): ?>
              <tr><td colspan="10" class="kosong">Belum ada data yang cocok. Coba ubah kata kunci atau catat peminjaman baru.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </article>
    </section>
  </main>

  <?php render_footer(); ?>
</body>
</html>
