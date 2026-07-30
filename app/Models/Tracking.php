<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    use HasFactory;
    protected $fillable = ['estado', 'fecha', 'pakage_id'];
    
    public function pakage(){
        return $this->belongsTo('App\Models\Pakage');
    }
}
