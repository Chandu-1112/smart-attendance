<?php
session_start();

$email = $_POST['email'];
$role = $_POST['role'];
$password = $_POST['password'] ?? '';

if ($role === 'lecturer') {
    if ($email === 'lecturer@gmail.com' && $password === 'lecturer123') {
        $_SESSION['email'] = $email;
       header("Location: ../dashboard.php");

        exit();
    } else {
        echo "Invalid lecturer credentials.";
        exit();
    }
} else {
    // student login: accept any email, no password
    $_SESSION['email'] = $email;
    header("Location: ../dashboard.php");
    exit();
}
