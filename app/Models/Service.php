<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nom', 'nom_key', 'description', 'icone', 'actif'];

    public function getNomAttribute($value)
    {
        if ($this->nom_key) {
            return __("services.{$this->nom_key}");
        }
        return $value;
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}