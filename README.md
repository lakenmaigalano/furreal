# FurReal – Pet Adoption Management System

**Group members:** Calado, Levy Earl · Galano, Laken Mai · Raymundo, Rya Gem

**Theme:** Pet Adoption (Shelters → Pets, Pets ↔ Adopters, Shelter → Pets → Medical records)

FurReal is a Laravel web application where visitors browse adoptable pets, registered users post pets and send adoption applications, and administrators manage shelters and decide on applications.

**CSS approach:** Tailwind CSS (loaded with `@vite`), no Pico CSS.

## ERD

![ERD](docs/erd.png)

## Relationships

| Type | Relationship | Details |
| --- | --- | --- |
| One-to-many | `Shelter` → `Pet` | `pets.shelter_id`, `restrictOnDelete` (a shelter with pets cannot be deleted) |
| One-to-many | `Pet` → `MedicalRecord` | `medical_records.pet_id`, `cascadeOnDelete` |
| One-to-many | `User` → `Pet` | `pets.user_id` (the poster, always taken from the logged-in account) |
| Many-to-many (pivot data) | `Pet` ↔ `Adopter` via `pet_adopter` | Extra columns `status`, `applied_on`; unique key (`pet_id`, `adopter_id`) |
| Has-many-through | `Shelter` → `Pet` → `MedicalRecord` | `Shelter::medicalRecords()`, shown on the admin shelter page |

## Features by user type

**Guest:** browse and search pets (by name and species), view pet details and medical history, read the Pet Care and About pages, register, and log in.

**Logged-in user:** everything a guest can do, plus post a pet, apply for an available pet (not their own, one application per pet), and withdraw an application. Phone and address are checked with a custom Philippine mobile number rule.

**Owner of a record:** edit or delete only the pets they posted. This is enforced in `PetController` with the `manage-pet` Gate, and the same Gate hides the buttons in the view.

**Admin:** everything above on any pet, plus the dashboard, full shelter CRUD, and approving or rejecting applications. Approving an application marks the pet as Adopted and rejects the other pending applications for that pet.

## Advanced Eloquent

- Pivot operations in the interface: `syncWithoutDetaching` (apply), `updateExistingPivot` (approve or reject), and `detach` (withdraw), with `status` and `applied_on` displayed.
- Has-many-through: `Shelter::medicalRecords()` on the admin shelter page.
- Accessors and mutators on `Pet` (`name`, `species`).
- Eager loading with `with()` on every list, `withCount` on the shelter list, and `Model::preventLazyLoading()` outside production.
- Query counts shown on the public pet list (3), the admin pet list, and the admin dashboard (9).

## Security

- Passwords are hashed, the session is regenerated on login and registration, and logout is a POST that invalidates the session and the token.
- `auth` and `guest` middleware groups, a custom `admin` middleware registered under an alias, and the login route is throttled.
- Validation lives in Form Requests, including a custom `PhilippinePhoneNumber` rule and `Rule::unique(...)->ignore(...)` on shelter update.
- `is_admin` is not in `$fillable`, and the poster of a pet always comes from `$request->user()`.

## Setup

```bash
git clone https://github.com/lakenmaigalano/furreal.git
cd furreal
composer install
npm install
cp .env.example .env        # on Windows: copy .env.example .env
php artisan key:generate
```

In `.env`, make sure the database is SQLite:

```
DB_CONNECTION=sqlite
```

Then create the database file and run the app:

```bash
touch database/database.sqlite   # on Windows: type nul > database\database.sqlite
php artisan migrate:fresh --seed
composer run dev
```

## Demo accounts

| Role | Email | Password | Owns |
| --- | --- | --- | --- |
| Admin | admin@furreal.com | adminpassword | Pets 1–4 |
| User | mai@example.com | password123 | Pets 5–7 |
| User | rya@example.com | password123 | Pets 8–10 |
| User | levy@example.com | password123 | – |

## Testing

The full test log (29 cases, including our own) is in [docs/test-log.md](docs/test-log.md).

## Screenshots

| Page | File |
| --- | --- |
| Home | `docs/screenshots/home.png` |
| Pet detail | `docs/screenshots/pet-detail.png` |
| Pet detail as owner (Edit / Delete) | `docs/screenshots/pet-detail-owner.png` |
| Pets list with query count | `docs/screenshots/pets-list-query-count.png` |
| Post a Pet form (normal user, no Status field) | `docs/screenshots/post-pet-form-user.png` |
| Adoption form | `docs/screenshots/adoption-form.png` |
| Admin adoptions (pivot page) | `docs/screenshots/admin-adoptions-page.png` |
| Admin shelter (has-many-through page) | `docs/screenshots/admin-shelter-page.png` |
| Admin edit pet | `docs/screenshots/admin edit pet details page.png` |
| Admin dashboard (query count) | `docs/screenshots/admin-dashboard.png` |
| Phone width: pets list | `docs/screenshots/mobile-pets-list.png` |
| 403 Forbidden (non-admin on admin page) | `docs/screenshots/403-forbidden.png` |

![Admin adoptions (pivot page)](docs/screenshots/admin-adoptions-page.png)
![Admin shelter (has-many-through page)](docs/screenshots/admin-shelter-page.png)
![Pets list with query count](docs/screenshots/pets-list-query-count.png)
![Phone width: pets list](docs/screenshots/mobile-pets-list.png)

## Tech stack

Laravel, PHP, SQLite, Blade, Tailwind CSS, Vite. Authentication is hand-built (no starter kit).
