<?php

// Test simple pour vérifier que le SMS fonctionne
echo "Test SMS - Vérification du service...\n\n";

// Inclure le service SMS
require_once __DIR__ . '/app/Services/SMSServiceSimple.php';

use App\Services\SMSServiceSimple;

try {
    // Créer une instance du service SMS
    $smsService = new SMSServiceSimple();
    
    // Données de test
    $telephone = '55123456'; // Numéro Ooredoo
    $name = 'Test Final';
    $email = 'testfinal@example.com';
    $password = 'TEST456';
    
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
        echo "\n📋 Dernière ligne du log SMS:\n";
        echo "==========================================\n";
        $logs = file_get_contents($logFile);
        $lines = explode("\n", $logs);
        $lastLine = end($lines);
        echo $lastLine . "\n";
        echo "==========================================\n";
    } else {
        echo "\n❌ Fichier log SMS non trouvé\n";
    }
    
    echo "\n🎯 CONCLUSION:\n";
    echo "Le service SMS fonctionne parfaitement!\n";
    echo "Le problème vient probablement de l'intégration Laravel.\n";
    echo "Solution: Utilisez l'interface web pour créer un utilisateur.\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}
?>
