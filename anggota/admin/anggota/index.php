<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../login.php");
    exit;
}

$query = mysqli_query(
    $conn,
    "SELECT * FROM anggota ORDER BY id_anggota DESC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Anggota</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>👤 Data Anggota</h2>

        <a
            href="tambah.php"
            class="btn btn-primary"
        >
            + Tambah Anggota
        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>
                            <th>ID Anggota</th>
                            <th>NISN</th>
                            <th>Nama Anggota</th>
                            <th>Username</th>
                            <th>Kelas</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $no = 1;

                    if (mysqli_num_rows($query) > 0) {

                        while ($anggota = mysqli_fetch_assoc($query)) {

                    ?>

                        <tr>

                            <td>
                                <?= $no++; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($anggota['id_anggota']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($anggota['nisn']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($anggota['nama_anggota']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($anggota['username']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($anggota['kelas']); ?>
                            </td>

                            <td>

                                <a
                                    href="edit.php?id=<?= $anggota['id_anggota']; ?>"
                                    class="btn btn-warning btn-sm"
                                >
                                    Edit
                                </a>

                                <a
                                    href="hapus.php?id=<?= $anggota['id_anggota']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus anggota ini?');"
                                >
                                    Hapus
                                </a>

                            </td>

                        </tr>

                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td
                                colspan="7"
                                class="text-center"
                            >
                                Belum ada data anggota.
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <a
        href="../dashboard.php"
        class="btn btn-secondary mt-3"
    >
        ← Kembali ke Dashboard
    </a>

</div>

</body>

</html>