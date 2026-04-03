<?php

require_once __DIR__ . '/vendor/autoload.php';

echo "Configuration complète de l'application...\n\n";

try {
    // 1. Créer la base de données alba_app
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    
    echo "Création de la base de données alba_app...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS alba_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base de données alba_app créée\n";
    
    // 2. Sélectionner la base de données
    $pdo->exec("USE alba_app");
    echo "✅ Base de données alba_app sélectionnée\n";
    
    // 3. Supprimer toutes les tables de sanctum
    echo "Suppression des tables sanctum...\n";
    $pdo->exec("DROP TABLE IF EXISTS personal_access_tokens");
    $pdo->exec("DROP TABLE IF EXISTS personal_access_tokens_refresh_tokens");
    echo "✅ Tables sanctum supprimees\n";
    
    // 4. Créer la table users
    echo "Création de la table users...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
        telephone VARCHAR(20) NULL,
        email_verified_at TIMESTAMP NULL,
        remember_token VARCHAR(100) NULL,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "✅ Table users créée\n";
    
    // 5. Créer un utilisateur admin par défaut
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
    
    // 6. Mettre à jour le .env pour désactiver sanctum
    $envFile = __DIR__ . '/.env';
    $envContent = file_get_contents($envFile);
    
    // Supprimer les lignes sanctum
    $envContent = preg_replace('/^SANCTUM_.*$/m', '', $envContent);
    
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
