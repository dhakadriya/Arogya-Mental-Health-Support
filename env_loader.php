<?php
require_once '../config/db.php';
require_once '../includes/Auth.php';
require_once '../includes/functions.php';

$auth = new Auth($conn);
$auth->logout();

redirect('/auth/login.php');
?>