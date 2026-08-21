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

    session_destroy();

    header("Location: ../login_anggota.php");
    exit;

}

$id_anggota = (int) $_SESSION['id_anggota'];


/* =========================
   AMBIL DATA ANGGOTA
========================= */

$query_anggota = mysqli_prepare(
    $conn,

    "SELECT
        nama_anggota,
        nisn,
        username,
        kelas
     FROM anggota
     WHERE id_anggota = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $query_anggota,
    "i",
    $id_anggota
);

mysqli_stmt_execute($query_anggota);

$result_anggota =
    mysqli_stmt_get_result($query_anggota);

$anggota =
    mysqli_fetch_assoc($result_anggota);

mysqli_stmt_close($query_anggota);


/* =========================
   CEK DATA ANGGOTA
========================= */

if (!$anggota) {

    session_destroy();

    header("Location: ../login_anggota.php");
    exit;

}


/* =========================
   TOTAL SEMUA BUKU
========================= */

$query_total_buku = mysqli_query(
    $conn,

    "SELECT COUNT(*) AS total
     FROM buku"
);

$data_total_buku =
    mysqli_fetch_assoc($query_total_buku);

$total_buku =
    (int) $data_total_buku['total'];


/* =========================
   BUKU SEDANG DIPINJAM
========================= */

$query_dipinjam = mysqli_prepare(
    $conn,

    "SELECT COUNT(*) AS total
     FROM transaksi
     WHERE id_anggota = ?
     AND status_transaksi = 'peminjaman'"
);

mysqli_stmt_bind_param(
    $query_dipinjam,
    "i",
    $id_anggota
);

mysqli_stmt_execute($query_dipinjam);

$result_dipinjam =
    mysqli_stmt_get_result($query_dipinjam);

$data_dipinjam =
    mysqli_fetch_assoc($result_dipinjam);

$total_dipinjam =
    (int) $data_dipinjam['total'];

mysqli_stmt_close($query_dipinjam);


/* =========================
   TOTAL SUDAH DIKEMBALIKAN
========================= */

$query_kembali = mysqli_prepare(
    $conn,

    "SELECT COUNT(*) AS total
     FROM transaksi
     WHERE id_anggota = ?
     AND status_transaksi = 'pengembalian'"
);

mysqli_stmt_bind_param(
    $query_kembali,
    "i",
    $id_anggota
);

mysqli_stmt_execute($query_kembali);

$result_kembali =
    mysqli_stmt_get_result($query_kembali);

$data_kembali =
    mysqli_fetch_assoc($result_kembali);

$total_kembali =
    (int) $data_kembali['total'];

mysqli_stmt_close($query_kembali);


/* =========================
   BUKU TERBARU
========================= */

$query_buku = mysqli_query(
    $conn,

    "SELECT
        id_buku,
        judul_buku,
        pengarang,
        tahun_terbit,
        status
     FROM buku
     ORDER BY id_buku DESC
     LIMIT 5"
);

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
        Dashboard Anggota - Perpustakaan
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


        .navbar-menu {

            display: flex;

            align-items: center;

            gap: 20px;

        }


        .navbar-menu a {

            color: white;

            text-decoration: none;

        }


        .navbar-menu a:hover {

            text-decoration: underline;

        }


        .logout {

            background: #dc2626;

            padding: 8px 14px;

            border-radius: 7px;

        }


        .logout:hover {

            background: #b91c1c;

            text-decoration: none !important;

        }


        /* =========================
           CONTAINER
        ========================= */

        .container {

            max-width: 1150px;

            margin: 35px auto;

            padding: 0 20px;

        }


        /* =========================
           WELCOME
        ========================= */

        .welcome {

            background: white;

            border-radius: 15px;

            padding: 25px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.08);

            margin-bottom: 25px;

        }


        .welcome h1 {

            color: #1e3a8a;

            margin-bottom: 8px;

        }


        .welcome p {

            color: #666;

        }


        .kelas {

            display: inline-block;

            margin-top: 12px;

            background: #dbeafe;

            color: #1e40af;

            padding: 7px 12px;

            border-radius: 20px;

            font-size: 14px;

            font-weight: bold;

        }


        /* =========================
           STATISTICS
        ========================= */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

            margin-bottom: 30px;

        }


        .stat-card {

            background: white;

            border-radius: 15px;

            padding: 22px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.08);

            display: flex;

            align-items: center;

            gap: 18px;

        }


        .stat-icon {

            width: 60px;

            height: 60px;

            border-radius: 12px;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 30px;

            background: #dbeafe;

        }


        .stat-card:nth-child(2)
        .stat-icon {

            background: #fef3c7;

        }


        .stat-card:nth-child(3)
        .stat-icon {

            background: #dcfce7;

        }


        .stat-info h3 {

            font-size: 28px;

            color: #1e3a8a;

        }


        .stat-info p {

            color: #777;

            font-size: 14px;

        }


        /* =========================
           MENU
        ========================= */

        .section-title {

            color: #1e3a8a;

            margin-bottom: 15px;

        }


        .menu-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 20px;

            margin-bottom: 30px;

        }


        .menu-card {

            background: white;

            border-radius: 15px;

            padding: 25px 15px;

            text-align: center;

            text-decoration: none;

            color: #333;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.08);

            transition: 0.2s;

        }


        .menu-card:hover {

            transform: translateY(-5px);

            box-shadow:
                0 8px 20px
                rgba(0,0,0,0.12);

        }


        .menu-icon {

            font-size: 40px;

            margin-bottom: 12px;

        }


        .menu-card h3 {

            margin-bottom: 7px;

            color: #1e3a8a;

            font-size: 17px;

        }


        .menu-card p {

            color: #777;

            font-size: 13px;

        }


        /* =========================
           BUKU TERBARU
        ========================= */

        .book-card {

            background: white;

            border-radius: 15px;

            padding: 20px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.08);

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 700px;

        }


        th {

            background: #2563eb;

            color: white;

            padding: 13px;

            text-align: left;

        }


        td {

            padding: 13px;

            border-bottom: 1px solid #eee;

        }


        tr:hover {

            background: #f8fafc;

        }


        .status {

            display: inline-block;

            padding: 6px 11px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

        }


        .tersedia {

            background: #dcfce7;

            color: #166534;

        }


        .tidak-tersedia {

            background: #fee2e2;

            color: #991b1b;

        }


        /* =========================
           FOOTER
        ========================= */

        .footer {

            text-align: center;

            color: #777;

            padding: 25px 0;

            font-size: 13px;

        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .stats {

                grid-template-columns:
                    repeat(2, 1fr);

            }


            .menu-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media (max-width: 600px) {

            .navbar {

                flex-direction: column;

                gap: 15px;

                padding: 15px 20px;

            }


            .navbar-menu {

                flex-wrap: wrap;

                justify-content: center;

                gap: 12px;

            }


            .stats {

                grid-template-columns: 1fr;

            }


            .menu-grid {

                grid-template-columns: 1fr;

            }


            .container {

                margin-top: 25px;

            }

        }

    </style>

</head>


<body>


<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar">


    <h2>

        📚 Perpustakaan Digital

    </h2>


    <div class="navbar-menu">


        <a href="dashboard.php">

            Dashboard

        </a>


        <a href="buku.php">

            Katalog Buku

        </a>


        <a href="riwayat.php">

            Riwayat

        </a>


        <a href="profil.php">

            Profil

        </a>


        <a
            href="logout.php"
            class="logout"
        >

            🚪 Logout

        </a>


    </div>


</nav>



<div class="container">


    <!-- =========================
         WELCOME
    ========================= -->

    <div class="welcome">


        <h1>

            Halo,

            <?= htmlspecialchars(
                $anggota['nama_anggota']
            ); ?>

            👋

        </h1>


        <p>

            Selamat datang di
            Dashboard Anggota
            Perpustakaan Digital.

        </p>


        <span class="kelas">

            🏫 Kelas:
            <?= htmlspecialchars(
                $anggota['kelas']
            ); ?>

        </span>


    </div>



    <!-- =========================
         STATISTIK
    ========================= -->

    <div class="stats">


        <!-- TOTAL BUKU -->

        <div class="stat-card">


            <div class="stat-icon">

                📚

            </div>


            <div class="stat-info">

                <h3>

                    <?= $total_buku; ?>

                </h3>

                <p>

                    Total Buku

                </p>

            </div>


        </div>



        <!-- SEDANG DIPINJAM -->

        <div class="stat-card">


            <div class="stat-icon">

                📖

            </div>


            <div class="stat-info">

                <h3>

                    <?= $total_dipinjam; ?>

                </h3>

                <p>

                    Sedang Dipinjam

                </p>

            </div>


        </div>



        <!-- SUDAH DIKEMBALIKAN -->

        <div class="stat-card">


            <div class="stat-icon">

                ✅

            </div>


            <div class="stat-info">

                <h3>

                    <?= $total_kembali; ?>

                </h3>

                <p>

                    Sudah Dikembalikan

                </p>

            </div>


        </div>


    </div>



    <!-- =========================
         MENU
    ========================= -->

    <h2 class="section-title">

        Menu Anggota

    </h2>


    <div class="menu-grid">


        <!-- KATALOG -->

        <a
            href="buku.php"
            class="menu-card"
        >

            <div class="menu-icon">

                📚

            </div>


            <h3>

                Katalog Buku

            </h3>


            <p>

                Cari dan lihat
                koleksi buku.

            </p>

        </a>



        <!-- BUKU SAYA -->

        <a
            href="kembalikan.php"
            class="menu-card"
        >

            <div class="menu-icon">

                📖

            </div>


            <h3>

                Buku Saya

            </h3>


            <p>

                Lihat buku yang
                sedang dipinjam.

            </p>

        </a>



        <!-- RIWAYAT -->

        <a
            href="riwayat.php"
            class="menu-card"
        >

            <div class="menu-icon">

                📋

            </div>


            <h3>

                Riwayat

            </h3>


            <p>

                Lihat riwayat
                peminjaman.

            </p>

        </a>



        <!-- PROFIL -->

        <a
            href="profil.php"
            class="menu-card"
        >

            <div class="menu-icon">

                👤

            </div>


            <h3>

                Profil Saya

            </h3>


            <p>

                Lihat informasi
                akun Anda.

            </p>

        </a>


    </div>



    <!-- =========================
         BUKU TERBARU
    ========================= -->

    <h2 class="section-title">

        📚 Buku Terbaru

    </h2>


    <div class="book-card">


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

                        Tahun

                    </th>

                    <th>

                        Status

                    </th>

                </tr>

            </thead>


            <tbody>


            <?php if (
                mysqli_num_rows($query_buku) > 0
            ): ?>


                <?php

                $no = 1;

                while (
                    $buku =
                    mysqli_fetch_assoc(
                        $query_buku
                    )
                ):

                ?>


                    <tr>


                        <td>

                            <?= $no++; ?>

                        </td>


                        <td>

                            <strong>

                                <?= htmlspecialchars(
                                    $buku['judul_buku']
                                ); ?>

                            </strong>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $buku['pengarang']
                            ); ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $buku['tahun_terbit']
                            ); ?>

                        </td>


                        <td>


                            <?php if (
                                $buku['status']
                                === 'Tersedia'
                            ): ?>


                                <span
                                    class="status tersedia"
                                >

                                    📗 Tersedia

                                </span>


                            <?php else: ?>


                                <span
                                    class="status tidak-tersedia"
                                >

                                    📕 Tidak Tersedia

                                </span>


                            <?php endif; ?>


                        </td>


                    </tr>


                <?php endwhile; ?>


            <?php else: ?>


                <tr>

                    <td
                        colspan="5"
                        style="
                            text-align:center;
                            padding:30px;
                            color:#777;
                        "
                    >

                        Belum ada data buku.

                    </td>

                </tr>


            <?php endif; ?>


            </tbody>


        </table>


    </div>


    <!-- =========================
         FOOTER
    ========================= -->

    <div class="footer">

        © 2026 Perpustakaan Digital

    </div>


</div>


</body>

</html>