<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
class Programme extends BaseModel { public function scopeActive(Builder $query){ return $query->where('is_active', true);} }
