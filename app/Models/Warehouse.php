<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'direccion', 'province_id'];

     public function province(){
        return $this->belongsTo('App\Models\Province');
    }
}
