<?php
namespace App\Models;
class StockIn extends \Illuminate\Database\Eloquent\Model { protected $guarded = []; public function details(){ return $this->hasMany(StockInDetail::class); } public function user(){ return $this->belongsTo(User::class); } }

