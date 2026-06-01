<?php
class SchoolClass extends Model {
    protected string $table = "classes";
    protected array $fillable = ["school_id","class_name","section","academic_year_id","capacity"];
    public function allWithDetails(): array {
        return $this->db->select("SELECT c.*,ay.year_label,(SELECT COUNT(*) FROM students WHERE class_id=c.id) AS student_count FROM classes c JOIN academic_years ay ON c.academic_year_id=ay.id ORDER BY ay.year_label DESC,c.class_name ASC,c.section ASC");
    }
    public function findWithYear(int $id): ?object {
        return $this->db->selectOne("SELECT c.*,ay.year_label FROM classes c JOIN academic_years ay ON c.academic_year_id=ay.id WHERE c.id=?",[$id]);
    }
    public function currentYearClasses(): array {
        return $this->db->select("SELECT c.* FROM classes c JOIN academic_years ay ON c.academic_year_id=ay.id WHERE ay.is_current=1 ORDER BY c.class_name,c.section");
    }
    public function getAcademicYears(): array {
        return $this->db->select("SELECT * FROM academic_years ORDER BY year_label DESC");
    }
}