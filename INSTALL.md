# Installation Guide - PHP Lawyers Management System

Guide d'installation détaillé pour mettre en place le système de gestion d'avocats.

## Table des matières

1. [Prérequis système](#prérequis-système)
2. [Installation avec XAMPP](#installation-avec-xampp)
3. [Installation avec WAMP](#installation-avec-wamp)
4. [Installation sur serveur Linux](#installation-sur-serveur-linux)
5. [Configuration de la base de données](#configuration-de-la-base-de-données)
6. [Configuration de l'application](#configuration-de-lapplication)
7. [Dépannage](#dépannage)

## Prérequis système

### Minimum requis
- **PHP**: 7.4 ou supérieur
- **MySQL**: 5.7 ou supérieur (ou MariaDB 10.2+)
- **Apache**: 2.4 ou supérieur
- **RAM**: 512 MB minimum
- **Espace disque**: 100 MB minimum

### Extensions PHP requises
```ini
extension=mysqli
extension=pdo_mysql
extension=mbstring
extension=json
extension=session
extension=gd (pour le traitement d'images)
```

### Recommandé
- PHP 8.0+
- MySQL 8.0+
- SSL/TLS pour HTTPS
- 2 GB RAM
- 500 MB espace disque

## Installation avec XAMPP

### Windows

1. **Télécharger XAMPP**
   - Visitez: https://www.apachefriends.org/
   - Téléchargez la version PHP 7.4+

2. **Installer XAMPP**
   ```
   - Exécutez l'installateur
   - Installez dans: C:\xampp
   - Sélectionnez Apache et MySQL
   ```

3. **Démarrer les services**
   ```
   - Ouvrez XAMPP Control Panel
   - Cliquez sur "Start" pour Apache
   - Cliquez sur "Start" pour MySQL
   ```

4. **Cloner/Copier le projet**
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/votre-username/PHP-Lawyers-Management-System.git
   # OU copiez le dossier manuellement
   ```

5. **Configurer la base de données**
   - Ouvrez http://localhost/phpmyadmin
   - Créez une base de données `lawyermanagement`
   - Importez `SQL DATABASE/lawyermanagement.sql`

6. **Configurer l'application**
   ```bash
   cd C:\xampp\htdocs\PHP-Lawyers-Management-System
   copy db_con\dbCon.example.php db_con\dbCon.php
   # Éditez dbCon.php avec vos paramètres
   ```

7. **Accéder à l'application**
   ```
   http://localhost/PHP-Lawyers-Management-System
   ```

### Linux

```bash
# Installer XAMPP
wget https://www.apachefriends.org/xampp-files/7.4.33/xampp-linux-x64-7.4.33-0-installer.run
chmod +x xampp-linux-x64-7.4.33-0-installer.run
sudo ./xampp-linux-x64-7.4.33-0-installer.run

# Démarrer les services
sudo /opt/lampp/lampp start

# Cloner le projet
cd /opt/lampp/htdocs
sudo git clone https://github.com/votre-username/PHP-Lawyers-Management-System.git
sudo chown -R daemon:daemon PHP-Lawyers-Management-System

# Configurer
cd PHP-Lawyers-Management-System
sudo cp db_con/dbCon.example.php db_con/dbCon.php
sudo nano db_con/dbCon.php
```

## Installation avec WAMP

### Windows

1. **Télécharger WAMP**
   - Visitez: https://www.wampserver.com/
   - Téléchargez la version 64-bit

2. **Installer WAMP**
   - Installez dans: C:\wamp64
   - Suivez l'assistant d'installation

3. **Démarrer WAMP**
   - Lancez WampServer
   - Attendez que l'icône devienne verte

4. **Copier le projet**
   ```bash
   cd C:\wamp64\www
   git clone https://github.com/votre-username/PHP-Lawyers-Management-System.git
   ```

5. **Configuration**
   - Même processus que XAMPP pour la base de données
   - URL: http://localhost/PHP-Lawyers-Management-System

## Installation sur serveur Linux

### Ubuntu/Debian

```bash
# Mettre à jour le système
sudo apt update && sudo apt upgrade -y

# Installer Apache
sudo apt install apache2 -y

# Installer MySQL
sudo apt install mysql-server -y
sudo mysql_secure_installation

# Installer PHP et extensions
sudo apt install php libapache2-mod-php php-mysql php-mbstring php-gd php-json -y

# Vérifier les versions
php -v
mysql --version

# Activer mod_rewrite
sudo a2enmod rewrite

# Redémarrer Apache
sudo systemctl restart apache2

# Cloner le projet
cd /var/www/html
sudo git clone https://github.com/votre-username/PHP-Lawyers-Management-System.git
sudo chown -R www-data:www-data PHP-Lawyers-Management-System
sudo chmod -R 755 PHP-Lawyers-Management-System

# Permissions pour les uploads
sudo chmod -R 777 PHP-Lawyers-Management-System/images/upload
sudo chmod -R 777 PHP-Lawyers-Management-System/Admin/img/upload
```

### CentOS/RHEL

```bash
# Installer Apache
sudo yum install httpd -y
sudo systemctl start httpd
sudo systemctl enable httpd

# Installer MySQL
sudo yum install mysql-server -y
sudo systemctl start mysqld
sudo systemctl enable mysqld

# Installer PHP
sudo yum install php php-mysql php-mbstring php-gd php-json -y

# Redémarrer Apache
sudo systemctl restart httpd

# Configuration firewall
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --reload
```

## Configuration de la base de données

### Via phpMyAdmin

1. Accédez à http://localhost/phpmyadmin
2. Cliquez sur "Nouveau" dans la barre latérale
3. Nom de la base: `lawyermanagement`
4. Collation: `utf8mb4_unicode_ci`
5. Cliquez sur "Importer"
6. Sélectionnez `SQL DATABASE/lawyermanagement.sql`
7. Cliquez sur "Exécuter"

### Via ligne de commande

```bash
# Se connecter à MySQL
mysql -u root -p

# Créer la base de données
CREATE DATABASE lawyermanagement CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Créer un utilisateur (optionnel)
CREATE USER 'lawyer_user'@'localhost' IDENTIFIED BY 'votre_mot_de_passe';
GRANT ALL PRIVILEGES ON lawyermanagement.* TO 'lawyer_user'@'localhost';
FLUSH PRIVILEGES;

# Quitter MySQL
EXIT;

# Importer le fichier SQL
mysql -u root -p lawyermanagement < "SQL DATABASE/lawyermanagement.sql"
```

## Configuration de l'application

### 1. Copier les fichiers de configuration

```bash
cp db_con/dbCon.example.php db_con/dbCon.php
cp db_con/db_login.example.php db_con/db_login.php
```

### 2. Éditer la configuration

Ouvrez `db_con/dbCon.php`:

```php
<?php
function connect($setup = FALSE){
    $servername = "localhost";
    $username = "root";           // Votre utilisateur MySQL
    $password = "votre_password"; // Votre mot de passe MySQL
    $database = "lawyermanagement";

    // ... reste du code
}
?>
```

### 3. Configurer les permissions

```bash
# Linux
sudo chmod 644 db_con/dbCon.php
sudo chmod 644 db_con/db_login.php
sudo chmod 777 images/upload
sudo chmod 777 Admin/img/upload

# Windows (dans PowerShell en admin)
icacls "images\upload" /grant Everyone:(OI)(CI)F
icacls "Admin\img\upload" /grant Everyone:(OI)(CI)F
```

### 4. Configuration PHP (php.ini)

```ini
; Augmenter les limites d'upload
upload_max_filesize = 10M
post_max_size = 10M

; Configuration de session
session.save_path = "/tmp"
session.gc_maxlifetime = 1440

; Afficher les erreurs (développement seulement)
display_errors = On
error_reporting = E_ALL

; Timezone
date.timezone = Europe/Paris
```

### 5. Virtual Host (optionnel)

Créez `/etc/apache2/sites-available/lawyers.conf`:

```apache
<VirtualHost *:80>
    ServerName lawyers.local
    DocumentRoot /var/www/html/PHP-Lawyers-Management-System
    
    <Directory /var/www/html/PHP-Lawyers-Management-System>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/lawyers_error.log
    CustomLog ${APACHE_LOG_DIR}/lawyers_access.log combined
</VirtualHost>
```

Activez le site:
```bash
sudo a2ensite lawyers.conf
sudo systemctl reload apache2
```

Ajoutez dans `/etc/hosts`:
```
127.0.0.1   lawyers.local
```

## Dépannage

### Erreur: Connection failed

**Problème**: La connexion à la base de données échoue

**Solutions**:
```bash
# Vérifier que MySQL est démarré
sudo systemctl status mysql    # Linux
# Vérifier dans XAMPP/WAMP Control Panel pour Windows

# Vérifier les credentials dans dbCon.php
# Tester la connexion manuellement
mysql -u root -p
```

### Erreur: Cannot upload images

**Problème**: Impossible d'uploader des images

**Solutions**:
```bash
# Vérifier les permissions
chmod 777 images/upload
chmod 777 Admin/img/upload

# Vérifier php.ini
file_uploads = On
upload_max_filesize = 10M
post_max_size = 10M
```

### Erreur: Page not found (404)

**Problème**: Les pages ne se chargent pas

**Solutions**:
```bash
# Vérifier mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2

# Vérifier le chemin du projet
# L'URL doit correspondre au nom du dossier
http://localhost/[NOM_DU_DOSSIER]/
```

### Session errors

**Problème**: Erreurs liées aux sessions

**Solutions**:
```bash
# Vérifier les permissions du dossier session
sudo chmod 777 /var/lib/php/sessions    # Linux

# Vérifier php.ini
session.save_path = "/tmp"
session.gc_probability = 1
```

### Erreurs PHP

**Problème**: Warnings ou errors PHP

**Solutions**:
```ini
# En développement (php.ini)
display_errors = On
error_reporting = E_ALL

# En production
display_errors = Off
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT
log_errors = On
error_log = /var/log/php_errors.log
```

## Vérification de l'installation

Créez `test.php` à la racine:

```php
<?php
phpinfo();
?>
```

Accédez à `http://localhost/PHP-Lawyers-Management-System/test.php`

Vérifiez:
- ✅ Version PHP >= 7.4
- ✅ mysqli activé
- ✅ pdo_mysql activé
- ✅ Session support activé

**Supprimez test.php après vérification!**

## Prochaines étapes

1. ✅ Connexion: http://localhost/PHP-Lawyers-Management-System/login.php
2. ✅ Utilisez les identifiants par défaut (voir README.md)
3. ✅ Changez immédiatement les mots de passe
4. ✅ Configurez votre profil
5. ✅ Explorez l'application

## Support

Besoin d'aide? 
- 📖 Consultez le [README.md](README.md)
- 🐛 Signalez un bug: [Issues](https://github.com/votre-username/PHP-Lawyers-Management-System/issues)
- 💬 Questions: [Discussions](https://github.com/votre-username/PHP-Lawyers-Management-System/discussions)

---

Bonne installation! 🚀
