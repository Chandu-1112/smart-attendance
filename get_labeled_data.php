<?php
include 'includes/db.php';

$res = $conn->query("SELECT name, pin, photo1, photo2, photo3 FROM students");

$students = [];
while ($row = $res->fetch_assoc()) {
    $students[] = [
        'name' => $row['name'],
        'pin' => $row['pin'],
        'photo1' => $row['photo1'],
        'photo2' => $row['photo2'],
        'photo3' => $row['photo3']
    ];
}

header('Content-Type: application/json');
echo json_encode($students);
