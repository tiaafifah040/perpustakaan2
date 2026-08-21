<?php

session_start();

require_once "../config/database.php";

/* =========================
   CEK LOGIN
========================= */

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login_anggota.php");
    exit;
}

/* =========================
   CEK ID ANGGOTA
========================= */

if (!isset($_SESSION['id_anggota'])) {
    header("Location: ../login_anggota.php");
    exit;
}

$id_anggota = (int) $_SESSION['id_anggota'];

/* =========================
   AMBIL DATA ANGGOTA
========================= */

$query = mysqli_prepare(
    $conn,
    "SELECT
        id_anggota,
        nisn,
        nama_anggota,
        username,
        kelas
     FROM anggota
     WHERE id_anggota = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $query,
    "i",
    $id_anggota
);

mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);

$anggota = mysqli_fetch_assoc($result);

mysqli_stmt_close($query);

/* =========================
   CEK DATA
========================= */

if (!$anggota) {
    die("Data anggota tidak ditemukan.");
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
        Profil Saya - Perpustakaan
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
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* =========================
           HEADER
        ========================= */

        .header {
            text-align: center;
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
           PROFILE CARD
        ========================= */

        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 30px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.08);
        }

        .profile-icon {
            width: 90px;
            height: 90px;

            margin: 0 auto 20px;

            background: #dbeafe;
            color: #2563eb;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 45px;
        }

        /* =========================
           DATA
        ========================= */

        .data-row {
            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 16px 0;

            border-bottom: 1px solid #eee;
        }

        .data-row:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: bold;
            color: #555;
        }

        .value {
            color: #222;
            text-align: right;
        }

        /* =========================
           BUTTON
        ========================= */

        .buttons {
            margin-top: 25px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn {
            display: inline-block;

            padding: 11px 20px;

            border-radius: 8px;

            text-decoration: none;

            color: white;

            font-weight: bold;
        }

        .btn-back {
            background: #64748b;
        }

        .btn-back:hover {
            background: #475569;
        }

        .btn-logout {
            background: #dc2626;
        }

        .btn-logout:hover {
            background: #b91c1c;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 600px) {

            .navbar {
                flex-direction: column;
                gap: 12px;
                padding: 15px 20px;
            }

            .navbar a {
                margin-left: 8px;
            }

            .data-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }

            .value {
                text-align: left;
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

    <div class="header">

        <h1>
            👤 Profil Saya
        </h1>

        <p>
            Informasi akun anggota perpustakaan.
        </p>

    </div>


    <div class="profile-card">

        <div class="profile-icon">
            👤
        </div>


        <!-- NAMA -->

        <div class="data-row">

            <div class="label">
                Nama Anggota
            </div>

            <div class="value">

                <?= htmlspecialchars(
                    $anggota['nama_anggota']
                ); ?>

            </div>

        </div>


        <!-- NISN -->

        <div class="data-row">

            <div class="label">
                NISN
            </div>

            <div class="value">

                <?= htmlspecialchars(
                    $anggota['nisn']
                ); ?>

            </div>

        </div>


        <!-- USERNAME -->

        <div class="data-row">

            <div class="label">
                Username
            </div>

            <div class="value">

                <?= htmlspecialchars(
                    $anggota['username']
                ); ?>

            </div>

        </div>


        <!-- KELAS -->

        <div class="data-row">

            <div class="label">
                Kelas
            </div>

            <div class="value">

                <?= htmlspecialchars(
                    $anggota['kelas']
                ); ?>

            </div>

        </div>


        <!-- BUTTON -->

        <div class="buttons">

            <a
                href="dashboard.php"
                class="btn btn-back"
            >
                ← Dashboard
            </a>

            <a
                href="logout.php"
                class="btn btn-logout"
                onclick="return confirm('Apakah Anda yakin ingin logout?');"
            >
                🚪 Logout
            </a>

        </div>

    </div>

</div>

</body>

</html>