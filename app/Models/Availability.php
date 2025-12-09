<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Availability - Représente une disponibilité du coiffeur
 */
class Availability extends Model
{
    use HasFactory;

    /**
     * Attributs assignables en masse
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'date',
        'start_time',
        'end_time',
    ];

    /**
     * Obtenir les attributs qui doivent être castés
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Relation: Une disponibilité appartient à un utilisateur (coiffeur)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation: Une disponibilité peut avoir plusieurs rendez-vous
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Obtenir les rendez-vous confirmés pour cette disponibilité
     */
    public function confirmedAppointments(): HasMany
    {
        return $this->appointments()->where('status', 'confirmé');
    }

    /**
     * Vérifier si un créneau est disponible
     *
     * @param string $startTime
     * @param string $endTime
     * @return bool
     */
    public function isTimeSlotAvailable(string $startTime, string $endTime): bool
    {
        return !$this->confirmedAppointments()
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                          ->where('end_time', '>=', $endTime);
                    });
            })
            ->exists();
    }

    /**
     * Scope pour filtrer les disponibilités futures
     */
    public function scopeFuture($query)
    {
        return $query->where('date', '>=', now()->toDateString());
    }

    /**
     * Scope pour filtrer les disponibilités passées
     */
    public function scopePast($query)
    {
        return $query->where('date', '<', now()->toDateString());
    }

    /**
     * Obtenir le nombre de créneaux réservés
     */
    public function getBookedSlotsCountAttribute(): int
    {
        return $this->confirmedAppointments()->count();
    }
}
