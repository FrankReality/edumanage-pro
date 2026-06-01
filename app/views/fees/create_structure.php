<?php $errors=Session::get("form_errors")??[]; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Create Fee Structure</h4></div>
    <a href="<?=Helpers::url('fees/structures')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="card" style="max-width:700px"><div class="card-body p-4">
<p class="text-muted small">After creating a fee structure, it will be automatically assigned to all students in the selected academic year and class.</p>
<form method="POST" action="<?=Helpers::url('fees/structures/store')?>">
<?=Helpers::csrfField()?>
<div class="row g-3">
    <div class="col-md-8"><label class="form-label fw-semibold">Fee Type *</label><input type="text" name="fee_type" class="form-control <?=isset($errors['fee_type'])?'is-invalid':''?>" placeholder="e.g. Tuition Fee, Activity Fee"><div class="invalid-feedback"><?=$errors['fee_type']??''?></div></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Amount (GH₵) *</label><input type="number" name="amount" class="form-control <?=isset($errors['amount'])?'is-invalid':''?>" step="0.01" min="0.01" placeholder="0.00"><div class="invalid-feedback"><?=$errors['amount']??''?></div></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Academic Year *</label>
        <select name="academic_year_id" class="form-select <?=isset($errors['academic_year_id'])?'is-invalid':''?>">
            <option value="">Select year</option>
            <?php foreach($years as $y): ?><option value="<?=$y->id?>"><?=Helpers::e($y->year_label)?></option><?php endforeach; ?>
        </select><div class="invalid-feedback"><?=$errors['academic_year_id']??''?></div>
    </div>
    <div class="col-md-6"><label class="form-label fw-semibold">Specific Class (optional)</label>
        <select name="class_id" class="form-select">
            <option value="">All Classes</option>
            <?php foreach($classes as $cls): ?><option value="<?=$cls->id?>"><?=Helpers::e($cls->class_name.' '.$cls->section)?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6"><label class="form-label fw-semibold">Due Date *</label><input type="date" name="due_date" class="form-control <?=isset($errors['due_date'])?'is-invalid':''?>"><div class="invalid-feedback"><?=$errors['due_date']??''?></div></div>
    <div class="col-12"><label class="form-label fw-semibold">Description</label><textarea name="description" class="form-control" rows="2" placeholder="Optional description"></textarea></div>
    <div class="col-12 pt-2"><button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>Create & Assign</button></div>
</div>
</form>
</div></div>
