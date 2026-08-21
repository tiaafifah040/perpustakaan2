```php
<?php
session_start();

require_once "../../config/database.php";


/* ==========================================
   CEK LOGIN ADMIN
========================================== */

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../login.php");
    exit;
}


/* ==========================================
   AMBIL DATA TRANSAKSI
========================================== */

$query = mysqli_query(
    $conn,
    "SELECT
        transaksi.id_transaksi,
        transaksi.id_anggota,
        transaksi.id_buku,
        transaksi.tgl_pinjam,
        transaksi.tgl_kembali,
        transaksi.status_transaksi,

        anggota.nama_anggota,
        anggota.nisn,

        buku.judul_buku

     FROM transaksi

     LEFT JOIN anggota
        ON transaksi.id_anggota = anggota.id_anggota

     LEFT JOIN buku
        ON transaksi.id_buku = buku.id_buku

     ORDER BY transaksi.id_transaksi DESC"
);


if (!$query) {

    die(
        "Query transaksi gagal: " .
        mysqli_error($conn)
    );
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

    <title>Data Transaksi - Perpustakaan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            background: #f4f6f9;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table {
            vertical-align: middle;
        }

    </style>

</head>


<body>


<div class="container mt-5">


    <!-- HEADER -->

    <div
        class="d-flex justify-content-between align-items-center mb-4"
    >

        <div>

            <h2 class="mb-1">
                📋 Data Transaksi
            </h2>

            <p class="text-muted mb-0">
                Data peminjaman dan pengembalian buku
            </p>

        </div>


        <a
            href="tambah.php"
            class="btn btn-primary"
        >
            + Tambah Transaksi
        </a>

    </div>


    <!-- TABLE -->

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table
                    class="table table-bordered table-hover"
                >

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>

                            <th>ID Transaksi</th>

                            <th>Anggota</th>

                            <th>Buku</th>

                            <th>Tanggal Pinjam</th>

                            <th>Tanggal Kembali</th>

                            <th>Status</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    $no = 1;


                    if (mysqli_num_rows($query) > 0) {


                        while (
                            $transaksi =
                            mysqli_fetch_assoc($query)
                        ) {


                            /*
                             * =====================================
                             * STATUS OTOMATIS
                             * =====================================
                             *
                             * Jika tanggal sekarang sudah mencapai
                             * tanggal kembali:
                             *
                             * pengembalian
                             *
                             * Jika belum:
                             *
                             * peminjaman
                             */

                            $sekarang = time();

                            $tanggal_kembali =
                                strtotime(
                                    $transaksi['tgl_kembali']
                                );


                            if (
                                $tanggal_kembali !== false &&
                                $sekarang >= $tanggal_kembali
                            ) {

                                $status_tampil =
                                    'pengembalian';

                            } else {

                                $status_tampil =
                                    'peminjaman';
                            }

                    ?>

                        <tr>


                            <!-- NO -->

                            <td>
                                <?= $no++; ?>
                            </td>


                            <!-- ID -->

                            <td>
                                <?= htmlspecialchars(
                                    $transaksi['id_transaksi']
                                ); ?>
                            </td>


                            <!-- ANGGOTA -->

                            <td>

                                <strong>
                                    <?= htmlspecialchars(
                                        $transaksi['nama_anggota']
                                        ?? '-'
                                    ); ?>
                                </strong>

                                <br>

                                <small class="text-muted">
                                    NISN:
                                    <?= htmlspecialchars(
                                        $transaksi['nisn']
                                        ?? '-'
                                    ); ?>
                                </small>

                            </td>


                            <!-- BUKU -->

                            <td>

                                <?= htmlspecialchars(
                                    $transaksi['judul_buku']
                                    ?? '-'
                                ); ?>

                            </td>


                            <!-- TANGGAL PINJAM -->

                            <td>

                                <?php

                                if (
                                    !empty(
                                        $transaksi['tgl_pinjam']
                                    )
                                ) {

                                    echo date(
                                        'd-m-Y H:i',
                                        strtotime(
                                            $transaksi['tgl_pinjam']
                                        )
                                    );

                                } else {

                                    echo '-';

                                }

                                ?>

                            </td>


                            <!-- TANGGAL KEMBALI -->

                            <td>

                                <?php

                                if (
                                    !empty(
                                        $transaksi['tgl_kembali']
                                    )
                                ) {

                                    echo date(
                                        'd-m-Y H:i',
                                        strtotime(
                                            $transaksi['tgl_kembali']
                                        )
                                    );

                                } else {

                                    echo '-';

                                }

                                ?>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <?php

                                if (
                                    $status_tampil ===
                                    'peminjaman'
                                ) {

                                ?>

                                    <span
                                        class="badge bg-primary"
                                    >
                                        Peminjaman
                                    </span>

                                <?php

                                } else {

                                ?>

                                    <span
                                        class="badge bg-success"
                                    >
                                        Pengembalian
                                    </span>

                                <?php

                                }

                                ?>

                            </td>


                            <!-- AKSI -->

                            <td>

                                <?php

                                /*
                                 * Tombol hanya muncul jika
                                 * status sudah pengembalian.
                                 */

                                if (
                                    $status_tampil ===
                                    'pengembalian'
                                ) {

                                ?>

                                    <a
                                        href="kembalikan.php?id=<?= $transaksi['id_transaksi']; ?>"
                                        class="btn btn-success btn-sm"
                                        onclick="return confirm('Buku ini sudah dikembalikan?');"
                                    >
                                        🔄 Selesaikan
                                    </a>

                                <?php

                                }

                                ?>


                                <a
                                    href="edit.php?id=<?= $transaksi['id_transaksi']; ?>"
                                    class="btn btn-warning btn-sm"
                                >
                                    ✏️ Edit
                                </a>


                                <a
                                    href="hapus.php?id=<?= $transaksi['id_transaksi']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus transaksi ini?');"
                                >
                                    🗑️ Hapus
                                </a>

                            </td>


                        </tr>


                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td
                                colspan="8"
                                class="text-center text-muted py-4"
                            >

                                📭 Belum ada data transaksi.

                            </td>

                        </tr>

                    <?php

                    }

                    ?>


                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- KEMBALI -->

    <a
        href="../dashboard.php"
        class="btn btn-secondary mt-3"
    >
        ← Kembali ke Dashboard
    </a>


</div>


</body>

</html>
```
