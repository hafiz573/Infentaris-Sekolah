<?php
// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit;
}
?>