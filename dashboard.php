<?php 
include 'includes/navbar.php'; 
session_start(); 

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$isLecturer = $_SESSION['email'] === 'lecturer@gmail.com';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body style="padding: 20px;">

<?php if (!$isLecturer): ?>
    <h3>Welcome, Student</h3>
    <form method="post" action="student_attendance.php">
        <label>Enter PIN Number:</label><br>
        <input type="text" name="pin" required><br><br>
        <button type="submit">Get Attendance</button>
    </form>
<?php else: ?>
    <h3>Welcome, Lecturer</h3>
    <a href="add_student.php"><button>Add Student</button></a>
    <a href="manage_students.php"><button>Manage Students</button></a>
    <a href="take_attendance.php"><button>Take Attendance</button></a>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
</body>
</html>
