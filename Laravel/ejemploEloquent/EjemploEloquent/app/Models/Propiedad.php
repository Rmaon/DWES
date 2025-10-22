<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Propiedad extends Model
{
    protected $table = 'propiedades'; //Por defecto tomaría la tabla 'propiedads' que no existe.
    // protected $primaryKey = ['dni', 'matricula'];
    // protected $keyType = ['string','string'];
    //protected $primaryKey = 'id';  //Por defecto el campo clave es 'id', entero y autonumérico. (Ya lo cumple).
    //public $incrementing = false; //Para indicarle que la clave no es autoincremental. (Ya lo cumple).
    //protected $keyType = 'int';   //Indicamos que la clave no es entera. (Ya lo cumple).
    public $timestamps = false;   //Con esto Eloquent no maneja automáticamente created_at ni updated_at.

    protected $fillable = ['dni','matricula'];
    //protected $hidden = ['dni','matricula'];


    function infoCoche(){
        return $this->hasMany(Coche::class,'matricula','matricula');
    }


    function infoPersona(){
        return $this->hasMany(Persona::class,'dni','dni');
    }

    public function coche()
    {
        return $this->belongsTo(Coche::class, 'matricula', 'matricula');
    }

    // Cada fila pivote pertenece a una persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'dni', 'dni');
    }

}
