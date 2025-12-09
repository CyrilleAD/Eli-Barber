<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Modèle User - Représente un utilisateur (client ou coiffeur)
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Attributs assignables en masse
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'secret_code',
    ];

    /**
     * Attributs cachés pour la sérialisation
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'secret_code',
    ];

    /**
     * Obtenir les attributs qui doivent être castés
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

    /**
     * Relation: Un utilisateur peut avoir plusieurs disponibilités (si coiffeur)
     */
    public function availabilities(): HasMany
    {
        return $this->hasMany(Availability::class);
    }

    /**
     * Relation: Un utilisateur peut avoir plusieurs rendez-vous
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Relation: Un utilisateur peut avoir plusieurs notifications
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Vérifier si l'utilisateur est un coiffeur
     */
    public function isBarber(): bool
    {
        return $this->role === 'coiffeur';
    }

    /**
     * Vérifier si l'utilisateur est un client
     */
    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    /**
     * Obtenir les rendez-vous confirmés de l'utilisateur
     */
    public function confirmedAppointments(): HasMany
    {
        return $this->appointments()->where('status', 'confirmé');
    }

    /**
     * Obtenir les rendez-vous à venir
     */
    public function upcomingAppointments()
    {
        return $this->appointments()
            ->where('status', 'confirmé')
            ->whereHas('availability', function ($query) {
                $query->where('date', '>=', now()->toDateString());
            })
            ->with('availability')
            ->orderBy('created_at', 'desc');
    }
}
