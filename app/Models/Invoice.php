<?php
namespace App\Models;
class Invoice extends BaseModel { public function items(){ return $this->hasMany(InvoiceItem::class);} }
