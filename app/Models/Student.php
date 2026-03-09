<?php
namespace App\Models;
class Student extends BaseModel { public function user(){ return $this->belongsTo(User::class);} }
