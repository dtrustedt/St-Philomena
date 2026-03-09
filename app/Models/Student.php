<?php
namespace App\Models;
class Student extends BaseModel {
    public function user(){ return $this->belongsTo(User::class);} 
    public function invoices(){ return $this->hasMany(Invoice::class);} 
}
