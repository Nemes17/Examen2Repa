<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    use HasFactory;
    protected $fillable = ['placa', 'cilindrada', 'modelo', 'truker_id'];
    
     public function truker(){
        return $this->belongsTo('App\Models\Truker');
    }
}
