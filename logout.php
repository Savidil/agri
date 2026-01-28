<?php

session_start();
$_SESSION = [];
session_destroy();
setcookie('loging', '', time() - 43200, '/'); 
setcookie('loging', '', time() - 43200, '/agri'); 
header("Location: login.php");
exit;

?>
