<?php

// Interface de configuration du numéro de téléphone SMS
echo "=== CONFIGURATION SMS AUTO PARK ===\n\n";

require_once __DIR__ . '/app/Services/SMSServiceConfigurable.php';

use App\Services\SMSServiceConfigurable;

$smsService = new SMSServiceConfigurable();

// Vérifier si un numéro est déjà configuré
$configFile = __DIR__ . '/config/sms_config.json';
if (file_exists($configFile)) {
    $config = json_decode(file_get_contents($configFile), true);
    $currentPhone = $config['phone_number'] ?? '';
    
    if (!empty($currentPhone)) {
        echo "📱 Numéro actuel configuré: {$currentPhone}\n";
        echo "\nOptions:\n";
        echo "1. Changer le numéro de téléphone\n";
        echo "2. Tester l'envoi SMS\n";
        echo "3. Voir les logs SMS\n";
        echo "4. Quitter\n";
        
        echo "\nVotre choix (1-4): ";
        $choice = trim(fgets(STDIN));
        
        switch ($choice) {
            case '1':
                echo "\nEntrez votre nouveau numéro de téléphone (8 chiffres pour Tunisie): ";
                $newPhone = trim(fgets(STDIN));
                
                if (preg_match('/^[0-9]{8}$/', $newPhone)) {
                    $smsService->updatePhoneNumber($newPhone);
                    echo "✅ Numéro mis à jour: {$newPhone}\n";
                } else {
                    echo "❌ Numéro invalide. Entrez 8 chiffres.\n";
                }
                break;
                
            case '2':
                echo "\nTest d'envoi SMS...\n";
                $result = $smsService->sendCredentialsSMS('55123456', 'Test User', 'test@example.com', 'TEST123');
                if ($result) {
                    echo "✅ SMS de test envoyé!\n";
                } else {
                    echo "❌ Échec de l'envoi SMS!\n";
                }
                break;
                
            case '3':
                echo "\nDerniers logs SMS:\n";
                $logFile = __DIR__ . '/storage/logs/sms.log';
                if (file_exists($logFile)) {
                    $logs = file_get_contents($logFile);
                    $lines = explode("\n", $logs);
                    $lastLines = array_slice($lines, -5);
                    foreach ($lastLines as $line) {
                        if (!empty($line)) echo $line . "\n";
                    }
                } else {
                    echo "Aucun log trouvé.\n";
                }
                break;
                
            case '4':
                echo "Au revoir!\n";
                break;
                
            default:
                echo "Choix invalide.\n";
        }
    } else {
        echo "Aucun numéro de téléphone configuré.\n";
        echo "\nEntrez votre numéro de téléphone (8 chiffres pour Tunisie): ";
        $phone = trim(fgets(STDIN));
        
        if (preg_match('/^[0-9]{8}$/', $phone)) {
            $smsService->updatePhoneNumber($phone);
            echo "✅ Numéro configuré: {$phone}\n";
            echo "\nLes SMS de Auto Park seront envoyés vers ce numéro.\n";
        } else {
            echo "❌ Numéro invalide. Entrez 8 chiffres.\n";
        }
    }
} else {
    echo "❌ Fichier de configuration non trouvé.\n";
}

echo "\n📋 Instructions:\n";
echo "1. Configurez votre numéro de téléphone ci-dessus\n";
echo "2. Créez des utilisateurs dans l'interface web\n";
echo "3. Les SMS seront envoyés vers votre numéro configuré\n";
echo "4. Peu importe le numéro entré dans le formulaire, le SMS ira vers votre numéro\n";
?>
