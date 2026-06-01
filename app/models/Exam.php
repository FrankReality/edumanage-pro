<?php
class Exam extends Model {
    protected string $table = "exams";
    protected array $fillable = ["exam_name","exam_type","class_id","subject_id","exam_date","start_time","duration","total_marks","pass_marks","created_by"];
    public function allWithDetails(): array {
        return $this->db->select("SELECT e.*,c.class_name,c.section,s.subject_name,u.full_name AS created_by_name,(SELECT COUNT(*) FROM results WHERE exam_id=e.id) AS result_count FROM exams e JOIN classes c ON e.class_id=c.id JOIN subjects s ON e.subject_id=s.id LEFT JOIN users u ON e.created_by=u.id ORDER BY e.exam_date DESC");
    }
    public function findWithDetails(int $id): ?object {
        return $this->db->selectOne("SELECT e.*,c.class_name,c.section,s.subject_name,(SELECT COUNT(*) FROM results WHERE exam_id=e.id) AS result_count FROM exams e JOIN classes c ON e.class_id=c.id JOIN subjects s ON e.subject_id=s.id WHERE e.id=?",[$id]);
    }
}