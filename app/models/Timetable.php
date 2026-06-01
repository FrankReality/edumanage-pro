<?php
class Timetable extends Model
{
    protected string $table = 'timetable';
    protected array $fillable = ['class_id','subject_id','teacher_id','day_of_week','start_time','end_time','room'];

    public function getByClass(int $classId): array
    {
        return $this->db->select(
            "SELECT t.*, s.subject_name, s.subject_code,
                    CONCAT(u.full_name) AS teacher_name, c.class_name, c.section
             FROM timetable t
             JOIN subjects  s ON t.subject_id  = s.id
             JOIN teachers  tc ON t.teacher_id  = tc.id
             JOIN users     u  ON tc.user_id    = u.id
             JOIN classes   c  ON t.class_id    = c.id
             WHERE t.class_id = ?
             ORDER BY FIELD(t.day_of_week,'monday','tuesday','wednesday','thursday','friday','saturday'),
                      t.start_time",
            [$classId]
        );
    }

    public function getByTeacher(int $teacherId): array
    {
        return $this->db->select(
            "SELECT t.*, s.subject_name, c.class_name, c.section
             FROM timetable t
             JOIN subjects s ON t.subject_id = s.id
             JOIN classes  c ON t.class_id   = c.id
             WHERE t.teacher_id = ?
             ORDER BY FIELD(t.day_of_week,'monday','tuesday','wednesday','thursday','friday','saturday'),
                      t.start_time",
            [$teacherId]
        );
    }

    public function findWithDetails(int $id): ?object
    {
        return $this->db->selectOne(
            "SELECT t.*, s.subject_name, s.subject_code,
                    u.full_name AS teacher_name, c.class_name, c.section
             FROM timetable t
             JOIN subjects  s  ON t.subject_id  = s.id
             JOIN teachers  tc ON t.teacher_id  = tc.id
             JOIN users     u  ON tc.user_id    = u.id
             JOIN classes   c  ON t.class_id    = c.id
             WHERE t.id = ?",
            [$id]
        );
    }

    public function hasConflict(int $classId, string $day, string $start, string $end, int $excludeId = 0): bool
    {
        $row = $this->db->selectOne(
            "SELECT id FROM timetable
             WHERE class_id = ? AND day_of_week = ? AND id != ?
               AND start_time < ? AND end_time > ?",
            [$classId, $day, $excludeId, $end, $start]
        );
        return $row !== null;
    }
}
