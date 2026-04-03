<?php

require_once __DIR__ . '/vendor/autoload.php';

// Test de création d'utilisateur avec SMS
echo "Test de création d'utilisateur avec SMS...\n\n";

try {
    // Simuler les données du formulaire
    $userData = [
        'name' => 'Test User SMS',
        'email' => 'test@example.com',
        'telephone' => '55123456', // Numéro Ooredoo
        'role' => 'user',
        'password' => '' // Laisser vide pour générer automatiquement
    ];
    
    echo "Données de test:\n";
    print_r($userData);
    
    // Appeler le contrôleur
    $controller = new \App\Http\Controllers\Api\UserController();
    
    // Créer une fausse requête
    $request = new \Illuminate\Http\Request();
    $request->merge($userData);
    
    echo "\nAppel du contrôleur...\n";
    $response = $controller->store($request);
    
    echo "\nRéponse du contrôleur:\n";
    echo $response->getContent() . "\n";
    
    // Vérifier les logs SMS
    echo "\nVérification des logs SMS:\n";
    $logFile = storage_path('logs/sms.log');
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $lastLines = array_slice(explode("\n", $logs), -5);
        echo "Dernières lignes du log SMS:\n";
        foreach ($lastLines as $line) {
            echo $line . "\n";
        }
    } else {
        echo "Fichier de log SMS non trouvé.\n";
    }
    
} catch (Exception $e) {
    echo "ERREUR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
?>
