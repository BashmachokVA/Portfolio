<?php
session_start();
session_destroy();

// Удаляем remember-me куку
setcookie('mntn_remember', '', time() - 3600, '/', '', true, true);

header('Location: ../account.php');
exit;
?>