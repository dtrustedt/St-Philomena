<?php
namespace App\Models;
class Applicant extends BaseModel { public function applications(){ return $this->hasMany(Application::class);} }
