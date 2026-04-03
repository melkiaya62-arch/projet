<?php

require_once __DIR__ . '/vendor/autoload.php';

echo "Configuration de l'authentification...\n\n";

try {
    // 1. Supprimer toutes les tables de sanctum
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    
    echo "Suppression des tables sanctum...\n";
    $pdo->exec("DROP TABLE IF EXISTS personal_access_tokens");
    $pdo->exec("DROP TABLE IF EXISTS personal_access_tokens_refresh_tokens");
    echo "✅ Tables sanctum supprimees\n";
    
    // 2. Créer un utilisateur admin par défaut
    echo "Création de l'utilisateur admin par défaut...\n";
    
    $password = 'admin123';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Vérifier si l'utilisateur admin existe déjà
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['admin@alba.com']);
    $userExists = $stmt->fetchColumn() > 0;
    
    if (!$userExists) {
        $insertStmt = $pdo->prepare("INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES (?, ?, ?, 'admin', NOW(), NOW())");
        $insertStmt->execute(['Admin User', 'admin@alba.com', $hashedPassword]);
        echo "✅ Utilisateur admin créé: admin@alba.com / admin123\n";
    } else {
        echo "ℹ️ L'utilisateur admin existe déjà\n";
    }
    
    // 3. Mettre à jour le .env pour désactiver sanctum
    $envFile = __DIR__ . '/.env';
    $envContent = file_get_contents($envFile);
    
    // Supprimer les lignes sanctum
    $envContent = preg_replace('/^SANCTUM_.*$/m', '', $envContent, $envContent);
    
    // Ajouter configuration simple
    $envContent .= "\n# Configuration d'authentification simple\n";
    $envContent .= "SESSION_DRIVER=file\n";
    $envContent .= "SESSION_LIFETIME=120\n";
    
    file_put_contents($envFile, $envContent);
    
    echo "✅ Configuration .env mise à jour (authentification simple)\n";
    
    echo "\n🎉 Configuration terminée!\n";
    echo "Utilisateur par défaut:\n";
    echo "  Email: admin@alba.com\n";
    echo "  Mot de passe: admin123\n";
    echo "\n📋 Instructions:\n";
    echo "1. Relancez votre serveur Laravel: php artisan serve\n";
    echo "2. Connectez-vous avec: admin@alba.com / admin123\n";
    echo "3. Testez la création d'utilisateurs avec SMS\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
?>
