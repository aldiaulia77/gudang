<?php
namespace App\Models;
class StockOut extends \Illuminate\Database\Eloquent\Model { protected $guarded = []; public function details(){ return $this->hasMany(StockOutDetail::class); } public function user(){ return $this->belongsTo(User::class); } }

