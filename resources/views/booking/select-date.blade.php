@extends('layouts.public')

@section('title', 'Choisir un créneau')

@section('content')
<div class="premium-page">
    <!-- Header avec gradient -->
    <div class="premium-header">
        <div class="container-premium">
            <a href="{{ route('booking.availabilities') }}" class="back-link">
                <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span>Retour aux dates</span>
            </a>
            <h1 class="premium-title">
                {{ $formatted_date }}
            </h1>
            <p class="premium-subtitle">
                Sélectionnez votre <span class="text-accent-light">créneau de 45 minutes</span>
            </p>
        </div>
    </div>

    <!-- Skeleton loader (caché par défaut) -->
    <div id="skeletonLoader" class="container-premium" style="display: none;">
        <div class="skeleton-period-section">
            <div class="skeleton-period-header">
                <div class="skeleton skeleton-icon"></div>
                <div class="skeleton-period-info">
                    <div class="skeleton skeleton-title"></div>
                    <div class="skeleton skeleton-count"></div>
                </div>
            </div>
            <div class="skeleton-slots-grid">
                <div class="skeleton-slot"></div>
                <div class="skeleton-slot"></div>
                <div class="skeleton-slot"></div>
                <div class="skeleton-slot"></div>
                <div class="skeleton-slot"></div>
                <div class="skeleton-slot"></div>
            </div>
        </div>

        <div class="skeleton-period-section">
            <div class="skeleton-period-header">
                <div class="skeleton skeleton-icon"></div>
                <div class="skeleton-period-info">
                    <div class="skeleton skeleton-title"></div>
                    <div class="skeleton skeleton-count"></div>
                </div>
            </div>
            <div class="skeleton-slots-grid">
                <div class="skeleton-slot"></div>
                <div class="skeleton-slot"></div>
                <div class="skeleton-slot"></div>
            </div>
        </div>
    </div>

    <!-- Créneaux disponibles -->
    @if($slots->isNotEmpty())
    <div class="container-premium" id="slotsContent">
        @foreach($slots as $period => $periodSlots)
        <div class="period-section">
            <!-- Titre de la période avec icône -->
            <div class="period-header">
                <div class="period-icon">
                    @if($period === 'morning')
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    @else
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                    @endif
                </div>
                <div class="period-info">
                    <h2 class="period-title">
                        @if($period === 'morning')
                            Matin
                        @elseif($period === 'afternoon')
                            Après-midi
                        @else
                            {{ ucfirst($period) }}
                        @endif
                    </h2>
                    <p class="period-count">{{ count($periodSlots) }} créneau{{ count($periodSlots) > 1 ? 'x' : '' }} disponible{{ count($periodSlots) > 1 ? 's' : '' }}</p>
                </div>
            </div>

            <!-- Grille de créneaux premium -->
            <div class="slots-grid">
                @foreach($periodSlots as $slot)
                <button type="button"
                        onclick="selectSlot({{ $slot['id'] }}, '{{ $slot['start_time'] }}', '{{ $slot['end_time'] }}')"
                        class="slot-card"
                        data-slot-id="{{ $slot['id'] }}">
                    <div class="slot-time-wrapper">
                        <div class="slot-start-time">{{ $slot['start_time'] }}</div>
                        <div class="slot-arrow">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </div>
                        <div class="slot-end-time">{{ $slot['end_time'] }}</div>
                    </div>
                    <div class="slot-duration">45 min</div>
                    <div class="slot-check">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </button>
                @endforeach
            </div>
        </div>
        @endforeach

        <!-- Formulaire de réservation premium (caché par défaut) -->
        <div id="reservationForm" class="reservation-form hidden">
            <div class="form-header">
                <div class="form-header-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="form-title">Confirmer votre réservation</h2>
                    <p class="form-subtitle">
                        Créneau: <strong id="selectedSlotDisplay"></strong>
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('booking.store') }}">
                @csrf
                <input type="hidden" name="availability_id" id="availability_id" value="">

                <!-- Nom complet -->
                <div class="form-group">
                    <input type="text"
                           name="full_name"
                           id="full_name"
                           value="{{ old('full_name') }}"
                           required
                           placeholder=" "
                           class="form-input @error('full_name') input-error @enderror">
                    <label for="full_name" class="form-label">
                        Nom complet <span class="required">*</span>
                    </label>
                    @error('full_name')
                    <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Téléphone -->
                <div class="form-group">
                    <input type="tel"
                           name="phone"
                           id="phone"
                           value="{{ old('phone') }}"
                           required
                           placeholder=" "
                           class="form-input @error('phone') input-error @enderror">
                    <label for="phone" class="form-label">
                        Téléphone <span class="required">*</span>
                    </label>
                    @error('phone')
                    <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email (optionnel) -->
                <div class="form-group">
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           placeholder=" "
                           class="form-input @error('email') input-error @enderror">
                    <label for="email" class="form-label">
                        Email (optionnel)
                    </label>
                    @error('email')
                    <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Note (optionnel) -->
                <div class="form-group">
                    <textarea name="note"
                              id="note"
                              rows="3"
                              placeholder=" "
                              class="form-input form-textarea @error('note') input-error @enderror">{{ old('note') }}</textarea>
                    <label for="note" class="form-label">
                        Note ou demande spéciale (optionnel)
                    </label>
                    @error('note')
                    <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Boutons -->
                <div class="form-actions">
                    <button type="button"
                            onclick="cancelSelection()"
                            class="btn-secondary">
                        Annuler
                    </button>
                    <button type="submit"
                            class="btn-primary-submit">
                        <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Confirmer
                    </button>
                </div>
            </form>
        </div>

        <!-- Info card -->
        <div class="info-card">
            <div class="info-icon">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="info-content">
                <h4 class="info-title">Comment réserver ?</h4>
                <p class="info-text">
                    Cliquez sur un créneau pour afficher le formulaire. Remplissez vos coordonnées et confirmez.
                    Un SMS/email de confirmation vous sera envoyé.
                </p>
            </div>
        </div>
    </div>

    @else
    <!-- Aucun créneau disponible -->
    <div class="container-premium">
        <div class="alert-warning">
            <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="alert-title">Aucun créneau disponible</h3>
                <p class="alert-message">
                    Malheureusement, tous les créneaux de cette date sont déjà réservés.
                </p>
            </div>
        </div>
        <div style="margin-top: var(--space-6); text-align: center;">
            <a href="{{ route('booking.availabilities') }}" class="btn-primary">
                Choisir une autre date
            </a>
        </div>
    </div>
    @endif
</div>

<style>
/* Page premium */
.premium-page {
    min-height: 100vh;
    background: linear-gradient(135deg, var(--color-gray-50) 0%, var(--color-white) 100%);
    padding-bottom: 6rem;
}

/* Header avec gradient */
.premium-header {
    background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%);
    padding: var(--space-6) 0 var(--space-12);
    margin-bottom: var(--space-8);
    position: relative;
    overflow: hidden;
}

.premium-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 200px;
    height: 200px;
    background: var(--color-accent);
    opacity: 0.1;
    border-radius: 50%;
    filter: blur(60px);
}

.container-premium {
    max-width: 640px;
    margin: 0 auto;
    padding: 0 var(--space-4);
}

/* Back link */
.back-link {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    color: var(--color-white);
    opacity: 0.9;
    font-size: var(--text-sm);
    font-weight: var(--font-medium);
    margin-bottom: var(--space-6);
    transition: opacity 0.2s;
}

.back-link:hover {
    opacity: 1;
}

/* Titres premium */
.premium-title {
    font-family: var(--font-display);
    font-size: var(--text-3xl);
    font-weight: var(--font-bold);
    color: var(--color-white);
    margin: 0 0 var(--space-3);
    line-height: var(--leading-tight);
}

.text-accent-light {
    color: var(--color-accent-light);
}

.premium-subtitle {
    color: var(--color-gray-200);
    font-size: var(--text-base);
    margin: 0;
}

/* Section de période */
.period-section {
    margin-bottom: var(--space-10);
}

.period-header {
    display: flex;
    align-items: center;
    gap: var(--space-4);
    margin-bottom: var(--space-6);
    padding: var(--space-5);
    background: var(--color-white);
    border-radius: var(--radius-lg);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.period-icon {
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-accent-dark) 100%);
    border-radius: var(--radius-md);
    color: var(--color-white);
}

.period-icon svg {
    width: 24px;
    height: 24px;
}

.period-info {
    flex: 1;
}

.period-title {
    font-family: var(--font-display);
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--color-gray-900);
    margin: 0 0 var(--space-1);
}

.period-count {
    font-size: var(--text-sm);
    color: var(--color-gray-600);
    margin: 0;
}

/* Grille de créneaux */
.slots-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--space-4);
}

@media (min-width: 480px) {
    .slots-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

/* Card de créneau */
.slot-card {
    position: relative;
    background: var(--color-white);
    border: 2px solid var(--color-gray-200);
    border-radius: var(--radius-lg);
    padding: var(--space-5) var(--space-4);
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
}

.slot-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--color-accent) 0%, var(--color-accent-dark) 100%);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s;
}

.slot-card:hover {
    border-color: var(--color-accent);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(245, 158, 11, 0.15);
}

.slot-card:hover::before {
    transform: scaleX(1);
}

.slot-card.selected {
    border-color: var(--color-accent);
    background: linear-gradient(135deg, var(--color-accent-light) 0%, var(--color-accent) 100%);
    box-shadow: 0 8px 30px rgba(245, 158, 11, 0.25);
}

.slot-card.selected::before {
    transform: scaleX(1);
}

.slot-time-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-2);
    margin-bottom: var(--space-3);
}

.slot-start-time {
    font-family: var(--font-display);
    font-size: var(--text-xl);
    font-weight: var(--font-bold);
    color: var(--color-gray-900);
    transition: color 0.3s;
}

.slot-card.selected .slot-start-time {
    color: var(--color-white);
}

.slot-arrow {
    width: 16px;
    height: 16px;
    color: var(--color-gray-400);
    transition: color 0.3s;
}

.slot-card.selected .slot-arrow {
    color: var(--color-white);
}

.slot-arrow svg {
    width: 100%;
    height: 100%;
}

.slot-end-time {
    font-size: var(--text-sm);
    font-weight: var(--font-semibold);
    color: var(--color-gray-600);
    transition: color 0.3s;
}

.slot-card.selected .slot-end-time {
    color: var(--color-white);
}

.slot-duration {
    font-size: var(--text-xs);
    color: var(--color-gray-500);
    text-align: center;
    font-weight: var(--font-medium);
    transition: color 0.3s;
}

.slot-card.selected .slot-duration {
    color: rgba(255, 255, 255, 0.9);
}

.slot-check {
    position: absolute;
    top: var(--space-2);
    right: var(--space-2);
    width: 20px;
    height: 20px;
    background: var(--color-white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-accent);
    opacity: 0;
    transform: scale(0);
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.slot-check svg {
    width: 14px;
    height: 14px;
}

.slot-card.selected .slot-check {
    opacity: 1;
    transform: scale(1);
}

/* Formulaire de réservation */
.reservation-form {
    background: var(--color-white);
    border-radius: var(--radius-xl);
    padding: var(--space-8);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    margin-top: var(--space-10);
    margin-bottom: var(--space-8);
    border: 2px solid var(--color-accent-light);
}

.form-header {
    display: flex;
    gap: var(--space-4);
    margin-bottom: var(--space-8);
    padding-bottom: var(--space-6);
    border-bottom: 2px solid var(--color-gray-100);
}

.form-header-icon {
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--color-success) 0%, #059669 100%);
    border-radius: var(--radius-md);
    color: var(--color-white);
}

.form-header-icon svg {
    width: 28px;
    height: 28px;
}

.form-title {
    font-family: var(--font-display);
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--color-gray-900);
    margin: 0 0 var(--space-2);
}

.form-subtitle {
    font-size: var(--text-sm);
    color: var(--color-gray-600);
    margin: 0;
}

.form-subtitle strong {
    color: var(--color-accent);
    font-weight: var(--font-bold);
}

/* Floating label inputs */
.form-group {
    position: relative;
    margin-bottom: var(--space-6);
}

.form-input {
    width: 100%;
    padding: var(--space-5) var(--space-4) var(--space-3);
    font-size: var(--text-base);
    font-family: var(--font-body);
    color: var(--color-gray-900);
    background: var(--color-white);
    border: 2px solid var(--color-gray-300);
    border-radius: var(--radius-md);
    outline: none;
    transition: all 0.3s;
}

.form-input:focus {
    border-color: var(--color-accent);
    box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
}

.form-input.input-error {
    border-color: var(--color-error);
    background: rgba(239, 68, 68, 0.03);
}

.form-input.input-success {
    border-color: var(--color-success);
    background: rgba(16, 185, 129, 0.03);
}

.form-input.input-success:focus {
    border-color: var(--color-success);
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 100px;
}

.form-label {
    position: absolute;
    left: var(--space-4);
    top: 50%;
    transform: translateY(-50%);
    font-size: var(--text-base);
    color: var(--color-gray-500);
    pointer-events: none;
    transition: all 0.3s;
    background: var(--color-white);
    padding: 0 var(--space-2);
}

.form-textarea + .form-label {
    top: var(--space-5);
    transform: none;
}

.form-input:focus + .form-label,
.form-input:not(:placeholder-shown) + .form-label {
    top: 0;
    transform: translateY(-50%);
    font-size: var(--text-xs);
    color: var(--color-accent);
    font-weight: var(--font-semibold);
}

.required {
    color: var(--color-error);
}

.error-message {
    margin-top: var(--space-2);
    font-size: var(--text-sm);
    color: var(--color-error);
    font-weight: var(--font-medium);
}

/* Actions du formulaire */
.form-actions {
    display: flex;
    gap: var(--space-4);
    margin-top: var(--space-8);
}

.btn-secondary {
    flex: 1;
    padding: var(--space-4);
    font-size: var(--text-base);
    font-weight: var(--font-semibold);
    color: var(--color-gray-600);
    background: var(--color-white);
    border: 2px solid var(--color-gray-300);
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: all 0.3s;
}

.btn-secondary:hover {
    border-color: var(--color-gray-400);
    background: var(--color-gray-50);
}

.btn-primary-submit {
    flex: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-2);
    padding: var(--space-4);
    font-size: var(--text-base);
    font-weight: var(--font-bold);
    color: var(--color-white);
    background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-accent-dark) 100%);
    border: none;
    border-radius: var(--radius-md);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
}

.btn-icon {
    width: 20px;
    height: 20px;
}

/* Info card */
.info-card {
    display: flex;
    gap: var(--space-4);
    padding: var(--space-6);
    background: var(--color-white);
    border-radius: var(--radius-lg);
    border: 2px solid var(--color-info-light);
}

.info-icon {
    flex-shrink: 0;
    width: 24px;
    height: 24px;
    color: var(--color-info);
}

.info-content {
    flex: 1;
}

.info-title {
    font-size: var(--text-base);
    font-weight: var(--font-semibold);
    color: var(--color-gray-900);
    margin: 0 0 var(--space-2);
}

.info-text {
    font-size: var(--text-sm);
    color: var(--color-gray-600);
    line-height: var(--leading-relaxed);
    margin: 0;
}

/* Alert warning */
.alert-warning {
    display: flex;
    gap: var(--space-4);
    padding: var(--space-6);
    background: var(--color-warning-light);
    border: 2px solid var(--color-warning);
    border-radius: var(--radius-lg);
}

.alert-icon {
    flex-shrink: 0;
    width: 28px;
    height: 28px;
    color: var(--color-warning);
}

.alert-title {
    font-size: var(--text-lg);
    font-weight: var(--font-semibold);
    color: var(--color-gray-900);
    margin: 0 0 var(--space-2);
}

.alert-message {
    font-size: var(--text-base);
    color: var(--color-gray-700);
    margin: 0;
}

/* Bouton */
.btn-primary {
    display: inline-block;
    background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%);
    color: var(--color-white);
    font-weight: var(--font-semibold);
    font-size: var(--text-base);
    padding: var(--space-4) var(--space-8);
    border-radius: var(--radius-md);
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
    transition: all 0.3s;
    text-decoration: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.25);
}

/* Icons */
.icon-sm {
    width: 20px;
    height: 20px;
}

/* Utility */
.hidden {
    display: none !important;
}

/* ===== SKELETON LOADERS ===== */
@keyframes shimmer {
    0% {
        background-position: -1000px 0;
    }
    100% {
        background-position: 1000px 0;
    }
}

.skeleton {
    background: linear-gradient(
        90deg,
        var(--color-gray-200) 0%,
        var(--color-gray-100) 50%,
        var(--color-gray-200) 100%
    );
    background-size: 1000px 100%;
    animation: shimmer 2s infinite linear;
    border-radius: var(--radius-md);
}

.skeleton-period-section {
    margin-bottom: var(--space-10);
}

.skeleton-period-header {
    display: flex;
    align-items: center;
    gap: var(--space-4);
    margin-bottom: var(--space-6);
    padding: var(--space-5);
    background: var(--color-white);
    border-radius: var(--radius-lg);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.skeleton-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-md);
}

.skeleton-period-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: var(--space-2);
}

.skeleton-title {
    width: 120px;
    height: 28px;
}

.skeleton-count {
    width: 160px;
    height: 18px;
}

.skeleton-slots-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--space-4);
}

@media (min-width: 480px) {
    .skeleton-slots-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

.skeleton-slot {
    background: var(--color-white);
    border: 2px solid var(--color-gray-200);
    border-radius: var(--radius-lg);
    padding: var(--space-5) var(--space-4);
    height: 120px;
}

.skeleton-slot::before {
    content: '';
    display: block;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        90deg,
        var(--color-gray-200) 0%,
        var(--color-gray-100) 50%,
        var(--color-gray-200) 100%
    );
    background-size: 1000px 100%;
    animation: shimmer 2s infinite linear;
    border-radius: var(--radius-md);
}
</style>

@push('scripts')
<script>
    let selectedSlotId = null;

    // ===== FEEDBACK HAPTIQUE =====
    function hapticFeedback(type = 'light') {
        // Vérifier si le Vibration API est disponible
        if (!navigator.vibrate) return;

        // Différents patterns de vibration
        const patterns = {
            light: 10,        // Tap léger
            medium: 20,       // Tap moyen
            success: [10, 50, 10], // Double tap pour succès
            error: [20, 100, 20, 100, 20], // Pattern pour erreur
            selection: 15     // Sélection d'élément
        };

        navigator.vibrate(patterns[type] || patterns.light);
    }

    function selectSlot(slotId, startTime, endTime) {
        // Feedback haptique pour la sélection
        hapticFeedback('selection');

        // Désélectionner tous les créneaux
        document.querySelectorAll('.slot-card').forEach(btn => {
            btn.classList.remove('selected');
        });

        // Sélectionner le créneau cliqué
        event.target.closest('.slot-card').classList.add('selected');

        // Mettre à jour le formulaire
        selectedSlotId = slotId;
        document.getElementById('availability_id').value = slotId;
        document.getElementById('selectedSlotDisplay').textContent = startTime + ' - ' + endTime;

        // Afficher le formulaire avec animation
        const form = document.getElementById('reservationForm');
        form.classList.remove('hidden');

        // Scroll vers le formulaire
        setTimeout(() => {
            form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);
    }

    function cancelSelection() {
        // Désélectionner tous les créneaux
        document.querySelectorAll('.slot-card').forEach(btn => {
            btn.classList.remove('selected');
        });

        // Cacher le formulaire
        document.getElementById('reservationForm').classList.add('hidden');
        selectedSlotId = null;
    }

    // ===== SAUVEGARDE SESSION LOCALSTORAGE =====
    const STORAGE_KEY = 'barber_booking_form_data';
    const STORAGE_EXPIRY = 24 * 60 * 60 * 1000; // 24 heures

    function saveFormData() {
        const formData = {
            full_name: document.getElementById('full_name')?.value || '',
            phone: document.getElementById('phone')?.value || '',
            email: document.getElementById('email')?.value || '',
            note: document.getElementById('note')?.value || '',
            timestamp: Date.now()
        };

        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(formData));
        } catch (e) {
            console.warn('LocalStorage non disponible:', e);
        }
    }

    function loadFormData() {
        try {
            const savedData = localStorage.getItem(STORAGE_KEY);
            if (!savedData) return;

            const formData = JSON.parse(savedData);

            // Vérifier si les données ne sont pas expirées
            if (Date.now() - formData.timestamp > STORAGE_EXPIRY) {
                localStorage.removeItem(STORAGE_KEY);
                return;
            }

            // Restaurer les données du formulaire
            if (formData.full_name && document.getElementById('full_name')) {
                document.getElementById('full_name').value = formData.full_name;
            }
            if (formData.phone && document.getElementById('phone')) {
                document.getElementById('phone').value = formData.phone;
            }
            if (formData.email && document.getElementById('email')) {
                document.getElementById('email').value = formData.email;
            }
            if (formData.note && document.getElementById('note')) {
                document.getElementById('note').value = formData.note;
            }
        } catch (e) {
            console.warn('Erreur lors du chargement des données:', e);
        }
    }

    function clearFormData() {
        try {
            localStorage.removeItem(STORAGE_KEY);
        } catch (e) {
            console.warn('Erreur lors de la suppression des données:', e);
        }
    }

    // ===== VALIDATION EN TEMPS RÉEL =====
    document.addEventListener('DOMContentLoaded', function() {
        // Éléments du formulaire
        const fullNameInput = document.getElementById('full_name');
        const phoneInput = document.getElementById('phone');
        const emailInput = document.getElementById('email');
        const noteInput = document.getElementById('note');
        const submitBtn = document.querySelector('.btn-primary-submit');

        // Charger les données sauvegardées au chargement
        loadFormData();

        // Fonction de validation du nom complet
        function validateFullName(input) {
            const value = input.value.trim();
            const group = input.closest('.form-group');
            let errorMsg = group.querySelector('.error-message');

            // Supprimer les erreurs existantes
            if (errorMsg && !errorMsg.hasAttribute('data-server')) {
                errorMsg.remove();
                errorMsg = null;
            }

            input.classList.remove('input-error', 'input-success');

            if (value === '') {
                // Champ vide - requis
                if (input.hasAttribute('required')) {
                    showError(input, 'Le nom complet est requis.');
                    return false;
                }
                return true;
            }

            if (value.length < 3) {
                showError(input, 'Le nom doit contenir au moins 3 caractères.');
                return false;
            }

            if (value.length > 100) {
                showError(input, 'Le nom ne peut pas dépasser 100 caractères.');
                return false;
            }

            // Vérifier qu'il contient au moins un prénom et un nom
            const parts = value.split(/\s+/).filter(p => p.length > 0);
            if (parts.length < 2) {
                showError(input, 'Veuillez entrer votre prénom et nom.');
                return false;
            }

            // Validation réussie
            input.classList.add('input-success');
            hapticFeedback('light');
            return true;
        }

        // Fonction de validation du téléphone
        function validatePhone(input) {
            const value = input.value.replace(/\s+/g, '');
            const group = input.closest('.form-group');
            let errorMsg = group.querySelector('.error-message');

            // Supprimer les erreurs existantes
            if (errorMsg && !errorMsg.hasAttribute('data-server')) {
                errorMsg.remove();
                errorMsg = null;
            }

            input.classList.remove('input-error', 'input-success');

            if (value === '') {
                if (input.hasAttribute('required')) {
                    showError(input, 'Le numéro de téléphone est requis.');
                    return false;
                }
                return true;
            }

            // Format canadien: 10 chiffres ou format international
            const phoneRegex = /^(\+1)?\s*\(?\d{3}\)?[\s.-]?\d{3}[\s.-]?\d{4}$/;
            const digitsOnly = value.replace(/\D/g, '');

            if (digitsOnly.length < 10) {
                showError(input, 'Le numéro doit contenir au moins 10 chiffres.');
                return false;
            }

            if (digitsOnly.length > 11) {
                showError(input, 'Format de téléphone invalide.');
                return false;
            }

            // Validation réussie
            input.classList.add('input-success');
            hapticFeedback('light');
            return true;
        }

        // Fonction de validation de l'email
        function validateEmail(input) {
            const value = input.value.trim();
            const group = input.closest('.form-group');
            let errorMsg = group.querySelector('.error-message');

            // Supprimer les erreurs existantes
            if (errorMsg && !errorMsg.hasAttribute('data-server')) {
                errorMsg.remove();
                errorMsg = null;
            }

            input.classList.remove('input-error', 'input-success');

            if (value === '') {
                // Email optionnel
                return true;
            }

            // Validation email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                showError(input, 'Format d\'email invalide.');
                return false;
            }

            // Validation réussie
            input.classList.add('input-success');
            hapticFeedback('light');
            return true;
        }

        // Fonction pour afficher les erreurs
        function showError(input, message) {
            hapticFeedback('error');
            const group = input.closest('.form-group');
            let errorMsg = group.querySelector('.error-message');

            if (!errorMsg || !errorMsg.hasAttribute('data-server')) {
                if (errorMsg) errorMsg.remove();
                errorMsg = document.createElement('p');
                errorMsg.className = 'error-message';
                group.appendChild(errorMsg);
            }

            errorMsg.textContent = message;
            input.classList.add('input-error');
        }

        // ===== FORMATAGE AUTOMATIQUE DU TÉLÉPHONE =====
        function formatPhone(input) {
            let value = input.value.replace(/\D/g, ''); // Garder seulement les chiffres

            // Limiter à 10 chiffres (format canadien)
            if (value.length > 10) {
                value = value.slice(0, 10);
            }

            // Formater selon la longueur
            if (value.length === 0) {
                input.value = '';
            } else if (value.length <= 3) {
                input.value = `(${value}`;
            } else if (value.length <= 6) {
                input.value = `(${value.slice(0, 3)}) ${value.slice(3)}`;
            } else {
                input.value = `(${value.slice(0, 3)}) ${value.slice(3, 6)}-${value.slice(6)}`;
            }
        }

        // Événements de validation en temps réel + sauvegarde auto
        if (fullNameInput) {
            fullNameInput.addEventListener('blur', function() {
                validateFullName(this);
                saveFormData();
            });
            fullNameInput.addEventListener('input', function() {
                // Valider pendant la saisie si le champ a déjà été validé une fois
                if (this.classList.contains('input-error') || this.classList.contains('input-success')) {
                    validateFullName(this);
                }
                // Sauvegarder avec debounce
                clearTimeout(this.saveTimeout);
                this.saveTimeout = setTimeout(() => saveFormData(), 500);
            });
        }

        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                formatPhone(this);
                // Valider pendant la saisie si le champ a déjà été validé une fois
                if (this.classList.contains('input-error') || this.classList.contains('input-success')) {
                    validatePhone(this);
                }
                // Sauvegarder avec debounce
                clearTimeout(this.saveTimeout);
                this.saveTimeout = setTimeout(() => saveFormData(), 500);
            });
            phoneInput.addEventListener('blur', function() {
                validatePhone(this);
                saveFormData();
            });
        }

        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                validateEmail(this);
                saveFormData();
            });
            emailInput.addEventListener('input', function() {
                // Valider pendant la saisie si le champ a déjà été validé une fois
                if (this.classList.contains('input-error') || this.classList.contains('input-success')) {
                    validateEmail(this);
                }
                // Sauvegarder avec debounce
                clearTimeout(this.saveTimeout);
                this.saveTimeout = setTimeout(() => saveFormData(), 500);
            });
        }

        if (noteInput) {
            noteInput.addEventListener('input', function() {
                // Sauvegarder avec debounce
                clearTimeout(this.saveTimeout);
                this.saveTimeout = setTimeout(() => saveFormData(), 500);
            });
            noteInput.addEventListener('blur', function() {
                saveFormData();
            });
        }

        // Validation avant soumission
        const form = document.querySelector('#reservationForm form');
        if (form) {
            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Valider tous les champs
                if (fullNameInput && !validateFullName(fullNameInput)) {
                    isValid = false;
                }
                if (phoneInput && !validatePhone(phoneInput)) {
                    isValid = false;
                }
                if (emailInput && !validateEmail(emailInput)) {
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    hapticFeedback('error');
                    // Scroll vers le premier champ en erreur
                    const firstError = form.querySelector('.input-error');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus();
                    }
                } else {
                    // Feedback de succès avant soumission
                    hapticFeedback('success');
                    // Toast de confirmation
                    if (window.toast) {
                        toast.success('Réservation en cours de traitement...', 3000);
                    }
                    // Effacer les données sauvegardées après soumission réussie
                    clearFormData();
                }
            });
        }

        // Bouton annuler - efface aussi les données
        const cancelBtn = document.querySelector('.btn-secondary');
        if (cancelBtn) {
            const originalCancelSelection = window.cancelSelection;
            window.cancelSelection = function() {
                // Demander confirmation si des données sont présentes
                const hasData = fullNameInput?.value || phoneInput?.value || emailInput?.value || noteInput?.value;
                if (hasData) {
                    if (confirm('Voulez-vous effacer les données du formulaire ?')) {
                        clearFormData();
                        // Vider les champs
                        if (fullNameInput) fullNameInput.value = '';
                        if (phoneInput) phoneInput.value = '';
                        if (emailInput) emailInput.value = '';
                        if (noteInput) noteInput.value = '';
                    }
                }
                originalCancelSelection();
            };
        }

        // Marquer les erreurs serveur pour ne pas les supprimer
        document.querySelectorAll('.error-message').forEach(msg => {
            msg.setAttribute('data-server', 'true');
        });
    });

    // Si des erreurs de validation existent, réafficher le formulaire avec le créneau sélectionné
    @if($errors->any() && old('availability_id'))
        document.addEventListener('DOMContentLoaded', function() {
            const oldAvailabilityId = {{ old('availability_id') }};
            // Rechercher et sélectionner automatiquement le créneau
            const buttons = document.querySelectorAll('.slot-card');
            buttons.forEach(btn => {
                const onclick = btn.getAttribute('onclick');
                if (onclick && onclick.includes(oldAvailabilityId)) {
                    btn.click();
                }
            });
        });
    @endif
</script>
@endpush
@endsection
