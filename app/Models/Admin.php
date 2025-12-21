<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modèle Admin - Représente le coiffeur administrateur
 *
 * Utilise le système d'authentification Laravel avec un guard personnalisé.
 */
class Admin extends Authenticatable
{
    use HasFactory;

    /**
     * Nom de la table
     *
     * @var string
     */
    protected $table = 'admin';

    /**
     * Les attributs assignables en masse
     *
     * @var array<string>
     */
    protected $fillable = [
        'username',
        'password',
    ];

    /**
     * Les attributs cachés lors de la sérialisation
     *
     * @var array<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Les attributs à caster
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed', // Auto-hash du password
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}