@extends('layouts.admin')

@section('title', 'Calendrier')

@push('styles')
<!-- FullCalendar CSS -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
<style>
    /* Mobile-first approach */
    * {
        box-sizing: border-box;
    }

    /* Container principal - Stack sur mobile, côte à côte sur desktop */
    .calendar-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
        margin: 0 auto;
    }

    @media (min-width: 1024px) {
        .calendar-container {
            flex-direction: row;
            gap: 24px;
            max-width: 1600px;
        }
    }

    /* Calendrier */
    #calendar {
        flex: 1;
        background: white;
        padding: 12px;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    @media (min-width: 768px) {
        #calendar {
            padding: 20px;
            border-radius: 16px;
        }
    }

    /* Panneau latéral des événements du jour */
    #dayEventsPanel {
        width: 100%;
        background: white;
        padding: 16px;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        max-height: 500px;
        overflow-y: auto;
        animation: slideIn 0.3s ease-out;
    }

    @media (min-width: 1024px) {
        #dayEventsPanel {
            width: 380px;
            max-height: calc(100vh - 200px);
            position: sticky;
            top: 20px;
            padding: 20px;
            border-radius: 16px;
        }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    #dayEventsPanel.hidden {
        display: none;
    }

    /* Scrollbar personnalisée */
    #dayEventsPanel::-webkit-scrollbar {
        width: 6px;
    }

    #dayEventsPanel::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    #dayEventsPanel::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    #dayEventsPanel::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .day-events-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 16px;
        margin: -16px -16px 16px -16px;
        border-radius: 12px 12px 0 0;
    }

    @media (min-width: 1024px) {
        .day-events-header {
            margin: -20px -20px 20px -20px;
            border-radius: 16px 16px 0 0;
            padding: 20px;
        }
    }

    .day-events-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: white;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    @media (min-width: 768px) {
        .day-events-title {
            font-size: 1.25rem;
        }
    }

    .day-events-date {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.9);
        margin-top: 4px;
        font-weight: 500;
    }

    .event-card {
        background: white;
        border-left: 4px solid;
        padding: 14px;
        margin-bottom: 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06);
        position: relative;
        overflow: hidden;
    }

    .event-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.3) 100%);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .event-card:hover::before {
        opacity: 1;
    }

    .event-card:hover {
        transform: translateX(6px) translateY(-2px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
    }

    .event-card:active {
        transform: translateX(4px) translateY(-1px);
    }

    .event-card.pending {
        border-left-color: #F59E0B;
        background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
    }

    .event-card.confirmed {
        border-left-color: #10B981;
        background: linear-gradient(135deg, #F0FDF4 0%, #D1FAE5 100%);
    }

    .event-card.cancelled {
        border-left-color: #EF4444;
        background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
    }

    .event-card-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
    }

    .event-card-time {
        font-weight: 700;
        font-size: 0.875rem;
        color: #1f2937;
        background: rgba(255, 255, 255, 0.9);
        padding: 4px 10px;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .event-card-name {
        font-weight: 700;
        font-size: 1rem;
        color: #1f2937;
        margin-bottom: 6px;
        position: relative;
        z-index: 1;
    }

    .event-card-phone {
        font-size: 0.875rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 6px;
        position: relative;
        z-index: 1;
    }

    .event-card-phone::before {
        content: '📱';
        font-size: 0.875rem;
    }

    .event-card-actions {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    .no-events {
        text-align: center;
        padding: 60px 20px;
        color: #9ca3af;
        font-size: 1rem;
    }

    .no-events::before {
        content: '📅';
        display: block;
        font-size: 3rem;
        margin-bottom: 12px;
        opacity: 0.5;
    }

    .fc-event {
        cursor: pointer;
        border-radius: 6px;
        padding: 3px 6px;
        font-size: 0.8125rem;
        font-weight: 600;
        transition: all 0.2s;
        border: none !important;
    }

    @media (min-width: 768px) {
        .fc-event {
            font-size: 0.875rem;
            padding: 4px 8px;
        }
    }

    .fc-event:hover {
        opacity: 0.85;
        transform: scale(1.02);
    }

    .fc-daygrid-day {
        transition: all 0.2s;
    }

    .fc-daygrid-day:hover {
        background-color: #f8fafc !important;
        cursor: pointer;
        transform: scale(1.01);
    }

    .fc-daygrid-day.selected-day {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%) !important;
        box-shadow: inset 0 2px 8px rgba(59, 130, 246, 0.2);
    }

    .legend {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    @media (min-width: 768px) {
        .legend {
            gap: 16px;
        }
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid transparent;
        background: white;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        font-family: inherit;
        font-size: inherit;
        line-height: inherit;
        text-align: left;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    .legend-item:hover {
        background-color: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .legend-item.active {
        border-color: #3B82F6;
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.2);
    }

    .legend-item.inactive {
        opacity: 0.35;
        filter: grayscale(1);
    }

    .legend-color {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 2px solid;
        transition: all 0.3s;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .legend-item.active .legend-color {
        transform: rotate(5deg);
    }

    .fc-toolbar-title {
        font-size: 1.25rem !important;
        font-weight: 700 !important;
        color: #1f2937 !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    @media (min-width: 768px) {
        .fc-toolbar-title {
            font-size: 1.5rem !important;
        }
    }

    .fc-button {
        background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%) !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 8px 16px !important;
        font-weight: 600 !important;
        transition: all 0.3s !important;
        box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3) !important;
    }

    .fc-button:hover {
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%) !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.4) !important;
    }

    .fc-button:active {
        transform: translateY(0) !important;
    }

    .fc-button-active {
        background: linear-gradient(135deg, #1D4ED8 0%, #1E40AF 100%) !important;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2) !important;
    }

    .fc-toolbar {
        margin-bottom: 1.5rem !important;
    }

    @media (max-width: 767px) {
        .fc-toolbar {
            flex-direction: column !important;
            gap: 12px !important;
        }

        .fc-toolbar-chunk {
            width: 100% !important;
            display: flex !important;
            justify-content: center !important;
        }
    }

    /* Modal styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.4);
    }

    .modal-content {
        background-color: #fefefe;
        margin: 10% auto;
        padding: 0;
        border-radius: 8px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .modal-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-footer {
        padding: 20px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .close {
        color: #9ca3af;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close:hover {
        color: #4b5563;
    }

    .info-row {
        margin-bottom: 12px;
    }

    .info-label {
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 4px;
    }

    .info-value {
        color: #1f2937;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .status-pending {
        background-color: #FEF3C7;
        color: #92400E;
    }

    .status-confirmed {
        background-color: #D1FAE5;
        color: #065F46;
    }

    .status-cancelled {
        background-color: #FEE2E2;
        color: #991B1B;
    }

    .close-panel {
        background: rgba(255, 255, 255, 0.25);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 6px 12px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.2s;
        backdrop-filter: blur(4px);
    }

    .close-panel:hover {
        background: rgba(255, 255, 255, 0.35);
        transform: scale(1.05);
    }

    .close-panel:active {
        transform: scale(0.95);
    }

    /* Styles pour le header et page */
    .page-header {
        margin-bottom: 1.5rem;
    }

    @media (min-width: 768px) {
        .page-header {
            margin-bottom: 2rem;
        }
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        background: linear-gradient(135deg, #1f2937 0%, #4b5563 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    @media (min-width: 768px) {
        .page-title {
            font-size: 2.25rem;
        }
    }

    .page-subtitle {
        color: #6b7280;
        font-size: 0.9375rem;
    }

    @media (min-width: 768px) {
        .page-subtitle {
            font-size: 1rem;
        }
    }

    .legend-box {
        background: white;
        padding: 1rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        margin-bottom: 1rem;
    }

    @media (min-width: 768px) {
        .legend-box {
            padding: 1.25rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
        }
    }

    .legend-title {
        font-size: 0.875rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    @media (min-width: 768px) {
        .legend-title {
            font-size: 0.9375rem;
        }
    }

    .legend-title::before {
        content: '🎨';
        font-size: 1.125rem;
    }

    /* Optimisations tactiles pour mobile */
    @media (hover: none) and (pointer: coarse) {
        .event-card:hover {
            transform: none;
        }

        .event-card:active {
            transform: scale(0.98);
            opacity: 0.9;
        }

        .legend-item:hover {
            transform: none;
        }

        .legend-item:active {
            transform: scale(0.95);
        }

        .fc-button:hover {
            transform: none !important;
        }

        .fc-button:active {
            transform: scale(0.95) !important;
        }
    }

    /* Amélioration de la lisibilité sur petits écrans */
    @media (max-width: 640px) {
        .fc-daygrid-day-number {
            font-size: 0.875rem;
            padding: 4px;
        }

        .fc-col-header-cell-cushion {
            font-size: 0.75rem;
            padding: 4px 2px;
        }

        .event-card {
            padding: 12px;
        }

        .event-card-name {
            font-size: 0.9375rem;
        }

        .status-badge {
            font-size: 0.6875rem !important;
            padding: 3px 8px !important;
        }
    }

    /* Animation de chargement */
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .loading {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    /* Styles d'accessibilité */
    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border-width: 0;
    }

    /* Focus visible pour l'accessibilité clavier */
    .legend-item:focus-visible,
    .close-panel:focus-visible,
    .fc-button:focus-visible {
        outline: 2px solid #3B82F6;
        outline-offset: 2px;
    }
</style>
@endpush

@section('content')
<div class="max-w-full mx-auto px-3 sm:px-4 lg:px-8">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">Calendrier des Réservations</h1>
        <p class="page-subtitle">Cliquez sur un jour pour voir tous les rendez-vous 📅</p>
    </div>

    <!-- Légende -->
    <div class="legend-box" role="region" aria-label="Filtres de statut">
        <h3 class="legend-title">Filtrer par statut</h3>
        <div class="legend" role="group" aria-label="Options de filtrage">
            <button
                class="legend-item active"
                data-status="pending"
                onclick="toggleStatusFilter('pending')"
                role="switch"
                aria-checked="true"
                aria-label="Afficher les rendez-vous en attente"
                tabindex="0">
                <div class="legend-color" style="background-color: #FEF3C7; border-color: #F59E0B;" aria-hidden="true"></div>
                <span class="text-sm font-semibold">⏳ En attente</span>
            </button>
            <button
                class="legend-item active"
                data-status="confirmed"
                onclick="toggleStatusFilter('confirmed')"
                role="switch"
                aria-checked="true"
                aria-label="Afficher les rendez-vous confirmés"
                tabindex="0">
                <div class="legend-color" style="background-color: #D1FAE5; border-color: #10B981;" aria-hidden="true"></div>
                <span class="text-sm font-semibold">✓ Confirmé</span>
            </button>
            <button
                class="legend-item active"
                data-status="cancelled"
                onclick="toggleStatusFilter('cancelled')"
                role="switch"
                aria-checked="true"
                aria-label="Afficher les rendez-vous annulés"
                tabindex="0">
                <div class="legend-color" style="background-color: #FEE2E2; border-color: #EF4444;" aria-hidden="true"></div>
                <span class="text-sm font-semibold">✗ Annulé</span>
            </button>
        </div>
    </div>

    <!-- Container flex pour calendrier + panneau latéral -->
    <div class="calendar-container">
        <!-- Calendrier -->
        <div id="calendar"></div>

        <!-- Panneau latéral des événements du jour -->
        <div id="dayEventsPanel" class="hidden" role="complementary" aria-label="Événements du jour sélectionné">
            <div class="day-events-header">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <div class="day-events-title" id="dayEventsPanelTitle">Événements du jour</div>
                        <div class="day-events-date" id="dayEventsPanelDate"></div>
                    </div>
                    <button
                        class="close-panel"
                        onclick="closeDayPanel()"
                        aria-label="Fermer le panneau des événements"
                        type="button">
                        ✕
                    </button>
                </div>
            </div>
            <div id="dayEventsList" role="list">
                <!-- Les événements seront ajoutés ici dynamiquement -->
            </div>
        </div>
    </div>
</div>

<!-- Modal pour les détails de l'événement -->
<div id="eventModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="text-xl font-bold" id="modalTitle">Détails de la réservation</h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Le contenu sera rempli dynamiquement -->
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                Fermer
            </button>
            <a id="viewReservationBtn" href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Voir la réservation
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- FullCalendar JS -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales/fr.global.min.js'></script>

<script>
let calendar;
let allEvents = [];
let activeFilters = new Set(['pending', 'confirmed', 'cancelled']); // Tous actifs par défaut

document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        buttonText: {
            today: "Aujourd'hui",
            month: 'Mois',
            week: 'Semaine',
            day: 'Jour',
            list: 'Liste'
        },
        events: function(info, successCallback, failureCallback) {
            fetch('{{ route("admin.calendar.events") }}?start=' + info.startStr + '&end=' + info.endStr)
                .then(response => response.json())
                .then(data => {
                    allEvents = data;
                    // Filtrer les événements selon les filtres actifs
                    const filteredEvents = data.filter(event =>
                        activeFilters.has(event.extendedProps.status)
                    );
                    successCallback(filteredEvents);
                })
                .catch(error => {
                    console.error('Error fetching events:', error);
                    failureCallback(error);
                });
        },
        dateClick: function(info) {
            showDayEvents(info.date, info.dayEl);
        },
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            showEventModal(info.event);
        },
        eventDidMount: function(info) {
            info.el.title = info.event.title + '\n' +
                           info.event.start.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
        },
        height: 'auto',
        firstDay: 1,
        slotMinTime: '08:00:00',
        slotMaxTime: '20:00:00',
        allDaySlot: false,
        nowIndicator: true,
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            meridiem: false
        }
    });

    calendar.render();
});

function toggleStatusFilter(status) {
    const legendItem = document.querySelector(`.legend-item[data-status="${status}"]`);

    if (activeFilters.has(status)) {
        activeFilters.delete(status);
        legendItem.classList.remove('active');
        legendItem.classList.add('inactive');
        legendItem.setAttribute('aria-checked', 'false');
    } else {
        activeFilters.add(status);
        legendItem.classList.remove('inactive');
        legendItem.classList.add('active');
        legendItem.setAttribute('aria-checked', 'true');
    }

    // Rafraîchir le calendrier avec les nouveaux filtres
    calendar.refetchEvents();

    // Si un jour est sélectionné, rafraîchir le panneau latéral
    const selectedDay = document.querySelector('.fc-daygrid-day.selected-day');
    if (selectedDay) {
        const dateAttr = selectedDay.getAttribute('data-date');
        if (dateAttr) {
            const date = new Date(dateAttr + 'T12:00:00');
            showDayEvents(date, selectedDay);
        }
    }

    // Feedback haptique sur mobile (si disponible)
    if ('vibrate' in navigator) {
        navigator.vibrate(10);
    }
}

function showDayEvents(date, dayEl) {
    // Retirer la classe selected-day de tous les jours
    document.querySelectorAll('.fc-daygrid-day').forEach(el => {
        el.classList.remove('selected-day');
    });

    // Ajouter la classe au jour sélectionné
    if (dayEl) {
        dayEl.classList.add('selected-day');
    }

    const dateStr = date.toISOString().split('T')[0];
    const dayEvents = allEvents.filter(event => {
        const eventDate = new Date(event.start).toISOString().split('T')[0];
        // Filtrer aussi par statut actif
        return eventDate === dateStr && activeFilters.has(event.extendedProps.status);
    });

    // Trier par heure
    dayEvents.sort((a, b) => new Date(a.start) - new Date(b.start));

    // Afficher le panneau
    const panel = document.getElementById('dayEventsPanel');
    const title = document.getElementById('dayEventsPanelTitle');
    const dateDisplay = document.getElementById('dayEventsPanelDate');
    const list = document.getElementById('dayEventsList');

    const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateDisplay.textContent = date.toLocaleDateString('fr-FR', dateOptions);

    if (dayEvents.length === 0) {
        title.textContent = 'Aucun rendez-vous';
        list.innerHTML = '<div class="no-events">Aucun rendez-vous pour ce jour</div>';
    } else {
        title.textContent = dayEvents.length + ' rendez-vous';
        list.innerHTML = dayEvents.map(event => createEventCard(event)).join('');
    }

    panel.classList.remove('hidden');
}

function createEventCard(event) {
    const props = event.extendedProps;
    const start = new Date(event.start);
    const end = new Date(event.end);

    const timeStr = start.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) +
                    ' - ' +
                    end.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });

    const statusText = {
        'pending': '⏳ En attente',
        'confirmed': '✓ Confirmé',
        'cancelled': '✗ Annulé'
    }[props.status] || props.status;

    const name = event.title.replace(/^[⏳✓✗]\s/, '');

    return `
        <div class="event-card ${props.status}" onclick="window.location.href='${event.url}'" style="position: relative;">
            <div class="event-card-header">
                <div class="event-card-time">🕐 ${timeStr}</div>
                <span class="status-badge status-${props.status}" style="font-size: 0.75rem; padding: 4px 10px; border-radius: 12px;">
                    ${statusText}
                </span>
            </div>
            <div class="event-card-name">${name}</div>
            <div class="event-card-phone">${props.phone}</div>
            ${props.note ? `<div style="margin-top: 8px; padding: 8px; background: rgba(0,0,0,0.02); border-radius: 6px; font-size: 0.8125rem; color: #6b7280; font-style: italic; position: relative; z-index: 1;">💬 ${props.note}</div>` : ''}
        </div>
    `;
}

function closeDayPanel() {
    document.getElementById('dayEventsPanel').classList.add('hidden');
    document.querySelectorAll('.fc-daygrid-day').forEach(el => {
        el.classList.remove('selected-day');
    });
}

function showEventModal(event) {
    var props = event.extendedProps;
    var title = event.title;
    var start = event.start;
    var end = event.end;

    var dateStr = start.toLocaleDateString('fr-FR', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    var timeStr = start.toLocaleTimeString('fr-FR', {
        hour: '2-digit',
        minute: '2-digit'
    }) + ' - ' + end.toLocaleTimeString('fr-FR', {
        hour: '2-digit',
        minute: '2-digit'
    });

    var statusClass = 'status-' + props.status;
    var statusText = {
        'pending': 'En attente',
        'confirmed': 'Confirmé',
        'cancelled': 'Annulé'
    }[props.status] || props.status;

    var modalContent = `
        <div class="info-row">
            <div class="info-label">Client</div>
            <div class="info-value text-lg font-semibold">${title.replace(/^[⏳✓✗]\s/, '')}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Statut</div>
            <div class="info-value">
                <span class="status-badge ${statusClass}">${statusText}</span>
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">Date</div>
            <div class="info-value">${dateStr}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Heure</div>
            <div class="info-value">${timeStr}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Téléphone</div>
            <div class="info-value">${props.phone}</div>
        </div>
        ${props.email ? `
        <div class="info-row">
            <div class="info-label">Email</div>
            <div class="info-value">${props.email}</div>
        </div>
        ` : ''}
        ${props.note ? `
        <div class="info-row">
            <div class="info-label">Notes</div>
            <div class="info-value">${props.note}</div>
        </div>
        ` : ''}
    `;

    document.getElementById('modalBody').innerHTML = modalContent;
    document.getElementById('viewReservationBtn').href = event.url;
    document.getElementById('eventModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('eventModal').style.display = 'none';
}

window.onclick = function(event) {
    var modal = document.getElementById('eventModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>
@endpush
