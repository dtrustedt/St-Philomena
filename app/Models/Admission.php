<?php
namespace App\Models;
class Admission extends BaseModel { public function application(){ return $this->belongsTo(Application::class);} }
