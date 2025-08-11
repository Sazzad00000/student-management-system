<?php
include 'classes.php';
$sessionManager = new SessionManager();
$sessionManager->protectPage();
$student = new Student();
$id = $_GET['id'];
$current = $student->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student->edit($id, $_POST['name'], $_POST['age'], $_POST['email'], $_POST['course']);
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
    <h1>Edit Student</h1>
    <form method="post">
        Name: <input type="text" name="name" value="<?php echo $current['name']; ?>"><br>
        Age: <input type="number" name="age" value="<?php echo $current['age']; ?>"><br>
        Email: <input type="email" name="email" value="<?php echo $current['email']; ?>"><br>
        Course: <input type="text" name="course" value="<?php echo $current['course']; ?>"><br>
        <input type="submit" value="Update">
    </form>
    <a href="dashboard.php">Back</a>
</body>
</html>
