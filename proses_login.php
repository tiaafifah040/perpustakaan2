<?php
session_start();

require_once __DIR__ . "/config/database.php";

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

/* =========================
   CEK INPUT
========================= */

if ($username === '' || $password === '') {
    echo "<script>
        alert('Username dan password wajib diisi!');
        window.location.href='/perpustakaan2/login_anggota.php';
    </script>";
    exit;
}

/* =========================
   CEK LOGIN ADMIN
========================= */

$query_admin = mysqli_prepare(
    $conn,
    "SELECT id_admin, username, password, nama_admin
     FROM admin
     WHERE username = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($query_admin, "s", $username);
mysqli_stmt_execute($query_admin);

$result_admin = mysqli_stmt_get_result($query_admin);
$admin = mysqli_fetch_assoc($result_admin);

if ($admin && password_verify($password, $admin['password'])) {

    $_SESSION['login'] = true;
    $_SESSION['role'] = 'admin';
    $_SESSION['id_admin'] = $admin['id_admin'];
    $_SESSION['username'] = $admin['username'];
    $_SESSION['nama'] = $admin['nama_admin'];

    mysqli_stmt_close($query_admin);

    header("Location: /perpustakaan2/admin/dashboard.php");
    exit;
}

mysqli_stmt_close($query_admin);

/* =========================
   CEK LOGIN ANGGOTA / USER
========================= */

$query_user = mysqli_prepare(
    $conn,
    "SELECT id_anggota, nisn, nama_anggota, username, password, kelas
     FROM anggota
     WHERE username = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($query_user, "s", $username);
mysqli_stmt_execute($query_user);

$result_user = mysqli_stmt_get_result($query_user);
$user = mysqli_fetch_assoc($result_user);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['login'] = true;
    $_SESSION['role'] = 'user';
    $_SESSION['id_anggota'] = $user['id_anggota'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama'] = $user['nama_anggota'];
    $_SESSION['nisn'] = $user['nisn'];
    $_SESSION['kelas'] = $user['kelas'];

    mysqli_stmt_close($query_user);

    header("Location: /perpustakaan2/anggota/dashboard.php");
    exit;
}

mysqli_stmt_close($query_user);

/* =========================
   LOGIN GAGAL
========================= */

echo "<script>
    alert('Username atau password salah!');
    window.location.href='/perpustakaan2/login_anggota.php';
</script>";

exit;
?>
