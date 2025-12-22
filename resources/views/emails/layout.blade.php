<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Barber Shop')</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #0F172A;
            background-color: #F8FAFC;
            padding: 20px;
        }

        /* Container */
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.1);
        }

        /* Header */
        .email-header {
            background: linear-gradient(135deg, #0F172A 0%, #1e293b 100%);
            padding: 40px 30px;
            text-align: center;
        }

        .email-logo {
            font-size: 32px;
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 8px;
        }

        .email-logo-accent {
            color: #F59E0B;
        }

        .email-tagline {
            color: #94A3B8;
            font-size: 14px;
        }

        /* Content */
        .email-content {
            padding: 40px 30px;
        }

        .email-title {
            font-size: 24px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 16px;
        }

        .email-subtitle {
            font-size: 16px;
            color: #64748B;
            margin-bottom: 32px;
        }

        /* Info Card */
        .info-card {
            background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
            border-left: 4px solid #F59E0B;
            padding: 24px;
            border-radius: 12px;
            margin: 24px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #E2E8F0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #475569;
        }

        .info-value {
            color: #0F172A;
            font-weight: 500;
        }

        .info-value-highlight {
            color: #F59E0B;
            font-weight: 700;
        }

        /* Button */
        .btn {
            display: inline-block;
            padding: 16px 32px;
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
            color: #FFFFFF !important;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            text-align: center;
            margin: 24px 0;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.3);
        }

        .btn:hover {
            background: linear-gradient(135deg, #D97706 0%, #B45309 100%);
        }

        .btn-secondary {
            background: #FFFFFF;
            color: #0F172A !important;
            border: 2px solid #E2E8F0;
            box-shadow: none;
        }

        /* Alert Box */
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin: 20px 0;
        }

        .alert-success {
            background-color: #D1FAE5;
            border-left: 4px solid #10B981;
            color: #065F46;
        }

        .alert-warning {
            background-color: #FEF3C7;
            border-left: 4px solid #F59E0B;
            color: #92400E;
        }

        .alert-info {
            background-color: #DBEAFE;
            border-left: 4px solid #3B82F6;
            color: #1E40AF;
        }

        .alert-danger {
            background-color: #FEE2E2;
            border-left: 4px solid #EF4444;
            color: #991B1B;
        }

        /* Footer */
        .email-footer {
            background-color: #F8FAFC;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #E2E8F0;
        }

        .footer-text {
            color: #64748B;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .footer-links {
            margin: 16px 0;
        }

        .footer-link {
            color: #F59E0B;
            text-decoration: none;
            margin: 0 12px;
            font-size: 14px;
        }

        .footer-link:hover {
            text-decoration: underline;
        }

        .social-icons {
            margin: 20px 0;
        }

        .social-icon {
            display: inline-block;
            width: 36px;
            height: 36px;
            background-color: #E2E8F0;
            border-radius: 50%;
            margin: 0 8px;
            line-height: 36px;
            text-align: center;
            color: #475569;
            text-decoration: none;
        }

        .social-icon:hover {
            background-color: #F59E0B;
            color: #FFFFFF;
        }

        /* Responsive */
        @media only screen and (max-width: 600px) {
            body {
                padding: 10px;
            }

            .email-header {
                padding: 30px 20px;
            }

            .email-content {
                padding: 30px 20px;
            }

            .email-footer {
                padding: 20px;
            }

            .email-title {
                font-size: 20px;
            }

            .btn {
                display: block;
                width: 100%;
            }

            .info-row {
                flex-direction: column;
            }

            .info-label,
            .info-value {
                margin-bottom: 4px;
            }
        }

        /* Icons */
        .icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            margin-right: 8px;
            vertical-align: middle;
        }

        /* Divider */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #E2E8F0 50%, transparent 100%);
            margin: 32px 0;
        }

        /* Text utilities */
        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #64748B;
        }

        .text-small {
            font-size: 14px;
        }

        .mt-4 {
            margin-top: 24px;
        }

        .mb-4 {
            margin-bottom: 24px;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <!-- Header -->
        <div class="email-header">
            <div class="email-logo">
                💈 <span class="email-logo-accent">Barber</span> Shop
            </div>
            <div class="email-tagline">
                Votre barbier de confiance
            </div>
        </div>

        <!-- Content -->
        <div class="email-content">
            @yield('content')
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p class="footer-text">
                <strong>Barber Shop</strong><br>
                123 Rue de la Coiffure, 75001 Paris<br>
                Téléphone: 01 23 45 67 89
            </p>

            <div class="footer-links">
                <a href="{{ config('app.url') }}" class="footer-link">Notre site</a>
                <a href="{{ config('app.url') }}/contact" class="footer-link">Contact</a>
                <a href="{{ config('app.url') }}/faq" class="footer-link">FAQ</a>
            </div>

            <div class="divider"></div>

            <p class="footer-text text-small text-muted">
                Cet email a été envoyé automatiquement, merci de ne pas y répondre.<br>
                Pour toute question, contactez-nous à <a href="mailto:contact@barbershop.com" style="color: #F59E0B;">contact@barbershop.com</a>
            </p>

            <p class="footer-text text-small text-muted" style="margin-top: 16px;">
                © {{ date('Y') }} Barber Shop. Tous droits réservés.
            </p>
        </div>
    </div>
</body>
</html>
