<?php
include 'includes/navbar.php';
include 'includes/db.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id = $id");
    echo "<script>alert('Student deleted'); window.location='manage_students.php';</script>";
}

$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body style="padding: 20px;">
    <h2>Manage Students</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th>
            <th>PIN</th>
            <th>Class</th>
            <th>Photos</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['pin'] ?></td>
            <td><?= $row['class'] ?></td>
            <td>
                <img src="<?= $row['photo1'] ?>" width="50">
                <img src="<?= $row['photo2'] ?>" width="50">
                <img src="<?= $row['photo3'] ?>" width="50">
            </td>
            <td>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete student?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

<?php include 'includes/footer.php'; ?>
</body>
</html>
