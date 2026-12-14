<?php
/* koneksi.php - konfigurasi, koneksi database, konstanta, array, dan fungsi kustom */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');
mysqli_report(MYSQLI_REPORT_OFF);

/* Konstanta */
const NAMA_LAB = 'Laboratorium Komputer Jurusan Ilmu Komputer';
define('NAMA_APLIKASI', 'SIM-LAB');

/* Tipe data array */
$daftar_kategori     = ['Proyektor', 'Jaringan', 'Alat Ukur', 'Audio', 'Komputer'];
$daftar_kondisi      = ['Baik', 'Perlu Kalibrasi'];
$daftar_perlengkapan = ['Kabel Power', 'Tas/Case', 'Manual Book'];

/* Koneksi database */
$koneksi = mysqli_connect('localhost', 'root', '', 'db_uap_simlab');
if (!$koneksi) {
    die('Koneksi database gagal. Pastikan MySQL aktif dan database db_uap_simlab sudah diimpor.');
}
mysqli_set_charset($koneksi, 'utf8mb4');

/* Fungsi 1 - variable scope STATIC: nomor urut otomatis pada tabel */
function nomor_urut()
{
    static $nomor = 0;
    $nomor++;
    return $nomor;
}

/* Fungsi 2 - variable scope GLOBAL: mengambil array kategori dari luar fungsi */
function ambil_kategori()
{
    global $daftar_kategori;
    return $daftar_kategori;
}

/* Fungsi bantu */
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function wajib_login()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: auth.php');
        exit;
    }
}

function set_flash($pesan)
{
    $_SESSION['flash'] = $pesan;
}

function ambil_flash()
{
    $pesan = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $pesan;
}

function inisial($nama)
{
    $bagian = preg_split('/\s+/', trim($nama));
    $hasil  = '';
    foreach (array_slice($bagian, 0, 2) as $b) {
        $hasil .= strtoupper(substr($b, 0, 1));
    }
    return $hasil;
}

/* Ikon SVG inline */
function ikon($nama)
{
    $d = [
        'grid'  => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'list'  => '<path d="M8 6h13M8 12h13M8 18h13"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/>',
        'plus'  => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>',
        'user'  => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
        'out'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'info'  => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'box'   => '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
        'check' => '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'eye'   => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'flask' => '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3"/>',
    ];
    return '<svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d[$nama] . '</svg>';
}

function render_header($aktif = '')
{
    $menu = [
        'dashboard' => ['dashboard.php', 'Dashboard', 'grid'],
        'index'     => ['index.php', 'Data Peminjaman', 'list'],
        'tambah'    => ['tambah.php', 'Tambah', 'plus'],
    ];
    $nama = $_SESSION['nama'] ?? '';
    echo '<header class="site-header">';
    echo '<div class="header-kiri">';
    echo '<div class="pill pill-sapa"><span class="avatar">' . e(inisial($nama)) . '</span>';
    echo '<span class="sapa"><small>Selamat datang kembali</small><strong>Halo, ' . e($nama) . '</strong></span></div>';
    echo '<a class="pill pill-brand" href="dashboard.php"><img src="assets/logo-simlab.svg" alt="Logo SIM-LAB" width="30" height="30">';
    echo '<strong>' . e(NAMA_APLIKASI) . '</strong><span class="tag">Asisten</span></a>';
    echo '</div>';
    echo '<nav class="pill site-nav" aria-label="Menu utama"><ul>';
    foreach ($menu as $kunci => $m) {
        $kelas = ($kunci === $aktif) ? ' class="aktif"' : '';
        echo '<li><a' . $kelas . ' href="' . $m[0] . '">' . ikon($m[2]) . '<span>' . $m[1] . '</span></a></li>';
    }
    echo '</ul></nav>';
    echo '<div class="header-kanan"><span class="btn btn-gelap">' . ikon('user') . e($nama) . '</span>';
    echo '<a class="btn btn-garis-abu" href="logout.php">' . ikon('out') . 'Keluar</a></div>';
    echo '</header>';
}

function render_footer()
{
    echo '<footer class="site-footer"><p>&copy; ' . date('Y') . ' ' . e(NAMA_APLIKASI) . ' - ' . e(NAMA_LAB) . '.</p>';
    echo '<p><a href="https://www.unila.ac.id" target="_blank" rel="noopener">Universitas Lampung</a></p></footer>';
    echo '<script src="script.js"></script>';
}
