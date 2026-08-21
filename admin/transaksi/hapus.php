<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_transaksi = (int) $_GET['id'];

// Ambil data transaksi terlebih dahulu
$stmt = mysqli_prepare(
    $conn,
    "SELECT id_buku, status_transaksi
     FROM transaksi
     WHERE id_transaksi = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$transaksi = mysqli_fetch_assoc($result);

if (!$transaksi) {
    echo "<script>
            alert('Transaksi tidak ditemukan!');
            window.location='index.php';
          </script>";
    exit;
}

// Hapus transaksi
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM transaksi WHERE id_transaksi = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_transaksi);

if (mysqli_stmt_execute($stmt)) {

    /*
     * Kalau transaksi yang dihapus adalah peminjaman,
     * kembalikan status buku menjadi Tersedia.
     */
    if ($transaksi['status_transaksi'] === 'peminjaman') {

        $update_buku = mysqli_prepare(
            $conn,
            "UPDATE buku
             SET status = 'Tersedia'
             WHERE id_buku = ?"
        );

        mysqli_stmt_bind_param(
            $update_buku,
            "i",
            $transaksi['id_buku']
        );

        mysqli_stmt_execute($update_buku);
    }

    echo "<script>
            alert('Transaksi berhasil dihapus!');
            window.location='index.php';
          </script>";
    exit;

} else {

    echo "<script>
            alert('Transaksi gagal dihapus!');
            window.location='index.php';
          </script>";
    exit;
}
?>