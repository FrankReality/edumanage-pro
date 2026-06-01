<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card — <?=Helpers::e($student->full_name)?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .print-btn {
            margin-bottom: 20px;
            padding: 8px 24px;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: .9rem;
            cursor: pointer;
            font-family: inherit;
        }
        .print-btn:hover { background: #4338ca; }

        /* ── ID Card ── */
        .id-card {
            width: 340px;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0,0,0,.15);
        }

        /* Header stripe */
        .id-card-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 100%);
            padding: 18px 20px 14px;
            text-align: center;
            color: #fff;
        }
        .school-logo {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255,255,255,.4);
            margin-bottom: 8px;
        }
        .school-logo-placeholder {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 8px;
        }
        .school-name {
            font-size: .95rem;
            font-weight: 700;
            letter-spacing: .02em;
        }
        .card-label {
            font-size: .65rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255,255,255,.7);
            margin-top: 4px;
        }

        /* Body */
        .id-card-body {
            padding: 20px;
            text-align: center;
        }
        .student-photo {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #ede9fe;
            margin: 0 auto 12px;
            display: block;
        }
        .student-avatar {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: #ede9fe;
            color: #4f46e5;
            font-size: 2.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
        }
        .student-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e1b4b;
        }
        .student-id-badge {
            display: inline-block;
            background: #ede9fe;
            color: #4f46e5;
            font-size: .75rem;
            font-weight: 700;
            padding: 3px 12px;
            border-radius: 20px;
            letter-spacing: .04em;
            margin-top: 6px;
        }

        .id-card-info {
            margin-top: 16px;
            text-align: left;
            border-top: 1px solid #f1f5f9;
            padding-top: 14px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: .78rem;
            padding: 4px 0;
            border-bottom: 1px solid #f8fafc;
        }
        .info-label { color: #94a3b8; font-weight: 600; }
        .info-value { color: #1e293b; font-weight: 500; text-align: right; max-width: 60%; }

        /* Footer */
        .id-card-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 10px 20px;
            text-align: center;
            font-size: .7rem;
            color: #94a3b8;
        }
        .id-card-footer strong { color: #475569; }

        @media print {
            body { background: #fff; padding: 0; }
            .print-btn { display: none; }
            .id-card { box-shadow: none; }
        }
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">
    &#128438; Print ID Card
</button>

<div class="id-card">
    <!-- Header -->
    <div class="id-card-header">
        <?php if (!empty($school->logo)): ?>
        <img src="<?=Helpers::imgUrl($school->logo)?>" alt="School Logo" class="school-logo">
        <?php else: ?>
        <div class="school-logo-placeholder">&#127979;</div>
        <?php endif; ?>
        <div class="school-name"><?=Helpers::e($school->name ?? APP_NAME)?></div>
        <div class="card-label">Student Identification Card</div>
    </div>

    <!-- Body -->
    <div class="id-card-body">
        <?php if (!empty($student->photo)): ?>
        <img src="<?=Helpers::imgUrl($student->photo)?>" alt="Student Photo" class="student-photo">
        <?php else: ?>
        <div class="student-avatar"><?=strtoupper(substr($student->full_name, 0, 1))?></div>
        <?php endif; ?>

        <div class="student-name"><?=Helpers::e($student->full_name)?></div>
        <div class="student-id-badge"><?=Helpers::e($student->student_id)?></div>

        <div class="id-card-info">
            <div class="info-row">
                <span class="info-label">Class</span>
                <span class="info-value"><?=Helpers::e($student->class_name . ' ' . $student->section)?></span>
            </div>
            <?php if (!empty($year)): ?>
            <div class="info-row">
                <span class="info-label">Academic Year</span>
                <span class="info-value"><?=Helpers::e($year->year_label)?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($student->gender)): ?>
            <div class="info-row">
                <span class="info-label">Gender</span>
                <span class="info-value"><?=ucfirst($student->gender)?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($student->date_of_birth) && $student->date_of_birth !== '0000-00-00'): ?>
            <div class="info-row">
                <span class="info-label">Date of Birth</span>
                <span class="info-value"><?=Helpers::formatDate($student->date_of_birth)?></span>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <span class="info-label">Admission</span>
                <span class="info-value"><?=Helpers::formatDate($student->admission_date ?? '')?></span>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="id-card-footer">
        <strong><?=Helpers::e($school->name ?? APP_NAME)?></strong><br>
        <?=Helpers::e($school->address ?? '')?><?php if(!empty($school->phone)): ?> &bull; <?=Helpers::e($school->phone)?><?php endif; ?>
    </div>
</div>

</body>
</html>
