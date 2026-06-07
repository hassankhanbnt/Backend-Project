<?php
session_start();       // session start
session_unset();       // session variables clear
session_destroy();     // session ختم
header("Location: logion.php");  // login page پر redirect
exit;
?>
