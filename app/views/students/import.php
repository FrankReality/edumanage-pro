<?php $skipped = Session::get('import_skipped') ?? []; Session::remove('import_skipped'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Import Students</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="<?=Helpers::url('students')?>">Students</a></li>
            <li class="breadcrumb-item active">Bulk Import</li>
        </ol></nav>
    </div>
    <a href="<?=Helpers::url('students')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="row g-4">
    <!-- Upload Card -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-upload me-2"></i>Upload File</div>
            <div class="card-body p-4">
                <form method="POST" action="<?=Helpers::url('students/import')?>" enctype="multipart/form-data">
                    <?=Helpers::csrfField()?>
                    <!-- Drop zone -->
                    <div id="dropZone" class="border border-2 border-dashed rounded-3 text-center p-5 mb-3"
                         style="border-color:#c7d2fe!important;cursor:pointer;background:#f8f9ff;transition:background .2s;">
                        <i class="bi bi-file-earmark-spreadsheet display-5 text-primary mb-2"></i>
                        <div class="fw-semibold text-primary mb-1">Drag &amp; drop your file here</div>
                        <div class="text-muted small mb-3">or click to browse — accepts .csv and .xlsx</div>
                        <input type="file" name="import_file" id="importFile" accept=".csv,.xlsx"
                               class="d-none" required>
                        <button type="button" class="btn btn-outline-primary btn-sm"
                                onclick="document.getElementById('importFile').click()">
                            <i class="bi bi-folder2-open me-1"></i>Browse File
                        </button>
                        <div id="fileName" class="mt-2 small text-success fw-semibold"></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-cloud-upload me-1"></i>Import Students
                        </button>
                        <a href="<?=Helpers::url('students/import/template')?>" class="btn btn-outline-secondary">
                            <i class="bi bi-download me-1"></i>Download Template
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Skipped rows -->
        <?php if (!empty($skipped)): ?>
        <div class="card mt-4 border-warning">
            <div class="card-header bg-warning bg-opacity-10 text-warning fw-semibold">
                <i class="bi bi-exclamation-triangle me-2"></i><?=count($skipped)?> Row(s) Skipped
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush" style="max-height:260px;overflow-y:auto;font-size:.83rem;">
                    <?php foreach ($skipped as $msg): ?>
                    <li class="list-group-item text-danger"><i class="bi bi-x-circle me-2"></i><?=Helpers::e($msg)?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Guide Card -->
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header fw-semibold"><i class="bi bi-list-check me-2"></i>Required Columns</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0" style="font-size:.82rem;">
                    <thead class="table-light"><tr><th>Column</th><th>Required</th><th>Example</th></tr></thead>
                    <tbody>
                        <tr><td class="fw-semibold">full_name</td><td><span class="badge bg-danger">Yes</span></td><td>John Doe</td></tr>
                        <tr><td class="fw-semibold">email</td><td><span class="badge bg-danger">Yes</span></td><td>john@example.com</td></tr>
                        <tr><td class="fw-semibold">class_name</td><td><span class="badge bg-danger">Yes</span></td><td>Grade 1 A</td></tr>
                        <tr><td class="fw-semibold">phone</td><td><span class="badge bg-secondary">Optional</span></td><td>0551234567</td></tr>
                        <tr><td class="fw-semibold">gender</td><td><span class="badge bg-secondary">Optional</span></td><td>male / female</td></tr>
                        <tr><td class="fw-semibold">date_of_birth</td><td><span class="badge bg-secondary">Optional</span></td><td>2012-05-20</td></tr>
                        <tr><td class="fw-semibold">parent_name</td><td><span class="badge bg-secondary">Optional</span></td><td>Mr Doe</td></tr>
                        <tr><td class="fw-semibold">parent_phone</td><td><span class="badge bg-secondary">Optional</span></td><td>0241234567</td></tr>
                        <tr><td class="fw-semibold">parent_email</td><td><span class="badge bg-secondary">Optional</span></td><td>mr.doe@example.com</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-info-circle me-2"></i>Notes</div>
            <div class="card-body" style="font-size:.83rem;color:#475569;">
                <ul class="mb-0 ps-3">
                    <li class="mb-1">The first row must be the header row with exact column names.</li>
                    <li class="mb-1"><strong>class_name</strong> must match an existing class (e.g. "Grade 1 A"). It is case-insensitive.</li>
                    <li class="mb-1">Duplicate emails are skipped — each student must have a unique email.</li>
                    <li class="mb-1">Default password for all imported students: <code>EduManage@1</code> — ask students to change it on first login.</li>
                    <li class="mb-1">If parent columns are provided, a parent account is automatically created and linked.</li>
                    <li>Supports <strong>.csv</strong> and <strong>.xlsx</strong> (Excel) formats.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($classes)): ?>
<div class="card mt-4">
    <div class="card-header fw-semibold"><i class="bi bi-grid me-2"></i>Available Classes (for class_name column)</div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($classes as $cls): ?>
            <span class="badge bg-light text-dark border" style="font-size:.82rem;">
                <?=Helpers::e($cls->class_name . ' ' . $cls->section)?>
            </span>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
(function(){
    const dz = document.getElementById('dropZone');
    const fi = document.getElementById('importFile');
    const fn = document.getElementById('fileName');

    fi.addEventListener('change', function(){
        fn.textContent = this.files[0] ? this.files[0].name : '';
    });

    dz.addEventListener('dragover', function(e){
        e.preventDefault();
        dz.style.background = '#ede9fe';
    });
    dz.addEventListener('dragleave', function(){
        dz.style.background = '#f8f9ff';
    });
    dz.addEventListener('drop', function(e){
        e.preventDefault();
        dz.style.background = '#f8f9ff';
        const file = e.dataTransfer.files[0];
        if (!file) return;
        const ext = file.name.split('.').pop().toLowerCase();
        if (!['csv','xlsx'].includes(ext)) {
            alert('Only .csv and .xlsx files are supported.');
            return;
        }
        const dt = new DataTransfer();
        dt.items.add(file);
        fi.files = dt.files;
        fn.textContent = file.name;
    });
})();
</script>
