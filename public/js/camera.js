const video = document.getElementById('camera-stream');
const photoCanvas = document.getElementById('photo-canvas');
const photoPreview = document.getElementById('photo-preview');
const captureBtn = document.getElementById('capture-btn');
const retakeBtn = document.getElementById('retake-btn');
const photoDataInput = document.getElementById('photo_data');

let stream = null;

// Start camera
async function startCamera() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
        video.srcObject = stream;
        video.style.display = 'block';
        photoPreview.style.display = 'none';
        captureBtn.style.display = 'inline-block';
        retakeBtn.style.display = 'none';
    } catch (err) {
        console.error("Error accessing camera: ", err);
        alert("Could not access camera. Please allow camera permissions to capture a live photo for signing.");
    }
}

// Capture photo
captureBtn.addEventListener('click', () => {
    if (!stream) return;
    
    const context = photoCanvas.getContext('2d');
    
    // Set canvas dimensions based on video source
    photoCanvas.width = video.videoWidth || 640;
    photoCanvas.height = video.videoHeight || 480;
    
    // Draw raw frame from video
    context.drawImage(video, 0, 0, photoCanvas.width, photoCanvas.height);
    
    // 1. Analyze lighting and visibility
    const imageData = context.getImageData(0, 0, photoCanvas.width, photoCanvas.height);
    const data = imageData.data;
    let totalBrightness = 0;
    
    for (let i = 0; i < data.length; i += 4) {
        const r = data[i];
        const g = data[i+1];
        const b = data[i+2];
        // YIQ brightness formula
        const brightness = (r * 299 + g * 587 + b * 114) / 1000;
        totalBrightness += brightness;
    }
    
    const totalPixels = data.length / 4;
    const avgBrightness = totalBrightness / totalPixels;
    
    // Standard deviation for contrast
    let sqDiffSum = 0;
    for (let i = 0; i < data.length; i += 4) {
        const r = data[i];
        const g = data[i+1];
        const b = data[i+2];
        const brightness = (r * 299 + g * 587 + b * 114) / 1000;
        sqDiffSum += Math.pow(brightness - avgBrightness, 2);
    }
    const variance = sqDiffSum / totalPixels;
    const stdDev = Math.sqrt(variance);
    
    // Check for lighting warnings
    const warningEl = document.getElementById('camera-warning');
    const warningTextEl = document.getElementById('camera-warning-text');
    let warnings = [];
    
    if (avgBrightness < 65) {
        warnings.push("Lighting is too dark. Face a light source.");
    } else if (avgBrightness > 225) {
        warnings.push("Lighting is too bright / overexposed.");
    }
    
    if (stdDev < 15) {
        warnings.push("Low contrast detected (camera may be covered).");
    }
    
    if (warnings.length > 0) {
        if (warningEl && warningTextEl) {
            warningTextEl.innerText = warnings.join(" | ");
            warningEl.style.display = 'block';
        }
    } else {
        if (warningEl) {
            warningEl.style.display = 'none';
        }
    }
    
    // 2. Draw watermark & overlay stamps onto the canvas
    const width = photoCanvas.width;
    const height = photoCanvas.height;
    
    // Draw a semi-transparent overlay at the bottom for readability
    context.fillStyle = 'rgba(15, 23, 42, 0.75)'; // dark slate overlay
    context.fillRect(0, height - 60, width, 60);
    
    // Retrieve timestamp and location values
    const timestampStr = new Date().toLocaleString();
    const locationInput = document.querySelector('input[name="location"]');
    const locationStr = locationInput ? locationInput.value : 'Unknown Location';
    
    // Draw timestamp and geotag text
    context.fillStyle = '#ffffff';
    context.font = 'bold 14px Inter, sans-serif';
    context.fillText('TIMESTAMP : ' + timestampStr, 15, height - 36);
    context.fillText('GEOTAG LOC : ' + locationStr, 15, height - 16);
    
    // Draw "LIVE EVIDENCE" tag on the top right
    context.fillStyle = 'rgba(239, 68, 68, 0.85)'; // red warning tag
    context.fillRect(width - 140, 15, 125, 26);
    
    context.fillStyle = '#ffffff';
    context.font = '900 11px Inter, sans-serif';
    context.fillText('SECURE CAPTURE', width - 130, 32);
    
    // 3. Export watermarked image data
    const dataUrl = photoCanvas.toDataURL('image/jpeg', 0.85);
    photoPreview.src = dataUrl;
    photoDataInput.value = dataUrl;
    
    // Stop camera stream to release webcam resources
    stream.getTracks().forEach(track => track.stop());
    
    video.style.display = 'none';
    photoPreview.style.display = 'block';
    captureBtn.style.display = 'none';
    retakeBtn.style.display = 'inline-block';
});

// Retake photo
retakeBtn.addEventListener('click', () => {
    photoDataInput.value = '';
    const warningEl = document.getElementById('camera-warning');
    if (warningEl) {
        warningEl.style.display = 'none';
    }
    startCamera();
});

// Initialize on load
window.addEventListener('load', startCamera);
