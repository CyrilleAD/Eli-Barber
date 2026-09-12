# Eli Barber — prise de rendez-vous en ligne

Application de réservation pour un salon de barbier, écrite avec Laravel 11. Le client
choisit un créneau et reçoit une confirmation ; le barbier gère ses disponibilités depuis
un espace privé, et chaque rendez-vous se répercute automatiquement dans son agenda Google.

## Ce que ça fait

**Côté client** — Il consulte les créneaux libres, réserve celui qui lui convient et
arrive sur une page de confirmation. Il reçoit ensuite un courriel et un SMS de rappel.

**Côté barbier** — Après connexion, il accède à un tableau de bord et gère ses
disponibilités : en ouvrir, en retirer, voir les rendez-vous pris. Chaque réservation
confirmée est poussée dans son Google Calendar, ce qui lui évite de tenir deux agendas.

## Comment c'est construit

La logique métier ne vit pas dans les contrôleurs mais dans quatre services dédiés :

| Service | Rôle |
|---|---|
| `AvailabilityService` | calcul des créneaux libres, détection des chevauchements |
| `NotificationService` | envoi et suivi des notifications |
| `TwilioService` | envoi des SMS |
| `GoogleCalendarService` | synchronisation avec l'agenda Google |

Les trois opérations lentes — l'envoi du courriel, l'envoi du SMS et la synchronisation
de l'agenda — sont des **jobs mis en file d'attente** (`SendAppointmentEmail`,
`SendAppointmentSMS`, `SyncGoogleCalendar`). Le client n'attend donc jamais qu'un
service externe réponde : sa confirmation s'affiche immédiatement, le reste part en
arrière-plan. Si Twilio ou Google est indisponible, la réservation aboutit quand même
et le job est réessayé.

Quatre modèles Eloquent structurent les données : `User`, `Availability`, `Appointment`
et `Notification`, avec sept migrations.

## Pile technique

PHP 8.2, Laravel 11.31, Laravel Breeze pour l'authentification, SDK Twilio pour les SMS,
Google API Client pour l'agenda, Blade pour les vues.

## Installation

```bash
git clone https://github.com/CyrilleAD/Eli-Barber.git
cd Eli-Barber
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Pour que les notifications partent, il faut renseigner dans `.env` les identifiants
Twilio et les identifiants OAuth Google, puis lancer un worker :

```bash
php artisan queue:work
```

## Organisation du code

```
app/
├── Http/Controllers/   appointments, espace barbier, authentification
├── Models/             User, Availability, Appointment, Notification
├── Services/           la logique métier
└── Jobs/               les traitements asynchrones
database/migrations/    7 migrations
resources/views/        appointments, admin, auth, emails, layouts
```
