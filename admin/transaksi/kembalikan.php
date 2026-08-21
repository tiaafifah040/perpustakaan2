```php
<?php

session_start();

require_once "../../config/database.php";


/* =========================================
   CEK LOGIN ADMIN
========================================= */

if (!isset($_SESSION['id_admin'])) {

    header("Location: ../../login.php");
    exit;

}


/* =========================================
   AMBIL ID TRANSAKSI
========================================= */

$id_transaksi = (int) ($_GET['id'] ?? 0);


if ($id_transaksi <= 0) {

    echo "<script>
            alert('ID transaksi tidak valid!');
            window.location='index.php';
          </script>";

    exit;

}


/* =========================================
   AMBIL DATA TRANSAKSI
========================================= */

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        id_transaksi,
        id_buku,
        status_transaksi
     FROM transaksi
     WHERE id_transaksi = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id_transaksi
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$transaksi = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


/* =========================================
   CEK TRANSAKSI
========================================= */

if (!$transaksi) {

    echo "<script>
            alert('Transaksi tidak ditemukan!');
            window.location='index.php';
          </script>";

    exit;

}


/* =========================================
   CEK STATUS
========================================= */

if ($transaksi['status_transaksi'] !== 'peminjaman') {

    echo "<script>
            alert('Buku ini sudah dikembalikan!');
            window.location='index.php';
          </script>";

    exit;

}


$id_buku = (int) $transaksi['id_buku'];


/* =========================================
   MULAI TRANSAKSI DATABASE
========================================= */

mysqli_begin_transaction($conn);


try {

    /* =====================================
       1. UBAH STATUS TRANSAKSI
    ===================================== */

    $stmt1 = mysqli_prepare(
        $conn,
        "UPDATE transaksi
         SET
            status_transaksi = 'pengembalian',
            tgl_kembali = NOW()
         WHERE id_transaksi = ?"
    );

    mysqli_stmt_bind_param(
        $stmt1,
        "i",
        $id_transaksi
    );

    if (!mysqli_stmt_execute($stmt1)) {

        throw new Exception(
            "Gagal mengubah status transaksi."
        );

    }

    mysqli_stmt_close($stmt1);


    /* =====================================
       2. UBAH STATUS BUKU
    ===================================== */

    $stmt2 = mysqli_prepare(
        $conn,
        "UPDATE buku
         SET status = 'Tersedia'
         WHERE id_buku = ?"
    );

    mysqli_stmt_bind_param(
        $stmt2,
        "i",
        $id_buku
    );

    if (!mysqli_stmt_execute($stmt2)) {

        throw new Exception(
            "Gagal mengubah status buku."
        );

    }

    mysqli_stmt_close($stmt2);


    /* =====================================
       SIMPAN SEMUA PERUBAHAN
    ===================================== */

    mysqli_commit($conn);


    echo "<script>
            alert('Buku berhasil dikembalikan!');
            window.location='index.php';
          </script>";

    exit;


} catch (Exception $e) {

    /* Batalkan perubahan jika salah */

    mysqli_rollback($conn);


    echo "<script>
            alert('Pengembalian gagal: "
            . htmlspecialchars($e->getMessage())
            . "');
            window.location='index.php';
          </script>";

    exit;

}

?>
```

