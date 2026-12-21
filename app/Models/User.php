<?php

namespace App\Models;

use App\Models\Concerns\InstitutionalUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, InstitutionalUser;

    protected $fillable = ['name', 'email', 'password', 'unidad_id'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function unidad()
    {
        return $this->belongsTo(Unidad::class);
    }
}
