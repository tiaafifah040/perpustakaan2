<?php

session_start();

echo "<h2>Session Test Halaman 2</h2>";

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (isset($_SESSION['tes'])) {

    echo "<h3 style='color:green'>";
    echo "SESSION BERHASIL TERBAWA!";
    echo "</h3>";

} else {

    echo "<h3 style='color:red'>";
    echo "SESSION HILANG!";
    echo "</h3>";

}