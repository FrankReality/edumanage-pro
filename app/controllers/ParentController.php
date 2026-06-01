<?php
// ============================================================
// app/controllers/ParentController.php
// Parent portal — fees, results, attendance, timetable,
// notifications, and Paystack fee payment flow.
// ============================================================

class ParentController extends Controller
{
    private object $parentRecord;
    private array  $childIds = [];

    public function __construct()
    {
        parent::__construct();
        Auth::requireRole('parent');

        $parentRecord = $this->db->selectOne(
            'SELECT * FROM parents WHERE user_id = ?', [Auth::id()]
        );

        if (!$parentRecord) {
            Session::flash('error', 'Parent profile not set up. Contact the school admin.');
            Helpers::redirect(BASE_URL . '/auth/logout');
            exit;
        }

        $this->parentRecord = $parentRecord;

        $children = $this->db->select(
            'SELECT id FROM students WHERE parent_id = ? AND school_id = ?',
            [$this->parentRecord->id, Auth::schoolId()]
        );
        $this->childIds = array_map(fn($c) => (int) $c->id, $children);
    }

    // ── GET /parent/fees ─────────────────────────────────────
    public function fees(): void
    {
        $feesByChild = [];

        if (!empty($this->childIds)) {
            $ph   = implode(',', array_fill(0, count($this->childIds), '?'));
            $fees = $this->db->select(
                "SELECT sf.*, fs.fee_type, fs.due_date AS fee_due_date,
                        u.full_name AS student_name, s.student_id AS student_code,
                        c.class_name, c.section,
                        (sf.amount_due - sf.amount_paid) AS balance
                 FROM student_fees sf
                 JOIN fee_structures fs ON sf.fee_structure_id = fs.id
                 JOIN students s        ON sf.student_id = s.id
                 JOIN users u           ON s.user_id = u.id
                 JOIN classes c         ON s.class_id = c.id
                 WHERE sf.student_id IN ({$ph}) AND sf.school_id = ?
                 ORDER BY u.full_name, sf.status, fs.due_date",
                [...$this->childIds, Auth::schoolId()]
            );
            foreach ($fees as $fee) {
                $feesByChild[$fee->student_name][] = $fee;
            }
        }

        $this->view('parent/fees', [
            'pageTitle'   => 'Fees & Payments',
            'feesByChild' => $feesByChild,
        ]);
    }

    // ── GET /parent/fees/pay/{id} ─────────────────────────────
    public function payFee(string $id): void
    {
        $feeId = (int) $id;

        $fee = $this->db->selectOne(
            'SELECT sf.*, fs.fee_type, u.full_name AS student_name
             FROM student_fees sf
             JOIN fee_structures fs ON sf.fee_structure_id = fs.id
             JOIN students s        ON sf.student_id = s.id
             JOIN users u           ON s.user_id = u.id
             WHERE sf.id = ? AND sf.school_id = ?',
            [$feeId, Auth::schoolId()]
        );

        if (!$fee || !in_array((int) $fee->student_id, $this->childIds, true)) {
            $this->abort(403, 'You do not have permission to pay this fee.');
            return;
        }

        $balance = round((float) $fee->amount_due - (float) $fee->amount_paid, 2);
        if ($balance <= 0) {
            Session::flash('info', 'This fee is already fully paid.');
            $this->redirect('/parent/fees');
            return;
        }

        $ref     = PaystackService::generateRef('FEE');
        $service = new PaystackService();
        $result  = $service->initialize(
            Auth::email(),
            $balance,
            $ref,
            Helpers::url('parent/payment/callback'),
            [
                'type'           => 'student_fee',
                'student_fee_id' => $feeId,
                'school_id'      => Auth::schoolId(),
                'parent_user_id' => Auth::id(),
            ]
        );

        if (!$result || !$result->status) {
            Session::flash('error', 'Could not connect to payment gateway. Please try again.');
            $this->redirect('/parent/fees');
            return;
        }

        Helpers::redirect($result->data->authorization_url);
    }

    // ── GET /parent/payment/callback ──────────────────────────
    public function paymentCallback(): void
    {
        $ref = Helpers::sanitize($_GET['trxref'] ?? $_GET['reference'] ?? '');
        if (!$ref) {
            $this->redirect('/parent/fees');
            return;
        }

        // Idempotency: already recorded?
        $existing = $this->db->selectOne(
            'SELECT id FROM payments WHERE gateway_ref = ?', [$ref]
        );
        if ($existing) {
            Session::flash('info', 'This payment was already recorded.');
            $this->redirect('/parent/fees');
            return;
        }

        $service = new PaystackService();
        $txn     = $service->verify($ref);

        if (!$txn || !$txn->status || ($txn->data->status ?? '') !== 'success') {
            Session::flash('error', 'Payment was not completed or could not be verified. No money was taken.');
            $this->redirect('/parent/fees');
            return;
        }

        $meta  = $txn->data->metadata ?? null;
        $feeId = (int) ($meta->student_fee_id ?? 0);
        $paid  = round((float) $txn->data->amount / 100, 2); // pesewas → GHS

        $fee = $this->db->selectOne(
            'SELECT * FROM student_fees WHERE id = ? AND school_id = ?',
            [$feeId, Auth::schoolId()]
        );

        if (!$fee || !in_array((int) $fee->student_id, $this->childIds, true)) {
            Session::flash('error', 'Payment verified but could not be matched to a fee record. Contact school admin with reference: ' . Helpers::e($ref));
            $this->redirect('/parent/fees');
            return;
        }

        $this->db->beginTransaction();
        try {
            $this->db->insert(
                'INSERT INTO payments
                    (school_id, student_fee_id, amount, payment_method, transaction_ref,
                     payment_date, received_by, gateway, gateway_ref, gateway_status, verified_at)
                 VALUES (?,?,?,?,?, CURDATE(),?,?,?,?,NOW())',
                [
                    Auth::schoolId(), $feeId, $paid, 'online', $ref,
                    Auth::id(), 'paystack', $ref, 'success',
                ]
            );

            $newPaid = round((float) $fee->amount_paid + $paid, 2);
            $status  = $newPaid >= (float) $fee->amount_due ? 'paid' : 'partial';
            $this->db->execute(
                'UPDATE student_fees SET amount_paid=?, status=?, updated_at=NOW() WHERE id=?',
                [$newPaid, $status, $feeId]
            );

            $this->db->commit();
            Session::flash('success', 'Payment of ' . Helpers::money($paid) . ' recorded. Thank you!');
        } catch (\Exception $e) {
            $this->db->rollback();
            Session::flash('error', 'Payment verified but could not be saved. Contact school admin with ref: ' . Helpers::e($ref));
        }

        $this->redirect('/parent/fees');
    }

    // ── GET /parent/results/{id} ──────────────────────────────
    public function results(string $id): void
    {
        $studentId = (int) $id;
        if (!in_array($studentId, $this->childIds, true)) {
            $this->abort(403);
            return;
        }

        $student = $this->db->selectOne(
            'SELECT s.*, u.full_name, c.class_name, c.section
             FROM students s
             JOIN users u  ON s.user_id  = u.id
             JOIN classes c ON s.class_id = c.id
             WHERE s.id = ?',
            [$studentId]
        );

        $results = $this->db->select(
            'SELECT r.*, e.exam_name, e.exam_type, e.total_marks, e.exam_date,
                    sub.subject_name
             FROM results r
             JOIN exams e    ON r.exam_id    = e.id
             JOIN subjects sub ON e.subject_id = sub.id
             WHERE r.student_id = ? AND r.school_id = ?
             ORDER BY e.exam_date DESC, sub.subject_name',
            [$studentId, Auth::schoolId()]
        );

        $byExam = [];
        foreach ($results as $r) {
            $key = $r->exam_date . '|' . $r->exam_name;
            $byExam[$key]['label']   = $r->exam_name . ' (' . Helpers::formatDate($r->exam_date) . ')';
            $byExam[$key]['rows'][]  = $r;
        }

        $this->view('parent/results', [
            'pageTitle' => 'Results — ' . ($student->full_name ?? ''),
            'student'   => $student,
            'byExam'    => $byExam,
            'children'  => $this->getChildren(),
        ]);
    }

    // ── GET /parent/attendance/{id} ───────────────────────────
    public function attendance(string $id): void
    {
        $studentId = (int) $id;
        if (!in_array($studentId, $this->childIds, true)) {
            $this->abort(403);
            return;
        }

        $student = $this->db->selectOne(
            'SELECT s.*, u.full_name, c.class_name, c.section
             FROM students s
             JOIN users u  ON s.user_id  = u.id
             JOIN classes c ON s.class_id = c.id
             WHERE s.id = ?',
            [$studentId]
        );

        $records = $this->db->select(
            'SELECT * FROM attendance
             WHERE student_id = ? AND school_id = ?
             ORDER BY date DESC LIMIT 90',
            [$studentId, Auth::schoolId()]
        );

        $totals = ['present' => 0, 'absent' => 0, 'late' => 0, 'excused' => 0];
        foreach ($records as $r) {
            if (array_key_exists($r->status, $totals)) $totals[$r->status]++;
        }
        $total   = count($records);
        $percent = $total > 0 ? round(($totals['present'] / $total) * 100, 1) : 0;

        $this->view('parent/attendance', [
            'pageTitle' => 'Attendance — ' . ($student->full_name ?? ''),
            'student'   => $student,
            'records'   => $records,
            'totals'    => $totals,
            'total'     => $total,
            'percent'   => $percent,
            'children'  => $this->getChildren(),
        ]);
    }

    // ── GET /parent/timetable/{id} ────────────────────────────
    public function timetable(string $id): void
    {
        $studentId = (int) $id;
        if (!in_array($studentId, $this->childIds, true)) {
            $this->abort(403);
            return;
        }

        $student = $this->db->selectOne(
            'SELECT s.*, u.full_name, c.class_name, c.section
             FROM students s
             JOIN users u  ON s.user_id  = u.id
             JOIN classes c ON s.class_id = c.id
             WHERE s.id = ?',
            [$studentId]
        );

        $slots = $this->db->select(
            'SELECT t.*, sub.subject_name, u.full_name AS teacher_name
             FROM timetable t
             JOIN subjects sub ON t.subject_id = sub.id
             LEFT JOIN teachers te ON t.teacher_id = te.id
             LEFT JOIN users u     ON te.user_id   = u.id
             WHERE t.class_id = ? AND t.school_id = ?
             ORDER BY FIELD(t.day_of_week,"Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"), t.start_time',
            [(int) ($student->class_id ?? 0), Auth::schoolId()]
        );

        $byDay = [];
        foreach ($slots as $slot) {
            $byDay[$slot->day_of_week][] = $slot;
        }

        $this->view('parent/timetable', [
            'pageTitle' => 'Timetable — ' . ($student->full_name ?? ''),
            'student'   => $student,
            'byDay'     => $byDay,
            'children'  => $this->getChildren(),
        ]);
    }

    // ── GET /parent/notifications ─────────────────────────────
    public function notifications(): void
    {
        $schoolId = Auth::schoolId() ?? Tenant::id() ?? 0;
        $notes = $this->db->select(
            "SELECT * FROM notifications
             WHERE school_id = ?
               AND (recipient_id = ? OR role_target = 'parent' OR role_target = 'all')
             ORDER BY created_at DESC LIMIT 50",
            [$schoolId, Auth::id()]
        );

        // Mark as read
        $this->db->execute(
            "UPDATE notifications SET is_read = 1
             WHERE school_id = ? AND is_read = 0
               AND (recipient_id = ? OR role_target = 'parent' OR role_target = 'all')",
            [$schoolId, Auth::id()]
        );

        $this->view('parent/notifications', [
            'pageTitle'     => 'Notifications',
            'notifications' => $notes,
        ]);
    }

    // ── Helper: get all children with class info ──────────────
    private function getChildren(): array
    {
        if (empty($this->childIds)) return [];
        $ph = implode(',', array_fill(0, count($this->childIds), '?'));
        return $this->db->select(
            "SELECT s.id, s.student_id AS student_code, u.full_name, c.class_name, c.section
             FROM students s
             JOIN users u   ON s.user_id  = u.id
             JOIN classes c ON s.class_id = c.id
             WHERE s.id IN ({$ph})",
            $this->childIds
        );
    }
}
