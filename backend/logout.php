<?php
session_start();
session_destroy();

header("Location: ../367-login.php");
exit();
?>