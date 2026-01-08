# Structure du Projet - Guide de Navigation

## 🏗️ Architecture Actuelle

### 📂 Deux Versions Parallèles

Le projet contient **deux interfaces** pour l'administration :

#### 1️⃣ **Dossier Racine** (Ancienne Interface)
- Interface Bootstrap basique
- Pages: `admin_dashboard.php`, `admin_lawyer.php`, `admin_user.php`
- **Statut**: ⚠️ Ancienne version, style simple
- **À utiliser pour**: Compatibilité avec ancien code

#### 2️⃣ **Dossier Admin/** (Nouvelle Interface - RECOMMANDÉ)
- Interface moderne avec template DarkPan
- Pages: `Admin_dashboard.php`, `Admin_avocat.php`, `Admin_utilisateur.php`
- **Statut**: ✅ Version active et moderne
- **À utiliser pour**: Nouveau développement

---

## 📋 Mapping des Pages

### Interface Admin

| Ancienne (Racine) | Nouvelle (Admin/) | Fonction |
|-------------------|-------------------|----------|
| `admin_dashboard.php` | `Admin/Admin_dashboard.php` | Dashboard principal avec stats |
| `admin_lawyer.php` | `Admin/Admin_avocat.php` | Gestion des avocats |
| `admin_user.php` | `Admin/Admin_utilisateur.php` | Gestion des utilisateurs |
| `calendar_admin.php` | `Admin/calendar_admin.php` | Calendrier des rendez-vous |

### Interface Avocat

| Racine | Admin/ | Fonction |
|--------|--------|----------|
| `lawyer_dashboard.php` | `Admin/Avocat_dashboard.php` | Dashboard avocat |
| `lawyer_edit_profile.php` | `Admin/Avocat_edit_profil.php` | Édition profil |
| `lawyer_booking.php` | `Admin/Avocat_booking.php` | Réservations avocat |
| - | `Admin/Avocat_rendez-vous.php` | Gestion rendez-vous |
| - | `Admin/Avocat_edit_pass.php` | Changement mot de passe |

### Interface Utilisateur

| Racine | Admin/ | Fonction |
|--------|--------|----------|
| `user_dashboard.php` | `Admin/User_dashboard.php` | Dashboard utilisateur |
| `user_booking.php` | `Admin/User_booking.php` | Réservations utilisateur |

---

## 🎯 Pages Uniques (Pas de Doublon)

### 📄 Pages Racine Uniquement
```
✅ index.php                    - Page d'accueil publique
✅ login.php                    - Connexion
✅ logout.php                   - Déconnexion
✅ lawyers.php                  - Liste publique des avocats
✅ single_lawyer.php            - Détail avocat
✅ user_profile.php             - Profil utilisateur
✅ user_register.php            - Inscription utilisateur
✅ user_registation.php         - Formulaire inscription
✅ lawyer_register.php          - Inscription avocat
✅ lawyer_registation.php       - Formulaire inscription avocat
✅ approve_lawyer.php           - Validation avocat
✅ save_booking.php             - Sauvegarde réservation
✅ save_user_edit_profile.php   - Sauvegarde profil
✅ update_password.php          - Mise à jour mot de passe
✅ update_password_admin.php    - Mise à jour mdp admin
```

### 📄 Pages Admin/ Uniquement
```
✅ Admin/creneaux.php               - Gestion créneaux horaires
✅ Admin/get_rendezvous.php         - API rendez-vous (JSON)
✅ Admin/confirmer_rdv.php          - Confirmer rendez-vous
✅ Admin/annuler_rdv.php            - Annuler rendez-vous
✅ Admin/affecter_creneau_action.php - Affectation créneaux
✅ Admin/Admin_u_traitement.php     - Traitement utilisateurs
✅ Admin/Admin_u_affectation.php    - Affectation utilisateurs
✅ Admin/chart.php                  - Page graphiques
✅ Admin/save_lawyer_edit_profile.php - Sauvegarde profil avocat
✅ Admin/save_booking.php           - Sauvegarde réservation (version Admin)
```

---

## 🔍 Pages de Recherche (4 versions)

### Versions Disponibles

1. **searchLawyer.php** (Racine)
   - Recherche basique sans authentification
   - Style ancien
   
2. **lawyerfind.php** (Racine)
   - Version avec authentification requise
   - Style simple
   
3. **lawyerfind1.php** (Racine)
   - Variante de lawyerfind.php
   - Légèrement différente
   
4. **findlawyer2.php** (Racine)
   - Autre variante de recherche
   - Interface similaire

5. **user_find.php** (Racine)
   - Recherche pour utilisateurs connectés
   - Intégrée au dashboard utilisateur

6. **Admin/Lawyer_find.php** & **Admin/Lawyer_find1.php**
   - Versions pour l'interface Admin moderne

**Recommandation**: 🔄 Unifier en 2 versions :
- Une pour public (searchLawyer.php)
- Une pour utilisateurs connectés (user_find.php)

---

## 🗂️ Organisation des Dossiers

```
/ (Racine)
├── index.php              → Point d'entrée public
├── login.php              → Authentification
├── admin_*.php            → Ancienne interface admin
├── lawyer_*.php           → Interface avocat (ancienne)
├── user_*.php             → Interface utilisateur
│
├── Admin/                 → ⭐ NOUVELLE INTERFACE MODERNE
│   ├── Admin_*.php        → Dashboards admin modernes
│   ├── Avocat_*.php       → Dashboards avocat modernes
│   ├── User_*.php         → Dashboards utilisateur modernes
│   ├── creneaux.php       → Gestion créneaux
│   ├── css/               → Styles interface moderne
│   ├── js/                → Scripts
│   ├── lib/               → Bibliothèques (FPDF, etc.)
│   └── db_con/            → Connexions DB (dupliqué)
│
├── db_con/                → Configuration base de données
├── css/                   → Styles ancienne interface
├── js/                    → Scripts généraux
├── images/                → Images uploadées
└── SQL DATABASE/          → Scripts SQL
```

---

## 🎨 Quelle Interface Utiliser?

### Pour les Développeurs

#### ✅ Utiliser Admin/ (Moderne) pour:
- Nouveaux dashboards
- Nouvelles fonctionnalités admin
- Interface avocats
- Gestion des rendez-vous

#### ⚠️ Utiliser Racine (Ancienne) pour:
- Pages publiques (index, lawyers)
- Authentification/Inscription
- Compatibilité avec code existant

### Pour les Utilisateurs Finaux

#### 🔐 Après Connexion

**Admin** → Redirigé vers `Admin/Admin_dashboard.php`
**Avocat** → Redirigé vers `Admin/Avocat_dashboard.php` 
**Utilisateur** → Redirigé vers `user_dashboard.php` (ou Admin/User_dashboard.php)

---

## 🚀 Plan de Migration Recommandé

### Phase 1: Consolidation
1. ✅ Supprimer fichiers de test (fait)
2. 🔄 Rediriger anciennes pages admin vers Admin/
3. 🔄 Unifier pages de recherche

### Phase 2: Migration Complète (Optionnelle)
1. Migrer toutes les pages vers Admin/
2. Renommer Admin/ en app/ ou dashboard/
3. Créer structure MVC propre
4. Point d'entrée unique (index.php avec routing)

### Phase 3: Nettoyage
1. Supprimer anciennes pages racine
2. Organiser en modules
3. Améliorer sécurité et performance

---

## 📝 Configuration Database

⚠️ **Important**: Les deux dossiers ont leur propre configuration DB

```
db_con/dbCon.php          → Pour pages racine
Admin/db_con/dbCon.php    → Pour pages Admin/
```

**Action requise**: Synchroniser les deux ou utiliser un seul fichier de config.

---

## 🔗 URLs d'Accès

### Interface Publique
```
http://localhost/PHP-Lawyers-Management-System/
http://localhost/PHP-Lawyers-Management-System/lawyers.php
http://localhost/PHP-Lawyers-Management-System/login.php
```

### Interface Admin (Moderne)
```
http://localhost/PHP-Lawyers-Management-System/Admin/Admin_dashboard.php
http://localhost/PHP-Lawyers-Management-System/Admin/Admin_avocat.php
http://localhost/PHP-Lawyers-Management-System/Admin/Admin_utilisateur.php
```

### Interface Admin (Ancienne)
```
http://localhost/PHP-Lawyers-Management-System/admin_dashboard.php
http://localhost/PHP-Lawyers-Management-System/admin_lawyer.php
http://localhost/PHP-Lawyers-Management-System/admin_user.php
```

---

## 🎯 Recommandations

### Immédiat
1. ✅ Documenter quelle version est utilisée en production
2. ✅ Rediriger les URLs anciennes vers nouvelles
3. ✅ Nettoyer les fichiers de test (fait)

### Court Terme
4. 🔄 Unifier les pages de recherche
5. 🔄 Utiliser une seule config DB
6. 🔄 Créer un fichier .htaccess pour routing

### Long Terme
7. 📦 Migration complète vers Admin/
8. 📦 Restructuration MVC
9. 📦 API REST pour mobile

---

**Dernière mise à jour**: Janvier 2026
**Documentation créée par**: Assistant GitHub Copilot
