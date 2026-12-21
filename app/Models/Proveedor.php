<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $fillable = ['nombre', 'nit', 'nrc', 'contacto', 'telefono', 'correo', 'activo'];
    protected $casts = ['activo' => 'boolean'];

    public function ingresos() { return $this->hasMany(Ingreso::class); }
}
