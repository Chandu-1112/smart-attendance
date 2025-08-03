async function loadLabeledImages() {
    const response = await fetch('get_labeled_data.php');
    const data = await response.json();

    const labels = [];

    for (const student of data) {
        const descriptors = [];

        for (const photo of [student.photo1, student.photo2, student.photo3]) {
            const img = await faceapi.fetchImage(photo);
            const detection = await faceapi
                .detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (detection) {
                descriptors.push(detection.descriptor);
            }
        }

        if (descriptors.length > 0) {
            labels.push(
                new faceapi.LabeledFaceDescriptors(student.name + '|' + student.pin, descriptors)
            );
        }
    }

    return labels;
}
