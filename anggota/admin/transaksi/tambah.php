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
   AMBIL DATA ANGGOTA
========================================== */

$anggota = mysqli_query(
    $conn,
    "SELECT id_anggota, nama_anggota, nisn
     FROM anggota
     ORDER BY nama_anggota ASC"
);


/* ==========================================
   AMBIL BUKU YANG TERSEDIA
========================================== */

$buku = mysqli_query(
    $conn,
    "SELECT id_buku, judul_buku
     FROM buku
     WHERE status = 'Tersedia'
     ORDER BY judul_buku ASC"
);


/* ==========================================
   PROSES SIMPAN TRANSAKSI
========================================== */

if (isset($_POST['simpan'])) {

    $id_anggota = (int) ($_POST['id_anggota'] ?? 0);
    $id_buku = (int) ($_POST['id_buku'] ?? 0);

    $tgl_pinjam = $_POST['tgl_pinjam'] ?? '';
    $tgl_kembali = $_POST['tgl_kembali'] ?? '';

    /*
     * Status awal selalu peminjaman.
     * Status yang tampil di index.php
     * akan berubah berdasarkan tanggal kembali.
     */
    $status_transaksi = 'peminjaman';


    /* ======================================
       VALIDASI
    ====================================== */

    if (
        $id_anggota <= 0 ||
        $id_buku <= 0 ||
        $tgl_pinjam === '' ||
        $tgl_kembali === ''
    ) {

        echo "<script>
                alert('Semua data wajib diisi!');
                window.history.back();
              </script>";
        exit;
    }


    /* ======================================
       PASTIKAN TANGGAL KEMBALI
       TIDAK SEBELUM TANGGAL PINJAM
    ====================================== */

    if (strtotime($tgl_kembali) < strtotime($tgl_pinjam)) {

        echo "<script>
                alert('Tanggal kembali tidak boleh sebelum tanggal pinjam!');
                window.history.back();
              </script>";
        exit;
    }


    /* ======================================
       CEK STATUS BUKU
    ====================================== */

    $cek_buku = mysqli_prepare(
        $conn,
        "SELECT status
         FROM buku
         WHERE id_buku = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param(
        $cek_buku,
        "i",
        $id_buku
    );

    mysqli_stmt_execute($cek_buku);

    $hasil_buku = mysqli_stmt_get_result($cek_buku);

    $data_buku = mysqli_fetch_assoc($hasil_buku);


    if (
        !$data_buku ||
        $data_buku['status'] !== 'Tersedia'
    ) {

        echo "<script>
                alert('Buku tersebut sedang tidak tersedia!');
                window.history.back();
              </script>";
        exit;
    }


    /* ======================================
       INSERT TRANSAKSI
    ====================================== */

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO transaksi
        (
            id_anggota,
            id_buku,
            tgl_pinjam,
            tgl_kembali,
            status_transaksi
        )
        VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "iisss",
        $id_anggota,
        $id_buku,
        $tgl_pinjam,
        $tgl_kembali,
        $status_transaksi
    );


    /* ======================================
       SIMPAN
    ====================================== */

    if (mysqli_stmt_execute($stmt)) {

        /* Buku menjadi tidak tersedia */

        $update_buku = mysqli_prepare(
            $conn,
            "UPDATE buku
             SET status = 'Tidak Tersedia'
             WHERE id_buku = ?"
        );

        mysqli_stmt_bind_param(
            $update_buku,
            "i",
            $id_buku
        );

        mysqli_stmt_execute($update_buku);


        echo "<script>
                alert('Transaksi berhasil disimpan!');
                window.location='index.php';
              </script>";
        exit;

    } else {

        echo "<script>
                alert('Gagal menyimpan transaksi: " .
                mysqli_error($conn) .
                "');
                window.history.back();
              </script>";
        exit;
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

    <title>Tambah Transaksi - Perpustakaan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>


<body class="bg-light">


<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow">

                <!-- HEADER -->

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">
                        📋 Tambah Peminjaman
                    </h4>

                </div>


                <!-- BODY -->

                <div class="card-body">

                    <form method="POST">


                        <!-- ANGGOTA -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Anggota
                            </label>

                            <select
                                name="id_anggota"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    -- Pilih Anggota --
                                </option>

                                <?php
                                if (mysqli_num_rows($anggota) > 0) {

                                    while (
                                        $a = mysqli_fetch_assoc($anggota)
                                    ) {
                                ?>

                                    <option
                                        value="<?= $a['id_anggota']; ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $a['nama_anggota']
                                        ); ?>

                                        -

                                        <?= htmlspecialchars(
                                            $a['nisn']
                                        ); ?>

                                    </option>

                                <?php
                                    }

                                } else {
                                ?>

                                    <option value="">
                                        Belum ada anggota
                                    </option>

                                <?php } ?>

                            </select>

                        </div>


                        <!-- BUKU -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Buku
                            </label>

                            <select
                                name="id_buku"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    -- Pilih Buku --
                                </option>

                                <?php
                                if (mysqli_num_rows($buku) > 0) {

                                    while (
                                        $b = mysqli_fetch_assoc($buku)
                                    ) {
                                ?>

                                    <option
                                        value="<?= $b['id_buku']; ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $b['judul_buku']
                                        ); ?>

                                    </option>

                                <?php
                                    }

                                } else {
                                ?>

                                    <option value="">
                                        Tidak ada buku yang tersedia
                                    </option>

                                <?php } ?>

                            </select>

                        </div>


                        <!-- TANGGAL PINJAM -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Tanggal & Waktu Pinjam
                            </label>

                            <input
                                type="datetime-local"
                                name="tgl_pinjam"
                                class="form-control"
                                value="<?= date('Y-m-d\TH:i'); ?>"
                                required
                            >

                        </div>


                        <!-- TANGGAL KEMBALI -->

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Tanggal & Waktu Kembali
                            </label>

                            <input
                                type="datetime-local"
                                name="tgl_kembali"
                                class="form-control"
                                required
                            >

                            <small class="text-muted">
                                Tentukan batas waktu pengembalian buku.
                            </small>

                        </div>


                        <!-- INFO STATUS -->

                        <div class="alert alert-info">

                            <strong>Status awal:</strong>
                            Peminjaman

                            <br>

                            Setelah tanggal kembali tercapai,
                            status akan ditampilkan sebagai
                            <strong>Pengembalian</strong>.

                        </div>


                        <!-- TOMBOL -->

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                name="simpan"
                                class="btn btn-primary"
                            >
                                💾 Simpan
                            </button>


                            <a
                                href="index.php"
                                class="btn btn-secondary"
                            >
                                Batal
                            </a>

                        </div>


                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>
```
