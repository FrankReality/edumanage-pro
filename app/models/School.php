<?php
class School extends Model
{
    protected string $table    = 'schools';
    protected array  $fillable = ['name','slug','email','phone','address','logo','status'];

    public function findBySlug(string $slug): ?object
    {
        return $this->db->selectOne('SELECT * FROM schools WHERE slug = ?', [$slug]);
    }

    public function allWithStats(): array
    {
        return $this->db->select(
            'SELECT s.*,
                    sub.status AS sub_status, sub.end_date,
                    p.name AS plan_name,
                    (SELECT COUNT(*) FROM users u WHERE u.school_id=s.id AND u.role="student") AS student_count,
                    (SELECT COUNT(*) FROM users u WHERE u.school_id=s.id AND u.role="teacher") AS teacher_count
             FROM schools s
             LEFT JOIN subscriptions sub ON sub.school_id=s.id
             LEFT JOIN plans p ON sub.plan_id=p.id
             ORDER BY s.created_at DESC'
        );
    }

    public function slugExists(string $slug, int $excludeId = 0): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM schools WHERE slug=? AND id!=?', [$slug, $excludeId]
        );
        return $row !== null;
    }

    public static function generateSlug(string $name): string
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', trim($name)));
        return trim($slug, '-');
    }
}
