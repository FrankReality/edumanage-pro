<?php $isEdit = !empty($plan); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold"><?= $isEdit ? 'Edit Plan' : 'Create Plan' ?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="<?= Helpers::url('superadmin/settings?tab=plans') ?>">Plans</a></li>
            <li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Create' ?></li>
        </ol></nav>
    </div>
    <a href="<?= Helpers::url('superadmin/settings?tab=plans') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card">
    <div class="card-header fw-semibold"><i class="bi bi-receipt me-2"></i><?= $isEdit ? 'Edit' : 'New' ?> Subscription Plan</div>
    <div class="card-body p-4">
        <form method="POST" action="<?= $isEdit ? Helpers::url('superadmin/plans/update/'.$plan->id) : Helpers::url('superadmin/plans/store') ?>">
            <?= Helpers::csrfField() ?>
            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label fw-semibold">Plan Name *</label>
                    <input type="text" name="name" class="form-control" value="<?= Helpers::e($plan->name ?? '') ?>"
                           placeholder="e.g. Starter, Standard, Premium" required>
                </div>

                <div class="col-sm-6">
                    <label class="form-label fw-semibold">Monthly Price (GH₵)</label>
                    <div class="input-group">
                        <span class="input-group-text">GH₵</span>
                        <input type="number" name="price_monthly" class="form-control" step="0.01" min="0"
                               value="<?= $plan->price_monthly ?? '0.00' ?>">
                    </div>
                </div>

                <div class="col-sm-6">
                    <label class="form-label fw-semibold">Yearly Price (GH₵)</label>
                    <div class="input-group">
                        <span class="input-group-text">GH₵</span>
                        <input type="number" name="price_yearly" class="form-control" step="0.01" min="0"
                               value="<?= $plan->price_yearly ?? '0.00' ?>">
                    </div>
                </div>

                <div class="col-sm-4">
                    <label class="form-label fw-semibold">Max Students</label>
                    <input type="number" name="max_students" class="form-control" min="0"
                           value="<?= $plan->max_students ?? 50 ?>">
                    <div class="form-text">0 = unlimited</div>
                </div>

                <div class="col-sm-4">
                    <label class="form-label fw-semibold">Max Teachers</label>
                    <input type="number" name="max_teachers" class="form-control" min="0"
                           value="<?= $plan->max_teachers ?? 10 ?>">
                    <div class="form-text">0 = unlimited</div>
                </div>

                <div class="col-sm-4">
                    <label class="form-label fw-semibold">Max Classes</label>
                    <input type="number" name="max_classes" class="form-control" min="0"
                           value="<?= $plan->max_classes ?? 5 ?>">
                    <div class="form-text">0 = unlimited</div>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                               <?= ($plan->is_active ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="isActive">Active (visible to schools)</label>
                    </div>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bi bi-save me-1"></i><?= $isEdit ? 'Update Plan' : 'Create Plan' ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>
