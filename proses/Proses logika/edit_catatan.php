
<?php
// =====================================
// 1. SESSION
// =====================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================
// 2. KONEKSI DATABASE
// =====================================
require_once __DIR__ . '/../../database/koneksi.php';

header('Content-Type: application/json; charset=utf-8');

// =====================================
// 3. FUNGSI RESPONS
// =====================================
function responseJSON($success, $message, $status = 200)
{
    http_response_code($status);

    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);

    exit;
}

// =====================================
// 4. CEK LOGIN
// =====================================
if (!isset($_SESSION['login'], $_SESSION['id'])) {
    responseJSON(false, 'Sesi login berakhir. Silakan login kembali.', 401);
}

$user_id = (int) $_SESSION['id'];

// =====================================
// 5. CEK REQUEST
// =====================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responseJSON(false, 'Request harus menggunakan POST.', 405);
}

// =====================================
// 6. AMBIL DATA
// =====================================
$id_cp = isset($_POST['id_cp'])
    ? (int) $_POST['id_cp']
    : 0;

$nama_barang = trim($_POST['nama_barang'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$jenis_barang = trim($_POST['jenis_barang'] ?? '');
$metode_pembayaran = trim($_POST['metode_pembayaran'] ?? '');
$catatan = trim($_POST['catatan'] ?? '');

// =====================================
// 7. VALIDASI
// =====================================
if (
    $id_cp <= 0 ||
    $nama_barang === '' ||
    $lokasi === '' ||
    $jenis_barang === '' ||
    $metode_pembayaran === ''
) {
    responseJSON(false, 'Lengkapi seluruh data wajib terlebih dahulu.', 422);
}

// =====================================
// 8. PROSES UPDATE
// =====================================
try {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $query = "
        UPDATE catatan_pengeluaran
        SET
            nama_barang = ?,
            lokasi = ?,
            jenis_barang = ?,
            metode_pembayaran = ?,
            catatan = ?
        WHERE
            id_cp = ?
            AND user_id = ?
    ";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssii",
        $nama_barang,
        $lokasi,
        $jenis_barang,
        $metode_pembayaran,
        $catatan,
        $id_cp,
        $user_id
    );

    mysqli_stmt_execute($stmt);

    $affectedRows = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);

    // =====================================
    // 9. CEK HASIL UPDATE
    // =====================================
    if ($affectedRows > 0) {

        responseJSON(true, 'Catatan berhasil diperbarui.');
    } else {

        // Bisa jadi datanya memang tidak berubah.
        $cek = mysqli_prepare($conn, "
            SELECT id_cp
            FROM catatan_pengeluaran
            WHERE id_cp = ? AND user_id = ?
            LIMIT 1
        ");

        mysqli_stmt_bind_param($cek, "ii", $id_cp, $user_id);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);
        $data = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($cek);

        if ($data) {
            responseJSON(true, 'Tidak ada perubahan data.');
        }

        responseJSON(false, 'Catatan tidak ditemukan atau bukan milik akun ini.', 404);
    }
} catch (Throwable $e) {

    error_log('EDIT CATATAN ERROR: ' . $e->getMessage());

    responseJSON(false, 'Terjadi kesalahan database. Periksa log PHP.', 500);
}
