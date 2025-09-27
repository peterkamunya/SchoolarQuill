<?php
session_start();
session_unset();
session_destroy();
header("Location: scholar.php"); // Redirect to home or login page
exit();
?>