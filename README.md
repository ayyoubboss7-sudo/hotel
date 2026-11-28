# 🏨 Grand Hôtel Lumière — Laravel Project

**Design:** Art Déco Noir & Or | **Framework:** Laravel 10+ | **PHP:** 8.1+

---

## ⚡ Installation rapide

### 1. Préparer le projet Laravel

```bash
composer create-project laravel/laravel hotel-lumiere
cd hotel-lumiere
```

### 2. Copier les fichiers du projet

Copiez tous les fichiers fournis dans votre installation Laravel :

```
app/Http/Controllers/          → Tous les controllers
app/Models/                    → Copier les classes de Models.php dans des fichiers séparés
resources/views/               → Toutes les vues Blade
public/css/                    → app.css + admin.css
public/js/                     → app.js
routes/web.php
database/seeders/DatabaseSeeder.php
```

### 3. Séparer les Models

Créez un fichier par modèle dans `app/Models/` :
- `TypeChambre.php`, `Utilisateur.php`, `Client.php`, `Employe.php`
- `Chambre.php`, `Equipement.php`, `Reservation.php`
- `ServicesExtras.php`, `ReservationExtras.php`, `Facture.php`
- `Restaurant.php`, `Cafe.php`, `CommandeRestaurant.php`, `CommandeCafe.php`

### 4. Configurer la base de données

```bash
# .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_management
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### 5. Créer la base de données et importer le schéma

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS hotel_management;"
mysql -u root -p hotel_management < hotel_schema.sql
```

### 6. Configurer l'authentification

Dans `config/auth.php`, modifier le guard par défaut :
```php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model'  => App\Models\Utilisateur::class,
    ],
],
```

### 7. Enregistrer le middleware Admin

Dans `app/Http/Kernel.php`, ajouter dans `$routeMiddleware` :
```php
'admin' => \App\Http\Middleware\AdminMiddleware::class,
```

### 8. Lancer les seeders

```bash
php artisan db:seed
```

### 9. Démarrer l'application

```bash
php artisan serve
```

Ouvrir : **http://localhost:8000**

---

## 🔑 Comptes par défaut

| Rôle          | Identifiant | Mot de passe |
|---------------|-------------|--------------|
| Admin         | `admin`     | `admin123`   |
| Réceptionniste| `reception` | `hotel2024`  |

---

## 📁 Structure des vues

```
resources/views/
├── layouts/
│   ├── app.blade.php          ← Layout principal (public)
│   └── admin.blade.php        ← Layout admin (sidebar)
├── home/
│   └── index.blade.php        ← Page d'accueil
├── rooms/
│   ├── index.blade.php        ← Liste des chambres
│   └── show.blade.php         ← Détail chambre
├── restaurant/
│   └── index.blade.php        ← Menu restaurant + café
├── reservations/
│   ├── create.blade.php       ← Formulaire réservation
│   └── index.blade.php        ← Mes réservations
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── dashboard.blade.php        ← Espace client
└── admin/
    ├── dashboard.blade.php    ← Tableau de bord admin
    ├── chambres/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── reservations/
    │   ├── index.blade.php
    │   └── show.blade.php
    └── clients/
        ├── index.blade.php
        └── show.blade.php
```

## 🎨 Design System

- **Palette:** Noir profond (#0d0c09) + Or (#c9a84c)
- **Typographie:** Cormorant Garamond (serif élégant) + Jost (sans-serif moderne)
- **Animations:** Fade-up au scroll, hover effects, particles hero
- **Texture:** Grain overlay pour profondeur photographique
- **Admin Panel:** Sidebar fixe avec navigation hiérarchique

---

## 📋 Fonctionnalités incluses

### 🌐 Site Public
- Page d'accueil avec hero animé, stats, chambres featured
- Catalogue de chambres avec filtres par type
- Détail chambre avec équipements
- Formulaire de réservation avec calcul en temps réel
- Menu restaurant par catégorie (Entrée/Plat/Dessert/Boisson)
- Café & Bar avec carte complète
- Connexion & inscription client

### 👤 Espace Client
- Dashboard avec historique des réservations
- Annulation de réservation
- Profil et points fidélité

### 🔧 Panel Admin
- Tableau de bord avec KPIs (chambres, réservations, revenus, clients)
- Gestion CRUD des chambres avec équipements
- Gestion des réservations (confirmer/annuler, génération facture auto)
- Répertoire clients avec historique
- Suivi des commandes restaurant en temps réel
- Gestion des employés

---

*Grand Hôtel Lumière — Système de gestion hôtelière*
