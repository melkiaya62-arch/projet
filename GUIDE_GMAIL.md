# GUIDE COMPLET CONFIGURATION GMAIL POUR AUTO PARK

## ÉTAPE 1: CONFIGURATION GMAIL

### 1.1 Activer l'authentification 2 facteurs
1. Allez sur: https://myaccount.google.com/security
2. Trouvez "Authentification 2 facteurs"
3. Cliquez sur "Activer"
4. Suivez les étapes (téléphone, application, etc.)

### 1.2 Créer un mot de passe d'application
1. Sur la même page de sécurité
2. Trouvez "Mots de passe des applications"
3. Cliquez sur "Créer"
4. Remplissez:
   - Nom: `AutoPark`
   - Appareil: `Autre (nom personnalisé)`
5. Cliquez sur "Générer"
6. **COPIEZ** le mot de passe de 16 caractères (il ne s'affichera plus!)

## ÉTAPE 2: CONFIGURATION AUTO PARK

### 2.1 Mettez à jour le fichier test_gmail_laravel.php
Ouvrez: `c:\xampp\htdocs\alba_app\test_gmail_laravel.php`

Modifiez ces lignes:
```php
$smtp_username = 'VOTRE_EMAIL@gmail.com'; // Mettez votre email Gmail
$smtp_password = 'LE_MOT_DE_PASSE_DE_16_CARACTERES'; // Mettez le mot de passe d'app
$to_email = 'VOTRE_EMAIL@gmail.com'; // Mettez l'email de destination
```

### 2.2 Testez l'envoi
```bash
php test_gmail_laravel.php
```

## ÉTAPE 3: INTÉGRATION DANS LARAVEL

### 3.1 Mettez à jour .env
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=VOTRE_EMAIL@gmail.com
MAIL_PASSWORD=LE_MOT_DE_PASSE_DE_16_CARACTERES
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=VOTRE_EMAIL@gmail.com
MAIL_FROM_NAME=AutoPark
```

### 3.2 Nettoyez le cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan config:cache
```

## ÉTAPE 4: UTILISATION

### 4.1 Créez un utilisateur avec rôle "user"
Via l'interface web ou API:
```json
{
  "name": "Jean Dupont",
  "email": "jean@example.com",
  "role": "user"
}
```

### 4.2 Résultat attendu
- ✅ Email envoyé automatiquement
- ✅ Mot de passe généré automatiquement
- ✅ Identifiants dans l'email

## DÉBOGAGE

### Si ça ne marche pas:
1. **Vérifiez** que le mot de passe d'app est correct (16 caractères)
2. **Vérifiez** que l'authentification 2 facteurs est activée
3. **Vérifiez** le dossier Spam/Promotions dans Gmail
4. **Essayez** avec votre propre adresse Gmail comme destinataire

### Messages d'erreur courants:
- `Authentication failed`: Mot de passe d'app incorrect
- `Could not connect`: Problème réseau/firewall
- `Recipients failed`: Email destinataire incorrect

## ALTERNATIVE: MAILTRAP (pour tests)

Si Gmail ne fonctionne pas, utilisez Mailtrap:
1. Inscrivez-vous sur https://mailtrap.io
2. Créez une inbox
3. Utilisez les identifiants Mailtrap dans .env

## SÉCURITÉ

- ✅ **Jamais** mettre votre mot de passe Gmail normal
- ✅ **Toujours** utiliser un mot de passe d'application
- ✅ **Jamais** partager le mot de passe d'application
- ✅ **Révoquer** les mots de passe d'application non utilisés

---

**Une fois configuré, les emails seront envoyés automatiquement!** 🎉
