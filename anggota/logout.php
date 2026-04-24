<?php
session_start();
session_destroy();
header("Location: ../login-anggota.php");
exit;
?>