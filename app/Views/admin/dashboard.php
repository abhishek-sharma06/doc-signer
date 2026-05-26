<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container-fluid mt-5 px-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa-solid fa-gauge-high text-dark me-2"></i>Admin Dashboard</h2>
        <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload & Assign Document
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card dash-card bg-primary text-white border-0">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-1">Total Assigned</h6>
                        <h2 class="mb-0 fw-bold"><?= count($assignments) ?></h2>
                    </div>
                    <div class="fs-1 text-white-50"><i class="fa-solid fa-file-signature"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dash-card bg-success text-white border-0">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-1">Completed</h6>
                        <h2 class="mb-0 fw-bold"><?= count(array_filter($assignments, fn($a) => $a['status'] === 'Signed')) ?></h2>
                    </div>
                    <div class="fs-1 text-white-50"><i class="fa-solid fa-check-double"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dash-card bg-warning text-dark border-0">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-dark-50 text-uppercase fw-bold mb-1">Pending</h6>
                        <h2 class="mb-0 fw-bold"><?= count(array_filter($assignments, fn($a) => $a['status'] === 'Pending')) ?></h2>
                    </div>
                    <div class="fs-1 text-dark-50" style="opacity:0.5"><i class="fa-solid fa-clock-rotate-left"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dash-card bg-danger text-white border-0">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-1">Declined</h6>
                        <h2 class="mb-0 fw-bold"><?= count(array_filter($assignments, fn($a) => $a['status'] === 'Declined')) ?></h2>
                    </div>
                    <div class="fs-1 text-white-50"><i class="fa-solid fa-file-circle-xmark"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card dash-card">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Document Assignments</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Document</th>
                            <th>Assigned To</th>
                            <th>Date Assigned</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($assignments)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No documents assigned yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($assignments as $a): ?>
                                <tr>
                                    <td class="ps-4 fw-medium"><i class="fa-solid fa-file-pdf text-danger me-2"></i><?= htmlspecialchars($a['title']) ?></td>
                                    <td>
                                        <div><?= htmlspecialchars($a['user_name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($a['user_email']) ?></small>
                                    </td>
                                    <td><?= date('M d, Y H:i', strtotime($a['assigned_at'])) ?></td>
                                    <td>
                                        <?php if ($a['status'] === 'Signed'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">Signed</span>
                                        <?php elseif ($a['status'] === 'Declined'): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger"><i class="fa-solid fa-circle-xmark me-1"></i>Declined</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">Pending</span>
                                        <?php endif; ?>
                                        <?php if ($a['status'] === 'Declined' && !empty($a['decline_reason'])): ?>
                                            <div class="mt-1">
                                                <small class="text-danger"><i class="fa-solid fa-comment-dots me-1"></i><?= htmlspecialchars($a['decline_reason']) ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= $base_url ?>/<?= htmlspecialchars($a['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Original PDF"><i class="fa-regular fa-eye"></i></a>
                                        <?php if ($a['status'] === 'Signed'): ?>
                                            <a href="<?= $base_url ?>/admin/receipt/<?= $a['id'] ?>" class="btn btn-sm btn-success ms-1" title="View Certificate"><i class="fa-solid fa-file-invoice"></i> Certificate</a>
                                        <?php endif; ?>
                                        <form action="<?= $base_url ?>/admin/delete-assignment/<?= $a['id'] ?>" method="POST" class="d-inline ms-1" onsubmit="return confirm('Are you sure you want to delete this document assignment and its certificate? This action cannot be undone.');">
                                            <input type="hidden" name="csrf_token" value="<?= $this->generateCsrfToken() ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Assignment"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold">Upload & Assign Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= $base_url ?>/admin/upload" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= $this->generateCsrfToken() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Document Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. NDA Agreement">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Select PDF File</label>
                        <input type="file" name="document" class="form-control" accept=".pdf" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Assign to User</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Select User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['full_name']) ?> (<?= htmlspecialchars($u['email']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
