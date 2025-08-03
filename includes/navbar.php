<?php
session_start();
$isLoggedIn = isset($_SESSION['email']);
$isLecturer = $_SESSION['email'] === 'lecturer@gmail.com';
?>
<nav style="background-color: skyblue; padding: 10px; display: flex; justify-content: space-between;">
    <div><strong>Smart Attendance</strong></div>
    <div>
        <?php if ($isLoggedIn): ?>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </div>
</nav>
