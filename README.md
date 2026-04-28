# CabinetCare

CabinetCare est une application web Laravel 13 de gestion de rendez-vous pour cabinet medical, basee sur un workflow simple par roles :

- `admin` gere les utilisateurs
- `doctor` gere les rendez-vous qui lui sont assignes
- `patient` cree des demandes de rendez-vous et suit uniquement ses propres enregistrements

Le projet utilise Blade, Tailwind CSS, la recherche en direct avec Axios, la localisation en francais et en anglais, des seeders de demonstration, une API REST et un systeme d'e-mails de confirmation.

## Vue d'ensemble

CabinetCare a ete concu autour d'un workflow medical clair et direct :

- Les patients creent un nouveau rendez-vous en choisissant un medecin, un service et une date/heure future
- Les medecins voient uniquement les rendez-vous qui leur sont assignes
- Les medecins peuvent confirmer, modifier, annuler ou supprimer leurs propres rendez-vous
- Les patients voient uniquement leurs propres rendez-vous
- Les administrateurs restent concentres sur la gestion des utilisateurs

L'interface authentifiee utilise un layout partage avec header, sidebar et footer, et le dashboard a ete volontairement simplifie pour garder une experience claire.

## Fonctionnalites

- Authentification avec connexion, inscription et deconnexion
- Gestion par roles `admin`, `doctor` et `patient`
- Landing page publique et dashboard authentifie
- Gestion des utilisateurs pour l'administrateur
- CRUD complet des rendez-vous avec restrictions selon le role
- Modales de confirmation pour annulation et suppression
- Modale de creation rapide de rendez-vous pour les patients
- Recherche des rendez-vous en temps reel avec Axios
- Localisation francais/anglais avec langue persistante dans la session
- E-mail de confirmation quand un rendez-vous passe a l'etat `confirmed`
- Factories et seeders pour les donnees de demonstration
- Endpoints API REST dans `routes/api.php`
- Layout responsive pleine largeur avec composants Blade partages

## Workflow Actuel

### Admin

- Peut acceder au dashboard
- Peut gerer les utilisateurs
- Ne peut pas gerer les rendez-vous

### Doctor

- Peut acceder au dashboard
- Peut gerer uniquement les rendez-vous qui lui sont assignes
- Peut modifier le statut des rendez-vous depuis le dashboard et les pages rendez-vous
- Envoie l'e-mail de confirmation au patient quand il passe un rendez-vous a l'etat `confirmed`

### Patient

- Peut s'inscrire et se connecter
- Peut creer un nouveau rendez-vous avec :
  - medecin
  - service
  - date/heure
- Peut voir uniquement ses propres rendez-vous
- Ne peut pas modifier les statuts ni acceder aux donnees des autres utilisateurs

## Regles des Rendez-vous

- La date/heure du rendez-vous doit etre apres aujourd'hui
- Les rendez-vous crees par un patient commencent avec le statut `scheduled`
- Un e-mail de confirmation est envoye uniquement quand un medecin confirme le rendez-vous
- Reconfirmer un rendez-vous deja confirme ne renvoie pas un second e-mail

## Stack Technique

- PHP `^8.3`
- Laravel `^13.0`
- Blade
- Tailwind CSS `^4`
- Vite
- Axios
- Migrations compatibles MySQL

## Prerequis

Avant de lancer le projet en local, assurez-vous d'avoir :

- PHP `8.3+`
- Composer
- Node.js et npm
- MySQL ou une autre base de donnees compatible Laravel

## Installation

### 1. Cloner le projet

```bash
git clone <url-du-repo>
cd <nom-du-dossier>
```

### 2. Installer les dependances PHP

```bash
composer install
```

### 3. Installer les dependances frontend

```bash
npm install
```

### 4. Creer le fichier d'environnement

```bash
cp .env.example .env
```

### 5. Generer la cle de l'application

```bash
php artisan key:generate
```

### 6. Configurer la base de donnees

Mettez a jour les valeurs de base de donnees dans `.env`.

Exemple de configuration MySQL :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<nom de la base de donnees>
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Lancer les migrations et les seeders

```bash
php artisan migrate --seed
```

### 8. Demarrer l'application

Serveur de developpement :

```bash
php artisan serve
```

Si vous voulez activer le watcher frontend pendant le developpement :

```bash
npm run dev
```

Pour un build frontend de type production :

```bash
npm run build
```

L'application sera en general disponible sur :

```text
http://127.0.0.1:8000
```

## Comptes de Demonstration

Apres `php artisan migrate --seed`, les comptes suivants sont disponibles :

- Admin : `admin@cabinet.test` / `password`
- Doctor : `doctor1@cabinet.test` / `password`
- Doctor : `doctor2@cabinet.test` / `password`
- Doctor : `doctor3@cabinet.test` / `password`
- Patient : `patient1@cabinet.test` / `password`
- Patient : `patient2@cabinet.test` / `password`

Les seeders generent aussi des patients supplementaires et au moins 20 rendez-vous.

## Donnees Seedees

Le projet seed :

- utilisateurs
- services
- rendez-vous

Services par defaut :

- `General Consultation`
- `Follow-up Visit`
- `Pediatrics Consultation`
- `Cardiology Review`

## Localisation

L'interface supporte :

- anglais
- francais

Le choix de langue est conserve dans la session avant connexion, apres connexion et apres deconnexion.




## API REST

Les routes API sont definies dans `routes/api.php`.

### `GET /api/appointments`

Retourne la liste des rendez-vous en JSON avec les relations patient, doctor et service.

Exemple de reponse :

```json
{
  "data": [
    {
      "id": 1,
      "patient_id": 5,
      "doctor_id": 2,
      "service_id": 1,
      "scheduled_at": "2026-05-01T10:00:00.000000Z",
      "status": "confirmed",
      "patient": {
        "id": 5,
        "name": "Alice Martin"
      },
      "doctor": {
        "id": 2,
        "name": "Dr. Sofia Bennett"
      },
      "service": {
        "id": 1,
        "name": "General Consultation"
      }
    }
  ]
}
```

### `POST /api/appointments`

Cree un nouveau rendez-vous a partir d'un payload JSON.

Payload attendu :

```json
{
  "patient_id": 5,
  "doctor_id": 2,
  "service_id": 1,
  "scheduled_at": "2026-05-01 10:00:00",
  "status": "confirmed"
}
```

Exemple de reponse de succes :

```json
{
  "message": "Appointment created successfully.",
  "data": {
    "id": 21,
    "patient_id": 5,
    "doctor_id": 2,
    "service_id": 1,
    "scheduled_at": "2026-05-01T10:00:00.000000Z",
    "status": "confirmed"
  }
}
```

Les erreurs de validation retournent une reponse Laravel standard en `422`.

Note :

- Le code contient deja l'endpoint d'integration et les reponses JSON
- Si vous comptez exposer cette route publiquement, revoyez l'autorisation et les regles metier finales selon votre contexte de deploiement

## Tests

Lancez la suite de tests avec :

```bash
php artisan test
```

La couverture actuelle inclut :

- acces a l'authentification
- visibilite selon les roles
- workflow de creation de rendez-vous par le patient
- workflow de confirmation par le medecin
- absence de double envoi de l'e-mail de confirmation
- validation de date future pour les rendez-vous

## Commandes Utiles

```bash
composer install
npm install
php artisan key:generate
php artisan migrate --seed
php artisan serve
npm run dev
npm run build
php artisan test
php artisan optimize:clear
```

## Structure du Projet

Repertoires importants :

- `app/Http/Controllers` - controllers web et API
- `app/Http/Requests` - regles de validation
- `app/Mail` - classes d'e-mails
- `app/Models` - modeles Eloquent
- `database/factories` - factories
- `database/seeders` - seeders
- `resources/views` - vues Blade et composants
- `lang` - traductions francais et anglais
- `routes/web.php` - routes web
- `routes/api.php` - routes API