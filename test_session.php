<?php

session_start();

$_SESSION['tes'] = 'BERHASIL';

echo "<h2>Session Test</h2>";

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo '<a href="test_session_2.php">Tes halaman berikutnya</a>';