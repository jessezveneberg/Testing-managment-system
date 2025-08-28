<?php
// Початок сесії
session_start();

// Завершення сесії та перенаправлення на сторінку входу
$_SESSION = array();
session_destroy();
header("location: login.php");
exit;
?>
