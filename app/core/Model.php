<?php
// app/core/Model.php (SaaS edition)
// All queries auto-filter by Tenant::id() when school_id is in $fillable

abstract class Model
{
    protected Database $db;
    protected string $table      = '';
    protected string $primaryKey = 'id';
    protected array  $fillable   = [];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function isTenantScoped(): bool
    {
        return in_array('school_id', $this->fillable, true);
    }

    protected function tenantId(): ?int
    {
        if (!Tenant::isSuperAdmin() && $this->isTenantScoped()) {
            return Tenant::id();
        }
        return null;
    }

    protected function tenantClause(string $extra = '1', array $extraParams = []): array
    {
        $tid = $this->tenantId();
        if ($tid !== null) {
            $clause = $extra === '1' ? 'school_id = ?' : "school_id = ? AND ({$extra})";
            return ['clause' => $clause, 'params' => array_merge([$tid], $extraParams)];
        }
        return ['clause' => $extra, 'params' => $extraParams];
    }

    protected function injectSchoolId(array $data): array
    {
        $tid = $this->tenantId();
        if ($tid !== null && $this->isTenantScoped()) {
            $data['school_id'] = $tid;
        }
        return $data;
    }

    public function all(string $orderBy = 'id', string $dir = 'ASC'): array
    {
        $dir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        ['clause' => $where, 'params' => $params] = $this->tenantClause();
        return $this->db->select(
            "SELECT * FROM `{$this->table}` WHERE {$where} ORDER BY `{$orderBy}` {$dir}",
            $params
        );
    }

    public function find(int $id): ?object
    {
        ['clause' => $where, 'params' => $params] = $this->tenantClause($this->primaryKey . ' = ?', [$id]);
        return $this->db->selectOne(
            "SELECT * FROM `{$this->table}` WHERE {$where} LIMIT 1", $params
        );
    }

    public function findBy(string $column, mixed $value): ?object
    {
        ['clause' => $where, 'params' => $params] = $this->tenantClause("`{$column}` = ?", [$value]);
        return $this->db->selectOne(
            "SELECT * FROM `{$this->table}` WHERE {$where} LIMIT 1", $params
        );
    }

    public function where(string $column, mixed $value, string $orderBy = 'id'): array
    {
        ['clause' => $where, 'params' => $params] = $this->tenantClause("`{$column}` = ?", [$value]);
        return $this->db->select(
            "SELECT * FROM `{$this->table}` WHERE {$where} ORDER BY `{$orderBy}` ASC", $params
        );
    }

    public function create(array $data): int
    {
        $data = $this->filterData($this->injectSchoolId($data));
        if (empty($data)) return 0;
        $cols = implode('`, `', array_keys($data));
        $ph   = implode(', ', array_fill(0, count($data), '?'));
        return $this->db->insert(
            "INSERT INTO `{$this->table}` (`{$cols}`) VALUES ({$ph})", array_values($data)
        );
    }

    public function update(int $id, array $data): int
    {
        $data = $this->filterData($data);
        if (empty($data)) return 0;
        ['clause' => $where, 'params' => $wParams] = $this->tenantClause($this->primaryKey . ' = ?', [$id]);
        $set = implode(', ', array_map(fn($col) => "`{$col}` = ?", array_keys($data)));
        return $this->db->execute(
            "UPDATE `{$this->table}` SET {$set} WHERE {$where}",
            [...array_values($data), ...$wParams]
        );
    }

    public function delete(int $id): int
    {
        ['clause' => $where, 'params' => $params] = $this->tenantClause($this->primaryKey . ' = ?', [$id]);
        return $this->db->execute("DELETE FROM `{$this->table}` WHERE {$where}", $params);
    }

    public function exists(string $column, mixed $value, ?int $excludeId = null): bool
    {
        ['clause' => $where, 'params' => $params] = $this->tenantClause("`{$column}` = ?", [$value]);
        if ($excludeId !== null) {
            $where   .= " AND `{$this->primaryKey}` != ?";
            $params[] = $excludeId;
        }
        $row = $this->db->selectOne("SELECT COUNT(*) AS total FROM `{$this->table}` WHERE {$where}", $params);
        return (int)($row->total ?? 0) > 0;
    }

    public function paginate(int $page = 1, int $perPage = RECORDS_PER_PAGE,
                             string $where = '1', array $params = [],
                             string $orderBy = 'id', string $dir = 'ASC'): array
    {
        $dir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        ['clause' => $tw, 'params' => $tp] = $this->tenantClause($where, $params);
        $offset = ($page - 1) * $perPage;
        $total  = $this->db->count($this->table, $tw, $tp);
        $rows   = $this->db->select(
            "SELECT * FROM `{$this->table}` WHERE {$tw} ORDER BY `{$orderBy}` {$dir} LIMIT ? OFFSET ?",
            [...$tp, $perPage, $offset]
        );
        return ['data' => $rows, 'total' => $total, 'per_page' => $perPage,
                'current_page' => $page, 'total_pages' => (int)ceil($total / $perPage)];
    }

    public function count(string $where = '1', array $params = []): int
    {
        ['clause' => $tw, 'params' => $tp] = $this->tenantClause($where, $params);
        return $this->db->count($this->table, $tw, $tp);
    }

    public function raw(string $sql, array $params = []): array
    {
        return $this->db->select($sql, $params);
    }

    public function rawOne(string $sql, array $params = []): ?object
    {
        return $this->db->selectOne($sql, $params);
    }

    protected function filterData(array $data): array
    {
        if (!empty($this->fillable)) {
            return array_intersect_key($data, array_flip($this->fillable));
        }
        return array_filter($data, fn($v) => $v !== null);
    }
}
