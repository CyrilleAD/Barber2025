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
        Bonjour {{ $customerName }},<br>
        Votre rendez-vous a été annulé.
    </p>

    <!-- Alert -->
    <div class="alert alert-danger">
        <strong>❌ Rendez-vous annulé</strong><br>
        Votre réservation a bien été annulée. Aucun frais ne vous sera facturé.
    </div>

    <!-- Cancelled Booking Details -->
    <div class="info-card" style="opacity: 0.7;">
        <h3 style="margin-bottom: 16px; color: #64748B; font-size: 18px;">
            📋 Détails du rendez-vous annulé
        </h3>

        <div class="info-row">
            <span class="info-label" style="color: #94A3B8;">📅 Date</span>
            <span class="info-value" style="color: #64748B; text-decoration: line-through;">
                {{ \Carbon\Carbon::parse($bookingDate)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label" style="color: #94A3B8;">🕐 Heure</span>
            <span class="info-value" style="color: #64748B; text-decoration: line-through;">
                {{ \Carbon\Carbon::parse($startTime)->format('H:i') }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label" style="color: #94A3B8;">✂️ Service</span>
            <span class="info-value" style="color: #64748B;">{{ $serviceName }}</span>
        </div>

        <div class="info-row">
            <span class="info-label" style="color: #94A3B8;">👤 Barbier</span>
            <span class="info-value" style="color: #64748B;">{{ $barberName }}</span>
        </div>
    </div>

    @if($reason)
        <!-- Cancellation Reason -->
        <div style="background-color: #F8FAFC; padding: 20px; border-radius: 12px; margin: 24px 0; border-left: 4px solid #64748B;">
            <h4 style="color: #475569; margin-bottom: 8px; font-size: 16px;">
                Raison de l'annulation :
            </h4>
            <p style="color: #64748B; margin: 0;">
                {{ $reason }}
            </p>
        </div>
    @endif

    <div class="divider"></div>

    <!-- Rebook Section -->
    <div style="background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%); padding: 30px; border-radius: 12px; text-align: center; margin: 24px 0;">
        <h3 style="color: #92400E; margin-bottom: 12px; font-size: 20px;">
            😊 Envie de reprendre rendez-vous ?
        </h3>
        <p style="color: #92400E; margin-bottom: 20px;">
            Nous serons ravis de vous accueillir à nouveau !<br>
            Réservez dès maintenant votre prochain rendez-vous.
        </p>
        <a href="{{ config('app.url') }}/booking/select-service" class="btn">
            📅 Prendre un nouveau rendez-vous
        </a>
    </div>

    <div class="divider"></div>

    <!-- Contact Section -->
    <div class="text-center">
        <p style="font-size: 16px; color: #64748B; margin-bottom: 16px;">
            Une question concernant cette annulation ?
        </p>
        <p style="font-size: 18px; color: #F59E0B; font-weight: 600;">
            ☎️ 01 23 45 67 89
        </p>
        <p class="text-muted text-small" style="margin-top: 8px;">
            Du lundi au samedi, 9h - 19h
        </p>
    </div>

    <div class="divider"></div>

    <!-- Feedback -->
    <div style="background-color: #F8FAFC; padding: 20px; border-radius: 12px; text-align: center;">
        <p style="color: #64748B; margin-bottom: 12px;">
            Votre avis nous intéresse !
        </p>
        <a href="{{ config('app.url') }}/feedback" style="color: #F59E0B; text-decoration: none; font-weight: 600;">
            💬 Dites-nous pourquoi vous avez annulé
        </a>
        <p class="text-muted text-small" style="margin-top: 8px;">
            (Cela nous aidera à améliorer nos services)
        </p>
    </div>

    <div class="divider"></div>

    <!-- Goodbye Message -->
    <div class="text-center">
        <p style="font-size: 16px; color: #64748B;">
            Nous espérons vous revoir bientôt chez <strong>Barber Shop</strong>. 👋
        </p>
    </div>
@endsection
