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
   AMBIL ID ANGGOTA
========================= */

$id_anggota = $_SESSION['id_anggota'];

/* =========================
   AMBIL RIWAYAT TRANSAKSI
========================= */

$query = mysqli_prepare(
    $conn,
    "SELECT 
        transaksi.id_transaksi,
        transaksi.tgl_pinjam,
        transaksi.tgl_kembali,
        transaksi.status_transaksi,
        buku.judul_buku,
        buku.pengarang
     FROM transaksi
     INNER JOIN buku 
        ON transaksi.id_buku = buku.id_buku
     WHERE transaksi.id_anggota = ?
     ORDER BY transaksi.id_transaksi DESC"
);

mysqli_stmt_bind_param($query, "i", $id_anggota);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Peminjaman - Perpustakaan</title>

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

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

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

        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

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
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .peminjaman {
            background: #fef3c7;
            color: #92400e;
        }

        .pengembalian {
            background: #dcfce7;
            color: #166534;
        }

        .kosong {
            text-align: center;
            padding: 30px;
            color: #777;
        }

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

    </style>

</head>

<body>

<div class="navbar">

    <h2>📚 Perpustakaan Digital</h2>

    <div>

        <a href="dashboard.php">
            Dashboard
        </a>

        <a href="buku.php">
            Katalog Buku
        </a>

        <a href="riwayat.php">
            Riwayat
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>


<div class="container">

    <div class="header">

        <h1>📋 Riwayat Peminjaman</h1>

        <p>
            Berikut adalah riwayat transaksi peminjaman dan pengembalian buku Anda.
        </p>

    </div>


    <div class="card">

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Judul Buku</th>

                    <th>Pengarang</th>

                    <th>Tanggal Pinjam</th>

                    <th>Tanggal Kembali</th>

                    <th>Status</th>

                </tr>

            </thead>


            <tbody>

            <?php if (mysqli_num_rows($result) > 0): ?>

                <?php
                $no = 1;

                while ($transaksi = mysqli_fetch_assoc($result)):
                ?>

                    <tr>

                        <td>
                            <?= $no++; ?>
                        </td>


                        <td>

                            <strong>
                                <?= htmlspecialchars($transaksi['judul_buku']); ?>
                            </strong>

                        </td>


                        <td>

                            <?= htmlspecialchars($transaksi['pengarang']); ?>

                        </td>


                        <td>

                            <?= date(
                                'd-m-Y H:i',
                                strtotime($transaksi['tgl_pinjam'])
                            ); ?>

                        </td>


                        <td>

                            <?php if (!empty($transaksi['tgl_kembali'])): ?>

                                <?= date(
                                    'd-m-Y H:i',
                                    strtotime($transaksi['tgl_kembali'])
                                ); ?>

                            <?php else: ?>

                                -

                            <?php endif; ?>

                        </td>


                        <td>

                            <?php if ($transaksi['status_transaksi'] === 'peminjaman'): ?>

                                <span class="status peminjaman">
                                    📖 Sedang Dipinjam
                                </span>

                            <?php else: ?>

                                <span class="status pengembalian">
                                    ✅ Dikembalikan
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="6" class="kosong">

                        📚 Belum ada riwayat peminjaman.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>


    <a href="dashboard.php" class="btn-kembali">
        ← Kembali ke Dashboard
    </a>

</div>

</body>

</html>