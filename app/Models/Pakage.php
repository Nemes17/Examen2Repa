<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pakage extends Model
{
    use HasFactory;
    protected $fillable = ['descripcion', 'direccion', 'truker_id', 'province_id', 'client_id'];
    
     public function trackings(){
        return $this->hasMany('App\Models\Tracking');
    }
      public function province(){
        return $this->belongsTo('App\Models\Province');
    }
    public function truker(){
        return $this->belongsTo('App\Models\Truker');
    }
    public function client(){
        return $this->belongsTo('App\Models\Client');
    }
}