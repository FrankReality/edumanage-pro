<?php
class Fee extends Model {
    protected string $table = "fee_structures";
    protected array $fillable = ["fee_type","amount","academic_year_id","class_id","due_date","description"];
    public function allStructures(): array {
        return $this->db->select("SELECT fs.*,ay.year_label,c.class_name,c.section FROM fee_structures fs JOIN academic_years ay ON fs.academic_year_id=ay.id LEFT JOIN classes c ON fs.class_id=c.id ORDER BY ay.year_label DESC,fs.due_date ASC");
    }
    public function getStudentFees(int $studentId): array {
        return $this->db->select("SELECT sf.*,fs.fee_type,fs.due_date,fs.description,(sf.amount_due-sf.amount_paid) AS balance FROM student_fees sf JOIN fee_structures fs ON sf.fee_structure_id=fs.id WHERE sf.student_id=? ORDER BY fs.due_date DESC",[$studentId]);
    }
    public function findStudentFee(int $id): ?object {
        return $this->db->selectOne("SELECT sf.*,fs.fee_type,fs.due_date,fs.description,(sf.amount_due-sf.amount_paid) AS balance,u.full_name AS student_name,s.student_id AS student_code,c.class_name,c.section FROM student_fees sf JOIN fee_structures fs ON sf.fee_structure_id=fs.id JOIN students s ON sf.student_id=s.id JOIN users u ON s.user_id=u.id JOIN classes c ON s.class_id=c.id WHERE sf.id=?",[$id]);
    }
    public function getPayments(int $sfId): array {
        return $this->db->select("SELECT * FROM payments WHERE student_fee_id=? ORDER BY payment_date DESC",[$sfId]);
    }
    public function getStats(): ?object {
        return $this->db->selectOne("SELECT SUM(amount_due) AS total_due,SUM(amount_paid) AS total_paid,SUM(amount_due-amount_paid) AS total_balance,COUNT(CASE WHEN status=\"paid\" THEN 1 END) AS paid_count,COUNT(CASE WHEN status=\"pending\" THEN 1 END) AS pending_count,COUNT(CASE WHEN status=\"overdue\" THEN 1 END) AS overdue_count FROM student_fees");
    }
    public function listFeesPaginated(int $page, string $search=""): array {
        $where="1=1"; $params=[];
        if ($search!=="") { $like="%{$search}%"; $where.=" AND (u.full_name LIKE ? OR s.student_id LIKE ? OR fs.fee_type LIKE ?)"; array_push($params,$like,$like,$like); }
        $pp=RECORDS_PER_PAGE; $off=($page-1)*$pp;
        $n=$this->db->selectOne("SELECT COUNT(*) AS n FROM student_fees sf JOIN students s ON sf.student_id=s.id JOIN users u ON s.user_id=u.id JOIN fee_structures fs ON sf.fee_structure_id=fs.id WHERE {$where}",$params);
        $total=(int)($n->n??0);
        $rows=$this->db->select("SELECT sf.*,fs.fee_type,fs.due_date,u.full_name AS student_name,s.student_id AS student_code,c.class_name,c.section,(sf.amount_due-sf.amount_paid) AS balance FROM student_fees sf JOIN students s ON sf.student_id=s.id JOIN users u ON s.user_id=u.id JOIN classes c ON s.class_id=c.id JOIN fee_structures fs ON sf.fee_structure_id=fs.id WHERE {$where} ORDER BY sf.created_at DESC LIMIT {$pp} OFFSET {$off}",$params);
        return ["data"=>$rows,"total"=>$total,"per_page"=>$pp,"current_page"=>$page,"total_pages"=>(int)ceil($total/max(1,$pp))];
    }
    public function assignToStudents(int $fsId, float $amount): int {
        $fs=$this->db->selectOne("SELECT * FROM fee_structures WHERE id=?",[$fsId]);
        if (!$fs) return 0;
        $sql="SELECT s.id FROM students s JOIN classes c ON s.class_id=c.id WHERE c.academic_year_id=?"; $p=[$fs->academic_year_id];
        if (!empty($fs->class_id)) { $sql.=" AND s.class_id=?"; $p[]=$fs->class_id; }
        $students=$this->db->select($sql,$p); $count=0;
        foreach ($students as $st) {
            if (!$this->db->selectOne("SELECT id FROM student_fees WHERE student_id=? AND fee_structure_id=?",[$st->id,$fsId])) {
                $this->db->insert("INSERT INTO student_fees (student_id,fee_structure_id,amount_due,amount_paid,status) VALUES(?,?,?,0,\"pending\")",[$st->id,$fsId,$amount]);
                $count++;
            }
        }
        return $count;
    }
}