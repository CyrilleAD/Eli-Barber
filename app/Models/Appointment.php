<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Appointment - Représente un rendez-vous
 */
class Appointment extends Model
{
    use HasFactory;

    /**
     * Attributs assignables en masse
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'availability_id',
        'start_time',
        'end_time',
        'status',
        'notes',
    ];

    /**
     * Obtenir les attributs qui doivent être castés
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Relation: Un rendez-vous appartient à un utilisateur (client)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation: Un rendez-vous appartient à une disponibilité
     */
    public function availability(): BelongsTo
    {
        return $this->belongsTo(Availability::class);
    }

    /**
     * Relation: Un rendez-vous peut avoir plusieurs notifications
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Vérifier si le rendez-vous est confirmé
     */
    public function isConfirmed(): bool
    {
        return $this->status === 'confirmé';
    }

    /**
     * Vérifier si le rendez-vous est annulé
     */
    public function isCancelled(): bool
    {
        return $this->status === 'annulé';
    }

    /**
     * Vérifier si le rendez-vous est terminé
     */
    public function isCompleted(): bool
    {
        return $this->status === 'terminé';
    }

    /**
     * Annuler le rendez-vous
     */
    public function cancel(): bool
    {
        return $this->update(['status' => 'annulé']);
    }

    /**
     * Marquer le rendez-vous comme terminé
     */
    public function complete(): bool
    {
        return $this->update(['status' => 'terminé']);
    }

    /**
     * Scope pour filtrer les rendez-vous confirmés
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmé');
    }

    /**
     * Scope pour filtrer les rendez-vous annulés
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'annulé');
    }

    /**
     * Scope pour filtrer les rendez-vous à venir
     */
    public function scopeUpcoming($query)
    {
        return $query->whereHas('availability', function ($q) {
            $q->where('date', '>=', now()->toDateString());
        });
    }

    /**
     * Obtenir la date formatée du rendez-vous
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->availability->date->format('d/m/Y');
    }

    /**
     * Obtenir l'heure formatée du rendez-vous
     */
    public function getFormattedTimeAttribute(): string
    {
        return substr($this->start_time, 0, 5) . ' - ' . substr($this->end_time, 0, 5);
    }
}
