<?php

session_start();

echo "<h1>TEST DASHBOARD</h1>";

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (isset($_SESSION['id_anggota'])) {

    echo "<h2 style='color:green;'>";
    echo "SESSION MASIH ADA ✅";
    echo "</h2>";

} else {

    echo "<h2 style='color:red;'>";
    echo "SESSION HILANG ❌";
    echo "</h2>";

}

?>