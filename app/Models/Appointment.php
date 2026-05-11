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
            'pending'   => __('appointments.status.pending'),
            'accepted'  => __('appointments.status.accepted'),
            'rejected'  => __('appointments.status.rejected'),
            'completed' => __('appointments.status.completed'),
            'cancelled_by_patient' => __('appointments.status.cancelled_by_patient'),
            default     => $this->statut,
        };
    }

    public function statutColor(): string
    {
        return match($this->statut) {
            'pending'   => 'yellow',
            'accepted'  => 'green',
            'rejected'  => 'red',
            'completed' => 'blue',
            'cancelled_by_patient' => 'gray',
            default     => 'gray',
        };
    }
}