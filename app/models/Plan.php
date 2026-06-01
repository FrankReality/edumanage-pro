<?php
class Plan extends Model
{
    protected string $table    = 'plans';
    protected array  $fillable = ['name','slug','price_monthly','price_yearly','max_students','max_teachers','max_classes','features','is_active'];

    public function allActive(): array
    {
        return $this->db->select('SELECT * FROM plans WHERE is_active=1 ORDER BY price_monthly ASC');
    }
}
