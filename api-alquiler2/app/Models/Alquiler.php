<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alquiler extends Model
{
    use HasFactory;
    protected $fillable = [
        'cliente',
        'correo',
        'vehiculo_id',
        'horas',
        'precio',
        'inicio',
        'fin',
    ];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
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
