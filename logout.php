<?php
session_start();
session_destroy();
echo "<script>alert('Log Out Berhasil'); location.href='login.php';</script>";
?>