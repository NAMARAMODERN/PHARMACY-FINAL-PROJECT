<?php
// logout.php - end the session
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit;
?>