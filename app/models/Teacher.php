<?php
class Teacher extends Model {
    protected string $table = "teachers";
    protected array $fillable = ["school_id","user_id","employee_id","qualification","specialization","join_date"];
    public function findWithDetails(int $id): ?object {
        return $this->db->selectOne("SELECT t.*,u.full_name,u.email,u.phone,u.status FROM teachers t JOIN users u ON t.user_id=u.id WHERE t.id=?",[$id]);
    }
    public function findByUserId(int $uid): ?object {
        return $this->db->selectOne("SELECT * FROM teachers WHERE user_id=?",[$uid]);
    }
    public function listPaginated(int $page, string $search=""): array {
        $where="1=1"; $params=[];
        if ($search!=="") { $like="%{$search}%"; $where.=" AND (u.full_name LIKE ? OR t.employee_id LIKE ? OR u.email LIKE ?)"; array_push($params,$like,$like,$like); }
        $pp=RECORDS_PER_PAGE; $off=($page-1)*$pp;
        $n=$this->db->selectOne("SELECT COUNT(*) AS n FROM teachers t JOIN users u ON t.user_id=u.id WHERE {$where}",$params);
        $total=(int)($n->n??0);
        $rows=$this->db->select("SELECT t.*,u.full_name,u.email,u.phone,u.status FROM teachers t JOIN users u ON t.user_id=u.id WHERE {$where} ORDER BY u.full_name ASC LIMIT {$pp} OFFSET {$off}",$params);
        return ["data"=>$rows,"total"=>$total,"per_page"=>$pp,"current_page"=>$page,"total_pages"=>(int)ceil($total/max(1,$pp))];
    }
    public function getSubjects(int $teacherId): array {
        return $this->db->select("SELECT DISTINCT s.subject_name,c.class_name,c.section FROM teacher_subjects ts JOIN subjects s ON ts.subject_id=s.id JOIN classes c ON ts.class_id=c.id WHERE ts.teacher_id=? ORDER BY s.subject_name",[$teacherId]);
    }
}