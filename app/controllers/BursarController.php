<?php
class BursarController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireRole(['admin', 'bursar']);
    }

    public function dashboard(): void
    {
        $schoolId = Auth::schoolId() ?? Tenant::id();
        $feeModel = new Fee();
        $stats    = $feeModel->getStats();

        // Recent payments
        $recentPayments = $this->db->select(
            "SELECT p.*, u.full_name AS student_name, sf.fee_type
             FROM payments p
             JOIN student_fees sf ON p.student_fee_id = sf.id
             JOIN students s  ON sf.student_id = s.id
             JOIN users u     ON s.user_id = u.id
             WHERE s.school_id = ?
             ORDER BY p.created_at DESC LIMIT 10",
            [$schoolId ?? 0]
        );

        // Overdue fees count
        $overdue = $this->db->selectOne(
            "SELECT COUNT(*) AS n FROM student_fees sf
             JOIN students s ON sf.student_id = s.id
             WHERE s.school_id = ? AND sf.status = 'overdue'",
            [$schoolId ?? 0]
        );

        $this->view('bursar/dashboard', [
            'pageTitle'      => 'Bursar Dashboard',
            'stats'          => $stats,
            'recentPayments' => $recentPayments,
            'overdueCount'   => (int)($overdue->n ?? 0),
        ]);
    }
}
