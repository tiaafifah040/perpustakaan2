<?php

session_start();

$_SESSION['id_anggota'] = 123;
$_SESSION['nama_anggota'] = "TEST ANGGOTA";

echo "<h2>Session berhasil dibuat</h2>";

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<br>";

echo '<a href="test_dashboard.php">MASUK KE TEST DASHBOARD</a>';

?>