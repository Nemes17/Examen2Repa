<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'departamento'];
    
    public function pakages(){
        return $this->hasMany('App\Models\Pakage');
    }
    public function warehouses(){
        return $this->hasMany('App\Models\Warehouse');
    }
}
