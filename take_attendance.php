<?php
include 'includes/navbar.php';
include 'includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Take Attendance</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        video { width: 400px; border: 2px solid black; }
        ul#present-list li { margin-bottom: 5px; }
        canvas { position: absolute; }
        #camera-wrapper { position: relative; display: inline-block; }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
</head>

<body style="padding: 20px;">
<h2>Take Attendance (Face Recognition)</h2>

<div id="camera-container">
    <div id="camera-wrapper">
        <video id="video" width="540" height="380" autoplay muted></video>
    </div><br><br>
    <button onclick="stopAttendance()">Stop Attendance</button>
</div>

<h3>Present Students</h3>
<ul id="present-list"></ul>

<div id="attendance-table" style="display: none;">
    <h3>Attendance Summary</h3>
    <table border="1" cellpadding="10">
        <thead><tr><th>PIN</th><th>Name</th><th>Status</th></tr></thead>
        <tbody id="summary-table"></tbody>
    </table>
    <br>
    <button onclick="exportToExcel()">Export to Excel</button>
</div>

<script>
const video = document.getElementById('video');
let labeledDescriptors;
let faceMatcher;
let detected = new Set();

async function start() {
    await faceapi.nets.tinyFaceDetector.loadFromUri('models');
    await faceapi.nets.faceLandmark68Net.loadFromUri('models');
    await faceapi.nets.faceRecognitionNet.loadFromUri('models');

    labeledDescriptors = await loadLabeledImages();
    faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.6);

    const stream = await navigator.mediaDevices.getUserMedia({ video: {} });
    video.srcObject = stream;

    video.addEventListener('play', () => {
        const canvas = faceapi.createCanvasFromMedia(video);
        document.getElementById('camera-wrapper').appendChild(canvas);

        const displaySize = { width: video.width, height: video.height };
        faceapi.matchDimensions(canvas, displaySize);

        setInterval(async () => {
            const detections = await faceapi
                .detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptors();

            const resized = faceapi.resizeResults(detections, displaySize);
            canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
            faceapi.draw.drawDetections(canvas, resized);

            const results = resized.map(d => faceMatcher.findBestMatch(d.descriptor));
            results.forEach((result, i) => {
                const box = resized[i].detection.box;
                new faceapi.draw.DrawBox(box, { label: result.toString() }).draw(canvas);

                const label = result.label;
                if (label !== 'unknown' && !detected.has(label)) {
                    detected.add(label);
                    const [name, pin] = label.split('|');
                    document.getElementById('present-list').innerHTML += `<li>${name} (${pin})</li>`;
                    fetch('mark_attendance.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `pin=${pin}&name=${name}`
                    });
                }
            });
        }, 1000);
    });
}

function stopAttendance() {
    const stream = video.srcObject;
    if (stream) stream.getTracks().forEach(track => track.stop());

    document.getElementById('camera-container').style.display = 'none';
    document.getElementById('attendance-table').style.display = 'block';

    const tbody = document.getElementById('summary-table');
    detected.forEach(entry => {
        const [name, pin] = entry.split('|');
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${pin}</td><td>${name}</td><td>Present</td>`;
        tbody.appendChild(tr);
    });
}

function exportToExcel() {
    const table = document.getElementById("summary-table").parentElement.outerHTML;
    const blob = new Blob([table], { type: 'application/vnd.ms-excel' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'attendance.xls';
    link.click();
}

async function loadLabeledImages() {
    const labels = <?php
        $query = mysqli_query($conn, "SELECT name, pin FROM students");
        $labels = [];
        while ($row = mysqli_fetch_assoc($query)) {
            $labels[] = $row['name'] . "|" . $row['pin'];
        }
        echo json_encode($labels);
    ?>;

    return Promise.all(
        labels.map(async label => {
            const descriptions = [];
            for (let i = 1; i <= 3; i++) {
                try {
                    const folder = label.replace(/[^A-Za-z0-9_\-]/g, '_');
                    const img = await faceapi.fetchImage(`uploads/${folder}/${i}.jpg`);
                    const detection = await faceapi
    .detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
    .withFaceLandmarks()
    .withFaceDescriptor();

                    if (detection) descriptions.push(detection.descriptor);
                } catch (e) {
                    console.error(`Error loading image for ${label}: ${i}.jpg`, e);
                }
            }
            return new faceapi.LabeledFaceDescriptors(label, descriptions);
        })
    );
}

window.addEventListener('DOMContentLoaded', start);
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
