<?php
session_start();
session_destroy();
setcookie("login_admin", "", time() - 3600, "/");
header("Location: login.php");
exit;
?>