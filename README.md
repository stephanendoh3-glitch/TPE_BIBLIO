# Bibliothèque - V1 Laravel

Application web de gestion de bibliothèque (admin, bibliothécaire, étudiant).
Elle contient aussi l'API REST utilisée par l'application mobile V2.

## Prérequis

- PHP 8.2 ou plus : `php -v`
- Composer : `composer -V`
- MySQL (XAMPP/Laragon) ou SQLite

## 1. Cloner le projet

```bash
git clone https://github.com/stephanendoh3-glitch/TPE_BIBLIO.git
cd TPE_BIBLIO
composer install
## 2. Créer le fichier .env
# Windows
copy .env.example .env

# Linux / macOS
cp .env.example .env
php artisan key:generate
Si erreur `bootstrap/cache must be present`, créer les dossiers manquants :
mkdir bootstrap\cache -Force
mkdir storage\framework\cache -Force
mkdir storage\framework\sessions -Force
mkdir storage\framework\views -Force
mkdir storage\logs -Force
## 3. Créer la base de données

Choisir une seule option.

### Option A : MySQL (XAMPP / Laragon)

Démarrer Apache et MySQL dans XAMPP, ouvrir phpMyAdmin, onglet SQL, exécuter :
CREATE DATABASE bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
Puis dans le fichier `.env` :
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bibliotheque
DB_USERNAME=root
DB_PASSWORD=
### Option B : SQLite (plus simple, pas de serveur)

Dans le fichier `.env` :
DB_CONNECTION=sqlite
Commenter les lignes `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` avec un `#` devant.

Créer le fichier vide `database/database.sqlite` :
# Linux / macOS
touch database/database.sqlite

# Windows PowerShell
New-Item database\database.sqlite -ItemType File -Force
## 4. Créer les tables et les données de test

À lancer seulement après l'étape 3, sinon erreur `Unknown database`.
php artisan migrate --seed
## 5. Lancer l'application
php artisan serve
Ouvrir http://127.0.0.1:8000

Comptes de test, mot de passe `1234` pour tous :
Email | Rôle
admin@biblio.com | Admin
fatou@biblio.com | Bibliothécaire
awa@test.com | Étudiante
Tester l'API : http://127.0.0.1:8000/api/ping
