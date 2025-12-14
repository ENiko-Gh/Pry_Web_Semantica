<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Specialty; // 👈 Añadido: para la relación

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',                  //  Añadido: rol (medico, admin, etc.)
        'specialty_id',          // Añadido: clave foránea a specialties
        'phone',                 // Añadido: teléfono
        'affiliation',           //  Añadido: afiliación (tipo de institución)
        'name_afiliation',       // Añadido: nombre de la institución
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    //  NUEVA RELACIÓN: Un usuario (médico) pertenece a una especialidad
    public function specialty()
    {
        return $this->belongsTo(\App\Models\Specialty::class);
    }
}
