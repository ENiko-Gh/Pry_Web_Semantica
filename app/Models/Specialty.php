<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Specialty extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description'];

    // Relación con médicos (para futuro)
    public function doctors()
    {
        return $this->hasMany(User::class, 'specialty_id');
    }
}
