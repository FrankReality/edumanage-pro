<?php $errors=Session::get("form_errors")??[]; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Add Subject</h4></div>
    <a href="<?=Helpers::url('subjects')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="card" style="max-width:600px"><div class="card-body p-4">
<form method="POST" action="<?=Helpers::url('subjects/store')?>">
<?=Helpers::csrfField()?>
<div class="row g-3">
    <div class="col-md-8"><label class="form-label fw-semibold">Subject Name *</label><input type="text" name="subject_name" class="form-control"><div class="invalid-feedback"><?=$errors['subject_name']??''?></div></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Code *</label><input type="text" name="subject_code" class="form-control <?=isset($errors['subject_code'])?'is-invalid':''?>" placeholder="MATH01"><div class="invalid-feedback"><?=$errors['subject_code']??''?></div></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Credit Hours</label><input type="number" name="credit_hours" class="form-control" min="1" max="10" value="3"></div>
    <div class="col-12"><label class="form-label fw-semibold">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
    <div class="col-12 pt-2"><button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>Save Subject</button></div>
</div>
</form>
</div></div>
