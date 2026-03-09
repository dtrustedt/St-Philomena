<?php
namespace App\Models;
class StudentCompetency extends BaseModel { public function competency(){ return $this->belongsTo(Competency::class);} }
