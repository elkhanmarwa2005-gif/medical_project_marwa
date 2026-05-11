<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'specialite', 'service_id'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relations
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'user_id');
    }

    public function appointmentsAsMedecin()
    {
        return $this->hasMany(Appointment::class, 'medecin_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function availabilities()
    {
        return $this->hasMany(Availability::class);
    }

    // Helpers
    public function isMedecin(): bool
    {
        return $this->role === 'medecin';
    }

    public function isPatient(): bool
    {
        return $this->role === 'patient';
    }
}