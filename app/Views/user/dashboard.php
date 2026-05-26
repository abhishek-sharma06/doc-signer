<?php include __DIR__ . '/../layout/header.php'; ?>

<?php
$total_docs    = count($documents);
$signed_docs   = count(array_filter($documents, fn($d) => $d['status'] === 'Signed'));
$declined_docs = count(array_filter($documents, fn($d) => $d['status'] === 'Declined'));
$pending_docs  = $total_docs - $signed_docs - $declined_docs;
?>

<div class="container mt-5">
    <!-- Header Page title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fa-solid fa-layer-group text-primary me-2"></i>My Documents</h2>
            <p class="text-muted mb-0">Manage, sign, and view security certificates for your assigned documents</p>
        </div>
        <span class="badge bg-primary rounded-pill px-4 py-2 fs-6 shadow-sm">
            <i class="fa-regular fa-user me-2"></i> <?= htmlspecialchars($user['full_name']) ?>
        </span>
    </div>

    <!-- Statistics Section -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card stat-card bg-primary shadow-sm h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 1px;">Total Documents</h6>
                        <h2 class="mb-0 fw-bold display-6"><?= $total_docs ?></h2>
                    </div>
                    <div class="fs-1 text-white-50"><i class="fa-solid fa-file-lines"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-success shadow-sm h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 1px;">Signed</h6>
                        <h2 class="mb-0 fw-bold display-6"><?= $signed_docs ?></h2>
                    </div>
                    <div class="fs-1 text-white-50"><i class="fa-solid fa-file-circle-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-warning shadow-sm h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 1px;">Pending Action</h6>
                        <h2 class="mb-0 fw-bold display-6"><?= $pending_docs ?></h2>
                    </div>
                    <div class="fs-1 text-white-50"><i class="fa-solid fa-file-circle-exclamation"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-danger shadow-sm h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 1px;">Declined</h6>
                        <h2 class="mb-0 fw-bold display-6"><?= $declined_docs ?></h2>
                    </div>
                    <div class="fs-1 text-white-50"><i class="fa-solid fa-file-circle-xmark"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <?php if (empty($documents)): ?>
            <div class="col-12 text-center py-5 bg-white rounded-4 border shadow-sm">
                <div class="text-muted mb-3"><i class="fa-regular fa-folder-open fa-4x text-light"></i></div>
                <h4 class="fw-bold">No documents assigned yet</h4>
                <p class="text-muted">When an administrator assigns a document to you, it will show up here.</p>
            </div>
        <?php else: ?>
            <div class="col-12">
                <!-- Toolbar for Live Search and Filtering -->
                <div class="row g-3 mb-4 align-items-center">
                    <div class="col-md-8 col-lg-9">
                        <div class="input-group shadow-sm rounded-3">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" id="dashboardSearch" class="form-control border-start-0" placeholder="Search documents by title...">
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <select id="statusFilter" class="form-select shadow-sm">
                            <option value="all">All Documents</option>
                            <option value="signed">Signed</option>
                            <option value="pending">Pending</option>
                            <option value="declined">Declined</option>
                        </select>
                    </div>
                </div>

                <!-- Document Table Card -->
                <div class="card dash-card border shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light border-bottom">
                                    <tr>
                                        <th class="ps-4 py-3 text-uppercase font-monospace text-muted" style="font-size: 0.75rem;">Document Title</th>
                                        <th class="py-3 text-uppercase font-monospace text-muted" style="font-size: 0.75rem;">Date Assigned</th>
                                        <th class="py-3 text-uppercase font-monospace text-muted" style="font-size: 0.75rem;">Status</th>
                                        <th class="text-end pe-4 py-3 text-uppercase font-monospace text-muted" style="font-size: 0.75rem;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="documentTableBody">
                                    <?php foreach ($documents as $doc): ?>
                                        <tr class="document-row" data-title="<?= htmlspecialchars(strtolower($doc['title'])) ?>" data-status="<?= htmlspecialchars(strtolower($doc['status'])) ?>">
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="dash-icon-box bg-light text-danger me-3" style="width: 42px; height: 42px; font-size: 1.2rem; border-radius: 0.5rem;">
                                                        <i class="fa-solid fa-file-pdf"></i>
                                                    </div>
                                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($doc['title']) ?></span>
                                                </div>
                                            </td>
                                            <td class="text-muted"><?= date('M d, Y H:i', strtotime($doc['created_at'])) ?></td>
                                             <td>
                                                <?php if ($doc['status'] === 'Signed'): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill"><i class="fa-solid fa-circle-check me-1"></i>Signed</span>
                                                <?php elseif ($doc['status'] === 'Declined'): ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill"><i class="fa-solid fa-circle-xmark me-1"></i>Declined</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning px-3 py-2 rounded-pill"><i class="fa-solid fa-circle-exclamation me-1"></i>Pending</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end pe-4">
                                                <?php if ($doc['status'] === 'Signed'): ?>
                                                    <a href="<?= $base_url ?>/user/receipt/<?= $doc['assignment_id'] ?>" class="btn btn-sm btn-success"><i class="fa-solid fa-file-invoice me-1"></i>View Certificate</a>
                                                <?php elseif ($doc['status'] === 'Declined'): ?>
                                                    <span class="text-muted small"><i class="fa-solid fa-ban me-1"></i>Declined</span>
                                                <?php else: ?>
                                                    <a href="<?= $base_url ?>/user/sign/<?= $doc['assignment_id'] ?>" class="btn btn-sm btn-primary px-3"><i class="fa-solid fa-pen-nib me-1"></i>Review &amp; Sign</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    
                                    <!-- Dynamic Empty Row -->
                                    <tr id="noResultsRow" style="display: none;">
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <div class="mb-2"><i class="fa-regular fa-face-frown fa-2x"></i></div>
                                            <span>No documents match your search query or status filter.</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Client-Side Instant Live Search & Filtering -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('dashboardSearch');
    const statusFilter = document.getElementById('statusFilter');
    const rows = document.querySelectorAll('.document-row');
    const noResultsRow = document.getElementById('noResultsRow');

    if (!searchInput || !statusFilter) return;

    function filterTable() {
        const query = searchInput.value.trim().toLowerCase();
        const selectedStatus = statusFilter.value;
        let visibleCount = 0;

        rows.forEach(row => {
            const title = row.getAttribute('data-title');
            const status = row.getAttribute('data-status');

            const matchesQuery = title.includes(query);
            const matchesStatus = (selectedStatus === 'all' || status === selectedStatus);

            if (matchesQuery && matchesStatus) {
                row.removeAttribute('style');
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            noResultsRow.removeAttribute('style');
        } else {
            noResultsRow.style.display = 'none';
        }
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
