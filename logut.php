<?php
session_start();
session_destroy();
header("Location: /banco-colas/login.php");
exit();
?>