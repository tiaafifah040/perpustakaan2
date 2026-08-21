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
   AMBIL INPUT PENCARIAN
========================= */

$keyword = trim($_GET['keyword'] ?? '');

$status_filter = $_GET['status'] ?? '';


/* =========================
   QUERY DASAR
========================= */

$sql = "SELECT
            id_buku,
            judul_buku,
            pengarang,
            penerbit,
            tahun_terbit,
            status
        FROM buku
        WHERE 1=1";


/* =========================
   PENCARIAN
========================= */

if ($keyword !== '') {

    $keyword_sql = mysqli_real_escape_string(
        $conn,
        $keyword
    );

    $sql .= " AND (
        judul_buku LIKE '%$keyword_sql%'
        OR pengarang LIKE '%$keyword_sql%'
        OR penerbit LIKE '%$keyword_sql%'
        OR tahun_terbit LIKE '%$keyword_sql%'
    )";
}


/* =========================
   FILTER STATUS
========================= */

if (
    $status_filter === 'Tersedia'
    || $status_filter === 'Tidak Tersedia'
) {

    $status_sql = mysqli_real_escape_string(
        $conn,
        $status_filter
    );

    $sql .= " AND status = '$status_sql'";
}


/* =========================
   URUTKAN
========================= */

$sql .= " ORDER BY id_buku DESC";


/* =========================
   JALANKAN QUERY
========================= */

$query = mysqli_query($conn, $sql);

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
        Katalog Buku - Perpustakaan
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

            max-width: 1150px;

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
           SEARCH CARD
        ========================= */

        .search-card {

            background: white;

            padding: 20px;

            border-radius: 12px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.08);

            margin-bottom: 25px;

        }


        .search-form {

            display: flex;

            gap: 10px;

            flex-wrap: wrap;

        }


        .search-input {

            flex: 1;

            min-width: 250px;

            padding: 12px 15px;

            border: 1px solid #ddd;

            border-radius: 8px;

            font-size: 15px;

            outline: none;

        }


        .search-input:focus {

            border-color: #2563eb;

        }


        .filter-select {

            padding: 12px 15px;

            border: 1px solid #ddd;

            border-radius: 8px;

            font-size: 15px;

            background: white;

            cursor: pointer;

        }


        .btn-cari {

            padding: 12px 20px;

            border: none;

            border-radius: 8px;

            background: #2563eb;

            color: white;

            font-size: 15px;

            cursor: pointer;

        }


        .btn-cari:hover {

            background: #1d4ed8;

        }


        .btn-reset {

            padding: 12px 20px;

            border-radius: 8px;

            background: #64748b;

            color: white;

            text-decoration: none;

            font-size: 15px;

            display: inline-block;

        }


        .btn-reset:hover {

            background: #475569;

        }


        /* =========================
           CARD TABLE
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


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 900px;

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
           STATUS
        ========================= */

        .status {

            display: inline-block;

            padding: 6px 12px;

            border-radius: 20px;

            font-size: 13px;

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
           BUTTON PINJAM
        ========================= */

        .btn-pinjam {

            display: inline-block;

            padding: 8px 14px;

            background: #16a34a;

            color: white;

            text-decoration: none;

            border-radius: 8px;

            font-size: 13px;

            font-weight: bold;

        }


        .btn-pinjam:hover {

            background: #15803d;

        }


        .btn-disabled {

            display: inline-block;

            padding: 8px 14px;

            background: #cbd5e1;

            color: #64748b;

            border-radius: 8px;

            font-size: 13px;

            font-weight: bold;

        }


        /* =========================
           HASIL KOSONG
        ========================= */

        .kosong {

            text-align: center;

            padding: 40px;

            color: #777;

        }


        /* =========================
           BUTTON KEMBALI
        ========================= */

        .btn-kembali {

            display: inline-block;

            margin-top: 20px;

            padding: 10px 18px;

            background: #64748b;

            color: white;

            text-decoration: none;

            border-radius: 8px;

        }


        .btn-kembali:hover {

            background: #475569;

        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 768px) {

            .navbar {

                padding: 15px 20px;

                flex-direction: column;

                gap: 10px;

            }


            .navbar a {

                margin-left: 8px;

            }


            .search-form {

                flex-direction: column;

            }


            .search-input {

                width: 100%;

            }


            .filter-select {

                width: 100%;

            }


            .btn-cari,

            .btn-reset {

                width: 100%;

                text-align: center;

            }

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


    <!-- HEADER -->

    <div class="header">

        <h1>
            📚 Katalog Buku
        </h1>

        <p>
            Cari buku berdasarkan judul,
            pengarang, penerbit, atau tahun terbit.
        </p>

    </div>


    <!-- =========================
         SEARCH & FILTER
    ========================= -->

    <div class="search-card">

        <form
            method="GET"
            action="buku.php"
            class="search-form"
        >


            <!-- PENCARIAN -->

            <input
                type="text"
                name="keyword"
                class="search-input"
                placeholder="🔎 Cari judul, pengarang, penerbit, tahun..."
                value="<?= htmlspecialchars($keyword); ?>"
            >


            <!-- FILTER STATUS -->

            <select
                name="status"
                class="filter-select"
            >

                <option
                    value=""
                    <?= $status_filter === ''
                        ? 'selected'
                        : ''; ?>
                >

                    Semua Status

                </option>


                <option
                    value="Tersedia"
                    <?= $status_filter === 'Tersedia'
                        ? 'selected'
                        : ''; ?>
                >

                    📗 Tersedia

                </option>


                <option
                    value="Tidak Tersedia"
                    <?= $status_filter === 'Tidak Tersedia'
                        ? 'selected'
                        : ''; ?>
                >

                    📕 Tidak Tersedia

                </option>

            </select>


            <!-- TOMBOL CARI -->

            <button
                type="submit"
                class="btn-cari"
            >

                🔎 Cari

            </button>


            <!-- RESET -->

            <a
                href="buku.php"
                class="btn-reset"
            >

                Reset

            </a>


        </form>

    </div>


    <!-- =========================
         HASIL BUKU
    ========================= -->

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
                        Tahun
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
                mysqli_num_rows($query) > 0
            ): ?>


                <?php

                $no = 1;

                while (
                    $buku =
                    mysqli_fetch_assoc($query)
                ):

                ?>


                    <tr>


                        <!-- NO -->

                        <td>

                            <?= $no++; ?>

                        </td>


                        <!-- JUDUL -->

                        <td>

                            <strong>

                                <?= htmlspecialchars(
                                    $buku['judul_buku']
                                ); ?>

                            </strong>

                        </td>


                        <!-- PENGARANG -->

                        <td>

                            <?= htmlspecialchars(
                                $buku['pengarang']
                            ); ?>

                        </td>


                        <!-- PENERBIT -->

                        <td>

                            <?= htmlspecialchars(
                                $buku['penerbit']
                            ); ?>

                        </td>


                        <!-- TAHUN -->

                        <td>

                            <?= htmlspecialchars(
                                $buku['tahun_terbit']
                            ); ?>

                        </td>


                        <!-- STATUS -->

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


                        <!-- AKSI -->

                        <td>


                            <?php if (
                                $buku['status']
                                === 'Tersedia'
                            ): ?>


                                <a
                                    href="pinjam.php?id_buku=<?= $buku['id_buku']; ?>"
                                    class="btn-pinjam"
                                    onclick="return confirm('Apakah Anda yakin ingin meminjam buku ini?');"
                                >

                                    📖 Pinjam

                                </a>


                            <?php else: ?>


                                <span
                                    class="btn-disabled"
                                >

                                    Tidak Bisa Dipinjam

                                </span>


                            <?php endif; ?>


                        </td>


                    </tr>


                <?php endwhile; ?>


            <?php else: ?>


                <tr>

                    <td
                        colspan="7"
                        class="kosong"
                    >

                        🔍 Buku yang kamu cari
                        tidak ditemukan.

                        <br><br>

                        <a href="buku.php">

                            Tampilkan Semua Buku

                        </a>

                    </td>

                </tr>


            <?php endif; ?>


            </tbody>

        </table>

    </div>


    <!-- KEMBALI -->

    <a
        href="dashboard.php"
        class="btn-kembali"
    >

        ← Kembali ke Dashboard

    </a>


</div>


</body>

</html>