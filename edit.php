<?php
require 'koneksi.php';
wajib_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, 'SELECT * FROM peminjaman WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    set_flash('Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$error = '';
$v = $data;
$v['perlengkapan'] = ($data['perlengkapan'] !== '' && $data['perlengkapan'] !== null)
    ? array_map('trim', explode(',', $data['perlengkapan'])) : [];
$v['jam_pinjam'] = substr($data['jam_pinjam'], 0, 5);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v['kode_alat']      = trim($_POST['kode_alat'] ?? '');
    $v['nama_alat']      = trim($_POST['nama_alat'] ?? '');
    $v['kategori']       = $_POST['kategori'] ?? '';
    $v['jumlah']         = (int) ($_POST['jumlah'] ?? 0);
    $v['kondisi']        = $_POST['kondisi'] ?? '';
    $v['perlengkapan']   = array_values(array_intersect($daftar_perlengkapan, $_POST['perlengkapan'] ?? []));
    $v['tanggal_pinjam'] = $_POST['tanggal_pinjam'] ?? '';
    $v['jam_pinjam']     = $_POST['jam_pinjam'] ?? '';

    if ($v['kode_alat'] === '' || $v['nama_alat'] === '' || $v['tanggal_pinjam'] === '' || $v['jam_pinjam'] === '') {
        $error = 'Kode alat, nama alat, tanggal, dan jam wajib diisi.';
    } elseif (!in_array($v['kategori'], $daftar_kategori, true)) {
        $error = 'Pilih kategori perangkat.';
    } elseif (!in_array($v['kondisi'], $daftar_kondisi, true)) {
        $error = 'Pilih kondisi alat.';
    } elseif ($v['jumlah'] < 1) {
        $error = 'Jumlah minimal 1 unit.';
    } else {
        $perlengkapan = implode(', ', $v['perlengkapan']);
        $upd = mysqli_prepare($koneksi, 'UPDATE peminjaman SET kode_alat=?, nama_alat=?, kategori=?, jumlah=?, kondisi=?, perlengkapan=?, tanggal_pinjam=?, jam_pinjam=? WHERE id=?');
        mysqli_stmt_bind_param($upd, 'sssissssi', $v['kode_alat'], $v['nama_alat'], $v['kategori'], $v['jumlah'], $v['kondisi'], $perlengkapan, $v['tanggal_pinjam'], $v['jam_pinjam'], $id);
        if (mysqli_stmt_execute($upd)) {
            set_flash('Data peminjaman berhasil diperbarui.');
            header('Location: index.php');
            exit;
        }
        $error = 'Perubahan gagal disimpan, coba lagi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Peminjaman - SIM-LAB</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php render_header('index'); ?>

  <main class="container">
    <div class="page-head">
      <p class="eyebrow">Portal asisten laboratorium</p>
      <h1 id="judul-halaman">Edit peminjaman</h1>
      <p class="sub">Perbarui data alat, lalu simpan perubahan.</p>
    </div>
    <?php if ($error !== ''): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <section class="dua-kolom">
      <aside class="card ringkasan">
        <p class="ringkasan-judul">Ringkasan alat</p>
        <div class="ringkasan-gambar"><img src="assets/logo-simlab.svg" alt="Logo SIM-LAB" width="120" height="120"></div>
        <div class="chips">
          <span class="chip chip-biru" id="pv-kategori"><?= e($v['kategori'] !== '' ? $v['kategori'] : 'Kategori belum dipilih') ?></span>
          <span class="chip <?= $v['kondisi'] === 'Baik' ? 'chip-biru' : 'chip-merah' ?>" id="pv-kondisi"><?= e($v['kondisi']) ?></span>
        </div>
        <h2 id="pv-nama"><?= e($v['nama_alat'] !== '' ? $v['nama_alat'] : 'Nama alat') ?></h2>
        <p class="kode" id="pv-kode"><?= e($v['kode_alat'] !== '' ? $v['kode_alat'] : 'Kode alat') ?></p>
      </aside>

      <article class="card">
        <div class="form-kepala">
          <div>
            <h2>Formulir peminjaman</h2>
            <p class="sub">Semua kolom bertanda * wajib diisi dengan benar.</p>
          </div>
          <span class="chip chip-biru"><?= ikon('clock') ?>Petugas: <?= e($_SESSION['nama']) ?></span>
        </div>
        <form action="edit.php?id=<?= (int) $id ?>" method="POST">
          <input type="hidden" name="petugas" value="<?= e($_SESSION['nama']) ?>">
          <div class="form-grid">
            <fieldset>
              <legend>Data alat</legend>
              <label for="kode_alat" class="wajib">Kode alat</label>
              <input type="text" id="kode_alat" name="kode_alat" list="saran-kode" value="<?= e($v['kode_alat']) ?>" maxlength="20" required>
              <datalist id="saran-kode">
                <option value="LAB-PRJ-01"><option value="LAB-RTR-02"><option value="LAB-LAN-03">
                <option value="LAB-MLT-04"><option value="LAB-AUD-05"><option value="LAB-KOM-06">
              </datalist>

              <label for="nama_alat" class="wajib">Nama alat</label>
              <input type="text" id="nama_alat" name="nama_alat" value="<?= e($v['nama_alat']) ?>" maxlength="100" required>

              <label for="kategori" class="wajib">Kategori perangkat</label>
              <select id="kategori" name="kategori" required>
                <option value="">Pilih kategori</option>
                <?php foreach (ambil_kategori() as $kat): ?>
                  <option value="<?= e($kat) ?>" <?= $v['kategori'] === $kat ? 'selected' : '' ?>><?= e($kat) ?></option>
                <?php endforeach; ?>
              </select>

              <label for="jumlah" class="wajib">Jumlah unit</label>
              <input type="number" id="jumlah" name="jumlah" min="1" value="<?= (int) $v['jumlah'] ?>" required>
            </fieldset>

            <fieldset>
              <legend>Kondisi dan perlengkapan</legend>
              <p class="label-grup wajib">Kondisi alat</p>
              <div class="pilihan">
                <?php foreach ($daftar_kondisi as $k): ?>
                  <label><input type="radio" name="kondisi" value="<?= e($k) ?>" <?= $v['kondisi'] === $k ? 'checked' : '' ?> required> <?= e($k) ?></label>
                <?php endforeach; ?>
              </div>

              <p class="label-grup">Kelengkapan tambahan</p>
              <div class="pilihan">
                <?php foreach ($daftar_perlengkapan as $p): ?>
                  <label><input type="checkbox" name="perlengkapan[]" value="<?= e($p) ?>" <?= in_array($p, $v['perlengkapan'], true) ? 'checked' : '' ?>> <?= e($p) ?></label>
                <?php endforeach; ?>
              </div>

              <label for="tanggal_pinjam" class="wajib">Tanggal pinjam</label>
              <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= e($v['tanggal_pinjam']) ?>" required>

              <label for="jam_pinjam" class="wajib">Jam pinjam</label>
              <input type="time" id="jam_pinjam" name="jam_pinjam" value="<?= e($v['jam_pinjam']) ?>" required>
            </fieldset>
          </div>
          <div class="catatan"><?= ikon('info') ?><span>Peminjaman di luar jam operasional wajib izin Kepala Lab.</span></div>
          <div class="aksi-form">
            <button type="submit" class="btn btn-merah">Simpan perubahan</button>
            <a href="index.php" class="btn btn-garis">Batal</a>
          </div>
        </form>
      </article>
    </section>
  </main>

  <?php render_footer(); ?>
</body>
</html>
