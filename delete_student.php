<?php
include 'classes.php';
$sessionManager = new SessionManager();
$sessionManager->protectPage();
$student = new Student();
$id = $_GET['id'];
$student->delete($id);
header('Location: dashboard.php');
exit;
