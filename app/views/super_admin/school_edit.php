<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Edit School</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="<?= Helpers::url('superadmin/schools') ?>">Schools</a></li>
            <li class="breadcrumb-item active"><?= Helpers::e($school->name) ?></li>
        </ol></nav>
    </div>
    <a href="<?= Helpers::url('superadmin/schools') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row g-4">
    <!-- School Profile -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-building me-2"></i>School Profile</div>
            <div class="card-body p-4">
                <form method="POST" action="<?= Helpers::url('superadmin/schools/update/'.$school->id) ?>" enctype="multipart/form-data">
                    <?= Helpers::csrfField() ?>
                    <div class="row g-3">

                        <!-- Logo -->
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">School Logo</label>
                            <div class="d-flex align-items-center gap-3 mb-1">
                                <?php if (!empty($school->logo)): ?>
                                <img src="<?= Helpers::imgUrl($school->logo) ?>" alt="Logo"
                                     style="width:64px;height:64px;object-fit:contain;border-radius:10px;border:2px solid #e2e8f0;background:#f8fafc;padding:3px;">
                                <?php else: ?>
                                <div style="width:64px;height:64px;border-radius:10px;border:2px dashed #c7d2fe;background:#f8f9ff;display:flex;align-items:center;justify-content:center;font-size:1.6rem;">&#127979;</div>
                                <?php endif; ?>
                                <input type="file" name="logo" accept="image/*" class="form-control" style="max-width:220px;">
                            </div>
                            <div class="form-text">JPG or PNG, max 2 MB</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">School Name *</label>
                            <input type="text" name="name" class="form-control" value="<?= Helpers::e($school->name) ?>" required>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Email *</label>
                            <input type="email" name="email" class="form-control" value="<?= Helpers::e($school->email) ?>" required>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= Helpers::e($school->phone ?? '') ?>">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea name="address" class="form-control" rows="2"><?= Helpers::e($school->address ?? '') ?></textarea>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="active"    <?= $school->status === 'active'    ? 'selected' : '' ?>>Active</option>
                                <option value="suspended" <?= $school->status === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                                <option value="inactive"  <?= $school->status === 'inactive'  ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Slug (read-only)</label>
                            <input type="text" class="form-control" value="<?= Helpers::e($school->slug) ?>" disabled style="background:#f8fafc;">
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-save me-1"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Subscription & Info -->
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header fw-semibold"><i class="bi bi-receipt me-2"></i>Subscription</div>
            <div class="card-body p-4">
                <?php if ($sub): ?>
                <table class="table table-sm mb-3" style="font-size:.85rem;">
                    <tr><td class="text-muted">Plan</td><td class="fw-semibold"><?= Helpers::e($sub->plan_id) ?></td></tr>
                    <tr><td class="text-muted">Status</td><td><span class="badge bg-<?= $sub->status === 'active' ? 'success' : 'warning text-dark' ?>"><?= ucfirst($sub->status) ?></span></td></tr>
                    <tr><td class="text-muted">Expires</td><td class="fw-semibold"><?= Helpers::formatDate($sub->end_date) ?></td></tr>
                </table>
                <?php else: ?>
                <p class="text-muted mb-3" style="font-size:.85rem;">No active subscription.</p>
                <?php endif; ?>

                <!-- Quick plan grant -->
                <form method="POST" action="<?= Helpers::url('superadmin/grant-plan/'.$school->id) ?>">
                    <?= Helpers::csrfField() ?>
                    <div class="row g-2">
                        <div class="col-7">
                            <select name="plan_id" class="form-select form-select-sm">
                                <?php foreach ($plans as $p): ?>
                                <option value="<?= $p->id ?>" <?= ($sub && $sub->plan_id == $p->id) ? 'selected' : '' ?>>
                                    <?= Helpers::e($p->name) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-3">
                            <input type="number" name="months" class="form-control form-control-sm" value="12" min="1" max="60" placeholder="mo">
                        </div>
                        <div class="col-2">
                            <button type="submit" class="btn btn-sm btn-primary w-100">Set</button>
                        </div>
                    </div>
                    <div class="form-text">Months to grant</div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-info-circle me-2"></i>School Info</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-0" style="font-size:.84rem;">
                    <tr><td class="text-muted">School ID</td><td class="fw-semibold">#<?= $school->id ?></td></tr>
                    <tr><td class="text-muted">Registered</td><td><?= Helpers::formatDate($school->created_at ?? '') ?></td></tr>
                    <tr>
                        <td class="text-muted">Actions</td>
                        <td>
                            <form method="POST" action="<?= Helpers::url('superadmin/login-as/'.$school->id) ?>" class="d-inline">
                                <?= Helpers::csrfField() ?>
                                <button class="btn btn-xs btn-outline-primary" style="font-size:.73rem;padding:2px 8px;">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Login As
                                </button>
                            </form>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
