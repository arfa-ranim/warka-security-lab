# Warka — Mini-projet de Sécurité Web

Warka est une application citoyenne fictive (gestion de documents administratifs) développée
en deux versions pour un projet de sécurité informatique :

- **Version vulnérable** : contient volontairement des failles courantes du Top 10 OWASP.
- **Version sécurisée** : corrige chaque faille avec les bonnes pratiques associées.

## Failles démontrées et corrigées

- Injection SQL (contournement d'authentification, injection numérique, UNION, requête empilée, injection aveugle)
- XSS stocké (Cross-Site Scripting)
- Mots de passe en clair → hachage avec `password_hash()`
- Sessions faibles → `session_regenerate_id()`, déconnexion sécurisée
- Absence de journalisation → logs des tentatives de connexion
- Contrôle d'accès défaillant (élévation de privilèges non vérifiée)

## Outils utilisés

- PHP 8.2 (PDO)
- MySQL / MariaDB (via XAMPP)
- HTML / CSS
- phpMyAdmin

## Structure du projet

```
sql_lab/
├── index.php
├── db.php
├── style.css
├── schema.sql
├── vulnerable/
└── secure/
```

## Avertissement

Ce projet est à but pédagogique uniquement. Les failles présentes dans la version
vulnérable ne doivent jamais être reproduites dans une application réelle.