<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    protected $table = 'unidades';
    protected $fillable = ['codigo', 'nombre', 'jefe_id', 'activo'];
    protected $casts = ['activo' => 'boolean'];

    public function jefe() { return $this->belongsTo(User::class, 'jefe_id'); }
    public function usuarios() { return $this->hasMany(User::class); }
    public function requisiciones() { return $this->hasMany(Requisicion::class); }
}
