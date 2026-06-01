<?php
class Subject extends Model {
    protected string $table = "subjects";
    protected array $fillable = ["school_id","subject_name","subject_code","description","credit_hours"];
    public function allWithCount(): array {
        return $this->db->select("SELECT s.*,(SELECT COUNT(DISTINCT class_id) FROM class_subjects WHERE subject_id=s.id) AS class_count,(SELECT COUNT(DISTINCT teacher_id) FROM teacher_subjects WHERE subject_id=s.id) AS teacher_count FROM subjects s ORDER BY s.subject_name ASC");
    }
}