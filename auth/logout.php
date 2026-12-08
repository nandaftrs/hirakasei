<?php
require_once '../config/app.php';

// Unset all session values
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;
