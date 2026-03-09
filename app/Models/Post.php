<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
class Post extends BaseModel { public function scopePublished(Builder $query){return $query->where('is_published', true);} }
