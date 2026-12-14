<?php
require 'koneksi.php';
wajib_login();

$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM peminjaman WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    set_flash('Data peminjaman berhasil dihapus.');
}
header('Location: index.php');
exit;
