<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../login.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $nisn = trim($_POST['nisn']);
    $nama_anggota = trim($_POST['nama_anggota']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $kelas = trim($_POST['kelas']);

    if (
        $nisn === '' ||
        $nama_anggota === '' ||
        $username === '' ||
        $password === '' ||
        $kelas === ''
    ) {
        echo "<script>
                alert('Semua data wajib diisi!');
                window.history.back();
              </script>";
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Cek username
    $cek = mysqli_prepare(
        $conn,
        "SELECT id_anggota FROM anggota WHERE username = ?"
    );

    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {

        echo "<script>
                alert('Username sudah digunakan!');
                window.history.back();
              </script>";
        exit;
    }

    // Simpan anggota
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO anggota
        (nisn, nama_anggota, username, password, kelas)
        VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nisn,
        $nama_anggota,
        $username,
        $password_hash,
        $kelas
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<script>
                alert('Anggota berhasil ditambahkan!');
                window.location='index.php';
              </script>";
        exit;

    } else {

        echo "<script>
                alert('Gagal menambahkan anggota: " . mysqli_error($conn) . "');
              </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Anggota</title>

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

                    <h4 class="mb-0">
                        👤 Tambah Anggota
                    </h4>

                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">NISN</label>

                            <input
                                type="text"
                                name="nisn"
                                class="form-control"
                                maxlength="20"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Anggota</label>

                            <input
                                type="text"
                                name="nama_anggota"
                                class="form-control"
                                maxlength="50"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                maxlength="50"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas</label>

                            <input
                                type="text"
                                name="kelas"
                                class="form-control"
                                maxlength="35"
                                placeholder="Contoh: X SIJA 2"
                                required
                            >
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