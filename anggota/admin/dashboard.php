<?php

session_start();

require_once "../config/database.php";


/* ==========================================
   CEK LOGIN ADMIN
========================================== */

if (
    !isset($_SESSION['login']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: ../login_anggota.php");
    exit;
}


/* ==========================================
   DATA ADMIN
========================================== */

$nama_admin = $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Admin';


/* ==========================================
   TOTAL ANGGOTA
========================================== */

$query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM anggota"
);

$data = mysqli_fetch_assoc($query);
$total_anggota = $data['total'] ?? 0;


/* ==========================================
   TOTAL BUKU
========================================== */

$query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM buku"
);

$data = mysqli_fetch_assoc($query);
$total_buku = $data['total'] ?? 0;


/* ==========================================
   BUKU TERSEDIA
========================================== */

$query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM buku
     WHERE status = 'Tersedia'"
);

$data = mysqli_fetch_assoc($query);
$total_tersedia = $data['total'] ?? 0;


/* ==========================================
   TOTAL TRANSAKSI
========================================== */

$query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM transaksi"
);

$data = mysqli_fetch_assoc($query);
$total_transaksi = $data['total'] ?? 0;


/* ==========================================
   TOTAL PEMINJAMAN
========================================== */

$query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM transaksi
     WHERE status_transaksi = 'peminjaman'"
);

$data = mysqli_fetch_assoc($query);
$total_peminjaman = $data['total'] ?? 0;


/* ==========================================
   TOTAL PENGEMBALIAN
========================================== */

$query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM transaksi
     WHERE status_transaksi = 'pengembalian'"
);

$data = mysqli_fetch_assoc($query);
$total_pengembalian = $data['total'] ?? 0;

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
        Dashboard Admin - Perpustakaan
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


        /* ==================================
           NAVBAR
        ================================== */

        .navbar {

            background: #2563eb;

            color: white;

            padding: 18px 40px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            box-shadow:
                0 3px 10px
                rgba(0,0,0,0.08);

        }


        .brand {

            font-size: 22px;

            font-weight: bold;

        }


        .navbar-right {

            display: flex;

            align-items: center;

            gap: 12px;

        }


        .admin-name {

            font-size: 14px;

            margin-right: 5px;

        }


        /* ==================================
           TOMBOL NAVBAR
        ================================== */

        .nav-btn {

            color: white;

            text-decoration: none;

            padding: 9px 15px;

            border-radius: 8px;

            font-size: 14px;

            font-weight: bold;

            transition: 0.2s;

        }


        .search-btn {

            background: #1d4ed8;

        }


        .search-btn:hover {

            background: #1e40af;

        }


        .logout {

            background: #dc2626;

        }


        .logout:hover {

            background: #b91c1c;

        }


        /* ==================================
           CONTAINER
        ================================== */

        .container {

            max-width: 1200px;

            margin: 35px auto;

            padding: 0 20px;

        }


        /* ==================================
           WELCOME
        ================================== */

        .welcome {

            background: white;

            border-radius: 16px;

            padding: 28px;

            margin-bottom: 25px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.07);

        }


        .welcome h1 {

            color: #1e3a8a;

            margin-bottom: 8px;

        }


        .welcome p {

            color: #6b7280;

        }


        .role {

            display: inline-block;

            margin-top: 15px;

            padding: 7px 13px;

            border-radius: 20px;

            background: #dbeafe;

            color: #1d4ed8;

            font-size: 13px;

            font-weight: bold;

        }


        /* ==================================
           STATISTIK
        ================================== */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 20px;

            margin-bottom: 35px;

        }


        .stat-card {

            background: white;

            border-radius: 15px;

            padding: 22px;

            display: flex;

            align-items: center;

            gap: 15px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.07);

            transition: 0.2s;

        }


        .stat-card:hover {

            transform: translateY(-4px);

        }


        .stat-icon {

            width: 58px;

            height: 58px;

            border-radius: 13px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 28px;

            background: #dbeafe;

        }


        .stat-card:nth-child(2)
        .stat-icon {

            background: #ede9fe;

        }


        .stat-card:nth-child(3)
        .stat-icon {

            background: #dcfce7;

        }


        .stat-card:nth-child(4)
        .stat-icon {

            background: #fef3c7;

        }


        .stat-info h2 {

            color: #1e3a8a;

            font-size: 26px;

            margin-bottom: 3px;

        }


        .stat-info p {

            color: #6b7280;

            font-size: 13px;

        }


        /* ==================================
           SECTION
        ================================== */

        .section-title {

            color: #1e3a8a;

            margin-bottom: 15px;

            font-size: 21px;

        }


        /* ==================================
           MENU
        ================================== */

        .menu-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

            margin-bottom: 35px;

        }


        .menu-card {

            background: white;

            border-radius: 15px;

            padding: 27px 20px;

            text-align: center;

            text-decoration: none;

            color: #333;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.07);

            transition: 0.2s;

        }


        .menu-card:hover {

            transform: translateY(-5px);

            box-shadow:
                0 8px 20px
                rgba(0,0,0,0.11);

        }


        .menu-icon {

            font-size: 43px;

            margin-bottom: 12px;

        }


        .menu-card h3 {

            color: #1e3a8a;

            font-size: 18px;

            margin-bottom: 7px;

        }


        .menu-card p {

            color: #777;

            font-size: 13px;

            line-height: 1.5;

        }


        /* ==================================
           SUMMARY
        ================================== */

        .summary {

            background: white;

            border-radius: 15px;

            padding: 25px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.07);

            margin-bottom: 30px;

        }


        .summary-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

        }


        .summary-box {

            border: 1px solid #eee;

            border-radius: 12px;

            padding: 18px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .summary-box span {

            color: #666;

            font-size: 14px;

        }


        .summary-number {

            font-size: 24px;

            font-weight: bold;

            color: #1e3a8a;

        }


        /* ==================================
           FOOTER
        ================================== */

        .footer {

            text-align: center;

            color: #777;

            font-size: 13px;

            padding: 20px 0 30px;

        }


        /* ==================================
           RESPONSIVE
        ================================== */

        @media (max-width: 1000px) {

            .stats {

                grid-template-columns:
                    repeat(2, 1fr);

            }


            .menu-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media (max-width: 700px) {

            .navbar {

                flex-direction: column;

                gap: 15px;

            }


            .navbar-right {

                flex-wrap: wrap;

                justify-content: center;

            }


            .stats {

                grid-template-columns: 1fr;

            }


            .menu-grid {

                grid-template-columns: 1fr;

            }


            .summary-grid {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>


<body>


<!-- ==================================
     NAVBAR
================================== -->

<nav class="navbar">


    <div class="brand">

        📚 Perpustakaan Digital

    </div>


    <div class="navbar-right">


        <!-- NAMA ADMIN -->

        <span class="admin-name">

            👑
            <?= htmlspecialchars($nama_admin); ?>

        </span>


        <!-- PENCARIAN -->

        <a
            href="pencarian.php"
            class="nav-btn search-btn"
        >

            🔎 Pencarian

        </a>


        <!-- LOGOUT -->

        <a
            href="logout.php"
            class="nav-btn logout"
            onclick="
                return confirm(
                    'Apakah Anda yakin ingin logout?'
                );
            "
        >

            🚪 Logout

        </a>


    </div>


</nav>



<div class="container">


    <!-- ==================================
         WELCOME
    ================================== -->

    <div class="welcome">


        <h1>

            Halo,
            <?= htmlspecialchars($nama_admin); ?>
            👋

        </h1>


        <p>

            Selamat datang di Dashboard Admin
            Perpustakaan Digital.

        </p>


        <span class="role">

            👑 ADMINISTRATOR

        </span>


    </div>



    <!-- ==================================
         STATISTIK
    ================================== -->

    <div class="stats">


        <div class="stat-card">

            <div class="stat-icon">

                👥

            </div>


            <div class="stat-info">

                <h2>

                    <?= $total_anggota; ?>

                </h2>


                <p>

                    Total Anggota

                </p>

            </div>

        </div>



        <div class="stat-card">

            <div class="stat-icon">

                📚

            </div>


            <div class="stat-info">

                <h2>

                    <?= $total_buku; ?>

                </h2>


                <p>

                    Total Buku

                </p>

            </div>

        </div>



        <div class="stat-card">

            <div class="stat-icon">

                📗

            </div>


            <div class="stat-info">

                <h2>

                    <?= $total_tersedia; ?>

                </h2>


                <p>

                    Buku Tersedia

                </p>

            </div>

        </div>



        <div class="stat-card">

            <div class="stat-icon">

                🔄

            </div>


            <div class="stat-info">

                <h2>

                    <?= $total_transaksi; ?>

                </h2>


                <p>

                    Total Transaksi

                </p>

            </div>

        </div>


    </div>



    <!-- ==================================
         MENU ADMIN
    ================================== -->

    <h2 class="section-title">

        ⚙️ Menu Administrasi

    </h2>


    <div class="menu-grid">


        <!-- ANGGOTA -->

        <a
            href="anggota/index.php"
            class="menu-card"
        >

            <div class="menu-icon">

                👥

            </div>


            <h3>

                Kelola Anggota

            </h3>


            <p>

                Tambah, edit, hapus,
                dan lihat data anggota.

            </p>

        </a>



        <!-- BUKU -->

        <a
            href="buku/index.php"
            class="menu-card"
        >

            <div class="menu-icon">

                📚

            </div>


            <h3>

                Kelola Buku

            </h3>


            <p>

                Tambah, edit, hapus,
                dan kelola koleksi buku.

            </p>

        </a>



        <!-- TRANSAKSI -->

        <a
            href="transaksi/index.php"
            class="menu-card"
        >

            <div class="menu-icon">

                🔄

            </div>


            <h3>

                Kelola Transaksi

            </h3>


            <p>

                Kelola peminjaman
                dan pengembalian buku.

            </p>

        </a>


    </div>



    <!-- ==================================
         RINGKASAN TRANSAKSI
    ================================== -->

    <div class="summary">


        <h2 class="section-title">

            📊 Ringkasan Transaksi

        </h2>


        <div class="summary-grid">


            <div class="summary-box">

                <span>

                    🔄 Semua Transaksi

                </span>


                <div class="summary-number">

                    <?= $total_transaksi; ?>

                </div>

            </div>



            <div class="summary-box">

                <span>

                    📖 Peminjaman

                </span>


                <div class="summary-number">

                    <?= $total_peminjaman; ?>

                </div>

            </div>



            <div class="summary-box">

                <span>

                    ✅ Pengembalian

                </span>


                <div class="summary-number">

                    <?= $total_pengembalian; ?>

                </div>

            </div>


        </div>


    </div>



    <!-- FOOTER -->

    <div class="footer">

        © 2026 Perpustakaan Digital

    </div>


</div>


</body>

</html>