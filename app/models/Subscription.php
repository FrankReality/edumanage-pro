<?php
class Subscription extends Model
{
    protected string $table    = 'subscriptions';
    protected array  $fillable = ['school_id','plan_id','status','start_date','end_date'];

    public function getForSchool(int $schoolId): ?object
    {
        return $this->db->selectOne(
            'SELECT s.*, p.name AS plan_name, p.slug AS plan_slug,
                    p.max_students, p.max_teachers, p.max_classes, p.features
             FROM subscriptions s JOIN plans p ON s.plan_id=p.id
             WHERE s.school_id=? ORDER BY s.id DESC LIMIT 1',
            [$schoolId]
        );
    }

    public function createTrial(int $schoolId, int $trialDays = 30): int
    {
        return $this->db->insert(
            'INSERT INTO subscriptions (school_id,plan_id,status,start_date,end_date) VALUES (?,1,"trial",CURDATE(),DATE_ADD(CURDATE(),INTERVAL ? DAY))',
            [$schoolId, $trialDays]
        );
    }
}
