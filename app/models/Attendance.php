<?php
class Attendance extends Model {
    protected string $table = "attendance";
    protected array $fillable = ["student_id","class_id","date","status","marked_by","remarks"];
    public function getByClassAndDate(int $classId, string $date): array {
        return $this->db->select("SELECT a.*,u.full_name AS student_name,s.student_id AS student_code FROM attendance a JOIN students s ON a.student_id=s.id JOIN users u ON s.user_id=u.id WHERE a.class_id=? AND a.date=? ORDER BY u.full_name ASC",[$classId,$date]);
    }
    public function existsForDate(int $classId, string $date): bool {
        $r=$this->db->selectOne("SELECT COUNT(*) AS n FROM attendance WHERE class_id=? AND date=?",[$classId,$date]);
        return (int)($r->n??0)>0;
    }
    public function getStudentSummary(int $studentId): array {
        $total=$this->db->count("attendance","student_id=?",[$studentId]);
        $present=$this->db->count("attendance","student_id=? AND status=?",[$studentId,"present"]);
        $absent=$this->db->count("attendance","student_id=? AND status=?",[$studentId,"absent"]);
        $late=$this->db->count("attendance","student_id=? AND status=?",[$studentId,"late"]);
        return compact("total","present","absent","late");
    }
    public function getRecentByStudent(int $studentId, int $limit=30): array {
        return $this->db->select("SELECT * FROM attendance WHERE student_id=? ORDER BY date DESC LIMIT {$limit}",[$studentId]);
    }
    public function getDailyReport(int $classId, string $from, string $to): array {
        return $this->db->select("SELECT date,SUM(status=\"present\") AS present,SUM(status=\"absent\") AS absent,SUM(status=\"late\") AS late,COUNT(*) AS total FROM attendance WHERE class_id=? AND date BETWEEN ? AND ? GROUP BY date ORDER BY date DESC",[$classId,$from,$to]);
    }
}