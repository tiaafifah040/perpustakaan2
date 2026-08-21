<?php

session_start();

require_once "../config/database.php";

/* =========================
   CEK LOGIN ANGGOTA
========================= */

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {

    header("Location: ../login_anggota.php");

    exit;
}


/* =========================
   CEK ID ANGGOTA
========================= */

if (!isset($_SESSION['id_anggota'])) {

    echo "<script>

        alert('Data anggota tidak ditemukan. Silakan login kembali.');

        window.location.href='../login_anggota.php';

    </script>";

    exit;
}


$id_anggota = (int) $_SESSION['id_anggota'];


/* =========================
   PROSES PENGEMBALIAN
========================= */

if (isset($_GET['kembalikan'])) {

    $id_transaksi = (int) $_GET['kembalikan'];

    if ($id_transaksi <= 0) {

        echo "<script>

            alert('ID transaksi tidak valid.');

            window.location.href='kembalikan.php';

        </script>";

        exit;
    }


    /* =========================
       MULAI TRANSAKSI DATABASE
    ========================= */

    mysqli_begin_transaction($conn);


    try {

        /* =========================
           AMBIL DATA TRANSAKSI
        ========================= */

        $query_transaksi = mysqli_prepare(
            $conn,

            "SELECT
                id_transaksi,
                id_buku,
                status_transaksi
             FROM transaksi
             WHERE id_transaksi = ?
             AND id_anggota = ?
             AND status_transaksi = 'peminjaman'
             LIMIT 1
             FOR UPDATE"
        );


        mysqli_stmt_bind_param(
            $query_transaksi,
            "ii",
            $id_transaksi,
            $id_anggota
        );


        mysqli_stmt_execute($query_transaksi);


        $result_transaksi =
            mysqli_stmt_get_result($query_transaksi);


        $transaksi =
            mysqli_fetch_assoc($result_transaksi);


        mysqli_stmt_close($query_transaksi);


        /* =========================
           CEK TRANSAKSI
        ========================= */

        if (!$transaksi) {

            mysqli_rollback($conn);


            echo "<script>

                alert('Transaksi tidak ditemukan atau buku sudah dikembalikan.');

                window.location.href='kembalikan.php';

            </script>";

            exit;
        }


        $id_buku = (int) $transaksi['id_buku'];


        /* =========================
           UPDATE TRANSAKSI
        ========================= */

        $status_pengembalian = 'pengembalian';


        $query_update_transaksi = mysqli_prepare(
            $conn,

            "UPDATE transaksi

             SET
                tgl_kembali = NOW(),
                status_transaksi = ?

             WHERE id_transaksi = ?
             AND id_anggota = ?"
        );


        mysqli_stmt_bind_param(
            $query_update_transaksi,
            "sii",
            $status_pengembalian,
            $id_transaksi,
            $id_anggota
        );


        mysqli_stmt_execute(
            $query_update_transaksi
        );


        mysqli_stmt_close(
            $query_update_transaksi
        );


        /* =========================
           UPDATE STATUS BUKU
        ========================= */

        $status_buku = 'Tersedia';


        $query_update_buku = mysqli_prepare(
            $conn,

            "UPDATE buku

             SET status = ?

             WHERE id_buku = ?"
        );


        mysqli_stmt_bind_param(
            $query_update_buku,
            "si",
            $status_buku,
            $id_buku
        );


        mysqli_stmt_execute(
            $query_update_buku
        );


        mysqli_stmt_close(
            $query_update_buku
        );


        /* =========================
           SIMPAN PERUBAHAN
        ========================= */

        mysqli_commit($conn);


        /* =========================
           BERHASIL
        ========================= */

        echo "<script>

            alert('Buku berhasil dikembalikan!');

            window.location.href='kembalikan.php';

        </script>";

        exit;


    } catch (Throwable $e) {

        /* =========================
           BATALKAN PERUBAHAN
        ========================= */

        mysqli_rollback($conn);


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

        echo htmlspecialchars(
            $e->getMessage()
        );

        echo "</pre>";

        echo "<br>";

        echo "<a href='kembalikan.php'>

            ← Kembali

        </a>";

        echo "</div>";

        exit;
    }
}


/* =========================
   AMBIL BUKU YANG DIPINJAM
========================= */

$query = mysqli_prepare(
    $conn,

    "SELECT

        transaksi.id_transaksi,

        transaksi.id_buku,

        transaksi.tgl_pinjam,

        buku.judul_buku,

        buku.pengarang,

        buku.penerbit

     FROM transaksi

     INNER JOIN buku
        ON transaksi.id_buku = buku.id_buku

     WHERE transaksi.id_anggota = ?

     AND transaksi.status_transaksi = 'peminjaman'

     ORDER BY transaksi.tgl_pinjam DESC"
);


mysqli_stmt_bind_param(
    $query,
    "i",
    $id_anggota
);


mysqli_stmt_execute($query);


$result = mysqli_stmt_get_result($query);

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Buku Saya - Perpustakaan
    </title>


    <style>

        * {

            box-sizing: border-box;

            margin: 0;

            padding: 0;

        }


        body {

            font-family: Arial, sans-serif;

            background: #f4f7fb;

            color: #333;

        }


        /* =========================
           NAVBAR
        ========================= */

        .navbar {

            background: #2563eb;

            color: white;

            padding: 18px 40px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .navbar h2 {

            font-size: 22px;

        }


        .navbar a {

            color: white;

            text-decoration: none;

            margin-left: 20px;

        }


        .navbar a:hover {

            text-decoration: underline;

        }


        /* =========================
           CONTAINER
        ========================= */

        .container {

            max-width: 1100px;

            margin: 35px auto;

            padding: 0 20px;

        }


        /* =========================
           HEADER
        ========================= */

        .header {

            margin-bottom: 25px;

        }


        .header h1 {

            color: #1e3a8a;

            margin-bottom: 8px;

        }


        .header p {

            color: #666;

        }


        /* =========================
           CARD
        ========================= */

        .card {

            background: white;

            border-radius: 12px;

            padding: 20px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.08);

            overflow-x: auto;

        }


        /* =========================
           TABLE
        ========================= */

        table {

            width: 100%;

            border-collapse: collapse;

        }


        th {

            background: #2563eb;

            color: white;

            padding: 14px;

            text-align: left;

        }


        td {

            padding: 14px;

            border-bottom:
                1px solid #eee;

        }


        tr:hover {

            background: #f8fafc;

        }


        /* =========================
           BUTTON
        ========================= */

        .btn-kembalikan {

            display: inline-block;

            padding: 8px 14px;

            background: #16a34a;

            color: white;

            text-decoration: none;

            border-radius: 8px;

            font-size: 13px;

            font-weight: bold;

        }


        .btn-kembalikan:hover {

            background: #15803d;

        }


        /* =========================
           STATUS
        ========================= */

        .status {

            display: inline-block;

            padding: 6px 12px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: bold;

            background: #fef3c7;

            color: #92400e;

        }


        /* =========================
           KOSONG
        ========================= */

        .kosong {

            text-align: center;

            padding: 40px;

            color: #777;

        }


        /* =========================
           BUTTON KEMBALI
        ========================= */

        .btn-back {

            display: inline-block;

            margin-top: 20px;

            padding: 10px 18px;

            background: #64748b;

            color: white;

            text-decoration: none;

            border-radius: 8px;

        }


        .btn-back:hover {

            background: #475569;

        }

    </style>

</head>


<body>


<!-- =========================
     NAVBAR
========================= -->

<div class="navbar">

    <h2>
        📚 Perpustakaan Digital
    </h2>


    <div>

        <a href="dashboard.php">
            Dashboard
        </a>

        <a href="buku.php">
            Katalog Buku
        </a>

        <a href="kembalikan.php">
            Buku Saya
        </a>

        <a href="riwayat.php">
            Riwayat
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>


<!-- =========================
     CONTENT
========================= -->

<div class="container">


    <div class="header">

        <h1>
            🔄 Buku Saya
        </h1>

        <p>

            Berikut adalah buku yang
            sedang Anda pinjam.

        </p>

    </div>


    <div class="card">


        <table>


            <thead>

                <tr>

                    <th>
                        No
                    </th>

                    <th>
                        Judul Buku
                    </th>

                    <th>
                        Pengarang
                    </th>

                    <th>
                        Penerbit
                    </th>

                    <th>
                        Tanggal Pinjam
                    </th>

                    <th>
                        Status
                    </th>

                    <th>
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody>


            <?php if (
                mysqli_num_rows($result) > 0
            ): ?>


                <?php

                $no = 1;

                while (
                    $data =
                    mysqli_fetch_assoc($result)
                ):

                ?>


                    <tr>


                        <td>

                            <?= $no++; ?>

                        </td>


                        <td>

                            <strong>

                                <?= htmlspecialchars(
                                    $data['judul_buku']
                                ); ?>

                            </strong>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $data['pengarang']
                            ); ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $data['penerbit']
                            ); ?>

                        </td>


                        <td>

                            <?= date(
                                'd-m-Y H:i',
                                strtotime(
                                    $data['tgl_pinjam']
                                )
                            ); ?>

                        </td>


                        <td>

                            <span class="status">

                                📖 Sedang Dipinjam

                            </span>

                        </td>


                        <td>

                            <a
                                href="kembalikan.php?kembalikan=<?= $data['id_transaksi']; ?>"
                                class="btn-kembalikan"
                                onclick="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?');"
                            >

                                🔄 Kembalikan

                            </a>

                        </td>


                    </tr>


                <?php endwhile; ?>


            <?php else: ?>


                <tr>

                    <td
                        colspan="7"
                        class="kosong"
                    >

                        📚 Anda sedang tidak
                        meminjam buku.

                        <br><br>

                        <a href="buku.php">

                            Lihat Katalog Buku

                        </a>

                    </td>

                </tr>


            <?php endif; ?>


            </tbody>


        </table>


    </div>


    <a
        href="dashboard.php"
        class="btn-back"
    >

        ← Kembali ke Dashboard

    </a>


</div>


</body>

</html>