<?php
session_start();

session_unset();
session_destroy();

header("Location: ../TrangTin/index.php");
exit();
?>