<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../../login.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📚 Data Buku</h2>

        <a href="tambah.php" class="btn btn-primary">
            + Tambah Buku
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>ID Buku</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $no = 1;

                    if (mysqli_num_rows($query) > 0) {

                        while ($buku = mysqli_fetch_assoc($query)) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($buku['id_buku']); ?></td>
                            <td><?= htmlspecialchars($buku['judul_buku']); ?></td>
                            <td><?= htmlspecialchars($buku['pengarang']); ?></td>
                            <td><?= htmlspecialchars($buku['penerbit']); ?></td>
                            <td><?= htmlspecialchars($buku['tahun_terbit']); ?></td>

                            <td>
                                <?php if ($buku['status'] == 'Tersedia') { ?>
                                    <span class="badge bg-success">
                                        Tersedia
                                    </span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">
                                        Tidak Tersedia
                                    </span>
                                <?php } ?>
                            </td>

                            <td>
                                <a href="edit.php?id=<?= $buku['id_buku']; ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a href="hapus.php?id=<?= $buku['id_buku']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus buku ini?');">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                    <?php
                        }

                    } else {
                    ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data buku.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

    <a href="../dashboard.php" class="btn btn-secondary mt-3">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>