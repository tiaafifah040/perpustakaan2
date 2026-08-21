<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../login.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $judul_buku  = trim($_POST['judul_buku']);
    $pengarang   = trim($_POST['pengarang']);
    $penerbit    = trim($_POST['penerbit']);
    $tahun_terbit = $_POST['tahun_terbit'];
    $status      = $_POST['status'];

    if ($judul_buku === '' || $pengarang === '' || $penerbit === '' || $tahun_terbit === '') {
        echo "<script>
                alert('Semua data wajib diisi!');
                window.history.back();
              </script>";
        exit;
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO buku (judul_buku, pengarang, penerbit, tahun_terbit, status)
         VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssis",
        $judul_buku,
        $pengarang,
        $penerbit,
        $tahun_terbit,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Buku berhasil ditambahkan!');
                window.location='index.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Gagal menambahkan buku: " . mysqli_error($conn) . "');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Buku</title>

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

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">📚 Tambah Buku</h4>
                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">
                                Judul Buku
                            </label>

                            <input
                                type="text"
                                name="judul_buku"
                                class="form-control"
                                placeholder="Masukkan judul buku"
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
                                placeholder="Masukkan nama pengarang"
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
                                placeholder="Masukkan nama penerbit"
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
                                placeholder="Contoh: 2024"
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
                                <option value="Tersedia">
                                    Tersedia
                                </option>

                                <option value="Tidak Tersedia">
                                    Tidak Tersedia
                                </option>
                            </select>
                        </div>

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