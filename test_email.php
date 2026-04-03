<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Mail;
use App\Mail\CompteCreeMail;

echo "Test d'envoi d'email...\n";

try {
    $details = [
        'nom' => 'Test User',
        'prenom' => 'Test',
        'email' => 'votre.email@gmail.com', // Remplacez par votre email
        'password' => 'TEST123',
        'type' => 'user'
    ];

    Mail::to($details['email'])->send(new CompteCreeMail($details));
    
    echo "Email envoyé avec succès à " . $details['email'] . "\n";
    echo "Vérifiez votre boîte de réception Gmail!\n";
    
} catch (Exception $e) {
    echo "ERREUR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\nConfiguration email actuelle:\n";
echo "MAIL_HOST: " . env('MAIL_HOST') . "\n";
echo "MAIL_PORT: " . env('MAIL_PORT') . "\n";
echo "MAIL_USERNAME: " . env('MAIL_USERNAME') . "\n";
echo "MAIL_ENCRYPTION: " . env('MAIL_ENCRYPTION') . "\n";
