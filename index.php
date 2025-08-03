<?php include 'includes/navbar.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div style="margin: 30px;">
    <h2>Login</h2>
    <button onclick="switchMode('student')">Student</button>
    <button onclick="switchMode('lecturer')">Lecturer</button>

    <form method="post" action="includes/auth.php" id="loginForm" style="margin-top: 20px;">
        <input type="hidden" name="role" id="role" value="student">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <div id="passwordField" style="display: none;">
            <label>Password:</label><br>
            <input type="password" name="password"><br><br>
        </div>

        <button type="submit">Login</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
function switchMode(role) {
    $('#role').val(role);
    if (role === 'lecturer') {
        $('#passwordField').show();
    } else {
        $('#passwordField').hide();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
