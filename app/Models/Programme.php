<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
class Programme extends BaseModel {
    public function scopeActive(Builder $query){ return $query->where('is_active', true);} 
    public function isCrossQualified(string $priorQualificationType): bool
    {
        return ($this->slug ?? null) === 'college-of-nursing-sciences' && $priorQualificationType === 'midwifery_completed'
            || ($this->slug ?? null) === 'school-of-midwifery' && $priorQualificationType === 'nursing_completed';
    }
}
