<?php

session_start();

/* =========================
   HANYA HAPUS SESSION ADMIN
========================= */

unset($_SESSION['login']);
unset($_SESSION['role']);
unset($_SESSION['id_admin']);
unset($_SESSION['username']);
unset($_SESSION['nama']);

/* =========================
   HANCURKAN SESSION
========================= */

session_destroy();

/* =========================
   KEMBALI KE LOGIN
========================= */

header("Location: ../login.php");
exit;

?>