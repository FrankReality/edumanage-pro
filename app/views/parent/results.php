<?php
$gradeBadge = fn(string $g): string => match(true) {
    in_array($g, ['A+','A'])       => 'success',
    in_array($g, ['B+','B'])       => 'primary',
    in_array($g, ['C+','C'])       => 'info',
    in_array($g, ['D+','D'])       => 'warning',
    default                         => 'danger',
};
?>
<!-- Child switcher -->
<?php if (count($children) > 1): ?>
<div class="d-flex gap-2 flex-wrap mb-4">
<?php foreach ($children as $child): ?>
    <a href="<?= Helpers::url('parent/results/' . $child->id) ?>"
       class="btn btn-sm <?= $child->id == $student->id ? 'btn-primary' : 'btn-outline-secondary' ?>">
        <?= Helpers::e($child->full_name) ?>
        <span class="opacity-75 small">(<?= Helpers::e($child->class_name) ?>)</span>
    </a>
<?php endforeach; ?>
</div>
<?php endif; ?>

<div class="d-flex align-items-center gap-3 mb-4">
    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
         style="width:50px;height:50px;font-size:1.4rem;">
        <i class="bi bi-bar-chart-line text-primary"></i>
    </div>
    <div>
        <h5 class="fw-bold mb-0"><?= Helpers::e($student->full_name) ?></h5>
        <div class="text-muted small"><?= Helpers::e($student->class_name . ($student->section ? ' ' . $student->section : '')) ?></div>
    </div>
</div>

<?php if (empty($byExam)): ?>
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-journal-x fs-1 d-block mb-3 opacity-25"></i>
        No exam results have been entered yet.
    </div>
</div>
<?php else: ?>
<?php foreach ($byExam as $examKey => $examData): ?>
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-journal-text me-2 text-primary"></i>
        <?= Helpers::e($examData['label']) ?>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Marks</th>
                    <th>Total</th>
                    <th>%</th>
                    <th>Grade</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $totalMarks = 0; $totalMax = 0;
            foreach ($examData['rows'] as $r):
                $pct = $r->total_marks > 0 ? round(($r->marks / $r->total_marks) * 100, 1) : 0;
                $grade = $r->grade ?: Helpers::calculateGrade((float)$r->marks, (int)$r->total_marks);
                $totalMarks += $r->marks;
                $totalMax   += $r->total_marks;
            ?>
            <tr>
                <td class="fw-semibold"><?= Helpers::e($r->subject_name) ?></td>
                <td><?= number_format((float)$r->marks, 1) ?></td>
                <td class="text-muted"><?= (int)$r->total_marks ?></td>
                <td><?= $pct ?>%</td>
                <td><span class="badge bg-<?= $gradeBadge($grade) ?>"><?= $grade ?></span></td>
                <td class="text-muted small"><?= Helpers::e($r->remarks ?? '—') ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <?php if (count($examData['rows']) > 1): $overallPct = $totalMax > 0 ? round(($totalMarks / $totalMax) * 100, 1) : 0; ?>
            <tfoot>
                <tr class="table-light fw-semibold">
                    <td>Overall</td>
                    <td><?= number_format($totalMarks, 1) ?></td>
                    <td><?= $totalMax ?></td>
                    <td><?= $overallPct ?>%</td>
                    <td><span class="badge bg-<?= $gradeBadge(Helpers::calculateGrade($totalMarks, $totalMax)) ?>"><?= Helpers::calculateGrade($totalMarks, $totalMax) ?></span></td>
                    <td></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>
