@extends('layouts.admin')

@section('title', 'Calendrier')

@push('styles')
<!-- FullCalendar CSS -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
<style>
    /* Container principal */
    .calendar-container {
        display: flex;
        gap: 20px;
        max-width: 1600px;
        margin: 0 auto;
    }

    /* Calendrier */
    #calendar {
        flex: 1;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }

    /* Panneau latéral des événements du jour */
    #dayEventsPanel {
        width: 350px;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        max-height: calc(100vh - 200px);
        overflow-y: auto;
        position: sticky;
        top: 20px;
    }

    #dayEventsPanel.hidden {
        display: none;
    }

    .day-events-header {
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 12px;
        margin-bottom: 16px;
    }

    .day-events-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
    }

    .day-events-date {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 4px;
    }

    .event-card {
        background: white;
        border-left: 4px solid;
        padding: 12px;
        margin-bottom: 12px;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .event-card:hover {
        transform: translateX(4px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .event-card.pending {
        border-left-color: #F59E0B;
        background: #FFFBEB;
    }

    .event-card.confirmed {
        border-left-color: #10B981;
        background: #F0FDF4;
    }

    .event-card.cancelled {
        border-left-color: #EF4444;
        background: #FEF2F2;
    }

    .event-card-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 8px;
    }

    .event-card-time {
        font-weight: 600;
        font-size: 0.875rem;
        color: #1f2937;
    }

    .event-card-name {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .event-card-phone {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .event-card-actions {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid #e5e7eb;
    }

    .no-events {
        text-align: center;
        padding: 40px 20px;
        color: #9ca3af;
    }

    .fc-event {
        cursor: pointer;
        border-radius: 4px;
        padding: 2px 4px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .fc-event:hover {
        opacity: 0.8;
    }

    .fc-daygrid-day:hover {
        background-color: #f3f4f6;
        cursor: pointer;
    }

    .fc-daygrid-day.selected-day {
        background-color: #dbeafe !important;
    }

    .legend {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        border: 2px solid transparent;
    }

    .legend-item:hover {
        background-color: #f3f4f6;
        transform: scale(1.05);
    }

    .legend-item.active {
        border-color: #3B82F6;
        background-color: #EFF6FF;
    }

    .legend-item.inactive {
        opacity: 0.4;
    }

    .legend-color {
        width: 24px;
        height: 24px;
        border-radius: 4px;
        border: 2px solid;
    }

    .fc-toolbar-title {
        font-size: 1.5rem !important;
        font-weight: 700 !important;
    }

    .fc-button {
        background-color: #3B82F6 !important;
        border-color: #3B82F6 !important;
    }

    .fc-button:hover {
        background-color: #2563EB !important;
        border-color: #2563EB !important;
    }

    .fc-button-active {
        background-color: #1D4ED8 !important;
        border-color: #1D4ED8 !important;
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
        background: #6b7280;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .close-panel:hover {
        background: #4b5563;
    }
</style>
@endpush

@section('content')
<div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Calendrier des Réservations</h1>
        <p class="mt-2 text-gray-600">Cliquez sur un jour pour voir tous les rendez-vous</p>
    </div>

    <!-- Légende -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Filtrer par statut (cliquez pour activer/désactiver) :</h3>
        <div class="legend">
            <div class="legend-item active" data-status="pending" onclick="toggleStatusFilter('pending')">
                <div class="legend-color" style="background-color: #FEF3C7; border-color: #F59E0B;"></div>
                <span class="text-sm font-medium">⏳ En attente</span>
            </div>
            <div class="legend-item active" data-status="confirmed" onclick="toggleStatusFilter('confirmed')">
                <div class="legend-color" style="background-color: #D1FAE5; border-color: #10B981;"></div>
                <span class="text-sm font-medium">✓ Confirmé</span>
            </div>
            <div class="legend-item active" data-status="cancelled" onclick="toggleStatusFilter('cancelled')">
                <div class="legend-color" style="background-color: #FEE2E2; border-color: #EF4444;"></div>
                <span class="text-sm font-medium">✗ Annulé</span>
            </div>
        </div>
    </div>

    <!-- Container flex pour calendrier + panneau latéral -->
    <div class="calendar-container">
        <!-- Calendrier -->
        <div id="calendar"></div>

        <!-- Panneau latéral des événements du jour -->
        <div id="dayEventsPanel" class="hidden">
            <div class="day-events-header">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <div class="day-events-title" id="dayEventsPanelTitle">Événements du jour</div>
                        <div class="day-events-date" id="dayEventsPanelDate"></div>
                    </div>
                    <button class="close-panel" onclick="closeDayPanel()">✕</button>
                </div>
            </div>
            <div id="dayEventsList">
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
    } else {
        activeFilters.add(status);
        legendItem.classList.remove('inactive');
        legendItem.classList.add('active');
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
        <div class="event-card ${props.status}" onclick="window.location.href='${event.url}'">
            <div class="event-card-header">
                <div class="event-card-time">${timeStr}</div>
                <span class="status-badge status-${props.status}" style="font-size: 0.75rem; padding: 2px 8px;">
                    ${statusText}
                </span>
            </div>
            <div class="event-card-name">${name}</div>
            <div class="event-card-phone">${props.phone}</div>
            ${props.note ? `<div class="event-card-phone" style="margin-top: 4px; font-style: italic;">${props.note}</div>` : ''}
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
