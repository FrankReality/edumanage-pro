<?php $pageTitle = 'Settings'; ?>

<div class="mb-4">
    <h4 class="mb-1 fw-bold" style="color:#1e293b;">Settings</h4>
    <p class="text-muted mb-0" style="font-size:.87rem;">Manage school profile, academic year, grading and integrations</p>
</div>

<!-- Tab Nav -->
<ul class="nav nav-pills mb-4 gap-1 flex-wrap">
    <?php
    $tabs = ['profile'=>['bi-building','School Profile'], 'academic'=>['bi-calendar3','Academic'], 'grading'=>['bi-bar-chart-line','Grading Scale'], 'integrations'=>['bi-plug','Integrations'], 'security'=>['bi-shield-lock','Security']];
    foreach ($tabs as $key => [$icon, $label]):
    ?>
    <li class="nav-item">
        <a href="?tab=<?= $key ?>" class="nav-link <?= $activeTab === $key ? 'active' : '' ?>" style="font-size:.85rem;border-radius:8px;">
            <i class="bi bi-<?= $icon ?> me-1"></i><?= $label ?>
        </a>
    </li>
    <?php endforeach; ?>
</ul>

<!-- ══════════════════════════════════
     TAB: SCHOOL PROFILE
══════════════════════════════════ -->
<?php if ($activeTab === 'profile'): ?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-building me-2"></i>School Information</div>
            <div class="card-body p-4">
                <?php if ($school): ?>
                <!-- Logo Upload -->
                <div class="mb-4 pb-4 border-bottom">
                    <label class="form-label fw-semibold" style="font-size:.83rem;">School Logo</label>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <?php if (!empty($school->logo)): ?>
                        <img src="<?= Helpers::imgUrl($school->logo) ?>" alt="School Logo"
                             style="width:72px;height:72px;object-fit:contain;border-radius:12px;border:2px solid #e2e8f0;background:#f8fafc;padding:4px;">
                        <?php else: ?>
                        <div style="width:72px;height:72px;border-radius:12px;border:2px dashed #c7d2fe;background:#f8f9ff;display:flex;align-items:center;justify-content:center;font-size:1.8rem;">&#127979;</div>
                        <?php endif; ?>
                        <form method="post" action="<?= Helpers::url('settings/upload-logo') ?>" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
                            <?= Helpers::csrfField() ?>
                            <input type="file" name="logo" accept="image/*" class="form-control form-control-sm" style="max-width:200px;" required>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Upload</button>
                        </form>
                    </div>
                    <div class="form-text">JPG or PNG, max 2 MB. Displayed in the sidebar and on student ID cards.</div>
                </div>

                <form method="post" action="<?= Helpers::url('settings/profile') ?>">
                    <?= Helpers::csrfField() ?>
                    <div class="row g-3">
                        <div class="col-sm-12">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">School Name *</label>
                            <input type="text" name="name" class="form-control" value="<?= Helpers::e($school->name) ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">Email *</label>
                            <input type="email" name="email" class="form-control" value="<?= Helpers::e($school->email) ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= Helpers::e($school->phone ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">Address</label>
                            <textarea name="address" class="form-control" rows="2"><?= Helpers::e($school->address ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">School Slug (URL identifier)</label>
                            <input type="text" class="form-control" value="<?= Helpers::e($school->slug) ?>" disabled style="background:#f8fafc;">
                            <div class="form-text">Slug cannot be changed after registration.</div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2 me-1"></i>Save Changes
                        </button>
                    </div>
                </form>
                <?php else: ?>
                <p class="text-muted">No school profile available. You may be logged in as super admin without a school context.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>System Information</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-0" style="font-size:.85rem;">
                    <tr><td class="text-muted" style="width:40%;">App Version</td><td class="fw-semibold"><?= APP_VERSION ?></td></tr>
                    <tr><td class="text-muted">Environment</td><td><span class="badge bg-<?= APP_ENV === 'production' ? 'success' : 'warning text-dark' ?>"><?= APP_ENV ?></span></td></tr>
                    <tr><td class="text-muted">Timezone</td><td class="fw-semibold"><?= date_default_timezone_get() ?></td></tr>
                    <tr><td class="text-muted">Currency</td><td class="fw-semibold"><?= PAYSTACK_CURRENCY ?></td></tr>
                    <tr><td class="text-muted">Max Upload</td><td class="fw-semibold"><?= round(MAX_UPLOAD_SIZE / 1048576, 0) ?> MB</td></tr>
                    <tr><td class="text-muted">Session Life</td><td class="fw-semibold"><?= SESSION_LIFETIME / 3600 ?> hours</td></tr>
                    <tr><td class="text-muted">Records/Page</td><td class="fw-semibold"><?= RECORDS_PER_PAGE ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════
     TAB: ACADEMIC
══════════════════════════════════ -->
<?php elseif ($activeTab === 'academic'): ?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-calendar3 me-2"></i>Academic Years</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Year</th><th>Start</th><th>End</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($years as $y): ?>
                    <tr>
                        <td class="fw-semibold"><?= Helpers::e($y->year_label) ?></td>
                        <td style="font-size:.83rem;"><?= Helpers::formatDate($y->start_date) ?></td>
                        <td style="font-size:.83rem;"><?= Helpers::formatDate($y->end_date) ?></td>
                        <td>
                            <?php if ($y->is_current): ?>
                            <span class="badge bg-success">Current</span>
                            <?php else: ?>
                            <form method="post" action="<?= Helpers::url('settings/academic-year') ?>">
                                <?= Helpers::csrfField() ?>
                                <input type="hidden" name="year_id" value="<?= $y->id ?>">
                                <button class="btn btn-sm btn-outline-success" style="font-size:.73rem;padding:2px 8px;">Set Current</button>
                            </form>
                            <?php endif; ?>
                        </td>
                        <td></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($years)): ?>
                    <tr><td colspan="5" class="text-center py-3 text-muted">No academic years yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-2"></i>Create Academic Year</div>
            <div class="card-body p-4">
                <form method="post" action="<?= Helpers::url('settings/create-year') ?>">
                    <?= Helpers::csrfField() ?>
                    <div class="row g-3">
                        <div class="col-sm-12">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">Year Label (e.g. 2024/2025)</label>
                            <input type="text" name="year_label" class="form-control" placeholder="2025/2026" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary btn-sm">Create Year</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>Current Academic Year</div>
            <div class="card-body p-4">
                <?php if ($currentYear): ?>
                <div class="text-center py-2">
                    <div style="font-size:1.8rem;font-weight:800;color:#1d4ed8;"><?= Helpers::e($currentYear->year_label) ?></div>
                    <div class="text-muted mt-1"><?= Helpers::formatDate($currentYear->start_date) ?> — <?= Helpers::formatDate($currentYear->end_date) ?></div>
                    <span class="badge bg-success mt-2">Active</span>
                </div>
                <?php else: ?>
                <p class="text-muted text-center py-3">No active academic year set. Create one and mark it as current.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════
     TAB: GRADING SCALE
══════════════════════════════════ -->
<?php elseif ($activeTab === 'grading'): ?>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-bar-chart-line me-2"></i>Current Grading Scale</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Grade</th><th>Min %</th><th>Max %</th><th>Remark</th></tr></thead>
                    <tbody>
                    <?php foreach ([
                        ['A+','90','100','Excellent'],['A','80','89','Very Good'],['B+','75','79','Good'],
                        ['B','70','74','Above Average'],['C+','65','69','Average'],['C','60','64','Satisfactory'],
                        ['D+','55','59','Pass'],['D','50','54','Weak Pass'],['E','40','49','Below Average'],['F','0','39','Fail'],
                    ] as [$g,$min,$max,$rem]): ?>
                    <tr>
                        <td>
                            <span class="badge" style="background:<?= $g==='F'?'#fee2e2':($g[0]==='A'?'#dcfce7':($g[0]==='B'?'#dbeafe':($g[0]==='C'?'#fef9c3':'#f3f4f6'))) ?>;color:<?= $g==='F'?'#dc2626':($g[0]==='A'?'#15803d':($g[0]==='B'?'#1d4ed8':($g[0]==='C'?'#854d0e':'#374151'))) ?>;font-size:.85rem;">
                                <?= $g ?>
                            </span>
                        </td>
                        <td><?= $min ?>%</td>
                        <td><?= $max ?>%</td>
                        <td style="font-size:.83rem;"><?= $rem ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer" style="font-size:.78rem;color:#64748b;">
                The grading scale is configured in <code>app/core/Helpers.php → calculateGrade()</code>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>About Grades</div>
            <div class="card-body p-4" style="font-size:.87rem;color:#475569;">
                <p>Grades are automatically calculated when exam marks are entered. The system converts the raw score to a percentage of the total marks, then maps to the grade scale above.</p>
                <p class="mb-0">To customize the grading boundaries, edit the <code>calculateGrade()</code> method in <code>app/core/Helpers.php</code>.</p>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════
     TAB: INTEGRATIONS
══════════════════════════════════ -->
<?php elseif ($activeTab === 'integrations'): ?>
<div class="row g-4">
    <!-- Paystack -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-credit-card me-2 text-success"></i>Paystack (Payments)</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-3" style="font-size:.84rem;">
                    <tr>
                        <td class="text-muted" style="width:45%;">Secret Key</td>
                        <td class="fw-semibold text-break">
                            <code><?= substr(PAYSTACK_SECRET_KEY, 0, 10) ?>••••••••••••••</code>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Public Key</td>
                        <td class="fw-semibold">
                            <code><?= substr(PAYSTACK_PUBLIC_KEY, 0, 10) ?>••••••••••••••</code>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Currency</td>
                        <td><span class="badge bg-success"><?= PAYSTACK_CURRENCY ?></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Mode</td>
                        <td>
                            <span class="badge bg-<?= str_starts_with(PAYSTACK_SECRET_KEY, 'sk_live') ? 'danger' : 'warning text-dark' ?>">
                                <?= str_starts_with(PAYSTACK_SECRET_KEY, 'sk_live') ? 'Live' : 'Test' ?>
                            </span>
                        </td>
                    </tr>
                </table>
                <div class="alert alert-info mb-0" style="font-size:.8rem;">
                    <i class="bi bi-info-circle me-1"></i>
                    To change Paystack keys, edit <code>config/config.php</code> and update the <code>PAYSTACK_SECRET_KEY</code> / <code>PAYSTACK_PUBLIC_KEY</code> constants.
                </div>
            </div>
        </div>
    </div>

    <!-- Twilio WhatsApp -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-whatsapp me-2 text-success"></i>Twilio WhatsApp</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-3" style="font-size:.84rem;">
                    <tr>
                        <td class="text-muted" style="width:45%;">Account SID</td>
                        <td class="fw-semibold">
                            <code><?= substr(TWILIO_ACCOUNT_SID, 0, 10) ?>••••••••••••</code>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Auth Token</td>
                        <td><code>••••••••••••••••••••</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">From Number</td>
                        <td><span class="badge bg-success"><?= Helpers::e(TWILIO_WHATSAPP_FROM) ?></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            <span class="badge bg-<?= str_contains(TWILIO_WHATSAPP_FROM, '14155238886') ? 'warning text-dark' : 'success' ?>">
                                <?= str_contains(TWILIO_WHATSAPP_FROM, '14155238886') ? 'Sandbox' : 'Production' ?>
                            </span>
                        </td>
                    </tr>
                </table>
                <div class="alert alert-info mb-0" style="font-size:.8rem;">
                    <i class="bi bi-info-circle me-1"></i>
                    Update <code>TWILIO_ACCOUNT_SID</code>, <code>TWILIO_AUTH_TOKEN</code>, and <code>TWILIO_WHATSAPP_FROM</code> in <code>config/config.php</code> to switch from sandbox to a production number.
                </div>
            </div>
        </div>
    </div>

    <!-- WhatsApp triggers summary -->
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-whatsapp me-2"></i>Automatic WhatsApp Triggers</div>
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:.85rem;">
                    <thead><tr><th>Event</th><th>Recipient</th><th>Trigger</th></tr></thead>
                    <tbody>
                        <tr><td><i class="bi bi-calendar-x me-2 text-danger"></i>Absence Alert</td><td>Parent</td><td>When attendance is marked and student is absent</td></tr>
                        <tr><td><i class="bi bi-bar-chart me-2 text-primary"></i>Result Published</td><td>Parent</td><td>When exam marks are saved for a student</td></tr>
                        <tr><td><i class="bi bi-cash me-2 text-warning"></i>Fee Reminder</td><td>Parent</td><td>Manual trigger from Notifications → Send Message</td></tr>
                        <tr><td><i class="bi bi-megaphone me-2 text-success"></i>Broadcast</td><td>Any role</td><td>Manual trigger from Notifications → Send Message</td></tr>
                        <tr><td><i class="bi bi-credit-card me-2 text-info"></i>Payment Confirmation</td><td>Parent</td><td>After Paystack fee payment callback</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════
     TAB: SECURITY
══════════════════════════════════ -->
<?php elseif ($activeTab === 'security'): ?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-shield-lock me-2"></i>Change Password</div>
            <div class="card-body p-4">
                <form method="post" action="<?= Helpers::url('settings/change-password') ?>">
                    <?= Helpers::csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">New Password</label>
                        <input type="password" name="new_password" class="form-control" id="newPw" required minlength="8">
                        <div class="mt-1" id="strengthBar" style="height:4px;border-radius:4px;background:#e2e8f0;overflow:hidden;">
                            <div id="strengthFill" style="height:100%;width:0;transition:width .3s,background .3s;"></div>
                        </div>
                        <small id="strengthLabel" class="text-muted"></small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" id="confPw" required>
                        <div id="matchMsg" class="mt-1" style="font-size:.8rem;"></div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-shield-check me-1"></i>Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-person-badge me-2"></i>Account Information</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-0" style="font-size:.87rem;">
                    <tr><td class="text-muted" style="width:35%;">Full Name</td><td class="fw-semibold"><?= Helpers::e(Auth::name()) ?></td></tr>
                    <tr><td class="text-muted">Email</td><td><?= Helpers::e(Auth::email()) ?></td></tr>
                    <tr><td class="text-muted">Role</td><td><span class="badge bg-primary"><?= ucfirst(Auth::role() ?? '') ?></span></td></tr>
                    <tr><td class="text-muted">Session Timeout</td><td><?= SESSION_LIFETIME / 3600 ?> hours</td></tr>
                    <tr><td class="text-muted">Password Hashing</td><td>bcrypt (cost <?= BCRYPT_COST ?>)</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    const n=document.getElementById('newPw'),c=document.getElementById('confPw'),f=document.getElementById('strengthFill'),l=document.getElementById('strengthLabel'),m=document.getElementById('matchMsg');
    if(!n) return;
    n.addEventListener('input',function(){
        let s=0,v=this.value;
        if(v.length>=8) s++; if(/[A-Z]/.test(v)) s++; if(/[0-9]/.test(v)) s++; if(/[^A-Za-z0-9]/.test(v)) s++;
        const w=['0%','25%','50%','75%','100%'],col=['','#dc3545','#fd7e14','#ffc107','#198754'],lb=['','Weak','Fair','Good','Strong'];
        f.style.width=w[s]; f.style.background=col[s]; l.textContent=s>0?lb[s]:''; l.style.color=col[s];
    });
    function chk(){if(!c.value){m.textContent='';return;} m.innerHTML=n.value===c.value?'<span style="color:#198754"><i class="bi bi-check-circle"></i> Passwords match</span>':'<span style="color:#dc3545"><i class="bi bi-x-circle"></i> Do not match</span>';}
    n.addEventListener('input',chk); c.addEventListener('input',chk);
})();
</script>
<?php endif; ?>
