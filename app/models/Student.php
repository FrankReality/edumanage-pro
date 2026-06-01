<?php
class Student extends Model {
    protected string $table = "students";
    protected array $fillable = ["school_id","user_id","student_id","class_id","parent_id","admission_date","date_of_birth","gender","photo"];

    public function findWithDetails(int $id): ?object {
        return $this->db->selectOne(
            "SELECT s.*, u.full_name, u.email, u.phone, u.status,
                    c.class_name, c.section, ay.year_label,
                    pu.full_name AS parent_name, pu.phone AS parent_phone
             FROM students s
             JOIN users u ON s.user_id=u.id
             JOIN classes c ON s.class_id=c.id
             JOIN academic_years ay ON c.academic_year_id=ay.id
             LEFT JOIN parents p  ON s.parent_id=p.id
             LEFT JOIN users  pu  ON p.user_id=pu.id
             WHERE s.id=?", [$id]
        );
    }

    public function listPaginated(int $page, string $search="", int $classId=0): array {
        $where="1=1"; $params=[];
        if ($search!=="") {
            $like="%{$search}%";
            $where.=" AND (u.full_name LIKE ? OR s.student_id LIKE ? OR u.email LIKE ?)";
            array_push($params,$like,$like,$like);
        }
        if ($classId>0) { $where.=" AND s.class_id=?"; $params[]=$classId; }
        $perPage=RECORDS_PER_PAGE; $offset=($page-1)*$perPage;
        $n=$this->db->selectOne("SELECT COUNT(*) AS n FROM students s JOIN users u ON s.user_id=u.id WHERE {$where}",$params);
        $total=(int)($n->n??0);
        $rows=$this->db->select(
            "SELECT s.*,u.full_name,u.email,u.phone,u.status,c.class_name,c.section
             FROM students s JOIN users u ON s.user_id=u.id JOIN classes c ON s.class_id=c.id
             WHERE {$where} ORDER BY u.full_name ASC LIMIT {$perPage} OFFSET {$offset}",$params
        );
        return ["data"=>$rows,"total"=>$total,"per_page"=>$perPage,"current_page"=>$page,"total_pages"=>(int)ceil($total/max(1,$perPage))];
    }

    public function getByClass(int $classId): array {
        return $this->db->select(
            "SELECT s.*,u.full_name FROM students s JOIN users u ON s.user_id=u.id
             WHERE s.class_id=? ORDER BY u.full_name ASC",[$classId]
        );
    }
}