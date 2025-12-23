@extends('emails.layout')

@section('title', 'Annulation de rendez-vous')

@section('content')
    <!-- Cancellation Icon -->
    <div class="text-center mb-4">
        <div style="font-size: 64px; line-height: 1;">❌</div>
    </div>

    <!-- Title -->
    <h1 class="email-title text-center">
        Rendez-vous Annulé
    </h1>

    <p class="email-subtitle text-center">
        Bonjour {{ $reservation->user->full_name }},<br>
        Votre rendez-vous a été annulé.
    </p>

    <!-- Alert -->
    <div class="alert alert-danger">
        <strong>❌ Rendez-vous annulé</strong><br>
        Votre réservation a été annulée par le salon.
    </div>

    <!-- Cancelled Booking Details -->
    <div class="info-card" style="opacity: 0.7;">
        <h3 style="margin-bottom: 16px; color: #64748B; font-size: 18px;">
            📋 Détails du rendez-vous annulé
        </h3>

        <div class="info-row">
            <span class="info-label" style="color: #94A3B8;">📅 Date</span>
            <span class="info-value" style="color: #64748B; text-decoration: line-through;">
                {{ $reservation->availability->date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label" style="color: #94A3B8;">🕐 Heure</span>
            <span class="info-value" style="color: #64748B; text-decoration: line-through;">
                {{ substr($reservation->availability->start_time, 0, 5) }} - {{ substr($reservation->availability->end_time, 0, 5) }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label" style="color: #94A3B8;">⏱️ Durée</span>
            <span class="info-value" style="color: #64748B;">45 minutes</span>
        </div>
    </div>

    @if($cancellationMessage)
        <!-- Cancellation Message from Barber -->
        <div style="background-color: #FEF3C7; padding: 20px; border-radius: 12px; margin: 24px 0; border-left: 4px solid #F59E0B;">
            <h4 style="color: #92400E; margin-bottom: 8px; font-size: 16px;">
                💬 Message du barbier :
            </h4>
            <p style="color: #78350F; margin: 0; line-height: 1.6;">
                {{ $cancellationMessage }}
            </p>
        </div>
    @endif

    <div class="divider"></div>

    <!-- Rebook Section -->
    <div style="background: linear-gradient(135deg, #DBEAFE 0%, #BFDBFE 100%); padding: 30px; border-radius: 12px; text-align: center; margin: 24px 0;">
        <h3 style="color: #1E40AF; margin-bottom: 12px; font-size: 20px;">
            😊 Envie de reprendre rendez-vous ?
        </h3>
        <p style="color: #1E40AF; margin-bottom: 20px;">
            Nous serons ravis de vous accueillir à nouveau !<br>
            Réservez dès maintenant votre prochain rendez-vous.
        </p>
        <a href="{{ route('booking.availabilities') }}" class="btn">
            📅 Prendre un nouveau rendez-vous
        </a>
    </div>

    <div class="divider"></div>

    <!-- Goodbye Message -->
    <div class="text-center">
        <p style="font-size: 16px; color: #64748B;">
            Nous espérons vous revoir bientôt chez <strong>Barber Shop</strong>. 👋
        </p>
    </div>
@endsection
