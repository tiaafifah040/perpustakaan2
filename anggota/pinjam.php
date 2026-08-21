<?php
session_start();

require_once "../config/database.php";

/* =========================
   TAMPILKAN ERROR
========================= */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


/* =========================
   CEK LOGIN
========================= */

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login_anggota.php");
    exit;
}


/* =========================
   CEK SESSION ANGGOTA
========================= */

if (!isset($_SESSION['id_anggota'])) {
    die("ID anggota tidak ditemukan di session.");
}

$id_anggota = (int) $_SESSION['id_anggota'];


/* =========================
   CEK ID BUKU
========================= */

$id_buku = isset($_GET['id_buku'])
    ? (int) $_GET['id_buku']
    : 0;

if ($id_buku <= 0) {
    die("ID buku tidak valid.");
}


/* =========================
   COBA PROSES PEMINJAMAN
========================= */

try {

    /* =========================
       CEK DATA BUKU
    ========================= */

    $query_buku = mysqli_prepare(
        $conn,
        "SELECT id_buku, judul_buku, status
         FROM buku
         WHERE id_buku = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param(
        $query_buku,
        "i",
        $id_buku
    );

    mysqli_stmt_execute($query_buku);

    $result_buku = mysqli_stmt_get_result($query_buku);

    $buku = mysqli_fetch_assoc($result_buku);

    mysqli_stmt_close($query_buku);


    /* =========================
       CEK BUKU ADA
    ========================= */

    if (!$buku) {
        die("Buku tidak ditemukan.");
    }


    /* =========================
       CEK STATUS BUKU
    ========================= */

    if ($buku['status'] !== 'Tersedia') {
        die("Buku sedang tidak tersedia.");
    }


    /* =========================
       MULAI TRANSAKSI DATABASE
    ========================= */

    mysqli_begin_transaction($conn);


    /* =========================
       INSERT TRANSAKSI
    ========================= */

    $status_transaksi = "peminjaman";

    $query_transaksi = mysqli_prepare(
        $conn,
        "INSERT INTO transaksi
        (
            id_anggota,
            id_buku,
            tgl_pinjam,
            tgl_kembali,
            status_transaksi
        )
        VALUES
        (
            ?,
            ?,
            NOW(),
            NULL,
            ?
        )"
    );

    mysqli_stmt_bind_param(
        $query_transaksi,
        "iis",
        $id_anggota,
        $id_buku,
        $status_transaksi
    );

    mysqli_stmt_execute($query_transaksi);

    mysqli_stmt_close($query_transaksi);


    /* =========================
       UPDATE STATUS BUKU
    ========================= */

    $status_buku = "Tidak Tersedia";

    $query_update = mysqli_prepare(
        $conn,
        "UPDATE buku
         SET status = ?
         WHERE id_buku = ?"
    );

    mysqli_stmt_bind_param(
        $query_update,
        "si",
        $status_buku,
        $id_buku
    );

    mysqli_stmt_execute($query_update);

    mysqli_stmt_close($query_update);


    /* =========================
       SIMPAN PERUBAHAN
    ========================= */

    mysqli_commit($conn);


    /* =========================
       BERHASIL
    ========================= */

    echo "
    <script>
        alert('Buku berhasil dipinjam!');
        window.location.href='riwayat.php';
    </script>
    ";

    exit;


} catch (Throwable $e) {

    /* =========================
       BATALKAN PERUBAHAN
    ========================= */

    if ($conn->errno === 0) {
        // Tidak melakukan apa-apa
    }

    try {
        mysqli_rollback($conn);
    } catch (Throwable $rollbackError) {
        // Abaikan error rollback
    }


    /* =========================
       TAMPILKAN ERROR ASLI
    ========================= */

    echo "<div style='
        font-family: Arial;
        max-width: 800px;
        margin: 50px auto;
        padding: 25px;
        background: #fee2e2;
        border: 1px solid #ef4444;
        border-radius: 10px;
        color: #991b1b;
    '>";

    echo "<h2>❌ Terjadi Error</h2>";

    echo "<p><strong>Pesan error:</strong></p>";

    echo "<pre style='
        background: white;
        padding: 15px;
        border-radius: 8px;
        overflow-x: auto;
    '>";

    echo htmlspecialchars($e->getMessage());

    echo "</pre>";

    echo "<p><strong>File:</strong> "
        . htmlspecialchars($e->getFile())
        . "</p>";

    echo "<p><strong>Baris:</strong> "
        . htmlspecialchars($e->getLine())
        . "</p>";

    echo "<br>";

    echo "<a href='buku.php'>
        ← Kembali ke Katalog
    </a>";

    echo "</div>";

    exit;
}
?>