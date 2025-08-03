<?php
include 'includes/db.php';
include 'includes/navbar.php';

$pin = $_POST['pin'] ?? '';

$sql = "SELECT name, pin, time_marked FROM attendance WHERE pin = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $pin);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">
<title>Student Attendance</title>
</head>
<body style="padding: 20px;">
    <h3>Your Attendance</h3>

    <?php if ($result->num_rows > 0): ?>
        <table border="1" cellpadding="10">
            <tr>
                <th>Name</th>
                <th>PIN</th>
                <th>Time Marked</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['pin'] ?></td>
                    <td><?= $row['time_marked'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No attendance records found.</p>
    <?php endif; ?>

<?php include 'includes/footer.php'; ?>
</body>
</html>
