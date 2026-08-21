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
   VARIABEL
========================================== */

$jenis = $_GET['jenis'] ?? 'anggota';

$keyword = trim($_GET['keyword'] ?? '');

$hasil = [];

$judul_hasil = '';


/* ==========================================
   PENCARIAN ANGGOTA
========================================== */

if ($jenis === 'anggota') {

    $judul_hasil = 'Hasil Pencarian Anggota';

    if ($keyword !== '') {

        $keyword_sql = mysqli_real_escape_string(
            $conn,
            $keyword
        );

        $query = mysqli_query(
            $conn,
            "SELECT
                id_anggota,
                nisn,
                nama_anggota,
                username,
                kelas
             FROM anggota
             WHERE
                nisn LIKE '%$keyword_sql%'
                OR nama_anggota LIKE '%$keyword_sql%'
                OR kelas LIKE '%$keyword_sql%'
             ORDER BY nama_anggota ASC"
        );

        while ($row = mysqli_fetch_assoc($query)) {

            $hasil[] = $row;

        }

    }
}


/* ==========================================
   PENCARIAN BUKU
========================================== */

elseif ($jenis === 'buku') {

    $judul_hasil = 'Hasil Pencarian Buku';

    if ($keyword !== '') {

        $keyword_sql = mysqli_real_escape_string(
            $conn,
            $keyword
        );

        $query = mysqli_query(
            $conn,
            "SELECT
                id_buku,
                judul_buku,
                pengarang,
                penerbit,
                tahun_terbit,
                status
             FROM buku
             WHERE
                judul_buku LIKE '%$keyword_sql%'
                OR pengarang LIKE '%$keyword_sql%'
                OR penerbit LIKE '%$keyword_sql%'
                OR status LIKE '%$keyword_sql%'
             ORDER BY judul_buku ASC"
        );

        while ($row = mysqli_fetch_assoc($query)) {

            $hasil[] = $row;

        }

    }
}


/* ==========================================
   PENCARIAN TRANSAKSI
========================================== */

elseif ($jenis === 'transaksi') {

    $judul_hasil = 'Hasil Pencarian Transaksi';

    if ($keyword !== '') {

        $keyword_sql = mysqli_real_escape_string(
            $conn,
            $keyword
        );

        $query = mysqli_query(
            $conn,
            "SELECT
                transaksi.id_transaksi,
                transaksi.tgl_pinjam,
                transaksi.tgl_kembali,
                transaksi.status_transaksi,
                anggota.nama_anggota,
                buku.judul_buku
             FROM transaksi

             INNER JOIN anggota
             ON transaksi.id_anggota = anggota.id_anggota

             INNER JOIN buku
             ON transaksi.id_buku = buku.id_buku

             WHERE
                anggota.nama_anggota LIKE '%$keyword_sql%'
                OR buku.judul_buku LIKE '%$keyword_sql%'
                OR transaksi.status_transaksi LIKE '%$keyword_sql%'

             ORDER BY transaksi.id_transaksi DESC"
        );

        while ($row = mysqli_fetch_assoc($query)) {

            $hasil[] = $row;

        }

    }
}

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
        Pencarian Data - Admin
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


        .navbar a {

            color: white;

            text-decoration: none;

            background: #dc2626;

            padding: 9px 15px;

            border-radius: 8px;

            font-size: 14px;

        }


        .navbar a:hover {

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
           HEADER
        ================================== */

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


        /* ==================================
           SEARCH CARD
        ================================== */

        .search-card {

            background: white;

            border-radius: 15px;

            padding: 25px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.07);

            margin-bottom: 25px;

        }


        .form-row {

            display: grid;

            grid-template-columns:
                220px 1fr 120px;

            gap: 15px;

        }


        select,
        input {

            width: 100%;

            padding: 12px;

            border: 1px solid #ddd;

            border-radius: 8px;

            font-size: 14px;

            outline: none;

        }


        select:focus,
        input:focus {

            border-color: #2563eb;

        }


        .btn-search {

            border: none;

            border-radius: 8px;

            background: #2563eb;

            color: white;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;

        }


        .btn-search:hover {

            background: #1d4ed8;

        }


        /* ==================================
           HASIL
        ================================== */

        .result-card {

            background: white;

            border-radius: 15px;

            padding: 25px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.07);

            overflow-x: auto;

        }


        .result-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;

        }


        .result-header h2 {

            color: #1e3a8a;

            font-size: 21px;

        }


        .jumlah {

            background: #dbeafe;

            color: #1d4ed8;

            padding: 7px 12px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: bold;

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


        /* ==================================
           STATUS
        ================================== */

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


        .peminjaman {

            background: #dbeafe;

            color: #1d4ed8;

        }


        .pengembalian {

            background: #dcfce7;

            color: #166534;

        }


        /* ==================================
           KOSONG
        ================================== */

        .kosong {

            text-align: center;

            padding: 40px;

            color: #777;

        }


        .kosong-icon {

            font-size: 45px;

            margin-bottom: 10px;

        }


        /* ==================================
           KEMBALI
        ================================== */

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


        /* ==================================
           RESPONSIVE
        ================================== */

        @media (max-width: 700px) {

            .navbar {

                flex-direction: column;

                gap: 15px;

                padding: 15px 20px;

            }


            .form-row {

                grid-template-columns: 1fr;

            }


            .btn-search {

                padding: 12px;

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


    <a
        href="logout.php"
        onclick="
            return confirm(
                'Apakah Anda yakin ingin logout?'
            );
        "
    >

        🚪 Logout

    </a>

</nav>



<!-- ==================================
     CONTAINER
================================== -->

<div class="container">


    <!-- HEADER -->

    <div class="header">

        <h1>

            🔎 Pencarian Data

        </h1>


        <p>

            Cari data anggota, buku,
            atau transaksi berdasarkan
            kondisi tertentu.

        </p>

    </div>



    <!-- ==================================
         FORM PENCARIAN
    ================================== -->

    <div class="search-card">


        <form
            method="GET"
            action=""
        >


            <div class="form-row">


                <!-- PILIH DATA -->

                <select name="jenis">

                    <option
                        value="anggota"
                        <?= $jenis === 'anggota'
                            ? 'selected'
                            : ''; ?>
                    >

                        👥 Anggota

                    </option>


                    <option
                        value="buku"
                        <?= $jenis === 'buku'
                            ? 'selected'
                            : ''; ?>
                    >

                        📚 Buku

                    </option>


                    <option
                        value="transaksi"
                        <?= $jenis === 'transaksi'
                            ? 'selected'
                            : ''; ?>
                    >

                        🔄 Transaksi

                    </option>

                </select>



                <!-- KEYWORD -->

                <input
                    type="text"
                    name="keyword"
                    value="<?= htmlspecialchars($keyword); ?>"
                    placeholder="Masukkan kata pencarian..."
                    autocomplete="off"
                >



                <!-- TOMBOL -->

                <button
                    type="submit"
                    class="btn-search"
                >

                    🔍 Cari

                </button>


            </div>


        </form>


    </div>



    <!-- ==================================
         HASIL
    ================================== -->

    <?php if ($keyword !== ''): ?>


        <div class="result-card">


            <div class="result-header">


                <h2>

                    <?= htmlspecialchars($judul_hasil); ?>

                </h2>


                <span class="jumlah">

                    <?= count($hasil); ?>
                    data ditemukan

                </span>


            </div>



            <!-- ==========================
                 HASIL ANGGOTA
            ========================== -->

            <?php if ($jenis === 'anggota'): ?>


                <?php if (count($hasil) > 0): ?>


                    <table>

                        <thead>

                            <tr>

                                <th>
                                    No
                                </th>

                                <th>
                                    NISN
                                </th>

                                <th>
                                    Nama
                                </th>

                                <th>
                                    Username
                                </th>

                                <th>
                                    Kelas
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php $no = 1; ?>

                            <?php foreach ($hasil as $data): ?>

                                <tr>

                                    <td>
                                        <?= $no++; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['nisn']
                                        ); ?>
                                    </td>

                                    <td>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $data['nama_anggota']
                                            ); ?>

                                        </strong>

                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['username']
                                        ); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['kelas']
                                        ); ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>


                <?php else: ?>


                    <div class="kosong">

                        <div class="kosong-icon">
                            😕
                        </div>

                        Data anggota
                        tidak ditemukan.

                    </div>


                <?php endif; ?>


            <!-- ==========================
                 HASIL BUKU
            ========================== -->

            <?php elseif ($jenis === 'buku'): ?>


                <?php if (count($hasil) > 0): ?>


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

                            </tr>

                        </thead>


                        <tbody>

                            <?php $no = 1; ?>

                            <?php foreach ($hasil as $data): ?>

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
                                        <?= htmlspecialchars(
                                            $data['tahun_terbit']
                                        ); ?>
                                    </td>

                                    <td>


                                        <?php if (
                                            $data['status']
                                            === 'Tersedia'
                                        ): ?>


                                            <span
                                                class="status tersedia"
                                            >

                                                Tersedia

                                            </span>


                                        <?php else: ?>


                                            <span
                                                class="
                                                    status
                                                    tidak-tersedia
                                                "
                                            >

                                                Tidak Tersedia

                                            </span>


                                        <?php endif; ?>


                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>


                <?php else: ?>


                    <div class="kosong">

                        <div class="kosong-icon">
                            😕
                        </div>

                        Data buku
                        tidak ditemukan.

                    </div>


                <?php endif; ?>


            <!-- ==========================
                 HASIL TRANSAKSI
            ========================== -->

            <?php elseif ($jenis === 'transaksi'): ?>


                <?php if (count($hasil) > 0): ?>


                    <table>

                        <thead>

                            <tr>

                                <th>
                                    No
                                </th>

                                <th>
                                    Nama Anggota
                                </th>

                                <th>
                                    Judul Buku
                                </th>

                                <th>
                                    Tanggal Pinjam
                                </th>

                                <th>
                                    Tanggal Kembali
                                </th>

                                <th>
                                    Status
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php $no = 1; ?>

                            <?php foreach ($hasil as $data): ?>

                                <tr>

                                    <td>
                                        <?= $no++; ?>
                                    </td>

                                    <td>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $data['nama_anggota']
                                            ); ?>

                                        </strong>

                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['judul_buku']
                                        ); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['tgl_pinjam']
                                        ); ?>
                                    </td>

                                    <td>

                                        <?= $data['tgl_kembali']
                                            ? htmlspecialchars(
                                                $data['tgl_kembali']
                                            )
                                            : '-';
                                        ?>

                                    </td>

                                    <td>


                                        <?php if (
                                            $data['status_transaksi']
                                            === 'peminjaman'
                                        ): ?>


                                            <span
                                                class="
                                                    status
                                                    peminjaman
                                                "
                                            >

                                                Peminjaman

                                            </span>


                                        <?php else: ?>


                                            <span
                                                class="
                                                    status
                                                    pengembalian
                                                "
                                            >

                                                Pengembalian

                                            </span>


                                        <?php endif; ?>


                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>


                <?php else: ?>


                    <div class="kosong">

                        <div class="kosong-icon">
                            😕
                        </div>

                        Data transaksi
                        tidak ditemukan.

                    </div>


                <?php endif; ?>


            <?php endif; ?>


        </div>


    <?php else: ?>


        <!-- PESAN AWAL -->

        <div class="result-card">

            <div class="kosong">

                <div class="kosong-icon">
                    🔎
                </div>

                <strong>
                    Silakan lakukan pencarian
                </strong>

                <p style="margin-top: 8px;">

                    Pilih jenis data lalu
                    masukkan kata yang ingin dicari.

                </p>

            </div>

        </div>


    <?php endif; ?>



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