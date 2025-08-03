<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pin = mysqli_real_escape_string($conn, $_POST['pin']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $timestamp = date("Y-m-d H:i:s");

    // Check if already marked today
    $date = date("Y-m-d");
    $check = mysqli_query($conn, "SELECT * FROM attendance WHERE pin='$pin' AND DATE(timestamp) = '$date'");
    if (mysqli_num_rows($check) == 0) {
        $stmt = $conn->prepare("INSERT INTO attendance (pin, name, timestamp) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $pin, $name, $timestamp);
        $stmt->execute();
        echo "Marked attendance for $name ($pin)";
    } else {
        echo "Already marked today.";
    }j
} else {
    echo "Invalid request.";
}
?>
