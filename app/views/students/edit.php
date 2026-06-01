<?php $errors=Session::get("form_errors")??[]; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Edit Student</h4></div>
    <a href="<?=Helpers::url('students/show/'.$student->id)?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="card"><div class="card-body p-4">
<form method="POST" action="<?=Helpers::url('students/update/'.$student->id)?>" enctype="multipart/form-data">
<?=Helpers::csrfField()?>
<div class="row g-3">
    <div class="col-md-6"><label class="form-label fw-semibold">Full Name *</label><input type="text" name="full_name" class="form-control" value="<?=Helpers::e($student->full_name)?>"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Phone</label><input type="text" name="phone" class="form-control" value="<?=Helpers::e($student->phone)?>"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Class *</label>
        <select name="class_id" class="form-select">
            <?php foreach($classes as $cls): ?><option value="<?=$cls->id?>" <?=$student->class_id==$cls->id?'selected':''?>><?=Helpers::e($cls->class_name.' '.$cls->section)?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6"><label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select">
            <option value="active" <?=$student->status==='active'?'selected':''?>>Active</option>
            <option value="inactive" <?=$student->status==='inactive'?'selected':''?>>Inactive</option>
        </select>
    </div>
    <div class="col-md-4"><label class="form-label fw-semibold">Date of Birth</label><input type="date" name="date_of_birth" class="form-control" value="<?=Helpers::e($student->date_of_birth??'')?>"></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Gender</label>
        <select name="gender" class="form-select">
            <option value="">Select</option>
            <option value="male" <?=($student->gender??'')==='male'?'selected':''?>>Male</option>
            <option value="female" <?=($student->gender??'')==='female'?'selected':''?>>Female</option>
        </select>
    </div>
    <div class="col-md-4"><label class="form-label fw-semibold">Admission Date</label><input type="date" name="admission_date" class="form-control" value="<?=Helpers::e($student->admission_date??'')?>"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Guardian Name</label><input type="text" name="guardian_name" class="form-control" value="<?=Helpers::e($student->guardian_name??'')?>"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Guardian Phone</label><input type="text" name="guardian_phone" class="form-control" value="<?=Helpers::e($student->guardian_phone??'')?>"></div>
    <div class="col-12"><label class="form-label fw-semibold">Address</label><textarea name="address" class="form-control" rows="2"><?=Helpers::e($student->address??'')?></textarea></div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Photo <small class="text-muted fw-normal">(leave blank to keep current)</small></label>
        <?php if (!empty($student->photo)): ?>
        <div class="mb-2">
            <img src="<?=Helpers::imgUrl($student->photo)?>" alt="Current photo"
                 style="width:64px;height:64px;object-fit:cover;border-radius:50%;border:2px solid #e2e8f0;">
            <small class="ms-2 text-muted">Current photo</small>
        </div>
        <?php endif; ?>
        <input type="file" name="photo" id="photoInput" accept="image/*" class="form-control">
        <div class="mt-2"><img id="photoPreview" src="" alt="" style="display:none;width:64px;height:64px;object-fit:cover;border-radius:50%;border:2px solid #e2e8f0;"></div>
    </div>
    <div class="col-12 pt-2"><button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>Update Student</button></div>
</div>
</form>
</div></div>
<script>
document.getElementById('photoInput').addEventListener('change', function(){
    const prev = document.getElementById('photoPreview');
    if (this.files[0]) {
        const r = new FileReader();
        r.onload = e => { prev.src = e.target.result; prev.style.display = 'block'; };
        r.readAsDataURL(this.files[0]);
    } else { prev.style.display = 'none'; }
});
</script>
