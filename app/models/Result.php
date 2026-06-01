<?php
class Result extends Model {
    protected string $table = "results";
    protected array $fillable = ["exam_id","student_id","marks","grade","remarks","created_by"];
    public function getExamResults(int $examId): array {
        return $this->db->select("SELECT r.*,u.full_name AS student_name,s.student_id AS student_code FROM results r JOIN students s ON r.student_id=s.id JOIN users u ON s.user_id=u.id WHERE r.exam_id=? ORDER BY r.marks DESC",[$examId]);
    }
    public function getStudentResults(int $studentId): array {
        return $this->db->select("SELECT r.*,e.exam_name,e.exam_type,e.total_marks,e.pass_marks,e.exam_date,s.subject_name,c.class_name,c.section FROM results r JOIN exams e ON r.exam_id=e.id JOIN subjects s ON e.subject_id=s.id JOIN classes c ON e.class_id=c.id WHERE r.student_id=? ORDER BY e.exam_date DESC",[$studentId]);
    }
    public function findByExamAndStudent(int $examId, int $studentId): ?object {
        return $this->db->selectOne("SELECT * FROM results WHERE exam_id=? AND student_id=?",[$examId,$studentId]);
    }
    public function getStats(int $examId): ?object {
        return $this->db->selectOne("SELECT AVG(marks) AS avg_marks,MAX(marks) AS max_marks,MIN(marks) AS min_marks,COUNT(*) AS total,SUM(grade!=\"F\") AS passed FROM results WHERE exam_id=?",[$examId]);
    }
}