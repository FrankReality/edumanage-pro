<?php
// ============================================================
// app/controllers/DashboardController.php
// ============================================================

class DashboardController extends Controller
{
    // ── GET /dashboard ────────────────────────────────────────
    // Redirect to role-specific dashboard
    public function index(): void
    {
        Auth::requireLogin();
        $this->redirect(Auth::dashboardUrl());
    }

    // ── GET /dashboard/admin ──────────────────────────────────
    public function admin(): void
    {
        Auth::requireAdmin();

        // ── Stats ────────────────────────────────────────────
        $totalStudents = $this->db->count('students');
        $totalTeachers = $this->db->count('teachers');
        $totalClasses  = $this->db->count('classes');
        $totalSubjects = $this->db->count('subjects');

        // ── Attendance today ──────────────────────────────────
        $today          = date('Y-m-d');
        $presentToday   = $this->db->count('attendance', "`date` = ? AND `status` = 'present'", [$today]);
        $absentToday    = $this->db->count('attendance', "`date` = ? AND `status` = 'absent'",  [$today]);

        // ── Fees summary ──────────────────────────────────────
        $feeStats = $this->db->selectOne(
            "SELECT
                SUM(amount_due)  AS total_due,
                SUM(amount_paid) AS total_paid,
                SUM(amount_due - amount_paid) AS total_balance,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) AS pending_count,
                COUNT(CASE WHEN status = 'overdue' THEN 1 END) AS overdue_count
             FROM student_fees"
        );

        // ── Recent students ───────────────────────────────────
        $recentStudents = $this->db->select(
            "SELECT s.*, u.full_name, u.email, u.status,
                    c.class_name, c.section
             FROM students s
             JOIN users   u ON s.user_id  = u.id
             JOIN classes c ON s.class_id = c.id
             ORDER BY s.created_at DESC LIMIT 8"
        );

        // ── Recent payments ───────────────────────────────────
        $recentPayments = $this->db->select(
            "SELECT p.*, u.full_name AS student_name, p.amount, p.payment_method, p.payment_date
             FROM payments p
             JOIN student_fees sf ON p.student_fee_id = sf.id
             JOIN students s      ON sf.student_id    = s.id
             JOIN users    u      ON s.user_id         = u.id
             ORDER BY p.created_at DESC LIMIT 5"
        );

        // ── Notifications (unread) ────────────────────────────
        $notifications = $this->db->select(
            "SELECT * FROM notifications
             WHERE (`recipient_id` = ? OR `role_target` = 'admin' OR `role_target` = 'all')
               AND `is_read` = 0
             ORDER BY `created_at` DESC LIMIT 5",
            [Auth::id()]
        );
        $unreadCount = count($notifications);

        // ── Attendance chart data (last 7 days) ───────────────
        $chartDays     = [];
        $chartPresent  = [];
        $chartAbsent   = [];
        for ($i = 6; $i >= 0; $i--) {
            $day   = date('Y-m-d', strtotime("-{$i} days"));
            $label = date('D d', strtotime($day));
            $chartDays[]    = $label;
            $chartPresent[] = $this->db->count('attendance', "`date` = ? AND `status` = 'present'", [$day]);
            $chartAbsent[]  = $this->db->count('attendance', "`date` = ? AND `status` = 'absent'",  [$day]);
        }

        // ── Monthly fee collection (last 6 months) ────────────
        $feeMonths  = [];
        $feeCollected = [];
        for ($i = 5; $i >= 0; $i--) {
            $ts            = strtotime("-{$i} months");
            $feeMonths[]   = date('M y', $ts);
            $y = date('Y', $ts); $m = date('m', $ts);
            $row = $this->db->selectOne(
                "SELECT COALESCE(SUM(amount),0) AS total FROM payments
                 WHERE YEAR(payment_date)=? AND MONTH(payment_date)=?", [$y, $m]
            );
            $feeCollected[] = round((float)($row->total ?? 0), 2);
        }

        // ── Subject performance (avg marks per subject) ───────
        $subjPerf = $this->db->select(
            "SELECT sub.subject_name,
                    ROUND(AVG(r.marks / NULLIF(e.total_marks,0) * 100), 1) AS avg_pct,
                    COUNT(r.id) AS result_count
             FROM results r
             JOIN exams    e   ON r.exam_id    = e.id
             JOIN subjects sub ON e.subject_id = sub.id
             WHERE r.school_id = ?
             GROUP BY sub.id, sub.subject_name
             HAVING result_count >= 1
             ORDER BY avg_pct DESC LIMIT 8",
            [Auth::schoolId()]
        );
        $subjLabels = array_map(fn($s) => $s->subject_name, $subjPerf);
        $subjAvg    = array_map(fn($s) => (float)$s->avg_pct,    $subjPerf);

        $this->view('dashboard/admin', [
            'pageTitle'      => 'Admin Dashboard',
            'totalStudents'  => $totalStudents,
            'totalTeachers'  => $totalTeachers,
            'totalClasses'   => $totalClasses,
            'totalSubjects'  => $totalSubjects,
            'presentToday'   => $presentToday,
            'absentToday'    => $absentToday,
            'feeStats'       => $feeStats,
            'recentStudents' => $recentStudents,
            'recentPayments' => $recentPayments,
            'notifications'  => $notifications,
            'unreadCount'    => $unreadCount,
            'chartDays'      => $chartDays,
            'chartPresent'   => $chartPresent,
            'chartAbsent'    => $chartAbsent,
            'feeMonths'      => $feeMonths,
            'feeCollected'   => $feeCollected,
            'subjLabels'     => $subjLabels,
            'subjAvg'        => $subjAvg,
        ]);
    }

    // ── GET /dashboard/teacher ────────────────────────────────
    public function teacher(): void
    {
        Auth::requireRole('teacher');

        // Find teacher record
        $teacher = $this->db->selectOne(
            "SELECT t.* FROM teachers t
             JOIN users u ON t.user_id = u.id
             WHERE t.user_id = ?",
            [Auth::id()]
        );

        if (!$teacher) {
            Session::flash('warning', 'Teacher profile not found. Please contact admin.');
            $this->redirect('/auth/logout');
        }

        // My classes (through teacher_subjects)
        $myClasses = $this->db->select(
            "SELECT DISTINCT c.id, c.class_name, c.section,
                    COUNT(s.id) AS student_count
             FROM teacher_subjects ts
             JOIN classes  c ON ts.class_id   = c.id
             LEFT JOIN students s ON s.class_id = c.id
             WHERE ts.teacher_id = ?
             GROUP BY c.id, c.class_name, c.section
             ORDER BY c.class_name ASC",
            [$teacher->id]
        );

        // My subjects
        $mySubjects = $this->db->select(
            "SELECT DISTINCT sub.subject_name, sub.subject_code
             FROM teacher_subjects ts
             JOIN subjects sub ON ts.subject_id = sub.id
             WHERE ts.teacher_id = ?",
            [$teacher->id]
        );

        // Today's attendance count (classes I teach)
        $today        = date('Y-m-d');
        $markedToday  = $this->db->count('attendance', "`date` = ? AND `marked_by` = ?", [$today, Auth::id()]);

        // Upcoming exams I created
        $upcomingExams = $this->db->select(
            "SELECT e.*, c.class_name, s.subject_name
             FROM exams e
             JOIN classes  c ON e.class_id   = c.id
             JOIN subjects s ON e.subject_id = s.id
             WHERE e.created_by = ? AND e.exam_date >= ?
             ORDER BY e.exam_date ASC LIMIT 5",
            [Auth::id(), $today]
        );

        // Today's timetable
        $dayOfWeek = strtolower(date('l'));
        $todaySlots = $this->db->select(
            "SELECT tt.*, c.class_name, c.section, sub.subject_name
             FROM timetable tt
             JOIN classes  c   ON tt.class_id   = c.id
             JOIN subjects sub ON tt.subject_id  = sub.id
             WHERE tt.teacher_id = ? AND tt.day_of_week = ?
             ORDER BY tt.start_time ASC",
            [$teacher->id, $dayOfWeek]
        );

        $this->view('dashboard/teacher', [
            'pageTitle'    => 'Teacher Dashboard',
            'teacher'      => $teacher,
            'myClasses'    => $myClasses,
            'mySubjects'   => $mySubjects,
            'markedToday'  => $markedToday,
            'upcomingExams'=> $upcomingExams,
            'todaySlots'   => $todaySlots,
        ]);
    }

    // ── GET /dashboard/student ────────────────────────────────
    public function student(): void
    {
        Auth::requireRole('student');

        $student = $this->db->selectOne(
            "SELECT s.*, u.full_name, u.email, u.phone,
                    c.class_name, c.section,
                    ay.year_label
             FROM students s
             JOIN users   u  ON s.user_id          = u.id
             JOIN classes c  ON s.class_id          = c.id
             JOIN academic_years ay ON c.academic_year_id = ay.id
             WHERE s.user_id = ?",
            [Auth::id()]
        );

        if (!$student) {
            Session::flash('warning', 'Student profile not found.');
            $this->redirect('/auth/logout');
        }

        // Attendance summary
        $attTotal   = $this->db->count('attendance', '`student_id` = ?', [$student->id]);
        $attPresent = $this->db->count('attendance', '`student_id` = ? AND `status` = ?', [$student->id, 'present']);

        // Recent results
        $recentResults = $this->db->select(
            "SELECT r.*, e.exam_name, e.total_marks, s.subject_name
             FROM results r
             JOIN exams    e ON r.exam_id    = e.id
             JOIN subjects s ON e.subject_id = s.id
             WHERE r.student_id = ?
             ORDER BY r.created_at DESC LIMIT 6",
            [$student->id]
        );

        // Outstanding fees
        $pendingFees = $this->db->select(
            "SELECT sf.*, fs.fee_type, fs.due_date,
                    (sf.amount_due - sf.amount_paid) AS balance
             FROM student_fees sf
             JOIN fee_structures fs ON sf.fee_structure_id = fs.id
             WHERE sf.student_id = ? AND sf.status != 'paid'
             ORDER BY sf.due_date ASC",
            [$student->id]
        );

        // Today's timetable
        $dayOfWeek  = strtolower(date('l'));
        $todaySlots = $this->db->select(
            "SELECT tt.*, sub.subject_name, u.full_name AS teacher_name
             FROM timetable tt
             JOIN subjects sub ON tt.subject_id  = sub.id
             JOIN teachers  t  ON tt.teacher_id  = t.id
             JOIN users     u  ON t.user_id       = u.id
             WHERE tt.class_id = ? AND tt.day_of_week = ?
             ORDER BY tt.start_time ASC",
            [$student->class_id, $dayOfWeek]
        );

        $this->view('dashboard/student', [
            'pageTitle'     => 'Student Dashboard',
            'student'       => $student,
            'attTotal'      => $attTotal,
            'attPresent'    => $attPresent,
            'recentResults' => $recentResults,
            'pendingFees'   => $pendingFees,
            'todaySlots'    => $todaySlots,
        ]);
    }

    // ── GET /dashboard/parent ─────────────────────────────────
    public function parent(): void
    {
        Auth::requireRole('parent');

        $parent = $this->db->selectOne(
            "SELECT p.* FROM parents p WHERE p.user_id = ?",
            [Auth::id()]
        );

        if (!$parent) {
            Session::flash('warning', 'Parent profile not found.');
            $this->redirect('/auth/logout');
        }

        // Get children
        $children = $this->db->select(
            "SELECT s.*, u.full_name, u.email, u.status,
                    c.class_name, c.section
             FROM students s
             JOIN users   u ON s.user_id  = u.id
             JOIN classes c ON s.class_id = c.id
             WHERE s.parent_id = ?
             ORDER BY u.full_name ASC",
            [$parent->id]
        );

        // Summary per child
        $childStats = [];
        foreach ($children as $child) {
            $attTotal   = $this->db->count('attendance', '`student_id` = ?', [$child->id]);
            $attPresent = $this->db->count('attendance', '`student_id` = ? AND `status` = ?', [$child->id, 'present']);
            $pendingFee = $this->db->selectOne(
                "SELECT SUM(amount_due - amount_paid) AS balance
                 FROM student_fees WHERE student_id = ? AND status != 'paid'",
                [$child->id]
            );
            $lastResult = $this->db->selectOne(
                "SELECT r.marks, r.grade, e.exam_name, s.subject_name
                 FROM results r
                 JOIN exams e ON r.exam_id = e.id
                 JOIN subjects s ON e.subject_id = s.id
                 WHERE r.student_id = ?
                 ORDER BY r.created_at DESC LIMIT 1",
                [$child->id]
            );

            $childStats[$child->id] = [
                'att_percent' => Helpers::attendancePercent($attPresent, $attTotal),
                'balance'     => (float)($pendingFee->balance ?? 0),
                'last_result' => $lastResult,
            ];
        }

        $this->view('dashboard/parent', [
            'pageTitle'  => 'Parent Dashboard',
            'parent'     => $parent,
            'children'   => $children,
            'childStats' => $childStats,
        ]);
    }
}
