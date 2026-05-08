# Application Cabinet Médical

Une application de gestion de cabinet médical développée avec Laravel 11, Breeze, Tailwind CSS et Alpine.js/Axios.

## Fonctionnalités Principales

- **Authentification & Rôles** : Système de login avec distinction entre les rôles `patient` et `medecin`.
- **Tableau de Bord** : Vue d'ensemble avec statistiques dynamiques adaptées au rôle de l'utilisateur.
- **Gestion des Rendez-vous (CRUD)** : Création et suppression de rendez-vous via des **modales** Tailwind (sans rechargement de page intempestif).
- **Recherche Asynchrone** : Filtrage en temps réel des rendez-vous avec `Axios`.
- **Système de Mailing** : Envoi automatique d'un email de confirmation lors de la création d'un rendez-vous.
- **API REST** : Points de terminaison JSON pour interagir avec les rendez-vous.
- **Internationalisation (i18n)** : Support complet du Français (par défaut) et de l'Anglais.

## Prérequis

- PHP 8.3
- MySQL 8.0
- Composer
- Node.js & NPM

## Installation

1. **Cloner le projet ou extraire l'archive**
   ```bash
   git clone <url-du-repo>
   cd medical_project_marwa
   ```

2. **Installer les dépendances PHP et Node**
   ```bash
   composer install
   npm install
   ```

3. **Configurer l'environnement**
   Copiez le fichier d'exemple `.env` et générez la clé de l'application :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurer la Base de Données**
   Ouvrez le fichier `.env` et configurez vos accès MySQL :
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nom_de_la_base
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *Astuce Mail* : Pour tester l'envoi d'emails en local, vous pouvez utiliser `MAIL_MAILER=log` ou configurer Mailtrap.

5. **Exécuter les Migrations et les Seeders**
   Le projet inclut un jeu de données de test (10 utilisateurs dont 2 médecins, 3 services et 20 rendez-vous).
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Compiler les assets front-end**
   ```bash
   npm run build
   # ou npm run dev pour le développement
   ```

7. **Lancer le serveur local**
   ```bash
   php artisan serve
   ```
   L'application sera accessible sur `http://localhost:8000`.

## Comptes de Test (Seeders)

- **Médecin Admin** : `admin@cabinet.com` / Mot de passe : `password`
- **Patient Test** : `patient@cabinet.com` / Mot de passe : `password`

## Documentation de l'API

L'application expose une API REST pour gérer les rendez-vous.

### 1. Lister les rendez-vous
**Endpoint** : `GET /api/appointments`
- Retourne la liste paginée de tous les rendez-vous au format JSON.

**Exemple de réponse** :
```json
{
  "appointments": [
    {
      "id": 1,
      "patient": "Patient Test",
      "medecin": "Dr. Admin",
      "service": "Cardiologie",
      "date_rdv": "12/05/2026 14:30",
      "statut": "en_attente",
      "statut_label": "En attente",
      "statut_color": "amber",
      "motif": "Douleurs thoraciques"
    }
  ],
  "total": 20
}
```

### 2. Créer un rendez-vous (Via API)
**Endpoint** : `POST /api/appointments`
- Cet endpoint nécessite que l'utilisateur soit authentifié (Session web ou token Sanctum selon la configuration).

**Paramètres (Body JSON)** :
```json
{
  "service_id": 1,
  "medecin_id": 2,
  "date_rdv": "2026-05-15T10:00",
  "motif": "Consultation de routine"
}
```

**Exemple de réponse (201 Created)** :
```json
{
  "message": "Le rendez-vous a été créé avec succès et un email de confirmation a été envoyé.",
  "appointment": { ... }
}
```

## À Propos de l'i18n
L'application supporte l'Anglais et le Français. Vous pouvez basculer la langue depuis l'en-tête de l'application (Header). Les fichiers de traduction se trouvent dans `lang/fr.json` et `lang/en.json`.
