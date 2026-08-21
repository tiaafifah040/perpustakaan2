<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_transaksi = (int) $_GET['id'];

// Ambil data transaksi
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM transaksi WHERE id_transaksi = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$transaksi = mysqli_fetch_assoc($result);

if (!$transaksi) {
    echo "<script>
            alert('Transaksi tidak ditemukan!');
            window.location='index.php';
          </script>";
    exit;
}

// Ambil data anggota
$anggota = mysqli_query(
    $conn,
    "SELECT id_anggota, nama_anggota, nisn
     FROM anggota
     ORDER BY nama_anggota ASC"
);

// Ambil semua buku
$buku = mysqli_query(
    $conn,
    "SELECT id_buku, judul_buku
     FROM buku
     ORDER BY judul_buku ASC"
);

// Proses update
if (isset($_POST['update'])) {

    $id_anggota = (int) $_POST['id_anggota'];
    $id_buku = (int) $_POST['id_buku'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $status_transaksi = $_POST['status_transaksi'];

    if (
        $id_anggota <= 0 ||
        $id_buku <= 0 ||
        $tgl_pinjam === ''
    ) {
        echo "<script>
                alert('Data wajib diisi!');
              </script>";
    } else {

        // Jika pengembalian, tanggal kembali wajib diisi
        if ($status_transaksi === 'pengembalian' && $tgl_kembali === '') {
            echo "<script>
                    alert('Tanggal kembali wajib diisi untuk pengembalian!');
                  </script>";
        } else {

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE transaksi
                 SET id_anggota = ?,
                     id_buku = ?,
                     tgl_pinjam = ?,
                     tgl_kembali = ?,
                     status_transaksi = ?
                 WHERE id_transaksi = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "iisssi",
                $id_anggota,
                $id_buku,
                $tgl_pinjam,
                $tgl_kembali,
                $status_transaksi,
                $id_transaksi
            );

            if (mysqli_stmt_execute($stmt)) {

                // Kalau menjadi peminjaman
                if ($status_transaksi === 'peminjaman') {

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

                }

                // Kalau menjadi pengembalian
                if ($status_transaksi === 'pengembalian') {

                    $update_buku = mysqli_prepare(
                        $conn,
                        "UPDATE buku
                         SET status = 'Tersedia'
                         WHERE id_buku = ?"
                    );

                    mysqli_stmt_bind_param(
                        $update_buku,
                        "i",
                        $id_buku
                    );

                    mysqli_stmt_execute($update_buku);
                }

                echo "<script>
                        alert('Transaksi berhasil diperbarui!');
                        window.location='index.php';
                      </script>";
                exit;

            } else {

                echo "<script>
                        alert('Gagal memperbarui transaksi!');
                      </script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Transaksi</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow">

                <div class="card-header bg-warning">

                    <h4 class="mb-0">
                        ✏️ Edit Transaksi
                    </h4>

                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Anggota
                            </label>

                            <select
                                name="id_anggota"
                                class="form-select"
                                required
                            >

                                <?php while ($a = mysqli_fetch_assoc($anggota)) { ?>

                                    <option
                                        value="<?= $a['id_anggota']; ?>"
                                        <?= $a['id_anggota'] == $transaksi['id_anggota'] ? 'selected' : ''; ?>
                                    >

                                        <?= htmlspecialchars($a['nama_anggota']); ?>
                                        -
                                        <?= htmlspecialchars($a['nisn']); ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Buku
                            </label>

                            <select
                                name="id_buku"
                                class="form-select"
                                required
                            >

                                <?php while ($b = mysqli_fetch_assoc($buku)) { ?>

                                    <option
                                        value="<?= $b['id_buku']; ?>"
                                        <?= $b['id_buku'] == $transaksi['id_buku'] ? 'selected' : ''; ?>
                                    >

                                        <?= htmlspecialchars($b['judul_buku']); ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Tanggal Pinjam
                            </label>

                            <input
                                type="datetime-local"
                                name="tgl_pinjam"
                                class="form-control"
                                value="<?= date('Y-m-d\TH:i', strtotime($transaksi['tgl_pinjam'])); ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Tanggal Kembali
                            </label>

                            <input
                                type="datetime-local"
                                name="tgl_kembali"
                                class="form-control"
                                value="<?= !empty($transaksi['tgl_kembali']) ? date('Y-m-d\TH:i', strtotime($transaksi['tgl_kembali'])) : ''; ?>"
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Status Transaksi
                            </label>

                            <select
                                name="status_transaksi"
                                class="form-select"
                                required
                            >

                                <option
                                    value="peminjaman"
                                    <?= $transaksi['status_transaksi'] === 'peminjaman' ? 'selected' : ''; ?>
                                >
                                    Peminjaman
                                </option>

                                <option
                                    value="pengembalian"
                                    <?= $transaksi['status_transaksi'] === 'pengembalian' ? 'selected' : ''; ?>
                                >
                                    Pengembalian
                                </option>

                            </select>

                        </div>

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                name="update"
                                class="btn btn-warning"
                            >
                                💾 Simpan Perubahan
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