# Contributing to PHP Lawyers Management System

Merci de votre intérêt pour contribuer au projet! 🎉

## 📋 Table des matières

- [Code de conduite](#code-de-conduite)
- [Comment contribuer](#comment-contribuer)
- [Standards de code](#standards-de-code)
- [Processus de Pull Request](#processus-de-pull-request)
- [Signaler des bugs](#signaler-des-bugs)
- [Suggérer des améliorations](#suggérer-des-améliorations)

## Code de conduite

Ce projet adhère à un code de conduite. En participant, vous devez respecter ce code. Soyez respectueux et constructif dans toutes vos interactions.

## Comment contribuer

### Prérequis

1. Avoir un compte GitHub
2. Connaissances de base en:
   - PHP
   - MySQL
   - HTML/CSS
   - JavaScript
   - Git

### Premiers pas

1. **Fork** le dépôt
2. **Clone** votre fork
   ```bash
   git clone https://github.com/votre-username/PHP-Lawyers-Management-System.git
   ```
3. **Créez une branche** pour votre fonctionnalité
   ```bash
   git checkout -b feature/ma-nouvelle-fonctionnalite
   ```
4. **Configurez** l'environnement de développement (voir README.md)

## Standards de code

### PHP

- Suivez les standards **PSR-12** pour le style de code
- Utilisez des noms de variables et fonctions **descriptifs**
- **Commentez** le code complexe
- Utilisez **prepared statements** pour les requêtes SQL
- Gérez les **erreurs** correctement

Exemple:
```php
<?php
// Bon
function getUserById($userId) {
    $con = connect();
    $stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Mauvais
function get($id) {
    $con = connect();
    $result = mysqli_query($con, "SELECT * FROM users WHERE id = $id");
    return mysqli_fetch_assoc($result);
}
?>
```

### SQL

- Utilisez des **noms de colonnes clairs**
- **Indexez** les colonnes fréquemment recherchées
- Documentez les **relations** entre tables
- Utilisez des **contraintes** appropriées

### HTML/CSS

- **Indentation** cohérente (2 ou 4 espaces)
- Classes CSS **descriptives**
- Code HTML **sémantique**
- **Responsive design** pour mobile

### JavaScript

- Utilisez **const** et **let**, pas **var**
- Noms de variables en **camelCase**
- **Commentaires** pour logique complexe
- Gestion des **erreurs async/await**

## Processus de Pull Request

### Avant de soumettre

1. ✅ Testez votre code localement
2. ✅ Vérifiez qu'il n'y a pas d'erreurs PHP
3. ✅ Testez sur différents navigateurs
4. ✅ Mettez à jour la documentation si nécessaire
5. ✅ Assurez-vous que le code suit les standards

### Soumettre une PR

1. **Push** votre branche
   ```bash
   git push origin feature/ma-nouvelle-fonctionnalite
   ```

2. Ouvrez une **Pull Request** sur GitHub

3. Remplissez le template de PR:
   ```markdown
   ## Description
   [Décrivez vos changements]

   ## Type de changement
   - [ ] Bug fix
   - [ ] Nouvelle fonctionnalité
   - [ ] Breaking change
   - [ ] Documentation

   ## Tests effectués
   - [ ] Test sur Chrome
   - [ ] Test sur Firefox
   - [ ] Test sur mobile
   - [ ] Test avec données réelles

   ## Checklist
   - [ ] Mon code suit les standards du projet
   - [ ] J'ai commenté les parties complexes
   - [ ] J'ai mis à jour la documentation
   - [ ] Mes changements ne génèrent pas de warnings
   ```

4. Attendez la **review** et répondez aux commentaires

### Après la soumission

- Répondez aux commentaires dans les 48h
- Effectuez les modifications demandées
- Soyez patient et ouvert aux suggestions

## Signaler des bugs

### Avant de signaler

1. Vérifiez que le bug n'a pas déjà été signalé
2. Vérifiez que vous utilisez la dernière version
3. Collectez les informations pertinentes

### Template de bug report

```markdown
**Description du bug**
Description claire et concise du problème

**Comment reproduire**
1. Allez à '...'
2. Cliquez sur '....'
3. Scrollez jusqu'à '....'
4. Le bug apparaît

**Comportement attendu**
Ce qui devrait se passer normalement

**Captures d'écran**
Si applicable, ajoutez des captures d'écran

**Environnement**
- OS: [ex: Windows 10]
- Navigateur: [ex: Chrome 120]
- Version PHP: [ex: 7.4]
- Version MySQL: [ex: 5.7]

**Informations additionnelles**
Tout autre contexte utile
```

## Suggérer des améliorations

### Template de feature request

```markdown
**Problème résolu**
Décrivez le problème que cette fonctionnalité résoudrait

**Solution proposée**
Comment vous imaginez cette fonctionnalité

**Alternatives considérées**
Autres solutions envisagées

**Contexte additionnel**
Captures d'écran, exemples, etc.
```

## Types de contributions

### 🐛 Corrections de bugs
Toujours les bienvenues! Même les petits fixes.

### ✨ Nouvelles fonctionnalités
Ouvrez d'abord une issue pour discussion avant de coder.

### 📝 Documentation
Améliorations du README, commentaires, guides.

### 🎨 Interface utilisateur
Améliorations design, UX, accessibilité.

### ⚡ Performance
Optimisations, réduction des requêtes, cache.

### 🔒 Sécurité
Toujours prioritaires! Contactez en privé si critique.

### 🌍 Traductions
Support multilingue apprécié.

## Questions?

- Ouvrez une **issue** avec le tag `question`
- Contactez les mainteneurs
- Consultez la documentation existante

## Remerciements

Merci à tous les contributeurs qui rendent ce projet meilleur! 🙏

---

**Note**: En contribuant à ce projet, vous acceptez que vos contributions soient sous licence MIT.
