# Gestion des absences

Application web de suivi des absences des étudiants, développée avec Symfony 7.3.

## Fonctionnalités

- Gestion (ajout, consultation, modification, suppression) des étudiants, enseignants, classes, cours, séances et absences
- Marquage des absences et retards par séance, avec justification et motif
- Tableau de bord avec statistiques : absences par classe, répartition par statut, évolution mensuelle, étudiants les plus absents

## Technologies

- PHP 8.2+ / Symfony 7.3
- Doctrine ORM et migrations
- Twig
- MySQL

## Modèle de données

```mermaid
erDiagram
    CLASSE ||--o{ ETUDIANT : contient
    CLASSE ||--o{ COURS : suit
    ENSEIGNANT ||--o{ COURS : assure
    COURS ||--o{ SESSION_COURS : comprend
    SESSION_COURS ||--o{ ABSENCE : concerne
    ETUDIANT ||--o{ ABSENCE : cumule
```

## Installation

Prérequis : PHP 8.2+, Composer, MySQL.

```bash
git clone https://github.com/marmouraaa/gestion_absences.git
cd gestion_absences
composer install
```

Créez un fichier `.env.local` avec vos identifiants :

```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/gestion_absence_etudiant_db"
```

Créez la base puis lancez le serveur :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php -S localhost:8000 -t public
```

Ouvrez http://localhost:8000.

## Améliorations possibles

- Authentification et rôles (administrateur, enseignant)
- Tests automatisés
