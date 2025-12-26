<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Barber Contact Information
    |--------------------------------------------------------------------------
    |
    | Configuration centralisée des informations de contact du barbier.
    | Ces valeurs sont utilisées pour les notifications (email, SMS) et
    | l'affichage des coordonnées.
    |
    */

    'email' => env('BARBER_EMAIL', 'noreply@elibarber.com'),

    'phone' => env('BARBER_PHONE', '+18199790498'),

    'name' => env('BARBER_NAME', 'ELI BARBER'),

    /*
    |--------------------------------------------------------------------------
    | Business Information (Optionnel)
    |--------------------------------------------------------------------------
    */
    'business' => [
        'name' => env('BARBER_BUSINESS_NAME', 'ELI BARBER'),
        'address' => env('BARBER_ADDRESS', ''),
        'city' => env('BARBER_CITY', ''),
        'postal_code' => env('BARBER_POSTAL_CODE', ''),
    ],


    /*
    |--------------------------------------------------------------------------
    | Social Media Handles (Optionnel)
    |--------------------------------------------------------------------------
    */
    'social' => [
        'facebook' => env('BARBER_FACEBOOK', ''),
        'instagram' => env('BARBER_INSTAGRAM', ''),
        'twitter' => env('BARBER_TWITTER', ''),
        'tiktok' => env('BARBER_TIKTOK', ''),
    ]

];
