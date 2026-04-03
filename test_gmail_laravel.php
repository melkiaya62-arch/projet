<?php

// Test avec PHPMailer déjà inclus dans Laravel
echo "Test d'envoi d'email avec PHPMailer (inclus dans Laravel)...\n";

// Configuration Gmail - MODIFIEZ CES VALEURS
$smtp_username = 'votre.email@gmail.com'; // Mettez votre email Gmail
$smtp_password = 'votre_mot_de_passe_app'; // Mettez votre mot de passe d'application
$to_email = 'votre.email@gmail.com'; // Mettez l'email de destination

// Vérification que les valeurs sont configurées
if ($smtp_username === 'votre.email@gmail.com') {
    echo "❌ ERREUR: Vous devez modifier les valeurs dans ce fichier!\n";
    echo "1. Mettez votre email Gmail dans \$smtp_username\n";
    echo "2. Mettez votre mot de passe d'application dans \$smtp_password\n";
    echo "3. Mettez l'email de destination dans \$to_email\n";
    exit;
}

// Charger PHPMailer depuis Laravel
require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php';
require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

$mail = new PHPMailer(true);

try {
    // Configuration SMTP Gmail
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtp_username;
    $mail->Password   = $smtp_password;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Configuration de l'email
    $mail->setFrom($smtp_username, 'AutoPark Test');
    $mail->addAddress($to_email);

    $mail->isHTML(false);
    $mail->Subject = 'Test Gmail AutoPark - ' . date('Y-m-d H:i:s');
    $mail->Body    = "Bonjour!\n\n";
    $mail->Body   .= "Ceci est un test d'envoi d'email via Gmail SMTP.\n";
    $mail->Body   .= "Date du test: " . date('Y-m-d H:i:s') . "\n";
    $mail->Body   .= "Si vous recevez cet email, la configuration fonctionne parfaitement!\n\n";
    $mail->Body   .= "Cordialement,\n";
    $mail->Body   .= "L'équipe AutoPark";

    echo "Envoi de l'email vers: $to_email\n";
    echo "Utilisation du compte: $smtp_username\n";
    echo "Serveur SMTP: smtp.gmail.com:587\n\n";

    $mail->send();
    
    echo "✅ SUCCÈS! Email envoyé avec succès!\n";
    echo "Vérifiez votre boîte de réception Gmail (y compris le dossier Spam).\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $mail->ErrorInfo . "\n";
    echo "Message: " . $e->getMessage() . "\n\n";
    
    // Analyse des erreurs communes
    $errorMessage = strtolower($e->getMessage());
    
    if (strpos($errorMessage, 'authentication') !== false || strpos($errorMessage, 'password') !== false) {
        echo "🔧 PROBLÈME D'AUTHENTIFICATION:\n";
        echo "1. Allez sur https://myaccount.google.com/security\n";
        echo "2. Activez l'authentification 2 facteurs\n";
        echo "3. Créez un mot de passe d'application\n";
        echo "4. Mettez à jour \$smtp_password dans ce fichier\n\n";
    }
    
    if (strpos($errorMessage, 'could not connect') !== false || strpos($errorMessage, 'connection') !== false) {
        echo "🔧 PROBLÈME DE CONNEXION:\n";
        echo "1. Vérifiez votre connexion internet\n";
        echo "2. Le port 587 doit être ouvert\n";
        echo "3. Essayez de désactiver temporairement le firewall\n\n";
    }
    
    if (strpos($errorMessage, 'recipients failed') !== false) {
        echo "🔧 PROBLÈME DE DESTINATAIRE:\n";
        echo "1. Vérifiez que l'email \$to_email est correct\n";
        echo "2. Essayez avec votre propre adresse Gmail\n\n";
    }
}
?>
