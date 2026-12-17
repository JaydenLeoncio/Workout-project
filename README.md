# FitPlanner (Workout Planner)

Een persoonlijke workout-app gebouwd met **Laravel**. Maak een account aan en bewaar al je workoutplannen, trainingen in de agenda en maaltijden op één plek.

## User stories

> Als gebruiker wil ik zelf een workoutplan kunnen samenstellen, zodat ik mijn trainingen kan afstemmen op mijn persoonlijke doelen.

> Als nieuwe gebruiker, wil ik een account kunnen aanmaken, zodat ik mijn persoonlijke workouts, agenda en maaltijden kan opslaan.

## Functionaliteit

- **Account aanmaken, inloggen en uitloggen** met gevalideerde registratie en gehashte wachtwoorden.
- **Adminrol** met een beveiligd beheeroverzicht van alle accounts en hun opgeslagen data.
- **Persoonlijke homescreen** met alleen jouw plannen en statistieken (aantal plannen, oefeningen, gemiddelde trainingsdagen, huidige focus).
- **Workoutplannen beheren** met naam, doel, niveau, dagen per week, duur en notities.
- **Oefeningen toevoegen** per plan (oefening, dag, sets, reps, rusttijd). Meerdere oefeningen per plan mogelijk.
- **Agenda beheren** met geplande trainingen, datum/tijd, duur, notities en een optionele koppeling naar een eigen workoutplan.
- **Maaltijden beheren** met type, datum, calories, eiwitten, koolhydraten, vetten en notities.
- **Eigenaarschap**: alle workoutplannen, afspraken en maaltijden zijn gekoppeld aan de ingelogde gebruiker; andermans gegevens zijn niet zichtbaar of aanpasbaar.
- Validatie op invoer (o.a. minimaal 1 oefening per plan).
- Responsive, donkere UI met Tailwind CSS.

## Tech stack

- PHP 8.5
- Laravel 13
- SQLite (standaard)
- Tailwind CSS v4 (via Vite, met CDN-fallback)
- PHPUnit voor feature tests

## Projectstructuur (belangrijkste bestanden)

- `routes/web.php` — routes voor home, auth, workoutplannen, agenda en maaltijden
- `app/Http/Controllers/Auth/` — registratie en sessie (login/logout)
- `app/Http/Controllers/WorkoutPlanController.php` — CRUD workoutplannen
- `app/Http/Controllers/AgendaEventController.php` — CRUD agenda
- `app/Http/Controllers/MealController.php` — CRUD maaltijden
- `app/Http/Controllers/AdminController.php` — beheeroverzicht
- `app/Http/Middleware/EnsureUserIsAdmin.php` — beveiliging adminroutes
- `app/Http/Requests/` — validatie voor alle formulieren
- `app/Models/User.php` — gebruiker met relaties naar plannen, agenda en maaltijden
- `app/Models/WorkoutPlan.php`, `AgendaEvent.php`, `Meal.php` — modellen met `ownedBy` scope
- `database/migrations/` — tabellen voor users, workoutplannen, oefeningen, agenda en maaltijden
- `resources/views/components/layout.blade.php` — gedeelde layout met navigatie
- `resources/views/` — views voor auth, workouts, agenda en maaltijden
- `tests/Feature/` — feature tests voor auth, eigenaarschap en CRUD

## Installatie & lokaal draaien

Vereisten: PHP 8.2+ en Composer. Node.js is alleen nodig als je de frontend assets wilt (her)bouwen.

1. Installeer PHP dependencies:
   ```bash
   composer install
   ```
2. Maak een environment bestand en genereer een app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Maak de SQLite database aan en voer migraties uit:
   ```bash
   # Linux/macOS
   touch database/database.sqlite
   # Windows PowerShell
   # New-Item -ItemType File -Path database/database.sqlite -Force

   php artisan migrate
   ```
4. Start de applicatie:
   ```bash
   php artisan serve
   ```
5. Open de app in je browser:
   - http://127.0.0.1:8000
6. Klik op **Account aanmaken** om je persoonlijke FitPlanner te gebruiken.

### Adminaccount

Na `php artisan migrate` maak je het adminaccount aan met:

```bash
php artisan db:seed --class=AdminUserSeeder
```

Login:

- E-mail: `admin@fitplanner.nl`
- Wachtwoord: `FitPlanner2026!`

Het beheeroverzicht is bereikbaar via `/admin` en alleen zichtbaar voor accounts met `is_admin = true`.

### Frontend assets (optioneel)
Zonder gebouwde assets gebruikt de layout automatisch de Tailwind CDN. Wil je lokaal bouwen:

```bash
npm install
npm run build
# of tijdens development:
npm run dev
```

## Tests draaien

```bash
php artisan test --compact
```

## Opmerkingen

- De app gebruikt standaard SQLite (zie `.env.example`).
- Workoutplannen worden opgeslagen met bijbehorende oefeningen (1-op-veel relatie).
- Agenda-items en maaltijden worden via `user_id` aan een account gekoppeld en met `cascadeOnDelete` verwijderd als een account wordt verwijderd.
- De `.gitignore` is aanwezig en sluit o.a. `.env`, `vendor/`, `node_modules/`, SQLite-bestanden en build artifacts uit.
