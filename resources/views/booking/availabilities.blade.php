@extends('layouts.public')

@section('title', 'Choisir une date')

@section('content')
<div class="premium-page">
    <!-- Header avec gradient -->
    <div class="premium-header">
        <div class="container-premium">
            <a href="{{ route('home') }}" class="back-link">
                <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span>Retour</span>
            </a>
            <h1 class="premium-title">
                Choisir votre <span class="text-accent">rendez-vous</span>
            </h1>
            <p class="premium-subtitle">
                Sélectionnez la date qui vous convient
            </p>
        </div>
    </div>

    <!-- Message si aucune disponibilité -->
    @if(isset($message) && !empty($message))
    <div class="container-premium" style="padding-top: 2rem;">
        <div class="alert-warning">
            <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="alert-title">Aucune disponibilité</h3>
                <p class="alert-message">{{ $message }}</p>
            </div>
        </div>
        <div style="margin-top: var(--space-8); text-align: center;">
            <a href="{{ route('home') }}" class="btn-primary">
                Retour à l'accueil
            </a>
        </div>
    </div>
    @endif

    <!-- Skeleton loader (caché par défaut) -->
    <div id="skeletonLoader" class="container-premium" style="display: none;">
        <div class="skeleton-counter">
            <div class="skeleton skeleton-number"></div>
            <div class="skeleton skeleton-label"></div>
        </div>

        <div class="skeleton-calendar-wrapper">
            <div class="skeleton-cards">
                <div class="skeleton-card">
                    <div class="skeleton skeleton-badge"></div>
                    <div class="skeleton skeleton-day"></div>
                    <div class="skeleton skeleton-weekday"></div>
                    <div class="skeleton skeleton-slots"></div>
                </div>
                <div class="skeleton-card">
                    <div class="skeleton skeleton-badge"></div>
                    <div class="skeleton skeleton-day"></div>
                    <div class="skeleton skeleton-weekday"></div>
                    <div class="skeleton skeleton-slots"></div>
                </div>
                <div class="skeleton-card">
                    <div class="skeleton skeleton-badge"></div>
                    <div class="skeleton skeleton-day"></div>
                    <div class="skeleton skeleton-weekday"></div>
                    <div class="skeleton skeleton-slots"></div>
                </div>
            </div>
        </div>

        <div class="skeleton-dots">
            <div class="skeleton skeleton-dot"></div>
            <div class="skeleton skeleton-dot"></div>
            <div class="skeleton skeleton-dot"></div>
        </div>
    </div>

    <!-- Calendrier swipeable premium -->
    @if(isset($dates) && !empty($dates))
    <div class="container-premium" id="calendarContent">
        <!-- Compteur de dates -->
        <div class="dates-counter">
            <span class="counter-number">{{ count($dates) }}</span>
            <span class="counter-label">date{{ count($dates) > 1 ? 's' : '' }} disponible{{ count($dates) > 1 ? 's' : '' }}</span>
        </div>

        <!-- Calendrier swipeable -->
        <div class="calendar-swiper-wrapper">
            <div class="calendar-swiper" id="calendarSwiper">
                @foreach($dates as $index => $dateInfo)
                <div class="calendar-card" data-index="{{ $index }}">
                    <a href="{{ route('booking.select-date', $dateInfo['date']) }}" class="calendar-card-link">
                        <!-- Badge du mois -->
                        <div class="calendar-month-badge">
                            {{ \Carbon\Carbon::parse($dateInfo['date'])->locale('fr')->isoFormat('MMM') }}
                        </div>

                        <!-- Jour du mois (grand) -->
                        <div class="calendar-day-number">
                            {{ \Carbon\Carbon::parse($dateInfo['date'])->format('d') }}
                        </div>

                        <!-- Jour de la semaine -->
                        <div class="calendar-day-name">
                            {{ $dateInfo['day_name'] }}
                        </div>

                        <!-- Année -->
                        <div class="calendar-year">
                            {{ \Carbon\Carbon::parse($dateInfo['date'])->format('Y') }}
                        </div>

                        <!-- Disponibilités -->
                        <div class="calendar-availability">
                            <div class="availability-indicator">
                                <span class="availability-dot"></span>
                                <span class="availability-count">{{ $dateInfo['available_slots'] }}</span>
                            </div>
                            <span class="availability-label">créneau{{ $dateInfo['available_slots'] > 1 ? 'x' : '' }}</span>
                        </div>

                        <!-- Chevron -->
                        <div class="calendar-chevron">
                            <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Indicateurs de pagination -->
        <div class="calendar-pagination" id="calendarPagination">
            @foreach($dates as $index => $dateInfo)
            <button class="pagination-dot {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}"></button>
            @endforeach
        </div>

        <!-- Info card -->
        <div class="info-card">
            <div class="info-icon">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="info-content">
                <h4 class="info-title">À savoir</h4>
                <p class="info-text">
                    Chaque rendez-vous dure <strong>45 minutes</strong>.
                    Glissez horizontalement pour voir toutes les dates disponibles.
                </p>
            </div>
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
    max-width: 480px;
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

.text-accent {
    color: var(--color-accent);
}

.premium-subtitle {
    color: var(--color-gray-200);
    font-size: var(--text-base);
    margin: 0;
}

/* Compteur de dates */
.dates-counter {
    display: flex;
    align-items: baseline;
    gap: var(--space-2);
    margin-bottom: var(--space-6);
    padding: var(--space-4);
    background: var(--color-white);
    border-radius: var(--radius-lg);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.counter-number {
    font-family: var(--font-display);
    font-size: var(--text-4xl);
    font-weight: var(--font-bold);
    color: var(--color-accent);
    line-height: 1;
}

.counter-label {
    font-size: var(--text-base);
    color: var(--color-gray-600);
    font-weight: var(--font-medium);
}

/* Swiper wrapper */
.calendar-swiper-wrapper {
    position: relative;
    margin-bottom: var(--space-8);
}

.calendar-swiper {
    display: flex;
    gap: var(--space-4);
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    padding: var(--space-2) var(--space-1) var(--space-6);
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}

.calendar-swiper::-webkit-scrollbar {
    display: none;
}

/* Card du calendrier */
.calendar-card {
    flex: 0 0 calc(100% - var(--space-8));
    scroll-snap-align: center;
    scroll-snap-stop: always;
}

.calendar-card-link {
    display: block;
    background: var(--color-white);
    border-radius: var(--radius-xl);
    padding: var(--space-8) var(--space-6);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.calendar-card-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--color-accent) 0%, var(--color-accent-dark) 100%);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s;
}

.calendar-card-link:hover,
.calendar-card-link:active {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.calendar-card-link:hover::before {
    transform: scaleX(1);
}

/* Badge du mois */
.calendar-month-badge {
    display: inline-block;
    background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%);
    color: var(--color-white);
    font-size: var(--text-xs);
    font-weight: var(--font-bold);
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: var(--space-2) var(--space-4);
    border-radius: var(--radius-sm);
    margin-bottom: var(--space-6);
}

/* Jour du mois */
.calendar-day-number {
    font-family: var(--font-display);
    font-size: 5rem;
    font-weight: var(--font-bold);
    color: var(--color-primary);
    line-height: 1;
    margin-bottom: var(--space-2);
    background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Jour de la semaine */
.calendar-day-name {
    font-size: var(--text-xl);
    font-weight: var(--font-semibold);
    color: var(--color-gray-700);
    text-transform: capitalize;
    margin-bottom: var(--space-2);
}

/* Année */
.calendar-year {
    font-size: var(--text-sm);
    color: var(--color-gray-500);
    font-weight: var(--font-medium);
    margin-bottom: var(--space-6);
}

/* Disponibilités */
.calendar-availability {
    display: flex;
    align-items: center;
    gap: var(--space-3);
    padding: var(--space-4);
    background: var(--color-success-light);
    border-radius: var(--radius-md);
    margin-top: var(--space-6);
}

.availability-indicator {
    display: flex;
    align-items: center;
    gap: var(--space-2);
}

.availability-dot {
    width: 12px;
    height: 12px;
    background: var(--color-success);
    border-radius: 50%;
    animation: pulse-dot 2s infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(1.1); }
}

.availability-count {
    font-family: var(--font-display);
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--color-success);
}

.availability-label {
    font-size: var(--text-sm);
    color: var(--color-gray-700);
    font-weight: var(--font-medium);
}

/* Chevron */
.calendar-chevron {
    position: absolute;
    top: var(--space-6);
    right: var(--space-6);
    color: var(--color-gray-400);
    transition: all 0.3s;
}

.calendar-card-link:hover .calendar-chevron {
    color: var(--color-accent);
    transform: translateX(4px);
}

/* Pagination dots */
.calendar-pagination {
    display: flex;
    justify-content: center;
    gap: var(--space-2);
    margin-bottom: var(--space-8);
}

.pagination-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--color-gray-300);
    border: none;
    padding: 0;
    cursor: pointer;
    transition: all 0.3s;
}

.pagination-dot.active {
    background: var(--color-accent);
    width: 24px;
    border-radius: 4px;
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

.info-text strong {
    font-weight: var(--font-bold);
    color: var(--color-accent);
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

/* Responsive */
@media (min-width: 640px) {
    .calendar-card {
        flex: 0 0 calc(50% - var(--space-2));
    }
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

.skeleton-counter {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: var(--space-2);
    margin-bottom: var(--space-8);
}

.skeleton-number {
    width: 60px;
    height: 60px;
    border-radius: 50%;
}

.skeleton-label {
    width: 150px;
    height: 20px;
}

.skeleton-calendar-wrapper {
    margin-bottom: var(--space-6);
}

.skeleton-cards {
    display: flex;
    gap: var(--space-4);
    overflow-x: hidden;
    padding: var(--space-2);
}

.skeleton-card {
    flex: 0 0 280px;
    background: var(--color-white);
    border-radius: var(--radius-xl);
    padding: var(--space-6);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    display: flex;
    flex-direction: column;
    gap: var(--space-4);
}

.skeleton-badge {
    width: 50px;
    height: 24px;
    align-self: flex-start;
}

.skeleton-day {
    width: 120px;
    height: 80px;
    margin: var(--space-4) 0;
}

.skeleton-weekday {
    width: 140px;
    height: 20px;
}

.skeleton-slots {
    width: 100%;
    height: 28px;
}

.skeleton-dots {
    display: flex;
    justify-content: center;
    gap: var(--space-2);
    margin-top: var(--space-6);
}

.skeleton-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const swiper = document.getElementById('calendarSwiper');
    const dots = document.querySelectorAll('.pagination-dot');

    if (!swiper || dots.length === 0) return;

    // ===== FEEDBACK HAPTIQUE =====
    function hapticFeedback(type = 'light') {
        if (!navigator.vibrate) return;

        const patterns = {
            light: 10,
            medium: 20,
            selection: 15
        };

        navigator.vibrate(patterns[type] || patterns.light);
    }

    // Update active dot based on scroll position
    function updateActiveDot() {
        const scrollLeft = swiper.scrollLeft;
        const cardWidth = swiper.querySelector('.calendar-card').offsetWidth + 16; // card + gap
        const activeIndex = Math.round(scrollLeft / cardWidth);

        dots.forEach((dot, index) => {
            const wasActive = dot.classList.contains('active');
            const isActive = index === activeIndex;

            dot.classList.toggle('active', isActive);

            // Feedback haptique lors du changement de page
            if (!wasActive && isActive) {
                hapticFeedback('light');
            }
        });
    }

    // Scroll to card on dot click
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            hapticFeedback('selection');
            const cardWidth = swiper.querySelector('.calendar-card').offsetWidth + 16;
            swiper.scrollTo({
                left: cardWidth * index,
                behavior: 'smooth'
            });
        });
    });

    // Ajouter feedback haptique sur les liens de calendrier
    const calendarLinks = document.querySelectorAll('.calendar-card-link');
    calendarLinks.forEach(link => {
        link.addEventListener('click', () => {
            hapticFeedback('medium');
        });
    });

    // Update active dot on scroll
    swiper.addEventListener('scroll', updateActiveDot);

    // Initial update
    updateActiveDot();
});
</script>
@endsection
