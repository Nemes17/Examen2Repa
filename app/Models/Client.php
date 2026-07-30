<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'direccion', 'celular'];
    
    public function pakages(){
        return $this->hasMany('App\Models\Pakage');
    }
}
