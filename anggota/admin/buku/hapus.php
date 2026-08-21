<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../login.php");
    exit;
}

// Cek ID buku
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_buku = (int) $_GET['id'];

// Hapus data buku
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM buku WHERE id_buku = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_buku);

if (mysqli_stmt_execute($stmt)) {

    echo "<script>
            alert('Buku berhasil dihapus!');
            window.location='index.php';
          </script>";
    exit;

} else {

    echo "<script>
            alert('Buku gagal dihapus!');
            window.location='index.php';
          </script>";
    exit;
}
?>