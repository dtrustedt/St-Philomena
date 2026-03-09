<?php
namespace App\Models;
class Result extends BaseModel { 
    public function course(){ return $this->belongsTo(Course::class);} 
    public function approvals(){ return $this->hasMany(ResultApproval::class);} 
}
