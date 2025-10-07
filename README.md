# 1. Système de Gestion de Transport LIA

Projet de gestion d'un système de transport public (Bus, Tramway, Funiculaire) développé avec PHP et PostgreSQL.

---

## 2. Fonctionnalités

Le système permet de gérer :

1. Lignes de transport (Bus, Tramway, Funiculaire)
2. Arrêts avec leurs adresses et types
3. Voyageurs inscrits dans le système
4. Tickets de transport
5. Relations Ligne-Arrêt (desservir)

### 2.1 Actions disponibles

Pour chaque entité, vous pouvez :

1. Ajouter de nouveaux enregistrements
2. Consulter la liste complète
3. Voir les détails d'un élément
4. Modifier les informations
5. Supprimer des enregistrements

---

## 3. Technologies utilisées

1. Backend : PHP 8.4
2. Base de données : PostgreSQL
3. Frontend : HTML5, CSS3
4. Design : Interface responsive avec dégradés modernes

---

## 4. Installation

### 4.1 Prérequis

1. PHP 8.0 ou supérieur
2. PostgreSQL 12 ou supérieur
3. Extension PHP PostgreSQL (`php-pgsql`)

### 4.2 Instructions

1. Cloner le repository
```bash
git clone https://github.com/votre-username/systeme-transport.git
cd systeme-transport
```

2. Configurer la base de données : créer votre base PostgreSQL et les tables nécessaires.

3. Configurer la connexion
```bash
cp db_connection.example.php db_connection.php
nano db_connection.php
```
Modifier les paramètres :
```php
$db_host = 'localhost';
$db_name = 'votre_base';
$db_user = 'votre_utilisateur';
$db_pass = 'votre_mot_de_passe';
```

4. Lancer le serveur
```bash
php -S localhost:8000
```

5. Accéder à l'application : `http://localhost:8000`

---

## 5. Structure du projet

```
Projet_Web_les_Fichies/
├── index.php
├── table.php
├── db_connection.php
├── db_connection.example.php
├── style.css
│
├── Table_Affichage.php
│
├── Formulaires HTML
│   ├── insertion_ligne.html
│   ├── insertion_arret.html
│   ├── insertion_voyageur.html
│   ├── insertion_ticket.html
│   └── insertion_desservir.html
│
├── Scripts PHP
│   ├── inserer_ligne.php
│   ├── inserer_arret.php
│   ├── inserer_voyageur.php
│   ├── inserer_ticket.php
│   └── inserer_desservir.php
│
├── Fonctions métier
│   ├── fonctions_ligne.php
│   ├── fonctions_arret.php
│   ├── fonctions_voyageur.php
│   ├── fonctions_ticket.php
│   └── fonctions_desservir.php
│
├── Scripts de test
│   ├── test_ligne.php
│   ├── test_arret.php
│   ├── test_voyageur.php
│   ├── test_ticket.php
│   └── test_desservir.php
│
└── Actions CRUD
    ├── consulter.php
    ├── modifier.php
    └── supprimer.php
```

---

## 6. Schéma de la base de données

### 6.1 Table g21_ligne

1. id_ligne (PK)
2. nom_ligne
3. type_ligne (Bus/Tramway/Funiculaire)
4. fréquence
5. heure_début
6. heure_fin
7. capacite

### 6.2 Table g21_arret

1. id_arret (PK)
2. nom_arret
3. adresse_arret
4. type_arret

### 6.3 Table g21_voyageur

1. id_voyageur (PK)
2. nom
3. prénom
4. téléphone
5. email
6. id_ligne (FK)

### 6.4 Table g21_ticket

1. id_ticket (PK)
2. type_ticket
3. prix_ticket
4. id_voyageur (FK)

### 6.5 Table g21_desservir

1. id_ligne (FK)
2. id_arret (FK)
3. ordre

---

## 7. Utilisation

1. Sélectionner la table à consulter depuis la page d'accueil.
2. Visualiser tous les enregistrements.
3. Effectuer les actions CRUD :
   1. Voir les détails
   2. Modifier
   3. Supprimer
4. Ajouter un nouvel enregistrement via le bouton "Ajouter".

---

## 8. Configuration avancée

1. Variables de session :
```php
$_SESSION['table'] = 'g21_ligne';
```
2. Encodage UTF-8 pour les caractères accentués.

---

## 9. Notes de développement

1. Fonctions métier séparées (`fonctions_*.php`)
2. Chaque entité possède son propre formulaire HTML et script PHP
3. `Table_Affichage.php` centralise l'affichage avec jointures SQL

