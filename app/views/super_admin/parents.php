<?php $pageTitle = 'All Parents'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1e293b;">All Parents</h4>
        <p class="text-muted mb-0" style="font-size:.87rem;"><?= $total ?> parent<?= $total !== 1 ? 's' : '' ?> across all schools</p>
    </div>
    <form class="d-flex gap-2" method="get">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name or phone…" value="<?= Helpers::e($search) ?>" style="width:220px;">
        <button class="btn btn-sm btn-outline-primary">Search</button>
        <?php if ($search): ?><a href="?" class="btn btn-sm btn-outline-secondary">Clear</a><?php endif; ?>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Parent</th><th>Phone</th><th>School</th><th>Children</th><th>Status</th><th>Joined</th></tr>
            </thead>
            <tbody>
            <?php foreach ($parents as $p): ?>
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:34px;height:34px;background:#fdf2f8;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#db2777;font-size:.9rem;flex-shrink:0;">
                            <?= strtoupper(substr($p->full_name, 0, 1)) ?>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:.87rem;"><?= Helpers::e($p->full_name) ?></div>
                            <small class="text-muted"><?= Helpers::e($p->email) ?></small>
                        </div>
                    </div>
                </td>
                <td style="font-size:.85rem;"><?= Helpers::e($p->phone ?? '—') ?></td>
                <td>
                    <span class="badge" style="background:#eff6ff;color:#1d4ed8;font-weight:500;">
                        <?= Helpers::e($p->school_name ?? 'Unknown') ?>
                    </span>
                </td>
                <td>
                    <span class="badge bg-secondary"><?= $p->children_count ?? 0 ?> child<?= ($p->children_count ?? 0) !== 1 ? 'ren' : '' ?></span>
                </td>
                <td>
                    <span class="badge bg-<?= $p->status === 'active' ? 'success' : 'secondary' ?>"><?= ucfirst($p->status) ?></span>
                </td>
                <td style="font-size:.82rem;color:#64748b;"><?= Helpers::formatDate($p->created_at ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($parents)): ?>
            <tr><td colspan="6" class="text-center py-4 text-muted">No parents found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="card-footer bg-white d-flex align-items-center justify-content-between" style="border-radius:0 0 14px 14px;">
        <small class="text-muted">Showing <?= count($parents) ?> of <?= $total ?></small>
        <nav><ul class="pagination pagination-sm mb-0">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
        </ul></nav>
    </div>
    <?php endif; ?>
</div>
