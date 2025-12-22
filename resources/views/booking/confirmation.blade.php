@extends('layouts.public')

@section('title', 'Confirmation de réservation')

@section('content')
<div class="premium-confirmation-page">
    <!-- Success animation header -->
    <div class="success-header">
        <div class="container-premium">
            <!-- Animated success icon -->
            <div class="success-icon-wrapper">
                <div class="success-icon">
                    <svg class="checkmark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path class="checkmark-path" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div class="success-ripple"></div>
                <div class="success-ripple success-ripple-2"></div>
            </div>

            <h1 class="success-title">
                Réservation <span class="text-accent">confirmée</span> !
            </h1>
            <p class="success-subtitle">
                Votre rendez-vous a été enregistré avec succès
            </p>
        </div>
    </div>

    <div class="container-premium">
        <!-- Détails de la réservation -->
        <div class="details-card">
            <div class="details-header">
                <h2 class="details-title">Détails de votre réservation</h2>
                <div class="reservation-badge">
                    #{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}
                </div>
            </div>

            <div class="details-grid">
                <!-- Date -->
                <div class="detail-item" style="animation-delay: 0.1s">
                    <div class="detail-icon detail-icon-date">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Date</div>
                        <div class="detail-value">
                            {{ $reservation->availability->date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                        </div>
                    </div>
                </div>

                <!-- Heure -->
                <div class="detail-item" style="animation-delay: 0.2s">
                    <div class="detail-icon detail-icon-time">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Heure</div>
                        <div class="detail-value">
                            {{ substr($reservation->availability->start_time, 0, 5) }} - {{ substr($reservation->availability->end_time, 0, 5) }}
                            <span class="detail-duration">(45 min)</span>
                        </div>
                    </div>
                </div>

                <!-- Client -->
                <div class="detail-item" style="animation-delay: 0.3s">
                    <div class="detail-icon detail-icon-user">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Client</div>
                        <div class="detail-value">
                            {{ $reservation->user->full_name }}
                        </div>
                    </div>
                </div>

                <!-- Téléphone -->
                <div class="detail-item" style="animation-delay: 0.4s">
                    <div class="detail-icon detail-icon-phone">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Téléphone</div>
                        <div class="detail-value">
                            {{ $reservation->user->phone }}
                        </div>
                    </div>
                </div>

                <!-- Email (si renseigné) -->
                @if($reservation->user->email)
                <div class="detail-item" style="animation-delay: 0.5s">
                    <div class="detail-icon detail-icon-email">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Email</div>
                        <div class="detail-value">
                            {{ $reservation->user->email }}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Note (si renseignée) -->
                @if($reservation->note)
                <div class="detail-item detail-item-full" style="animation-delay: 0.6s">
                    <div class="detail-icon detail-icon-note">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                        </svg>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Note</div>
                        <div class="detail-value">
                            {{ $reservation->note }}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Statut -->
                <div class="detail-item detail-item-status" style="animation-delay: 0.7s">
                    <div class="detail-icon detail-icon-status">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Statut</div>
                        <div class="detail-value">
                            @if($reservation->status === 'pending')
                            <span class="status-badge status-pending">
                                <span class="status-dot"></span>
                                En attente de confirmation
                            </span>
                            @elseif($reservation->status === 'confirmed')
                            <span class="status-badge status-confirmed">
                                <span class="status-dot"></span>
                                Confirmé
                            </span>
                            @elseif($reservation->status === 'cancelled')
                            <span class="status-badge status-cancelled">
                                <span class="status-dot"></span>
                                Annulé
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations importantes -->
        <div class="info-card-important">
            <div class="info-important-header">
                <div class="info-important-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="info-important-title">Informations importantes</h3>
            </div>
            <ul class="info-important-list">
                <li class="info-important-item">
                    <svg class="info-check-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Merci de vous présenter <strong>5 minutes avant</strong> l'heure de votre rendez-vous</span>
                </li>
                <li class="info-important-item">
                    <svg class="info-check-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>En cas d'empêchement, merci de nous prévenir au moins <strong>24h à l'avance</strong></span>
                </li>
                <li class="info-important-item">
                    <svg class="info-check-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Votre réservation sera <strong>confirmée par l'administrateur</strong> sous peu</span>
                </li>
            </ul>
        </div>

        <!-- Actions -->
        <div class="actions-grid">
            <a href="{{ route('home') }}" class="btn-action btn-action-secondary">
                <svg class="btn-action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>Retour à l'accueil</span>
            </a>
            <a href="{{ route('booking.availabilities') }}" class="btn-action btn-action-primary">
                <svg class="btn-action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Nouvelle réservation</span>
            </a>
        </div>
    </div>
</div>

<style>
/* Page de confirmation premium */
.premium-confirmation-page {
    min-height: 100vh;
    background: linear-gradient(135deg, var(--color-gray-50) 0%, var(--color-white) 50%, var(--color-gray-50) 100%);
    padding-bottom: 6rem;
}

/* Success header */
.success-header {
    padding: var(--space-12) 0 var(--space-16);
    text-align: center;
    position: relative;
    overflow: hidden;
}

.success-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, var(--color-success) 0%, transparent 70%);
    opacity: 0.05;
    animation: pulse 3s ease-in-out infinite;
}

/* Success icon with animations */
.success-icon-wrapper {
    position: relative;
    display: inline-block;
    margin-bottom: var(--space-6);
}

.success-icon {
    position: relative;
    z-index: 2;
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--color-success) 0%, #059669 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 30px rgba(16, 185, 129, 0.3);
    animation: scaleIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.checkmark {
    width: 48px;
    height: 48px;
    color: var(--color-white);
}

.checkmark-path {
    stroke-dasharray: 30;
    stroke-dashoffset: 30;
    animation: drawCheck 0.5s ease-out 0.3s forwards;
}

/* Ripple effects */
.success-ripple {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 3px solid var(--color-success);
    opacity: 0;
    animation: ripple 2s ease-out 0.3s infinite;
}

.success-ripple-2 {
    animation-delay: 1.3s;
}

/* Success title and subtitle */
.success-title {
    font-family: var(--font-display);
    font-size: var(--text-4xl);
    font-weight: var(--font-bold);
    color: var(--color-gray-900);
    margin: 0 0 var(--space-3);
    line-height: var(--leading-tight);
    animation: fadeInUp 0.6s ease-out 0.4s backwards;
}

.text-accent {
    color: var(--color-success);
}

.success-subtitle {
    font-size: var(--text-lg);
    color: var(--color-gray-600);
    margin: 0;
    animation: fadeInUp 0.6s ease-out 0.5s backwards;
}

/* Container */
.container-premium {
    max-width: 680px;
    margin: 0 auto;
    padding: 0 var(--space-4);
}

/* Details card */
.details-card {
    background: var(--color-white);
    border-radius: var(--radius-xl);
    padding: var(--space-8);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: var(--space-8);
    animation: fadeInUp 0.6s ease-out 0.6s backwards;
}

.details-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: var(--space-8);
    padding-bottom: var(--space-6);
    border-bottom: 2px solid var(--color-gray-100);
}

.details-title {
    font-family: var(--font-display);
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--color-gray-900);
    margin: 0;
}

.reservation-badge {
    display: inline-flex;
    align-items: center;
    padding: var(--space-2) var(--space-4);
    background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%);
    color: var(--color-white);
    font-family: 'Courier New', monospace;
    font-size: var(--text-sm);
    font-weight: var(--font-bold);
    border-radius: var(--radius-md);
}

/* Details grid */
.details-grid {
    display: grid;
    gap: var(--space-5);
}

.detail-item {
    display: flex;
    gap: var(--space-4);
    padding: var(--space-4);
    background: var(--color-gray-50);
    border-radius: var(--radius-md);
    border: 2px solid transparent;
    transition: all 0.3s;
    animation: fadeInLeft 0.5s ease-out backwards;
}

.detail-item:hover {
    border-color: var(--color-accent-light);
    background: var(--color-white);
    transform: translateX(4px);
}

.detail-item-full {
    grid-column: 1 / -1;
}

.detail-icon {
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: var(--radius-md);
    color: var(--color-white);
}

.detail-icon svg {
    width: 24px;
    height: 24px;
}

.detail-icon-date { background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%); }
.detail-icon-time { background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-accent-dark) 100%); }
.detail-icon-user { background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%); }
.detail-icon-phone { background: linear-gradient(135deg, #10B981 0%, #059669 100%); }
.detail-icon-email { background: linear-gradient(135deg, #EC4899 0%, #DB2777 100%); }
.detail-icon-note { background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%); }
.detail-icon-status { background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%); }

.detail-content {
    flex: 1;
    min-width: 0;
}

.detail-label {
    font-size: var(--text-xs);
    font-weight: var(--font-semibold);
    color: var(--color-gray-500);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: var(--space-1);
}

.detail-value {
    font-size: var(--text-lg);
    font-weight: var(--font-semibold);
    color: var(--color-gray-900);
    word-wrap: break-word;
}

.detail-duration {
    font-size: var(--text-sm);
    color: var(--color-gray-500);
    font-weight: var(--font-medium);
}

/* Status badge */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-2) var(--space-4);
    border-radius: var(--radius-md);
    font-size: var(--text-sm);
    font-weight: var(--font-semibold);
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    animation: pulse-dot 2s infinite;
}

.status-pending {
    background: var(--color-warning-light);
    color: var(--color-warning);
}

.status-pending .status-dot {
    background: var(--color-warning);
}

.status-confirmed {
    background: var(--color-success-light);
    color: var(--color-success);
}

.status-confirmed .status-dot {
    background: var(--color-success);
}

.status-cancelled {
    background: var(--color-error-light);
    color: var(--color-error);
}

.status-cancelled .status-dot {
    background: var(--color-error);
}

/* Info card important */
.info-card-important {
    background: linear-gradient(135deg, #DBEAFE 0%, #BFDBFE 100%);
    border: 2px solid #3B82F6;
    border-radius: var(--radius-xl);
    padding: var(--space-6);
    margin-bottom: var(--space-8);
    animation: fadeInUp 0.6s ease-out 0.7s backwards;
}

.info-important-header {
    display: flex;
    align-items: center;
    gap: var(--space-3);
    margin-bottom: var(--space-5);
}

.info-important-icon {
    width: 24px;
    height: 24px;
    color: #3B82F6;
}

.info-important-title {
    font-size: var(--text-base);
    font-weight: var(--font-bold);
    color: #1E40AF;
    margin: 0;
}

.info-important-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: var(--space-3);
}

.info-important-item {
    display: flex;
    align-items: flex-start;
    gap: var(--space-3);
    font-size: var(--text-sm);
    color: #1E3A8A;
    line-height: var(--leading-relaxed);
}

.info-check-icon {
    flex-shrink: 0;
    width: 18px;
    height: 18px;
    color: #3B82F6;
    margin-top: 2px;
}

.info-important-item strong {
    font-weight: var(--font-bold);
    color: #1E40AF;
}

/* Actions grid */
.actions-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--space-4);
    animation: fadeInUp 0.6s ease-out 0.8s backwards;
}

@media (max-width: 640px) {
    .actions-grid {
        grid-template-columns: 1fr;
    }
}

.btn-action {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-2);
    padding: var(--space-4) var(--space-6);
    border-radius: var(--radius-md);
    font-size: var(--text-base);
    font-weight: var(--font-semibold);
    text-decoration: none;
    transition: all 0.3s;
}

.btn-action-icon {
    width: 20px;
    height: 20px;
}

.btn-action-secondary {
    background: var(--color-white);
    color: var(--color-gray-700);
    border: 2px solid var(--color-gray-300);
}

.btn-action-secondary:hover {
    border-color: var(--color-gray-400);
    background: var(--color-gray-50);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.btn-action-primary {
    background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-accent-dark) 100%);
    color: var(--color-white);
    border: none;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.btn-action-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
}

/* Animations */
@keyframes scaleIn {
    from {
        transform: scale(0);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes drawCheck {
    to {
        stroke-dashoffset: 0;
    }
}

@keyframes ripple {
    0% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.6;
    }
    100% {
        transform: translate(-50%, -50%) scale(2.5);
        opacity: 0;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        opacity: 1;
    }
    50% {
        transform: scale(1.05);
        opacity: 0.8;
    }
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(1.2); }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>
<script>
// Effacer les données du formulaire sauvegardées dans LocalStorage
// La réservation est confirmée, on n'en a plus besoin
document.addEventListener('DOMContentLoaded', function() {
    try {
        const STORAGE_KEY = 'barber_booking_form_data';
        localStorage.removeItem(STORAGE_KEY);
        console.log('Données de formulaire effacées après confirmation de réservation');
    } catch (e) {
        console.warn('Erreur lors de la suppression des données:', e);
    }

    // ===== ANIMATION CONFETTI =====
    // Attendre que l'icône de succès soit visible
    setTimeout(function() {
        // Configuration des confettis premium
        const duration = 3000;
        const animationEnd = Date.now() + duration;
        const defaults = {
            startVelocity: 30,
            spread: 360,
            ticks: 60,
            zIndex: 10000
        };

        function randomInRange(min, max) {
            return Math.random() * (max - min) + min;
        }

        // Lancer les confettis en plusieurs vagues
        const interval = setInterval(function() {
            const timeLeft = animationEnd - Date.now();

            if (timeLeft <= 0) {
                return clearInterval(interval);
            }

            const particleCount = 50 * (timeLeft / duration);

            // Confettis depuis la gauche
            confetti({
                ...defaults,
                particleCount,
                origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 },
                colors: ['#F59E0B', '#FCD34D', '#D97706', '#10B981', '#0F172A']
            });

            // Confettis depuis la droite
            confetti({
                ...defaults,
                particleCount,
                origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 },
                colors: ['#F59E0B', '#FCD34D', '#D97706', '#10B981', '#0F172A']
            });
        }, 250);

        // Explosion centrale supplémentaire
        setTimeout(function() {
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 },
                colors: ['#F59E0B', '#FCD34D', '#D97706', '#10B981'],
                shapes: ['circle', 'square'],
                scalar: 1.2
            });
        }, 500);

        // Feedback haptique pour l'effet confetti
        if (navigator.vibrate) {
            navigator.vibrate([50, 100, 50, 100, 50]);
        }
    }, 600); // Synchroniser avec l'animation de l'icône de succès
});
</script>
@endsection
