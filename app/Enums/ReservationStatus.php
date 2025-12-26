<?php

namespace App\Enums;

/**
 * Enum pour les statuts de réservation
 * Centralise toutes les valeurs possibles
 */
enum ReservationStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';

    /**
     * Récupère le label français
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'En attente',
            self::CONFIRMED => 'Confirmée',
            self::CANCELLED => 'Annulée',
        };
    }

    /**
     * Récupère l'icône du statut
     */
    public function icon(): string
    {
        return match($this) {
            self::PENDING => '⏳',
            self::CONFIRMED => '✓',
            self::CANCELLED => '✗',
        };
    }

    /**
     * Récupère la couleur du statut pour le calendrier
     */
    public function colors(): array
    {
        return match($this) {
            self::PENDING => [
                'bg' => '#FEF3C7',
                'border' => '#F59E0B',
                'text' => '#92400E'
            ],
            self::CONFIRMED => [
                'bg' => '#D1FAE5',
                'border' => '#10B981',
                'text' => '#065F46'
            ],
            self::CANCELLED => [
                'bg' => '#FEE2E2',
                'border' => '#EF4444',
                'text' => '#991B1B'
            ],
        };
    }

    /**
     * Récupère la classe CSS Tailwind du badge
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING => 'bg-yellow-100 text-yellow-800',
            self::CONFIRMED => 'bg-green-100 text-green-800',
            self::CANCELLED => 'bg-red-100 text-red-800',
        };
    }
}
