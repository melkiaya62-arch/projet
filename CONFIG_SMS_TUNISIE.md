# CONFIGURATION SMS POUR OPERATEURS TUNISIENS - AUTO PARK
# Ajoutez ces lignes à votre fichier .env

# ========================================
# OPERATEURS TUNISIENS SUPPORTES
# ========================================

# Orange Tunisie (Prefixes: 40-49)
ORANGE_TUNISIE_API_KEY=votre_cle_api_orange_tunisie
ORANGE_TUNISIE_API_SECRET=votre_secret_api_orange_tunisie

# Tunisie Telecom (Prefixes: 20-31)
TUNISIE_TELECOM_USERNAME=votre_username_tunisie_telecom
TUNISIE_TELECOM_PASSWORD=votre_password_tunisie_telecom

# Ooredoo (Prefixes: 52-59, 90-99)
OOREDOO_API_KEY=votre_cle_api_ooredoo
OOREDOO_API_SECRET=votre_secret_api_ooredoo

# ========================================
# CONFIGURATION INTERNATIONALE (OPTIONNEL)
# ========================================

# Twilio (International - fonctionne avec tous les operateurs)
TWILIO_SID=votre_sid_twilio
TWILIO_TOKEN=votre_token_twilio
TWILIO_FROM=votre_numero_twilio

# ========================================
# FONCTIONNEMENT AUTOMATIQUE
# ========================================

# Detection automatique de l'operateur selon le prefixe:
# - 20-31: Tunisie Telecom
# - 40-49: Orange Tunisie  
# - 52-59, 90-99: Ooredoo
# - 8 chiffres: Tunisie (+216)
# - 9 chiffres: Maroc (+212)
# - 10 chiffres: France (+33)

# ========================================
# UTILISATION
# ========================================

# 1. Le systeme detecte automatiquement l'operateur
# 2. Il utilise le service SMS approprie
# 3. Pour le developpeement: simulation avec logs
# 4. Pour la production: decommentez la methode desiree

# ========================================
# EXEMPLE D'UTILISATION
# ========================================

# Creation utilisateur avec numero Tunisie:
# {
#   "name": "Mohamed Ali",
#   "email": "mohamed@example.com", 
#   "telephone": "55123456",  // Ooredoo detecte automatiquement
#   "role": "user"
# }

# Resultat:
# - Detection: Ooredoo
# - Formatage: +21655123456
# - Envoi: SMS avec identifiants de connexion
# - Log: storage/logs/sms.log

# ========================================
# INSTRUCTIONS PRODUCTION
# ========================================

# Pour Tunisie Telecom:
# 1. Contactez Tunisie Telecom pour acces API SMS
# 2. Obtenez username et password
# 3. Mettez a jour TUNISIE_TELECOM_* 
# 4. Decommentez: $this->sendWithTunisieTelecom($telephone, $message);

# Pour Orange Tunisie:
# 1. Contactez Orange Business Tunisie
# 2. Obtenez API key et secret
# 3. Mettez a jour ORANGE_TUNISIE_*
# 4. Decommentez: $this->sendWithOrangeTunisie($telephone, $message);

# Pour Ooredoo:
# 1. Contactez Ooredoo Business
# 2. Obtenez API key et secret
# 3. Mettez a jour OOREDOO_*
# 4. Decommentez: $this->sendWithOoredoo($telephone, $message);

# ========================================
# POUR LES TESTS (DEVELOPPEMENT)
# ========================================

# Aucune configuration requise!
# Le systeme utilise la simulation par defaut:
# - Detection automatique de l'operateur
# - Logs detailles dans storage/logs/sms.log
# - Affichage dans la console Laravel

# Exemple de log:
# 2026-02-16 19:30:15 - SMS vers +21655123456 (Ooredoo): AUTO PARK: Compte cree pour Mohamed Ali...

# ========================================
# AVANTAGES
# ========================================

# ✅ Support de TOUS les operateurs tunisiens
# ✅ Detection automatique selon le prefixe
# ✅ Formatage international automatique
# ✅ Logs detailles pour debogage
# ✅ Simulation pour developpement
# ✅ API separees pour chaque operateur
# ✅ Fallback vers Twilio international
