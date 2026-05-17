<?php
// logout.php
require_once 'includes/auth.php';
session_destroy();
header("Location: /greenfield-registration-system/login.php");
exit();