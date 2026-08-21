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

$id_anggota = (int) $_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM anggota WHERE id_anggota = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_anggota);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$anggota = mysqli_fetch_assoc($result);

if (!$anggota) {
    echo "<script>
            alert('Data anggota tidak ditemukan!');
            window.location='index.php';
          </script>";
    exit;
}

if (isset($_POST['update'])) {

    $nisn = trim($_POST['nisn']);
    $nama_anggota = trim($_POST['nama_anggota']);
    $username = trim($_POST['username']);
    $kelas = trim($_POST['kelas']);

    if (
        $nisn === '' ||
        $nama_anggota === '' ||
        $username === '' ||
        $kelas === ''
    ) {
        echo "<script>
                alert('Data wajib diisi!');
              </script>";
    } else {

        // Kalau password dikosongkan, password lama tetap digunakan
        if ($_POST['password'] !== '') {

            $password = password_hash(
                $_POST['password'],
                PASSWORD_DEFAULT
            );

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE anggota
                 SET nisn = ?,
                     nama_anggota = ?,
                     username = ?,
                     password = ?,
                     kelas = ?
                 WHERE id_anggota = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssssi",
                $nisn,
                $nama_anggota,
                $username,
                $password,
                $kelas,
                $id_anggota
            );

        } else {

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE anggota
                 SET nisn = ?,
                     nama_anggota = ?,
                     username = ?,
                     kelas = ?
                 WHERE id_anggota = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssssi",
                $nisn,
                $nama_anggota,
                $username,
                $kelas,
                $id_anggota
            );
        }

        if (mysqli_stmt_execute($stmt)) {

            echo "<script>
                    alert('Data anggota berhasil diperbarui!');
                    window.location='index.php';
                  </script>";
            exit;

        } else {

            echo "<script>
                    alert('Gagal memperbarui data anggota!');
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

    <title>Edit Anggota</title>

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
                        ✏️ Edit Anggota
                    </h4>

                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                ID Anggota
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($anggota['id_anggota']); ?>"
                                readonly
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                NISN
                            </label>

                            <input
                                type="text"
                                name="nisn"
                                class="form-control"
                                value="<?= htmlspecialchars($anggota['nisn']); ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Anggota
                            </label>

                            <input
                                type="text"
                                name="nama_anggota"
                                class="form-control"
                                value="<?= htmlspecialchars($anggota['nama_anggota']); ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                value="<?= htmlspecialchars($anggota['username']); ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Kosongkan jika tidak ingin mengubah password"
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Kelas
                            </label>

                            <input
                                type="text"
                                name="kelas"
                                class="form-control"
                                value="<?= htmlspecialchars($anggota['kelas']); ?>"
                                required
                            >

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