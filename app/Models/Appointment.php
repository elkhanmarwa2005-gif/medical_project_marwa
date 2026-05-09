<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'medecin_id', 'service_id',
        'date_rdv', 'statut', 'motif', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'date_rdv' => 'datetime',
        ];
    }

    // Relations
    public function patient()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Scopes
    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->whereHas('patient', fn($q) => $q->where('name', 'like', "%$term%"))
              ->orWhereHas('service', fn($q) => $q->where('nom', 'like', "%$term%"))
              ->orWhere('statut', 'like', "%$term%")
              ->orWhere('motif', 'like', "%$term%");
        });
    }

    // Helpers
    public function statutLabel(): string
    {
        return match($this->statut) {
            'en_attente' => __('appointments.status.pending'),
            'confirme'   => __('appointments.status.confirmed'),
            'annule'     => __('appointments.status.cancelled'),
            'termine'    => __('appointments.status.done'),
            default      => $this->statut,
        };
    }

    public function statutColor(): string
    {
        return match($this->statut) {
            'en_attente' => 'yellow',
            'confirme'   => 'green',
            'annule'     => 'red',
            'termine'    => 'blue',
            default      => 'gray',
        };
    }
}