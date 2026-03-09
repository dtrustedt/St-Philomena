<?php
namespace App\Models;
class Application extends BaseModel {
    public function applicant(){ return $this->belongsTo(Applicant::class);} 
    public function programme(){ return $this->belongsTo(Programme::class);} 
    public function admission(){ return $this->hasOne(Admission::class);} 
    public function invoices(){ return $this->hasMany(Invoice::class);} 
}
