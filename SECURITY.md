# Security Policy

## Supported Versions

Nous fournissons des mises à jour de sécurité pour les versions suivantes:

| Version | Support          |
| ------- | ---------------- |
| 1.0.x   | :white_check_mark: |
| < 1.0   | :x:              |

## Reporting a Vulnerability

La sécurité de notre application est une priorité absolue. Si vous découvrez une vulnérabilité de sécurité, merci de nous en informer de manière responsable.

### Comment signaler

**NE PAS** créer d'issue publique pour les vulnérabilités de sécurité.

À la place, veuillez:

1. **Envoyer un email** à: security@votre-email.com
2. Inclure dans votre email:
   - Description de la vulnérabilité
   - Étapes pour reproduire
   - Impact potentiel
   - Suggestions de correctif (si possible)

### Ce à quoi vous attendre

- **Accusé de réception** dans les 48 heures
- **Évaluation initiale** dans les 5 jours ouvrables
- **Mises à jour régulières** sur l'avancement
- **Crédit** dans les notes de version (si vous le souhaitez)

### Divulgation responsable

Nous vous demandons de:

- Nous donner un **délai raisonnable** pour corriger la vulnérabilité avant toute divulgation publique
- **Ne pas exploiter** la vulnérabilité au-delà de ce qui est nécessaire pour la démonstration
- **Garder** les détails confidentiels jusqu'à publication du correctif

## Bonnes pratiques de sécurité

### Pour les développeurs

1. **Sanitization des entrées**
   ```php
   $input = mysqli_real_escape_string($con, $_POST['input']);
   ```

2. **Prepared Statements**
   ```php
   $stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
   $stmt->bind_param("s", $email);
   ```

3. **Validation côté serveur**
   ```php
   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
       // Erreur
   }
   ```

4. **Hash des mots de passe**
   ```php
   $hashed = password_hash($password, PASSWORD_DEFAULT);
   ```

### Pour les utilisateurs

1. **Mots de passe forts**
   - Minimum 12 caractères
   - Mélange de majuscules, minuscules, chiffres, symboles
   - Pas de mots du dictionnaire

2. **Mise à jour régulière**
   - Gardez PHP et MySQL à jour
   - Appliquez les patches de sécurité

3. **Configuration sécurisée**
   - Changez les credentials par défaut
   - Utilisez HTTPS en production
   - Limitez les permissions des fichiers

4. **Backup réguliers**
   - Sauvegardez la base de données
   - Testez vos backups

## Vulnérabilités connues

Actuellement, aucune vulnérabilité connue.

Les vulnérabilités corrigées seront listées ici avec leurs CVE si applicable.

## Contact de sécurité

- Email: security@votre-email.com
- PGP Key: [Si applicable]

---

Merci de contribuer à la sécurité de ce projet! 🔒
