<?php
include 'includes/navbar.php';
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baseDir = "uploads/";
    if (!is_dir($baseDir)) {
        mkdir($baseDir, 0755, true);
    }

    $name = trim($_POST['name']);
    $pin = trim($_POST['pin']);
    $class = trim($_POST['class']);
    $folderSafeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $name . "_" . $pin);
    $studentDir = $baseDir . $folderSafeName . "/";
    if (!is_dir($studentDir)) {
        mkdir($studentDir, 0755, true);
    }

    $photoPaths = [];
    for ($i = 1; $i <= 3; $i++) {
        $img = $_POST["photo$i"];
        $img = str_replace('data:image/png;base64,', '', $img);
        $img = str_replace(' ', '+', $img);
        $data = base64_decode($img);
        $file = $studentDir . "$i.jpg";
        file_put_contents($file, $data);
        $photoPaths[] = $file;
    }

    $stmt = $conn->prepare("INSERT INTO students (name, pin, class, photo1, photo2, photo3) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $pin, $class, $photoPaths[0], $photoPaths[1], $photoPaths[2]);
    $stmt->execute();

    echo "<script>alert('Student added successfully!'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="padding: 20px;">

<h2>Add Student (Webcam Capture)</h2>
<form method="post">
    <label>Name:</label>
    <input type="text" name="name" required><br>

    <label>PIN:</label>
    <input type="text" name="pin" required><br>

    <label>Class:</label>
    <input type="text" name="class" required><br>

    <h3>Webcam</h3>
    <video id="video" width="320" height="240" autoplay></video><br>
    <button type="button" onclick="capturePhoto()">📸 Capture</button>
    <p><strong>Captured:</strong> <span id="count">0</span>/3</p>

    <div id="captures"></div>

    <input type="hidden" name="photo1" id="photo1">
    <input type="hidden" name="photo2" id="photo2">
    <input type="hidden" name="photo3" id="photo3">

    <br><button type="submit" id="submitBtn" disabled>Add Student</button>
</form>

<script>
const video = document.getElementById('video');
const captures = document.getElementById('captures');
let count = 0;

navigator.mediaDevices.getUserMedia({ video: true })
    .then(stream => { video.srcObject = stream; });

function capturePhoto() {
    if (count >= 3) return alert("Already captured 3 photos");

    const canvas = document.createElement('canvas');
    canvas.width = 320;
    canvas.height = 240;
    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
    const data = canvas.toDataURL('image/png');

    document.getElementById(`photo${count + 1}`).value = data;

    const img = document.createElement('img');
    img.src = data;
    img.width = 100;
    img.style.margin = "5px";
    captures.appendChild(img);

    count++;
    document.getElementById('count').innerText = count;

    if (count === 3) {
        document.getElementById('submitBtn').disabled = false;
    }
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
