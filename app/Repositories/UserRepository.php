<?php

namespace App\Repositories;

use App\Models\User;

/**
 * Repository pour l'accès aux données des utilisateurs
 * Responsable uniquement des requêtes à la base de données
 */
class UserRepository
{
    /**
     * Recherche un utilisateur par numéro de téléphone
     */
    public function findByPhone(string $phone): ?User
    {
        return User::where('phone', $phone)->first();
    }

    /**
     * Crée un nouvel utilisateur
     */
    public function create(string $fullName, string $phone, ?string $email = null): User
    {
        return User::create([
            'full_name' => $fullName,
            'phone' => $phone,
            'email' => $email,
        ]);
    }

    /**
     * Met à jour les informations d'un utilisateur
     */
    public function update(User $user, string $fullName, ?string $email = null): bool
    {
        return $user->update([
            'full_name' => $fullName,
            'email' => $email,
        ]);
    }
}
