<?php
class Salary extends Model
{
    protected string $table = 'salaries';
    protected array $fillable = ['school_id','user_id','month','year','basic_salary','allowances','deductions','net_salary','status','payment_date','payment_method','notes','created_by'];

    public function listPaginated(int $page, int $month = 0, int $year = 0, string $search = ''): array
    {
        $where  = '1=1';
        $params = [];
        ['clause' => $tc, 'params' => $tp] = $this->tenantClause();
        $where = $tc;
        $params = $tp;

        if ($month > 0) { $where .= ' AND s.month = ?'; $params[] = $month; }
        if ($year  > 0) { $where .= ' AND s.year = ?';  $params[] = $year;  }
        if ($search !== '') {
            $like = "%{$search}%";
            $where .= ' AND u.full_name LIKE ?';
            $params[] = $like;
        }

        $perPage = RECORDS_PER_PAGE;
        $offset  = ($page - 1) * $perPage;

        $n = $this->db->selectOne(
            "SELECT COUNT(*) AS n FROM salaries s JOIN users u ON s.user_id=u.id WHERE {$where}",
            $params
        );
        $rows = $this->db->select(
            "SELECT s.*, u.full_name, u.role AS user_role
             FROM salaries s JOIN users u ON s.user_id=u.id
             WHERE {$where}
             ORDER BY s.year DESC, s.month DESC, u.full_name ASC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $total = (int)($n->n ?? 0);
        return ['data' => $rows, 'total' => $total, 'per_page' => $perPage,
                'current_page' => $page, 'total_pages' => (int)ceil($total / max(1, $perPage))];
    }

    public function findWithUser(int $id): ?object
    {
        return $this->db->selectOne(
            "SELECT s.*, u.full_name, u.email, u.role AS user_role
             FROM salaries s JOIN users u ON s.user_id=u.id
             WHERE s.id=?",
            [$id]
        );
    }

    public function monthStats(int $month, int $year, int $schoolId): object
    {
        $row = $this->db->selectOne(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status='paid' THEN 1 ELSE 0 END) AS paid_count,
                SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) AS pending_count,
                COALESCE(SUM(net_salary), 0) AS total_payroll,
                COALESCE(SUM(CASE WHEN status='paid' THEN net_salary ELSE 0 END), 0) AS paid_amount
             FROM salaries WHERE school_id=? AND month=? AND year=?",
            [$schoolId, $month, $year]
        );
        return $row ?? (object)['total'=>0,'paid_count'=>0,'pending_count'=>0,'total_payroll'=>0,'paid_amount'=>0];
    }
}
