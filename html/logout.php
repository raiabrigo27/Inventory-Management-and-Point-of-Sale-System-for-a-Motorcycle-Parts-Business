<?php
session_start();

//Unset all session variables
$_SESSION = array();
session_destroy();

//Redirect to the Login Page
header("Location: login.php");
exit();
?>