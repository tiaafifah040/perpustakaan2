<?php

require_once "config/database.php";

$password_baru = "admin123";
$hash = password_hash($password_baru, PASSWORD_DEFAULT);

$query = "UPDATE admin SET password = ? WHERE username = ?";

$stmt = mysqli_prepare($conn, $query);

$username = "admin";

mysqli_stmt_bind_param($stmt, "ss", $hash, $username);

if (mysqli_stmt_execute($stmt)) {
    echo "Password Admin berhasil diubah menjadi hash.<br>";
    echo "Username: admin<br>";
    echo "Password: admin123";
} else {
    echo "Gagal mengubah password: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
?>