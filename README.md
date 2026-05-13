# 🏥 Medical Platform — Appointment Management System

Une application complète de gestion de cabinet médical développée avec **Laravel 13**, **Alpine.js**, **Axios**, **TailwindCSS**, **FullCalendar**, **ApexCharts**, et **SweetAlert2**.

Le système gère des rendez-vous médicaux en temps réel avec **workflow dynamique, disponibilité des médecins, notifications et emails asynchrones**.

---

# 🚀 1. LANCEMENT DU PROJET (OBLIGATOIRE POUR LE PROFESSEUR)

## ⚙️ Installation complète

```bash
# 1. Installer les dépendances PHP
composer install

# 2. Installer les dépendances frontend
npm install

# 3. Copier le fichier .env
cp .env.example .env

# 4. Générer la clé Laravel
php artisan key:generate

# 5. Configurer la base de données dans .env puis exécuter :
php artisan migrate:fresh --seed

# 6. Créer le lien storage (uploads fichiers médicaux)
php artisan storage:link

# 7. Compiler les assets frontend
npm run build

# 8. Lancer le serveur Laravel
php artisan serve

# 9. ⚠️ IMPORTANT : lancer le worker des emails
php artisan queue:work

⚠️⚠️⚠️⚠️⚠️⚠️⚠️⚠️⚠️⚠️ Le projet fonctionne sans queue worker, MAIS les emails ne seront pas envoyés.


👤 2. COMPTES DE DÉMONSTRATION (TESTS)
🔐 Comptes disponibles
Rôle	Email	Mot de passe
Patient	patient.demo.medical@gmail.com
	password
Médecin	doctor.demo.medical@gmail.com
	password

Ces comptes sont générés via les seeders et utilisés uniquement pour démonstration.

🧠 3. FONCTIONNALITÉS PRINCIPALES
🩺 Gestion des rendez-vous
Création de rendez-vous par patient
Validation / rejet par médecin
Annulation par patient ou médecin
Statuts dynamiques (pending, accepted, rejected, cancelled)
📅 Calendrier médecin
Interface FullCalendar
Visualisation des rendez-vous
Gestion des disponibilités hebdomadaires
Mise à jour en temps réel
🔔 Notifications
Notifications internes (cloche)
Emails automatiques pour chaque changement de statut
Système asynchrone via Laravel Queue
📄 Documents médicaux
Upload de fichiers (ordonnances, analyses)
Téléchargement sécurisé
📊 Dashboard
Statistiques dynamiques selon rôle
Graphiques (ApexCharts)
🔄 4. WORKFLOW COMPLET D’UN RENDEZ-VOUS (IMPORTANT)
👨‍⚕️ Étape 1 — Création par le patient

Le patient ouvre un modal de réservation :

Champs du formulaire :
Service médical
Médecin (liste dynamique)
Date du rendez-vous
Heure disponible
Motif
🔗 Logique dynamique (TRÈS IMPORTANT)
1. Sélection du service

➡️ Le système filtre automatiquement les médecins :

uniquement les médecins appartenant à ce service
uniquement les médecins disponibles ce jour-là
2. Sélection de la date

➡️ Appel API vers la disponibilité médecin :

vérifie les horaires du médecin (schedule page)
exclut les jours non disponibles
3. Sélection du médecin

➡️ Le système affiche uniquement :

médecins du service choisi
médecins disponibles à la date sélectionnée
4. Chargement des horaires

➡️ Le système affiche uniquement :

les créneaux libres (sans rendez-vous existants)
base sur FullCalendar + backend API
🧾 Étape 2 — Création du rendez-vous

Une fois validé :

statut = PENDING
notification envoyée au médecin
email envoyé via queue
👨‍⚕️ Étape 3 — Traitement par le médecin

Le médecin peut :

✔ accepter → ACCEPTED
❌ refuser → REJECTED

Chaque action :

met à jour le calendrier
déclenche notification
déclenche email
❌ Étape 4 — Annulation
patient ou médecin peut annuler
statut = CANCELLED
notification automatique envoyée
📧 5. SYSTÈME EMAILS & QUEUE
Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
⚠️ IMPORTANT
Tous les emails sont envoyés via queue Laravel
Nécessite :
php artisan queue:work

Sinon :

UI fonctionne normalement
emails NON envoyés
📅 6. SYSTÈME DE DISPONIBILITÉ (SCHEDULE MÉDECIN)

Chaque médecin possède :

jours de disponibilité
horaires définis
exceptions (jours sans travail)

Le calendrier :

affiche uniquement les créneaux valides
bloque automatiquement les heures déjà réservées
📁 7. ARCHITECTURE
app/
├── Http/Controllers/Api/
│   ├── AppointmentApiController.php
│   ├── DoctorApiController.php
│   ├── DashboardApiController.php
│   └── NotificationApiController.php
├── Models/
└── Notifications/

resources/views/
├── doctor/schedule.blade.php
├── appointments/index.blade.php
├── dashboard.blade.php

lang/
├── fr.json
├── en.json
└── ar.json
🛠️ 8. STACK TECHNIQUE
Laravel 13
PHP 8.3
MySQL
Alpine.js
Axios
TailwindCSS
FullCalendar
ApexCharts
SweetAlert2
Laravel Queue
DOMPDF
⚠️ 9. NOTES IMPORTANTES POUR LE PROFESSEUR
Toujours exécuter php artisan queue:work pour les emails
Les données sont générées via seeders
Le système est entièrement fonctionnel en SPA-like (sans framework frontend lourd)
Toutes les interactions sont dynamiques via Axios
✅ 10. OBJECTIF DU PROJET

Créer une plateforme médicale complète permettant :

gestion intelligente des rendez-vous
synchronisation médecin/patient
optimisation des disponibilités
communication automatique (notifications + emails)