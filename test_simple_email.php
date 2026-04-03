<?php

// Test simple d'envoi d'email avec PHP natif
echo "Test d'envoi d'email simple...\n";

$to = "votre.email@gmail.com"; // Remplacez par votre email
$subject = "Test Email AutoPark";
$message = "Ceci est un test d'envoi d'email depuis AutoPark.\n\n";
$message .= "Si vous recevez cet email, la configuration fonctionne!\n\n";
$message .= "Date: " . date('Y-m-d H:i:s');

$headers = "From: noreply@autopark.com\r\n";
$headers .= "Reply-To: noreply@autopark.com\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

echo "Envoi de l'email vers: $to\n";
echo "Sujet: $subject\n";
echo "Message: $message\n\n";

// Envoi de l'email
$sent = mail($to, $subject, $message, $headers);

if ($sent) {
    echo "✅ Email envoyé avec succès!\n";
    echo "Vérifiez votre boîte de réception Gmail.\n";
} else {
    echo "❌ Échec de l'envoi d'email.\n";
    echo "Vérifiez la configuration du serveur mail.\n";
}

// Afficher la configuration PHP mail
echo "\nConfiguration PHP mail:\n";
echo "SMTP: " . ini_get('SMTP') . "\n";
echo "smtp_port: " . ini_get('smtp_port') . "\n";
echo "sendmail_path: " . ini_get('sendmail_path') . "\n";
echo "sendmail_from: " . ini_get('sendmail_from') . "\n";
echo "mail.add_x_header: " . ini_get('mail.add_x_header') . "\n";
echo "mail.log: " . ini_get('mail.log') . "\n";
?>
