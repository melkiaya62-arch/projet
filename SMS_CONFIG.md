# CONFIGURATION SMS POUR AUTO PARK
# Ajoutez ces lignes à votre fichier .env

# Configuration Twilio (recommandé)
TWILIO_SID=votre_sid_twilio
TWILIO_TOKEN=votre_token_twilio
TWILIO_FROM=votre_numero_twilio

# Configuration Orange SMS (alternative)
ORANGE_SMS_API_KEY=votre_cle_api_orange
ORANGE_SMS_API_SECRET=votre_secret_api_orange

# INSTRUCTIONS:
# 1. Pour Twilio:
#    - Créez un compte sur https://www.twilio.com
#    - Obtenez votre SID et Token depuis le dashboard
#    - Achetez un numéro de téléphone
#    - Mettez à jour les valeurs TWILIO_* ci-dessus
#
# 2. Pour Orange SMS:
#    - Créez un compte développeur Orange
#    - Obtenez votre clé API et secret
#    - Mettez à jour les valeurs ORANGE_SMS_* ci-dessus
#
# 3. Pour le développement:
#    - Le système utilise une simulation par défaut
#    - Les SMS sont loggés dans storage/logs/sms.log
#    - Aucune configuration requise pour les tests

# UTILISATION:
# - Quand vous créez un utilisateur avec un numéro de téléphone
# - Un SMS est automatiquement envoyé avec les identifiants
# - Le SMS contient: email et mot de passe
# - Le SMS est envoyé en plus de l'email
