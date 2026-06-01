<?php $errors=Session::get("form_errors")??[]; $old=Session::getOld(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Add Student</h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small"><li class="breadcrumb-item"><a href="<?=Helpers::url('students')?>">Students</a></li><li class="breadcrumb-item active">Add</li></ol></nav></div>
    <a href="<?=Helpers::url('students')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="card"><div class="card-body p-4">
<form method="POST" action="<?=Helpers::url('students/store')?>" enctype="multipart/form-data">
<?=Helpers::csrfField()?>
<div class="row g-3">
    <div class="col-md-6"><label class="form-label fw-semibold">Full Name *</label><input type="text" name="full_name" class="form-control <?=isset($errors['full_name'])?'is-invalid':''?>" value="<?=Helpers::e($old['full_name']??"")?>"><div class="invalid-feedback"><?=$errors['full_name']??''?></div></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Username *</label><input type="text" name="username" class="form-control <?=isset($errors['username'])?'is-invalid':''?>" value="<?=Helpers::e($old['username']??"")?>"><div class="invalid-feedback"><?=$errors['username']??''?></div></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control <?=isset($errors['email'])?'is-invalid':''?>" value="<?=Helpers::e($old['email']??"")?>"><div class="invalid-feedback"><?=$errors['email']??''?></div></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Phone</label><input type="text" name="phone" class="form-control" value="<?=Helpers::e($old['phone']??"")?>"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Password *</label><input type="password" name="password" class="form-control <?=isset($errors['password'])?'is-invalid':''?>"><div class="invalid-feedback"><?=$errors['password']??''?></div></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Class *</label>
        <select name="class_id" class="form-select <?=isset($errors['class_id'])?'is-invalid':''?>">
            <option value="">Select class</option>
            <?php foreach($classes as $cls): ?><option value="<?=$cls->id?>" <?=($old['class_id']??'')==$cls->id?'selected':''?>><?=Helpers::e($cls->class_name.' '.$cls->section)?></option><?php endforeach; ?>
        </select><div class="invalid-feedback"><?=$errors['class_id']??''?></div>
    </div>
    <div class="col-md-4"><label class="form-label fw-semibold">Date of Birth</label><input type="date" name="date_of_birth" class="form-control" value="<?=Helpers::e($old['date_of_birth']??"")?>"></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Gender</label><select name="gender" class="form-select"><option value="">Select</option><option value="male">Male</option><option value="female">Female</option></select></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Admission Date</label><input type="date" name="admission_date" class="form-control" value="<?=date('Y-m-d')?>"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Guardian Name</label><input type="text" name="guardian_name" class="form-control" value="<?=Helpers::e($old['guardian_name']??"")?>"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Guardian Phone</label><input type="text" name="guardian_phone" class="form-control" value="<?=Helpers::e($old['guardian_phone']??"")?>"></div>
    <div class="col-12"><label class="form-label fw-semibold">Address</label><textarea name="address" class="form-control" rows="2"><?=Helpers::e($old['address']??"")?></textarea></div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Student Photo <small class="text-muted fw-normal">(JPG/PNG, max 2MB)</small></label>
        <input type="file" name="photo" id="photoInput" accept="image/*" class="form-control">
        <div class="mt-2"><img id="photoPreview" src="" alt="" style="display:none;width:80px;height:80px;object-fit:cover;border-radius:50%;border:2px solid #e2e8f0;"></div>
    </div>
    <div class="col-12 pt-2"><button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>Save Student</button></div>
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
