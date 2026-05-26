<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- PDF.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>

<style>
/* ── Signature Tab Styles ─────────────────────────────── */
.sig-tab-btn { border: 2px solid transparent; border-radius: 0.6rem; padding: 0.45rem 1rem; font-size: 0.85rem; font-weight: 600; transition: all 0.2s; background: #f1f5f9; color: #64748b; cursor: pointer; }
.sig-tab-btn.active { border-color: #3b82f6; background: #eff6ff; color: #2563eb; }
.sig-panel { display: none; }
.sig-panel.active { display: block; }

/* Signature canvas wrapper */
.signature-wrapper { border: 2px dashed #cbd5e1; border-radius: 0.75rem; background: #fff; overflow: hidden; }
.signature-wrapper canvas { display: block; width: 100%; height: 160px; cursor: crosshair; }

/* Typed signature preview */
.type-preview { border: 2px dashed #cbd5e1; border-radius: 0.75rem; background: #fff; min-height: 80px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #1e293b; padding: 0.5rem 1rem; }

/* Font selectors */
.font-pill { cursor: pointer; border: 2px solid #e2e8f0; border-radius: 999px; padding: 0.25rem 0.85rem; font-size: 0.8rem; transition: all 0.18s; }
.font-pill.selected { border-color: #3b82f6; background: #eff6ff; color: #2563eb; }

/* Upload zone */
.upload-zone { border: 2px dashed #cbd5e1; border-radius: 0.75rem; background: #f8fafc; padding: 1.5rem; text-align: center; cursor: pointer; transition: border-color 0.2s; }
.upload-zone:hover, .upload-zone.drag-over { border-color: #3b82f6; background: #eff6ff; }
.upload-zone img { max-height: 120px; border-radius: 0.5rem; }

/* Decline button */
.btn-decline { border: 2px solid #ef4444; color: #ef4444; background: transparent; transition: all 0.2s; }
.btn-decline:hover { background: #ef4444; color: #fff; }
</style>

<div class="container-fluid mt-4 mb-5">
    <div class="row">
        <!-- ── Document Viewer ─────────────────────────── -->
        <div class="col-lg-7 col-xl-8 mb-4">
            <div class="card dash-card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-file-pdf text-danger me-2"></i><?= htmlspecialchars($document['title']) ?></h5>
                    <div>
                        <button class="btn btn-sm btn-outline-secondary me-2" id="prev-page"><i class="fa-solid fa-chevron-left"></i></button>
                        <span id="page-num">1</span> / <span id="page-count">--</span>
                        <button class="btn btn-sm btn-outline-secondary ms-2" id="next-page"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="card-body p-0 bg-light">
                    <div id="pdf-viewer" class="text-center p-3" data-url="<?= $base_url . '/' . htmlspecialchars($document['file_path']) ?>">
                        <!-- Canvas for PDF will be injected here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Signing Controls ────────────────────────── -->
        <div class="col-lg-5 col-xl-4">
            <div class="card dash-card sticky-top" style="top: 80px; z-index: 10;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-pen-nib me-2"></i>Sign Document</h5>
                </div>
                <div class="card-body">
                    <form id="sign-form" action="<?= $base_url ?>/user/sign/<?= $document['id'] ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= $this->generateCsrfToken() ?>">
                        <input type="hidden" name="signature_data" id="signature_data">
                        <input type="hidden" name="photo_data" id="photo_data">
                        <input type="hidden" name="location" id="client_location" value="<?= htmlspecialchars($user['location'] ?? 'Unknown') ?>">
                        <input type="hidden" name="client_ip" id="client_ip" value="">

                        <!-- ── Signature Mode Tabs ── -->
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-2">Your Signature</label>
                            <div class="d-flex gap-2 mb-3" id="sig-tabs">
                                <button type="button" class="sig-tab-btn active" data-tab="draw" id="tab-draw">
                                    <i class="fa-solid fa-pen me-1"></i>Draw
                                </button>
                                <button type="button" class="sig-tab-btn" data-tab="type" id="tab-type">
                                    <i class="fa-solid fa-keyboard me-1"></i>Type
                                </button>
                                <button type="button" class="sig-tab-btn" data-tab="upload" id="tab-upload">
                                    <i class="fa-solid fa-upload me-1"></i>Upload
                                </button>
                            </div>

                            <!-- Draw Panel -->
                            <div class="sig-panel active" id="panel-draw">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="text-muted">Draw your signature below</small>
                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none" id="clear-signature">Clear</button>
                                </div>
                                <div class="signature-wrapper">
                                    <canvas id="signaturePad"></canvas>
                                </div>
                            </div>

                            <!-- Type Panel -->
                            <div class="sig-panel" id="panel-type">
                                <input type="text" id="type-sig-input" class="form-control mb-2" placeholder="Type your full name…" maxlength="60">
                                <div class="d-flex gap-2 flex-wrap mb-2">
                                    <span class="font-pill selected" data-font="Pacifico" style="font-family:'Pacifico',cursive;">Pacifico</span>
                                    <span class="font-pill" data-font="Caveat" style="font-family:'Caveat',cursive;">Caveat</span>
                                    <span class="font-pill" data-font="Great Vibes" style="font-family:'Great Vibes',cursive;">Great Vibes</span>
                                </div>
                                <div class="type-preview" id="type-preview" style="font-family:'Pacifico',cursive;">
                                    <span class="text-muted" style="font-size:1rem;font-family:inherit;">Your signature will appear here</span>
                                </div>
                            </div>

                            <!-- Upload Panel -->
                            <div class="sig-panel" id="panel-upload">
                                <div class="upload-zone" id="upload-zone">
                                    <i class="fa-solid fa-image fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-1 small">Click or drag &amp; drop a PNG/JPG signature image</p>
                                    <input type="file" id="sig-file-input" accept="image/png,image/jpeg" style="display:none;">
                                    <button type="button" class="btn btn-sm btn-outline-primary mt-1" id="sig-browse-btn">Browse File</button>
                                </div>
                            </div>
                        </div>

                        <!-- ── Live Photo Capture ── -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Live Photo Capture</label>
                            <div class="text-center mb-2">
                                <video id="camera-stream" autoplay playsinline class="w-100 rounded border bg-dark" style="max-height: 180px; object-fit: cover;"></video>
                                <canvas id="photo-canvas" style="display:none;"></canvas>
                                <img id="photo-preview" class="w-100 rounded border mt-2" style="display:none; max-height: 180px; object-fit: cover;" alt="Captured Photo">
                                <div id="camera-warning" class="alert alert-warning py-2 px-3 small mt-2" style="display: none; border-radius: 0.50rem;">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i> <span id="camera-warning-text"></span>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="capture-btn"><i class="fa-solid fa-camera me-1"></i>Capture Photo</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="retake-btn" style="display:none;"><i class="fa-solid fa-rotate-right me-1"></i>Retake</button>
                            </div>
                        </div>

                        <!-- ── Metadata Review ── -->
                        <div class="alert alert-info bg-opacity-10 border-info py-2 small mb-4">
                            <strong><i class="fa-solid fa-circle-info me-1"></i>Metadata to be recorded:</strong><br>
                            - Name: <?= htmlspecialchars($user['full_name']) ?><br>
                            - Location: <span id="meta-location"><i class="fa-solid fa-spinner fa-spin"></i> Fetching...</span><br>
                            - IP Address: <span id="meta-ip"><i class="fa-solid fa-spinner fa-spin"></i> Fetching...</span><br>
                            - Timestamp: <span id="current-time"></span>
                        </div>

                        <!-- ── Action Buttons ── -->
                        <div class="d-grid gap-2">
                            <button type="button" id="submit-sign-btn" class="btn btn-success btn-lg fw-bold">
                                <i class="fa-solid fa-check-double me-2"></i>Complete Signing
                            </button>
                            <button type="button" id="decline-btn" class="btn btn-decline fw-semibold">
                                <i class="fa-solid fa-xmark me-2"></i>Decline to Sign
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Decline Modal ─────────────────────────────────────── -->
<div class="modal fade" id="declineModal" tabindex="-1" aria-labelledby="declineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 bg-danger bg-opacity-10">
                <h5 class="modal-title fw-bold text-danger" id="declineModalLabel">
                    <i class="fa-solid fa-circle-xmark me-2"></i>Decline to Sign
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= $base_url ?>/user/decline/<?= $document['id'] ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= $this->generateCsrfToken() ?>">
                    <p class="text-muted small">Please explain why you are declining to sign this document. The administrator will be notified.</p>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="decline_reason">Reason for Declining <span class="text-danger">*</span></label>
                        <textarea name="decline_reason" id="decline_reason" class="form-control" rows="4"
                            placeholder="e.g. Incorrect payment terms, wrong parties listed…" required minlength="10"></textarea>
                        <div class="form-text">Minimum 10 characters required.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4 fw-semibold">
                        <i class="fa-solid fa-xmark me-1"></i>Confirm Decline
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= $base_url ?>/js/signature.js"></script>
<script src="<?= $base_url ?>/js/camera.js"></script>

<script>
// ── Clock ──────────────────────────────────────────────────
setInterval(() => {
    document.getElementById('current-time').innerText = new Date().toLocaleString();
}, 1000);

// ── IP & Geolocation Fetch ─────────────────────────────────
fetch('https://ipapi.co/json/')
    .then(response => response.json())
    .then(data => {
        const locString = data.city ? `${data.city}, ${data.country_name}` : 'Unknown Location';
        document.getElementById('client_ip').value = data.ip || '';
        document.getElementById('client_location').value = locString;
        
        document.getElementById('meta-ip').innerText = data.ip || 'Unknown';
        document.getElementById('meta-location').innerText = locString;
    })
    .catch(err => {
        console.error("IP Fetch error:", err);
        document.getElementById('meta-ip').innerText = "Failed to fetch";
        document.getElementById('meta-location').innerText = document.getElementById('client_location').value || "Failed to fetch";
    });

// ── PDF.js ─────────────────────────────────────────────────
const url = document.getElementById('pdf-viewer').dataset.url;
let pdfDoc = null, pageNum = 1, pageRendering = false, pageNumPending = null, scale = 1.5;
const pdfCanvas = document.createElement('canvas');
const pdfCtx    = pdfCanvas.getContext('2d');
document.getElementById('pdf-viewer').appendChild(pdfCanvas);

function renderPage(num) {
    pageRendering = true;
    pdfDoc.getPage(num).then(page => {
        const vp = page.getViewport({ scale });
        pdfCanvas.height = vp.height;
        pdfCanvas.width  = vp.width;
        page.render({ canvasContext: pdfCtx, viewport: vp }).promise.then(() => {
            pageRendering = false;
            if (pageNumPending !== null) { renderPage(pageNumPending); pageNumPending = null; }
        });
    });
    document.getElementById('page-num').textContent = num;
}
function queueRender(num) { pageRendering ? (pageNumPending = num) : renderPage(num); }
document.getElementById('prev-page').addEventListener('click', () => { if (pageNum > 1) queueRender(--pageNum); });
document.getElementById('next-page').addEventListener('click', () => { if (pageNum < pdfDoc.numPages) queueRender(++pageNum); });
pdfjsLib.getDocument(url).promise.then(doc => {
    pdfDoc = doc;
    document.getElementById('page-count').textContent = doc.numPages;
    renderPage(1);
}).catch(() => {
    document.getElementById('pdf-viewer').innerHTML = '<div class="alert alert-danger">Error loading PDF.</div>';
});

// ── Signature Tabs ─────────────────────────────────────────
const tabBtns  = document.querySelectorAll('.sig-tab-btn');
const panels   = document.querySelectorAll('.sig-panel');
let activeTab  = 'draw';

tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        activeTab = btn.dataset.tab;
        tabBtns.forEach(b => b.classList.toggle('active', b === btn));
        panels.forEach(p => p.classList.toggle('active', p.id === 'panel-' + activeTab));
    });
});

// ── Type Tab: font picker + live preview ───────────────────
let selectedFont = 'Pacifico';
const typeInput  = document.getElementById('type-sig-input');
const typePreview = document.getElementById('type-preview');
const fontPills  = document.querySelectorAll('.font-pill');

fontPills.forEach(pill => {
    pill.addEventListener('click', () => {
        selectedFont = pill.dataset.font;
        fontPills.forEach(p => p.classList.toggle('selected', p === pill));
        typePreview.style.fontFamily = `'${selectedFont}', cursive`;
        updateTypePreview();
    });
});
typeInput.addEventListener('input', updateTypePreview);

function updateTypePreview() {
    const val = typeInput.value.trim();
    typePreview.innerHTML = val
        ? `<span style="font-family:'${selectedFont}',cursive;font-size:2rem;">${val}</span>`
        : `<span class="text-muted" style="font-size:1rem;">Your signature will appear here</span>`;
}

function typeToDataURL() {
    if (!typeInput.value.trim()) return null;
    const offCanvas = document.createElement('canvas');
    offCanvas.width  = 500;
    offCanvas.height = 120;
    const ctx = offCanvas.getContext('2d');
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, offCanvas.width, offCanvas.height);
    ctx.fillStyle = '#1e293b';
    ctx.font      = `72px '${selectedFont}', cursive`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(typeInput.value.trim(), 250, 60);
    return offCanvas.toDataURL('image/png');
}

// ── Upload Tab ─────────────────────────────────────────────
const uploadZone  = document.getElementById('upload-zone');
const sigFileInput = document.getElementById('sig-file-input');
const sigBrowseBtn = document.getElementById('sig-browse-btn');
let uploadedDataURL = null;

sigBrowseBtn.addEventListener('click', () => sigFileInput.click());
uploadZone.addEventListener('dragover', e => { e.preventDefault(); uploadZone.classList.add('drag-over'); });
uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('drag-over'));
uploadZone.addEventListener('drop', e => {
    e.preventDefault();
    uploadZone.classList.remove('drag-over');
    handleSigFile(e.dataTransfer.files[0]);
});
sigFileInput.addEventListener('change', e => handleSigFile(e.target.files[0]));

function handleSigFile(file) {
    if (!file || !file.type.startsWith('image/')) {
        alert('Please upload a PNG or JPEG image.'); return;
    }
    const reader = new FileReader();
    reader.onload = ev => {
        uploadedDataURL = ev.target.result;
        uploadZone.innerHTML = `<img src="${uploadedDataURL}" alt="Uploaded Signature"><br>
            <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="clear-upload">Remove</button>`;
        document.getElementById('clear-upload').addEventListener('click', () => {
            uploadedDataURL = null;
            uploadZone.innerHTML = `<i class="fa-solid fa-image fa-2x text-muted mb-2"></i>
                <p class="text-muted mb-1 small">Click or drag &amp; drop a PNG/JPG signature image</p>
                <input type="file" id="sig-file-input" accept="image/png,image/jpeg" style="display:none;">
                <button type="button" class="btn btn-sm btn-outline-primary mt-1" id="sig-browse-btn">Browse File</button>`;
            document.getElementById('sig-browse-btn').addEventListener('click', () => document.getElementById('sig-file-input').click());
            document.getElementById('sig-file-input').addEventListener('change', e => handleSigFile(e.target.files[0]));
        });
    };
    reader.readAsDataURL(file);
}

// ── Form Submit ────────────────────────────────────────────
document.getElementById('submit-sign-btn').addEventListener('click', function () {
    let sigData = null;

    if (activeTab === 'draw') {
        if (signaturePad.isEmpty()) { alert('Please draw your signature.'); return; }
        sigData = signaturePad.toDataURL();
    } else if (activeTab === 'type') {
        if (!typeInput.value.trim()) { alert('Please type your name for the signature.'); return; }
        sigData = typeToDataURL();
    } else if (activeTab === 'upload') {
        if (!uploadedDataURL) { alert('Please upload a signature image.'); return; }
        sigData = uploadedDataURL;
    }

    if (!document.getElementById('photo_data').value) {
        alert('Please capture a live photo.'); return;
    }

    document.getElementById('signature_data').value = sigData;
    document.getElementById('sign-form').submit();
});

// ── Decline Button ─────────────────────────────────────────
document.getElementById('decline-btn').addEventListener('click', function () {
    const modal = new bootstrap.Modal(document.getElementById('declineModal'));
    modal.show();
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
