# PHP Lawyers Management System

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?logo=mysql)

Un système complet de gestion pour cabinets d'avocats et professionnels du droit, développé en PHP avec MySQL.

## 📋 Table des matières

- [Fonctionnalités](#-fonctionnalités)
- [Prérequis](#-prérequis)
- [Installation](#-installation)
- [Configuration](#️-configuration)
- [Structure du projet](#-structure-du-projet)
- [Utilisation](#-utilisation)
- [Captures d'écran](#-captures-décran)
- [Contribuer](#-contribuer)
- [Licence](#-licence)

## ✨ Fonctionnalités

### Pour les Administrateurs
- 📊 Tableau de bord complet avec statistiques
- 👥 Gestion des utilisateurs et des avocats
- ✅ Approbation des inscriptions d'avocats
- 📅 Gestion du calendrier et des créneaux horaires
- 📈 Rapports et analyses

### Pour les Avocats
- 📝 Profil professionnel détaillé
- 📅 Gestion des rendez-vous
- ⏰ Configuration des créneaux de disponibilité
- 👤 Édition du profil
- 🔔 Notifications de réservation

### Pour les Utilisateurs/Clients
- 🔍 Recherche d'avocats par spécialité
- 📖 Consultation des profils d'avocats
- 📅 Réservation de rendez-vous
- 👤 Gestion du profil personnel
- 📜 Historique des rendez-vous

## 🔧 Prérequis

- **PHP** >= 7.4
- **MySQL** >= 5.7 ou **MariaDB** >= 10.2
- **Apache** ou **Nginx** (XAMPP/WAMP/LAMP recommandé)
- Extensions PHP requises:
  - mysqli
  - pdo
  - session
  - json

## 📥 Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/votre-username/PHP-Lawyers-Management-System.git
cd PHP-Lawyers-Management-System
```

### 2. Configuration du serveur web

#### Avec XAMPP (Windows/Linux/Mac)
1. Copiez le dossier du projet dans `htdocs/`
2. Démarrez Apache et MySQL depuis le panneau XAMPP

#### Avec WAMP (Windows)
1. Copiez le dossier du projet dans `www/`
2. Démarrez tous les services depuis le panneau WAMP

### 3. Configuration de la base de données

1. Accédez à phpMyAdmin: `http://localhost/phpmyadmin`
2. Créez une nouvelle base de données nommée `lawyermanagement`
3. Importez le fichier SQL:
   - Fichier: `SQL DATABASE/lawyermanagement.sql`
   - Ou utilisez: `SQL DATABASE/lawyermanagement (1).sql`

```sql
CREATE DATABASE lawyermanagement;
USE lawyermanagement;
SOURCE /path/to/SQL DATABASE/lawyermanagement.sql;
```

### 4. Configuration de l'application

1. Copiez le fichier de configuration exemple:
```bash
cp db_con/dbCon.example.php db_con/dbCon.php
```

2. Modifiez `db_con/dbCon.php` avec vos paramètres:
```php
$servername = "localhost";
$username = "root";
$password = "votre_mot_de_passe";
$database = "lawyermanagement";
```

### 5. Accès à l'application

Ouvrez votre navigateur et accédez à:
```
http://localhost/PHP-Lawyers-Management-System/
```

## ⚙️ Configuration

### Comptes par défaut

Après l'installation, utilisez ces identifiants:

**Administrateur**
```
Email: admin@example.com
Mot de passe: admin123
```

**Avocat (exemple)**
```
Email: lawyer@example.com
Mot de passe: lawyer123
```

**Utilisateur (exemple)**
```
Email: user@example.com
Mot de passe: user123
```

> ⚠️ **Important**: Changez ces mots de passe immédiatement après la première connexion!

### Configuration avancée

- **Timezone**: Modifiez dans `php.ini` ou au début de vos fichiers PHP
- **Upload de fichiers**: Ajustez `upload_max_filesize` et `post_max_size` dans `php.ini`
- **Sessions**: Configuration dans `php.ini` section `[Session]`

## 📁 Structure du projet

```
PHP-Lawyers-Management-System/
├── Admin/                      # Interface d'administration
│   ├── Admin_dashboard.php
│   ├── Admin_avocat.php
│   ├── css/
│   ├── js/
│   └── lib/
├── db_con/                     # Configuration base de données
│   ├── dbCon.php
│   └── db_login.php
├── images/                     # Images uploadées
│   └── upload/
├── SQL DATABASE/               # Scripts SQL
│   └── lawyermanagement.sql
├── css/                        # Feuilles de style
├── js/                         # Scripts JavaScript
├── index.php                   # Page d'accueil
├── login.php                   # Authentification
├── lawyer_dashboard.php        # Tableau de bord avocat
├── user_dashboard.php          # Tableau de bord utilisateur
└── README.md
```

## 🚀 Utilisation

### Pour les nouveaux utilisateurs

1. **Inscription**: Cliquez sur "S'inscrire" sur la page d'accueil
2. **Choisissez votre type**: Utilisateur ou Avocat
3. **Complétez le formulaire** avec vos informations
4. **Avocats**: Attendez l'approbation de l'administrateur
5. **Connexion**: Utilisez vos identifiants pour vous connecter

### Pour les avocats

1. **Configurer le profil**: Ajoutez spécialités, expérience, tarifs
2. **Définir les créneaux**: Configurez vos disponibilités
3. **Gérer les rendez-vous**: Confirmez ou annulez les demandes
4. **Mettre à jour le calendrier**: Bloquez des périodes si nécessaire

### Pour les administrateurs

1. **Approuver les avocats**: Vérifiez et approuvez les inscriptions
2. **Gérer les utilisateurs**: Modifier ou supprimer des comptes
3. **Superviser les rendez-vous**: Vue globale du système
4. **Générer des rapports**: Statistiques d'utilisation

## 📸 Captures d'écran

> 📝 Note: Ajoutez vos captures d'écran dans le dossier `screenshots/`

## 🤝 Contribuer

Les contributions sont les bienvenues! Voici comment participer:

1. **Fork** le projet
2. Créez votre branche (`git checkout -b feature/AmazingFeature`)
3. Committez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une **Pull Request**

### Lignes directrices

- Suivez les standards de codage PHP (PSR-12)
- Commentez votre code
- Testez vos modifications
- Mettez à jour la documentation si nécessaire

## 🐛 Signaler un bug

Trouvé un bug? Créez une issue avec:
- Description détaillée du problème
- Étapes pour reproduire
- Comportement attendu vs actuel
- Captures d'écran si applicable
- Environnement (OS, PHP version, etc.)

## 📝 Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

## 👥 Auteurs

- Développeur initial - [Votre nom](https://github.com/votre-username)

## 🙏 Remerciements

- Bootstrap pour le framework CSS
- Chart.js pour les graphiques
- FPDF pour la génération de PDF
- Tous les contributeurs

## 📞 Contact

Pour toute question ou suggestion:
- 📧 Email: votre.email@example.com
- 🐛 Issues: [GitHub Issues](https://github.com/votre-username/PHP-Lawyers-Management-System/issues)

---

⭐ Si ce projet vous a aidé, n'hésitez pas à lui donner une étoile!
