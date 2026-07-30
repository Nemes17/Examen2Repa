<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Truker extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'celular', 'ciudad', 'salario'];

    public function truck(){
        return $this->hasOne('App\Models\Truck');
    }
    public function pakages(){
        return $this->hasMany('App\Models\Pakage');
    }
}
