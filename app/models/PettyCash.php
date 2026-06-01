<?php
class PettyCash extends Model
{
    protected string $table = 'petty_cash';
    protected array $fillable = ['school_id','date','description','type','amount','category','reference','recorded_by'];

    public function listPaginated(int $page, string $month = '', string $type = ''): array
    {
        ['clause' => $where, 'params' => $params] = $this->tenantClause();

        if ($month !== '') {
            $where .= ' AND DATE_FORMAT(date, \'%Y-%m\') = ?';
            $params[] = $month;
        }
        if ($type !== '') {
            $where .= ' AND type = ?';
            $params[] = $type;
        }

        $perPage = RECORDS_PER_PAGE;
        $offset  = ($page - 1) * $perPage;

        $n = $this->db->selectOne(
            "SELECT COUNT(*) AS n FROM petty_cash WHERE {$where}", $params
        );
        $rows = $this->db->select(
            "SELECT pc.*, u.full_name AS recorder_name
             FROM petty_cash pc
             LEFT JOIN users u ON pc.recorded_by = u.id
             WHERE {$where}
             ORDER BY pc.date DESC, pc.id DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $total = (int)($n->n ?? 0);
        return ['data' => $rows, 'total' => $total, 'per_page' => $perPage,
                'current_page' => $page, 'total_pages' => (int)ceil($total / max(1, $perPage))];
    }

    public function summary(int $schoolId, string $month = ''): object
    {
        $where  = 'school_id = ?';
        $params = [$schoolId];
        if ($month !== '') {
            $where .= ' AND DATE_FORMAT(date, \'%Y-%m\') = ?';
            $params[] = $month;
        }
        $row = $this->db->selectOne(
            "SELECT
                COALESCE(SUM(CASE WHEN type='income'  THEN amount ELSE 0 END), 0) AS total_income,
                COALESCE(SUM(CASE WHEN type='expense' THEN amount ELSE 0 END), 0) AS total_expense,
                COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE -amount END), 0) AS balance
             FROM petty_cash WHERE {$where}",
            $params
        );
        return $row ?? (object)['total_income' => 0, 'total_expense' => 0, 'balance' => 0];
    }
}
