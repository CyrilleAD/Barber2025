<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Reservation - Lie un client à une disponibilité
 *
 * Statuts possibles :
 * - pending : En attente de confirmation admin
 * - confirmed : Confirmé par l'admin
 * - cancelled : Annulé
 */
class Reservation extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'availability_id',
        'status',
        'note',
        'google_event_id',
    ];

    /**
     * Les attributs à caster
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation : Une réservation appartient à un user (client)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Une réservation appartient à une disponibilité
     */
    public function availability()
    {
        return $this->belongsTo(Availability::class);
    }

    /**
     * Scope : Seulement les réservations en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope : Seulement les réservations confirmées
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope : Seulement les réservations annulées
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
}
