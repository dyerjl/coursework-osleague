<?php
// Clears all session variables and returns to homepage (index.html)
session_start();
session_destroy();
header("Location: index.php");  
exit();
?>