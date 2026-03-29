<?php
session_start();
session_unset();
session_destroy();
header("Location: /RAW/login.php");
exit();
?>
