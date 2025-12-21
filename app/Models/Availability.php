<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * Modèle Availability - Représente les créneaux horaires disponibles
 *
 * Chaque disponibilité dure exactement 45 minutes.
 * Une disponibilité peut être libre (is_booked = false) ou réservée (is_booked = true).
 */
class Availability extends Model
{
    use HasFactory;

    /**
     * Nom de la table (au pluriel)
     *
     * @var string
     */
    protected $table = 'availabilities';

    /**
     * Les attributs assignables en masse
     *
     * @var array<string>
     */
    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'is_booked',
    ];

    /**
     * Les attributs à caster
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'is_booked' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation : Une disponibilité peut avoir UNE réservation
     */
    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }

    /**
     * Scope : Seulement les disponibilités libres
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_booked', false);
    }

    /**
     * Scope : Seulement les disponibilités futures
     */
    public function scopeFuture($query)
    {
        return $query->where('date', '>=', Carbon::today());
    }

    /**
     * Scope : Pour une date spécifique
     */
    public function scopeForDate($query, $date)
    {
        return $query->where('date', $date);
    }
}
