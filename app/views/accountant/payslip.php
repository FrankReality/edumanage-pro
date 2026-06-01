<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip — <?= Helpers::e($salary->full_name) ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; display: flex; flex-direction: column; align-items: center; padding: 30px 20px; }
        .print-btn { margin-bottom: 20px; padding: 8px 24px; background: #059669; color: #fff; border: none; border-radius: 8px; font-size: .9rem; cursor: pointer; font-family: inherit; }
        .print-btn:hover { background: #047857; }

        .payslip { width: 620px; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.1); }

        .ps-header { background: linear-gradient(135deg, #064e3b 0%, #059669 100%); color: #fff; padding: 24px 28px; display: flex; justify-content: space-between; align-items: flex-start; }
        .ps-school-name { font-size: 1.15rem; font-weight: 700; }
        .ps-school-sub  { font-size: .78rem; color: rgba(255,255,255,.75); margin-top: 3px; }
        .ps-logo { width: 52px; height: 52px; object-fit: contain; border-radius: 8px; background: rgba(255,255,255,.2); padding: 4px; }
        .ps-logo-placeholder { width: 52px; height: 52px; border-radius: 8px; background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; font-size: 1.6rem; }

        .ps-badge { background: rgba(255,255,255,.15); border-radius: 6px; padding: 4px 12px; font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; margin-top: 8px; display: inline-block; }

        .ps-body { padding: 24px 28px; }

        .ps-section-title { font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #94a3b8; margin-bottom: 10px; }

        .ps-info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; margin-bottom: 24px; font-size: .84rem; }
        .ps-info-row { display: flex; flex-direction: column; }
        .ps-info-label { color: #94a3b8; font-size: .73rem; }
        .ps-info-value { font-weight: 600; color: #1e293b; }

        .ps-table { width: 100%; border-collapse: collapse; font-size: .84rem; margin-bottom: 20px; }
        .ps-table thead th { background: #f8fafc; color: #64748b; font-size: .73rem; text-transform: uppercase; letter-spacing: .04em; padding: 8px 12px; border-bottom: 1px solid #e2e8f0; }
        .ps-table tbody td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        .ps-table tfoot td { padding: 12px; font-weight: 700; font-size: .9rem; }

        .ps-net { background: #f0fdf4; border-radius: 8px; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; border: 1.5px solid #bbf7d0; }
        .ps-net-label { font-size: .85rem; color: #065f46; font-weight: 600; }
        .ps-net-value { font-size: 1.4rem; font-weight: 800; color: #059669; }

        .ps-footer { border-top: 1px solid #f1f5f9; padding: 16px 28px; display: flex; justify-content: space-between; font-size: .75rem; color: #94a3b8; }
        .ps-footer strong { color: #475569; }

        @media print {
            body { background: #fff; padding: 0; }
            .print-btn { display: none; }
            .payslip { box-shadow: none; border-radius: 0; }
        }
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">&#128438; Print Payslip</button>

<div class="payslip">
    <!-- Header -->
    <div class="ps-header">
        <div>
            <div class="ps-school-name"><?= Helpers::e($school->name ?? APP_NAME) ?></div>
            <div class="ps-school-sub"><?= Helpers::e($school->address ?? '') ?></div>
            <div class="ps-badge">Pay Slip</div>
        </div>
        <?php if (!empty($school->logo)): ?>
        <img src="<?= Helpers::imgUrl($school->logo) ?>" alt="Logo" class="ps-logo">
        <?php else: ?>
        <div class="ps-logo-placeholder">&#128188;</div>
        <?php endif; ?>
    </div>

    <div class="ps-body">
        <!-- Employee info -->
        <div class="ps-section-title">Employee Details</div>
        <div class="ps-info-grid">
            <div class="ps-info-row">
                <span class="ps-info-label">Full Name</span>
                <span class="ps-info-value"><?= Helpers::e($salary->full_name) ?></span>
            </div>
            <div class="ps-info-row">
                <span class="ps-info-label">Pay Period</span>
                <span class="ps-info-value"><?= date('F', mktime(0,0,0,$salary->month,1)) ?> <?= $salary->year ?></span>
            </div>
            <div class="ps-info-row">
                <span class="ps-info-label">Role</span>
                <span class="ps-info-value"><?= ucfirst($salary->user_role) ?></span>
            </div>
            <div class="ps-info-row">
                <span class="ps-info-label">Payment Date</span>
                <span class="ps-info-value"><?= $salary->payment_date ? Helpers::formatDate($salary->payment_date) : '—' ?></span>
            </div>
            <div class="ps-info-row">
                <span class="ps-info-label">Payment Method</span>
                <span class="ps-info-value"><?= $salary->payment_method ? ucwords(str_replace('_',' ',$salary->payment_method)) : '—' ?></span>
            </div>
            <div class="ps-info-row">
                <span class="ps-info-label">Status</span>
                <span class="ps-info-value"><?= ucfirst($salary->status) ?></span>
            </div>
        </div>

        <!-- Earnings & deductions -->
        <div class="ps-section-title">Earnings &amp; Deductions</div>
        <table class="ps-table">
            <thead>
                <tr><th>Description</th><th style="text-align:right;">Amount (GH₵)</th></tr>
            </thead>
            <tbody>
                <tr><td>Basic Salary</td><td style="text-align:right;"><?= number_format($salary->basic_salary, 2) ?></td></tr>
                <?php if ($salary->allowances > 0): ?>
                <tr><td style="color:#16a34a;">+ Allowances</td><td style="text-align:right;color:#16a34a;"><?= number_format($salary->allowances, 2) ?></td></tr>
                <?php endif; ?>
                <?php if ($salary->deductions > 0): ?>
                <tr><td style="color:#dc2626;">− Deductions</td><td style="text-align:right;color:#dc2626;">(<?= number_format($salary->deductions, 2) ?>)</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Net pay -->
        <div class="ps-net">
            <span class="ps-net-label">NET PAY</span>
            <span class="ps-net-value">GH₵ <?= number_format($salary->net_salary, 2) ?></span>
        </div>

        <?php if (!empty($salary->notes)): ?>
        <div class="mt-3" style="font-size:.8rem;color:#64748b;">
            <strong>Notes:</strong> <?= Helpers::e($salary->notes) ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="ps-footer">
        <span>Generated: <?= date('d M Y, h:i A') ?></span>
        <span><strong><?= Helpers::e($school->name ?? APP_NAME) ?></strong></span>
    </div>
</div>

</body>
</html>
