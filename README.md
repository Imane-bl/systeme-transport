# 🚌 Application Web Full-Stack — Gestion de Base de Données Relationnelle

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=flat&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-12+-4169E1?style=flat&logo=postgresql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5%2FCSS3-Frontend-E34F26?style=flat&logo=html5&logoColor=white)
![Architecture](https://img.shields.io/badge/Architecture-MVC--like-00e676?style=flat)

> **Objectif technique** : Concevoir et développer une application web full-stack avec une base de données relationnelle PostgreSQL — modélisation, requêtes SQL avec jointures, architecture backend modulaire et interface CRUD complète.

---

##  Ce que j'ai construit

J'ai développé une application web de gestion d'un réseau de transport public (Bus, Tramway, Funiculaire) en partant de zéro : modélisation de la base de données, implémentation backend en PHP, et interface utilisateur responsive.

### Modélisation de la base de données
J'ai conçu un schéma relationnel normalisé avec **5 tables**, **clés étrangères** et une **table de jointure** (`g21_desservir`) pour gérer la relation many-to-many entre lignes et arrêts.

```sql
-- Relation many-to-many : une ligne dessert plusieurs arrêts
g21_ligne (id_ligne PK, nom_ligne, type_ligne, fréquence, capacite)
g21_arret (id_arret PK, nom_arret, adresse_arret, type_arret)
g21_desservir (id_ligne FK, id_arret FK, ordre)       ← table de jointure

-- Entités métier
g21_voyageur (id_voyageur PK, nom, prénom, email, id_ligne FK)
g21_ticket (id_ticket PK, type_ticket, prix_ticket, id_voyageur FK)
```

### Architecture backend modulaire
J'ai séparé les responsabilités en couches distinctes — chaque entité a son propre module :

| Couche | Rôle | Fichiers |
|---|---|---|
| **Fonctions métier** | Logique applicative & requêtes SQL | `fonctions_*.php` |
| **Contrôleurs** | Traitement des formulaires | `inserer_*.php` |
| **Vues** | Affichage avec jointures SQL | `Table_Affichage.php` |
| **Actions CRUD** | Consultation, modification, suppression | `consulter.php`, `modifier.php`, `supprimer.php` |

### Opérations SQL avancées
- Requêtes avec **jointures multi-tables** (lignes × arrêts × voyageurs)
- **Transactions** pour garantir l'intégrité des données
- Gestion des **contraintes d'intégrité référentielle** (FK, CASCADE)
- Encodage UTF-8 pour les données internationales

---

##  Schéma relationnel

```
g21_ligne ──────────────── g21_desservir ──────────────── g21_arret
    │  (1,N)                (id_ligne FK)                 (id_arret FK)
    │                       (id_arret FK)
    │                       (ordre)
    │
    └──────────── g21_voyageur ──────────── g21_ticket
                 (id_ligne FK)              (id_voyageur FK)
```

---

## Structure du projet

```
Projet_Web/
│
├── index.php                     # Point d'entrée — routage principal
├── table.php                     # Sélecteur de table
├── Table_Affichage.php           # Affichage centralisé avec jointures SQL
│
├── db_connection.php             # Connexion PostgreSQL (config locale)
├── db_connection.example.php     # Template de configuration
│
├── Fonctions métier/             # Logique SQL par entité
│   ├── fonctions_ligne.php
│   ├── fonctions_arret.php
│   ├── fonctions_voyageur.php
│   ├── fonctions_ticket.php
│   └── fonctions_desservir.php
│
├── Formulaires + Contrôleurs/    # Formulaires HTML + scripts PHP
│   ├── insertion_*.html
│   └── inserer_*.php
│
├── Actions CRUD/
│   ├── consulter.php
│   ├── modifier.php
│   └── supprimer.php
│
├── Scripts de test/              # Tests unitaires par entité
│   └── test_*.php
│
└── style.css                     # Interface responsive
```

---

##  Installation

**Prérequis** : PHP 8.0+, PostgreSQL 12+, extension `php-pgsql`

```bash
# 1. Cloner le repo
git clone https://github.com/Imane-bl/Projet_Web_Transport.git
cd Projet_Web_Transport

# 2. Configurer la connexion base de données
cp db_connection.example.php db_connection.php
```

Modifier `db_connection.php` :
```php
$db_host = 'localhost';
$db_name = 'votre_base';
$db_user = 'votre_utilisateur';
$db_pass = 'votre_mot_de_passe';
```

```bash
# 3. Lancer le serveur local
php -S localhost:8000

# 4. Ouvrir dans le navigateur
# http://localhost:8000
```

---

## 👩‍💻 Auteure

**Imene Bellaghma** 

[![LinkedIn](https://img.shields.io/badge/LinkedIn-Imene%20Bellaghma-0A66C2?style=flat&logo=linkedin)](https://linkedin.com/in/bellaghma-imene-74b081294)
