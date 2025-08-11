<?php
include 'classes.php';
$sessionManager = new SessionManager();
$sessionManager->protectPage();
$student = new Student();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student->add($_POST['name'], $_POST['age'], $_POST['email'], $_POST['course']);
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>
    <h1>Add Student</h1>
    <form method="post">
        Name: <input type="text" name="name"><br>
        Age: <input type="number" name="age"><br>
        Email: <input type="email" name="email"><br>
        Course: <input type="text" name="course"><br>
        <input type="submit" value="Add">
    </form>
    <a href="dashboard.php">Back</a>
</body>
</html>
