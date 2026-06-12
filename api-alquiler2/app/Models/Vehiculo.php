<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehiculo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'placa',
        'marca',
        'modelo',
        'year',
        'imagen',
    ];

    public function alquileres()
    {
        return $this->hasMany(Alquiler::class, 'vehiculo_id');
    }

    public function setCreatedAtAttribute($value)
    {
    	date_default_timezone_set('America/Guatemala');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdatedAtAttribute($value)
    {
    	date_default_timezone_set("America/Guatemala");
        $this->attributes["updated_at"]= Carbon::now();
    }
}
