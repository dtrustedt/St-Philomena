<?php
namespace App\Models;
class Result extends BaseModel { public function course(){ return $this->belongsTo(Course::class);} }
