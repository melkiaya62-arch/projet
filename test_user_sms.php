<?php

require_once __DIR__ . '/vendor/autoload.php';

echo "Test de création d'utilisateur avec SMS via UserController...\n\n";

try {
    // Simuler les données du formulaire
    $userData = [
        'name' => 'Test SMS User',
        'email' => 'testsms@example.com',
        'telephone' => '55123456', // Numéro Ooredoo
        'role' => 'user',
        'password' => '' // Laisser vide pour générer automatiquement
    ];
    
    echo "Données de test:\n";
    print_r($userData);
    
    // Créer une fausse requête
    $request = new \Illuminate\Http\Request();
    $request->merge($userData);
    
    echo "\nAppel du UserController...\n";
    
    // Appeler le contrôleur
    $controller = new \App\Http\Controllers\Api\UserController();
    $response = $controller->store($request);
    
    echo "\nRéponse du contrôleur:\n";
    echo $response->getContent() . "\n";
    
    // Vérifier les logs SMS
    echo "\nVérification des logs SMS:\n";
    $logFile = __DIR__ . '/storage/logs/sms.log';
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $lastLines = array_slice(explode("\n", $logs), -3);
        echo "Dernières lignes du log SMS:\n";
        foreach ($lastLines as $line) {
            if (!empty($line)) echo $line . "\n";
        }
    } else {
        echo "Fichier de log SMS non trouvé.\n";
    }
    
    // Vérifier les logs Laravel
    echo "\nVérification des logs Laravel:\n";
    $laravelLog = __DIR__ . '/storage/logs/laravel.log';
    if (file_exists($laravelLog)) {
        $logs = file_get_contents($laravelLog);
        $lastLines = array_slice(explode("\n", $logs), -5);
        echo "Dernières lignes du log Laravel:\n";
        foreach ($lastLines as $line) {
            if (!empty($line)) echo $line . "\n";
        }
    } else {
        echo "Fichier de log Laravel non trouvé.\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
?>
