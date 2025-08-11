<?php
include 'classes.php';
$sessionManager = new SessionManager();
$sessionManager->logout();
header('Location: login.php');
exit;
