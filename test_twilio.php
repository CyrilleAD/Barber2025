<?php

require __DIR__ . '/vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use Twilio\Rest\Client;

echo "=== Test de connexion Twilio ===\n\n";

$sid = $_ENV['TWILIO_SID'];
$token = $_ENV['TWILIO_AUTH_TOKEN'];
$from = $_ENV['TWILIO_FROM'];
$to = $_ENV['TWILIO_BARBER_PHONE'];

echo "Configuration:\n";
echo "- Account SID: " . substr($sid, 0, 10) . "...\n";
echo "- De (Twilio): $from\n";
echo "- À (Barbier): $to\n\n";

try {
    $client = new Client($sid, $token);

    echo "Envoi du SMS de test...\n";

    $message = $client->messages->create(
        $to,
        [
            'from' => $from,
            'body' => "Test Twilio - Barber2025\n\nCe message confirme que votre configuration Twilio fonctionne correctement !"
        ]
    );

    echo "\n✓ SMS envoyé avec succès !\n";
    echo "- Message SID: {$message->sid}\n";
    echo "- Statut: {$message->status}\n";
    echo "- Prix: {$message->price} {$message->priceUnit}\n";

} catch (Exception $e) {
    echo "\n✗ Erreur lors de l'envoi du SMS:\n";
    echo $e->getMessage() . "\n";
}

echo "\n=== Fin du test ===\n";
