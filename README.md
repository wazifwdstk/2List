<<<<<<< Updated upstream
# 2List
A Laravel web-based application to organize and write notes directly on your browser. Built with Laravel framework, PHP backend and MySQL database (PHPMyAdmin)

DEVELOPER NOTE: ensure the following dependecies are met:
- Laravel
- Composer
- XAMPP
- PHP
=======
# 2List — Web Note Management App (BICS 2306)

Laravel + MySQL CRUD app. Modules: **Authentication** (Laravel Breeze), **Notes** (CRUD, search, filter, pin), **Categories** (CRUD).

> This repo is an *overlay*: it contains only our custom files. Drop it on top of a fresh Laravel project (steps below).

## One-time setup (do this once, on ONE machine, then push)

```bash
# 1. Create a fresh Laravel project (needs PHP, Composer, Node, MySQL/XAMPP)
composer create-project laravel/laravel 2list
cd 2list

# 2. Install auth scaffolding (Blade + Tailwind)
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install

# 3. Copy this template's files over the project (merge/overwrite when asked)
#    app/, database/, resources/, routes/  -> into the project root

# 4. Apply the manual edits in /snippets (User model relations, nav links, .env DB)
# 5. Create an empty MySQL database called `2list`, then:
php artisan migrate --seed
npm run dev          # keep running in one terminal
php artisan serve    # in another terminal -> http://127.0.0.1:8000
```

Demo login (from seeder): `demo@2list.test` / `password`

Then `git init`, commit, and push. The teammate just does:

```bash
git clone <repo-url> && cd 2list
composer install && npm install
cp .env.example .env && php artisan key:generate   # set DB_* in .env
php artisan migrate --seed
```

## What's in the template

| Path | Purpose |
|---|---|
| `database/migrations/` | `categories` and `notes` tables |
| `app/Models/` | `Note`, `Category` (+ relations) |
| `app/Http/Controllers/` | `NoteController`, `CategoryController` (full CRUD, ownership checks, validation) |
| `routes/web.php` | Resource routes behind `auth` middleware |
| `resources/views/notes`, `categories` | Blade + Tailwind pages (list, create, edit, show) |
| `database/seeders/DatabaseSeeder.php` | Demo user, categories, notes |
| `snippets/` | Small manual edits to Breeze/Laravel files |

## Database (for the report's ERD)

- `users` 1 — N `notes`
- `users` 1 — N `categories`
- `categories` 1 — N `notes` (`notes.category_id` nullable, set NULL on category delete)

## To customise tomorrow

- [ ] Rename app / branding (layout, welcome text, `APP_NAME` in `.env`)
- [ ] Decide final fields (e.g. due date, colour, tags, archive)
- [ ] Style the views
- [ ] Add a short feature test or two (optional)
- [ ] Take screenshots + write the documentation report

## Git workflow for two people

- `main` = working code. Each dev works on a branch: `git checkout -b feature/notes-ui`
- Commit small, pull before you push, merge via PR (or just coordinate who edits which files).
- Split suggestion: Dev A = Notes module, Dev B = Categories + styling/branding.
>>>>>>> Stashed changes
