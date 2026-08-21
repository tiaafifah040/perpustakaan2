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

$id_anggota = (int) $_GET['id'];

// Hapus anggota
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM anggota WHERE id_anggota = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_anggota);

if (mysqli_stmt_execute($stmt)) {

    echo "<script>
            alert('Anggota berhasil dihapus!');
            window.location='index.php';
          </script>";
    exit;

} else {

    echo "<script>
            alert('Anggota gagal dihapus!');
            window.location='index.php';
          </script>";
    exit;
}
?>