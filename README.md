````md
# 🏥 Medical Platform — Appointment Management System

Une application web complète de gestion de cabinet médical développée avec **Laravel 13**, **PHP 8.3**, **MySQL**, **TailwindCSS**, **Alpine.js**, **Axios**, **ApexCharts**, **FullCalendar**, **SweetAlert2** et **Laravel Queue System**.

Le système permet une gestion complète et moderne des rendez-vous médicaux entre patients et médecins, avec une architecture orientée API, des interactions temps réel, un calendrier médical dynamique, un système de notifications (in-app + email), ainsi qu’une génération de documents PDF.

---

# 🚀 GUIDE D’INSTALLATION & LANCEMENT (IMPORTANT POUR LE PROFESSEUR)

## ⚙️ 1. Installation des dépendances backend
```bash
composer install
````

---

## ⚙️ 2. Configuration environnement

```bash
cp .env.example .env
php artisan key:generate
```

Configurer ensuite la base de données dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=medical_app
DB_USERNAME=root
DB_PASSWORD=
```

---

## 🗄️ 3. Initialisation base de données (OBLIGATOIRE)

```bash
php artisan migrate:fresh --seed
```

✔ Génère automatiquement :

* utilisateurs (patients + médecins)
* rendez-vous de test
* services médicaux
* disponibilités médecins
* données dashboard

---

## 📦 4. Stockage fichiers

```bash
php artisan storage:link
```

---

## ⚡ 5. Frontend assets

```bash
npm install
npm run build
```

(Mode dev : `npm run dev`)

---

## 🌐 6. Lancement serveur Laravel

```bash
php artisan serve
```

URL :

```
http://127.0.0.1:8000
```

---

## 📧 7. SYSTÈME EMAIL (CRITIQUE)

```bash
php artisan queue:work
```

⚠️ IMPORTANT :

* Cette commande doit rester ouverte pendant les tests
* Les emails sont envoyés via Laravel Queue (asynchrone)
* Sans elle : notifications email NON envoyées
* L’application reste fonctionnelle (notifications in-app actives)

---

# 👤 COMPTES DE DÉMO (SEEDERS)

| Rôle    | Email                                                                   | Mot de passe |
| ------- | ----------------------------------------------------------------------- | ------------ |
| Patient | [patient.demo.medical@gmail.com](mailto:patient.demo.medical@gmail.com) | password     |
| Médecin | [doctor.demo.medical@gmail.com](mailto:doctor.demo.medical@gmail.com)   | password     |

---

# ⚠️ NOTES IMPORTANTES POUR LE PROFESSEUR

* Le projet doit être initialisé avec `migrate:fresh --seed`
* Les emails peuvent être testés en mode log (`MAIL_MAILER=log`)
* Le système repose sur Laravel Queue pour les notifications email
* Le frontend est hybride (Blade + Alpine.js + Axios)
* Aucun framework SPA (React/Vue) n’est utilisé

---

# 🏥 FONCTIONNALITÉS PRINCIPALES

## 📅 Gestion des rendez-vous

* Création de rendez-vous par les patients
* Choix médecin + service + créneau horaire
* Statuts :

  * PENDING 🟡
  * ACCEPTED 🟢
  * REJECTED 🔴
  * CANCELLED ⚫
* Mise à jour instantanée via Axios (sans reload)

---

## 👨‍⚕️ Interface médecin

* Dashboard médecin
* Gestion des rendez-vous
* Acceptation / rejet en 1 clic
* Gestion des disponibilités

---

## 📅 Planning médical (FullCalendar)

* Calendrier interactif
* Vue des rendez-vous confirmés
* Gestion des disponibilités hebdomadaires
* Synchronisation API temps réel

---

## 📊 Dashboard analytics

* KPI dynamiques par rôle
* Graphiques ApexCharts
* Statistiques des 7 derniers jours
* Données chargées via API Laravel

---

## 🔔 Système de notifications

* Notifications internes (cloche UI)
* Notifications email (queue Laravel)
* Historique :

  * création
  * acceptation
  * rejet
  * annulation

---

## 📄 Génération PDF

* Téléchargement de confirmation rendez-vous
* Accessible uniquement pour rendez-vous ACCEPTÉS
* Généré via DOMPDF

---

## 📁 Upload documents médicaux

* Upload de fichiers médicaux
* Stockage sécurisé Laravel Storage
* Accès utilisateur protégé

---

## 🌍 INTERNATIONALISATION (i18n)

* Français 🇫🇷 (par défaut)
* Anglais 🇬🇧
* Arabe 🇸🇦 (RTL)
* Switch dynamique via interface

---

# ⚡ WORKFLOW RENDEZ-VOUS

```
Patient crée rendez-vous
        ↓
PENDING 🟡
        ↓
Médecin décide :
   ├── ACCEPTED 🟢 → email + notification
   └── REJECTED 🔴 → email + notification
        ↓
CANCELLED ⚫ (optionnel)
```

---

# 📡 API ENDPOINTS

## GET rendez-vous

```
GET /api/appointments
```

## POST rendez-vous

```
POST /api/appointments
```

### Exemple JSON

```json
{
  "service_id": 1,
  "medecin_id": 2,
  "date_rdv": "2026-05-15T10:00",
  "motif": "Consultation générale"
}
```

---

# 🛠️ STACK TECHNIQUE

* Laravel 13 (Backend MVC)
* Blade (templating)
* Alpine.js (réactivité UI)
* Axios (AJAX requests)
* TailwindCSS (UI)
* FullCalendar (planning)
* ApexCharts (dashboard)
* Laravel Queue (emails async)
* DOMPDF (PDF generation)
* MySQL (database)

---

# ⚙️ ARCHITECTURE

* Architecture MVC Laravel
* API REST interne
* Frontend hybride Blade + Alpine
* SPA-like interactions sans framework lourd
* Communication AJAX via Axios
* Système de queue pour tâches asynchrones

---

# 📁 STRUCTURE DU PROJET

```
app/
 ├── Http/
 │   ├── Controllers/
 │   │   ├── Api/
 │   │   ├── AppointmentController.php
 │   │   ├── DashboardController.php
 ├── Models/
 ├── Notifications/

resources/
 ├── views/
 │   ├── dashboard.blade.php
 │   ├── appointments/
 │   ├── doctor/schedule.blade.php

lang/
 ├── fr.json
 ├── en.json
 ├── ar.json

routes/
 ├── web.php
 ├── api.php
 ├── auth.php
```

---

# 🧪 SCÉNARIOS DE TEST

1. Connexion patient / médecin
2. Création rendez-vous
3. Acceptation / rejet médecin
4. Notifications in-app + email
5. Calendrier médecin
6. Génération PDF
7. Upload documents

---

# 📌 CONCLUSION

Ce projet est une plateforme complète de gestion de cabinet médical incluant :

* gestion avancée des rendez-vous
* communication temps réel
* notifications email asynchrones
* calendrier médical interactif
* dashboard analytique
* API REST
* architecture Laravel moderne et scalable

---

