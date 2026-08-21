<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../login.php");
    exit;
}

// Cek ID buku
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_buku = (int) $_GET['id'];

// Ambil data buku
$stmt = mysqli_prepare($conn, "SELECT * FROM buku WHERE id_buku = ?");
mysqli_stmt_bind_param($stmt, "i", $id_buku);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$buku = mysqli_fetch_assoc($result);

if (!$buku) {
    echo "<script>
            alert('Data buku tidak ditemukan!');
            window.location='index.php';
          </script>";
    exit;
}

// Proses update
if (isset($_POST['update'])) {

    $judul_buku   = trim($_POST['judul_buku']);
    $pengarang    = trim($_POST['pengarang']);
    $penerbit     = trim($_POST['penerbit']);
    $tahun_terbit = $_POST['tahun_terbit'];
    $status       = $_POST['status'];

    if (
        $judul_buku === '' ||
        $pengarang === '' ||
        $penerbit === '' ||
        $tahun_terbit === ''
    ) {
        echo "<script>
                alert('Semua data wajib diisi!');
              </script>";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE buku
             SET judul_buku = ?,
                 pengarang = ?,
                 penerbit = ?,
                 tahun_terbit = ?,
                 status = ?
             WHERE id_buku = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssisi",
            $judul_buku,
            $pengarang,
            $penerbit,
            $tahun_terbit,
            $status,
            $id_buku
        );

        if (mysqli_stmt_execute($stmt)) {

            echo "<script>
                    alert('Data buku berhasil diperbarui!');
                    window.location='index.php';
                  </script>";
            exit;

        } else {

            echo "<script>
                    alert('Gagal memperbarui data buku!');
                  </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Buku</title>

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
                    <h4 class="mb-0">✏️ Edit Buku</h4>
                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">
                                ID Buku
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($buku['id_buku']); ?>"
                                readonly
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Judul Buku
                            </label>

                            <input
                                type="text"
                                name="judul_buku"
                                class="form-control"
                                value="<?= htmlspecialchars($buku['judul_buku']); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Pengarang
                            </label>

                            <input
                                type="text"
                                name="pengarang"
                                class="form-control"
                                value="<?= htmlspecialchars($buku['pengarang']); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Penerbit
                            </label>

                            <input
                                type="text"
                                name="penerbit"
                                class="form-control"
                                value="<?= htmlspecialchars($buku['penerbit']); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Tahun Terbit
                            </label>

                            <input
                                type="number"
                                name="tahun_terbit"
                                class="form-control"
                                min="1900"
                                max="2100"
                                value="<?= htmlspecialchars($buku['tahun_terbit']); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                                required
                            >

                                <option
                                    value="Tersedia"
                                    <?= $buku['status'] === 'Tersedia' ? 'selected' : ''; ?>
                                >
                                    Tersedia
                                </option>

                                <option
                                    value="Tidak Tersedia"
                                    <?= $buku['status'] === 'Tidak Tersedia' ? 'selected' : ''; ?>
                                >
                                    Tidak Tersedia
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