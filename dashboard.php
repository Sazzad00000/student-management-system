<?php
include 'classes.php';
$sessionManager = new SessionManager();
$sessionManager->protectPage();
$student = new Student();
$students = $student->getAll();
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
    <h1>Student Management System</h1>
    <p>Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php">Logout</a></p>
    <h2>Students List</h2>
    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Course</th><th>Actions</th></tr>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo $s['name']; ?></td>
                <td><?php echo $s['age']; ?></td>
                <td><?php echo $s['email']; ?></td>
                <td><?php echo $s['course']; ?></td>
                <td>
                    <a href="edit_student.php?id=<?php echo $s['id']; ?>">Edit</a>
                    <a href="delete_student.php?id=<?php echo $s['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="add_student.php">Add New Student</a>
</body>
</html>
