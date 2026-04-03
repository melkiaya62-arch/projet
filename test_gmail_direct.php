<?php

// Test d'envoi d'email direct avec Gmail via SMTP
echo "Test d'envoi d'email Gmail direct...\n";

// Configuration Gmail
$smtp_host = 'smtp.gmail.com';
$smtp_port = 587;
$smtp_username = 'votre.email@gmail.com'; // Remplacez par votre email
$smtp_password = 'votre_mot_de_passe_app'; // Remplacez par votre mot de passe d'app

$to = 'votre.email@gmail.com'; // Remplacez par votre email
$subject = "Test Gmail AutoPark";
$message = "Ceci est un test d'envoi d'email via Gmail SMTP.\n\n";
$message .= "Si vous recevez cet email, la configuration Gmail fonctionne!\n\n";
$message .= "Date: " . date('Y-m-d H:i:s');

// Utilisation de PHPMailer pour Gmail
require_once 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

$mail = new PHPMailer(true);

try {
    // Configuration du serveur SMTP
    $mail->isSMTP();
    $mail->Host       = $smtp_host;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtp_username;
    $mail->Password   = $smtp_password;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $smtp_port;

    // Destinataires
    $mail->setFrom($smtp_username, 'AutoPark');
    $mail->addAddress($to);

    // Contenu
    $mail->isHTML(false);
    $mail->Subject = $subject;
    $mail->Body    = $message;

    $mail->send();
    echo "✅ Email envoyé avec succès via Gmail!\n";
    echo "Vérifiez votre boîte de réception Gmail.\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $mail->ErrorInfo . "\n";
    echo "Message: " . $e->getMessage() . "\n";
    
    if (strpos($e->getMessage(), 'Authentication') !== false) {
        echo "\n🔧 Solution probable:\n";
        echo "1. Activez l'authentification 2 facteurs sur Gmail\n";
        echo "2. Créez un mot de passe d'application\n";
        echo "3. Mettez à jour \$smtp_password ci-dessus\n";
    }
    
    if (strpos($e->getMessage(), 'Could not connect') !== false) {
        echo "\n🔧 Solution probable:\n";
        echo "1. Vérifiez votre connexion internet\n";
        echo "2. Vérifiez que le port 587 n'est pas bloqué\n";
        echo "3. Essayez avec un autre réseau\n";
    }
}
?>
