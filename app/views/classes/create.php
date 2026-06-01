<?php $errors=Session::get("form_errors")??[]; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Add Class</h4></div>
    <a href="<?=Helpers::url('classes')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="card" style="max-width:600px"><div class="card-body p-4">
<form method="POST" action="<?=Helpers::url('classes/store')?>">
<?=Helpers::csrfField()?>
<div class="row g-3">
    <div class="col-12"><label class="form-label fw-semibold">Academic Year *</label>
        <select name="academic_year_id" class="form-select <?=isset($errors['academic_year_id'])?'is-invalid':''?>">
            <option value="">Select year</option>
            <?php foreach($years as $y): ?><option value="<?=$y->id?>"><?=Helpers::e($y->year_label)?></option><?php endforeach; ?>
        </select><div class="invalid-feedback"><?=$errors['academic_year_id']??''?></div>
    </div>
    <div class="col-md-6"><label class="form-label fw-semibold">Class Name *</label><input type="text" name="class_name" class="form-control" placeholder="e.g. Grade 7"><div class="invalid-feedback"><?=$errors['class_name']??''?></div></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Section</label><input type="text" name="section" class="form-control" placeholder="e.g. A"></div>
    <div class="col-12"><label class="form-label fw-semibold">Capacity</label><input type="number" name="capacity" class="form-control" min="1" max="100" value="40"></div>
    <div class="col-12 pt-2"><button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>Save Class</button></div>
</div>
</form>
</div></div>
