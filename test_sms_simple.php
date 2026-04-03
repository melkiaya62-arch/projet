<?php

// Test simple du service SMS sans dépendances Laravel
echo "Test simple du service SMS...\n\n";

// Inclure le service SMS
require_once __DIR__ . '/app/Services/SMSService.php';

use App\Services\SMSService;

try {
    // Créer une instance du service SMS
    $smsService = new SMSService();
    
    // Données de test
    $telephone = '55123456'; // Numéro Ooredoo
    $name = 'Test User';
    $email = 'test@example.com';
    $password = 'TEST123';
    
    echo "Test d'envoi SMS vers: {$telephone}\n";
    echo "Nom: {$name}\n";
    echo "Email: {$email}\n";
    echo "Mot de passe: {$password}\n\n";
    
    // Tester l'envoi SMS
    $result = $smsService->sendCredentialsSMS($telephone, $name, $email, $password);
    
    if ($result) {
        echo "✅ SMS envoyé avec succès!\n";
    } else {
        echo "❌ Échec de l'envoi SMS!\n";
    }
    
    // Vérifier le fichier log
    $logFile = __DIR__ . '/storage/logs/sms.log';
    if (file_exists($logFile)) {
        echo "\n📋 Contenu du fichier log SMS:\n";
        echo "==========================================\n";
        echo file_get_contents($logFile);
        echo "==========================================\n";
    } else {
        echo "\n❌ Fichier log SMS non trouvé: {$logFile}\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
?>
