# Drive

A file storage and sharing web app built with Laravel 10 and Laravel Breeze. Users upload files, organize them into categories, keep them private or publish them to a shared list, and download them later.

## Overview

Drive is a server-rendered Laravel application. Each signed-in user has a personal list of uploaded files (called "drives" in the code). Every file has a title, a description and a category, and is either **private** (the default) or **public**. Public files appear in a shared list that every signed-in user can browse and download from.

Account creation is controlled by an administrator: users cannot sign themselves up. A user whose role is the admin role (`rule_id = 1`) registers new users and can see the list of all accounts.

## Features

**File management**
- Upload a file with a title, description and category
- List your own files, paginated (20 per page)
- View a file's details, with an inline preview for PNG, JPEG and JPG images and a generic file icon for other types
- Edit a file's title, description and category, or replace the file itself (the old file is removed from disk)
- Delete a file (the record and the file on disk)
- Download a file

**Organization and sharing**
- Categories with create, list, edit and delete screens; category titles are unique
- Toggle each file between private and public with one click
- Browse every public file uploaded by any user

**Accounts**
- Login, logout, password reset, password change, email verification routes and profile editing from Laravel Breeze
- Admin-only user registration, with role selection and an optional profile picture (JPEG/PNG, up to 2 MB)
- Admin-only list of all users
- Change your profile picture from the profile page

## Security

What the application implements today:

- **Authentication:** session-based authentication from Laravel Breeze. Login is rate-limited to 5 attempts per email and IP, and passwords are hashed with bcrypt.
- **Route protection:** every file, category, profile and user route sits behind the `auth` middleware. Guests are sent to the login page.
- **Role-based access:** a custom `FullAccess` middleware (`app/Http/Middleware/FullAccess.php`) only lets users with `rule_id = 1` register new accounts or list all users. Everyone else is redirected to the dashboard.
- **CSRF protection:** all POST forms go through Laravel's `VerifyCsrfToken` middleware.
- **Validation:** server-side rules on category create and update (required, 3 to 30 characters, unique title), file upload metadata (title and description), and user registration (unique lowercase email, confirmed password using Laravel's default password rules, image type and size).
- **Scoped listing:** the "my files" page only queries files that belong to the signed-in user, and the edit and delete links are only rendered for the file's owner.

There are no Laravel policies or gates yet. See [Known limitations](#known-limitations) for the authorization gaps that are still open.

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.1+, Laravel 10 |
| Auth scaffolding | Laravel Breeze (Blade stack) |
| Database | MySQL (the `.env.example` default) |
| Views | Blade templates, Tailwind CSS, Alpine.js, plus Bootstrap 5 and Font Awesome served from `public/css` and `public/js` |
| Asset build | Vite 5 with `laravel-vite-plugin` |
| Testing | PHPUnit 10 |

## Project structure

```
app/
  Http/
    Controllers/
      DriveController.php                 Upload, list, show, edit, delete, download, public/private toggle
      CategogryController.php             Category CRUD
      Auth/RegisteredUserController.php   Admin-only registration, user list, profile picture
      ProfileController.php               Breeze profile editing
    Middleware/FullAccess.php             Admin role check (rule_id = 1)
  Models/                                 User, Drive, Category, Rule (role)
database/
  migrations/                             users, categoreis, drives, rules, plus Laravel defaults
  seeders/                                Rule_seeder, user_seeder
resources/views/
  drives/                                 index, create, edit, show, public
  category/                               index, create, edit
  auth/                                   Breeze auth screens and the user list
routes/
  web.php                                 File, category and profile routes
  auth.php                                Breeze auth routes and admin-only registration
public/
  upload/                                 Uploaded files are written here
  users/                                  Profile pictures are written here
tests/Feature/                            Breeze authentication and profile tests
```

## Getting started

> **Note:** the migrations in this repository do not yet create every column and table the code uses (see [Known limitations](#known-limitations)). Until the schema is fixed, uploading files, registering users and seeding will fail on a fresh database.

### Prerequisites

- PHP 8.1 or newer, with the extensions Laravel 10 requires
- Composer
- Node.js and npm
- MySQL

### Install

```bash
git clone https://github.com/shalkamy1/drive.git
cd drive
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### Environment variables

Set these in `.env`. The rest of `.env.example` holds Laravel's defaults for optional services (Redis, Memcached, AWS, Pusher) that this app does not use.

| Variable | Purpose |
| --- | --- |
| `APP_NAME` | Name shown in the page title |
| `APP_ENV`, `APP_DEBUG` | Environment and debug mode |
| `APP_KEY` | Encryption key, generated by `php artisan key:generate` |
| `APP_URL` | Base URL of the app |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database connection |
| `SESSION_DRIVER`, `SESSION_LIFETIME` | Session storage and lifetime |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Outgoing mail for password reset and verification emails |
| `QUEUE_CONNECTION` | Queue driver; `sync` is enough, because the app dispatches no jobs |
| `FILESYSTEM_DISK` | Default Laravel disk; uploads bypass it and are written directly under `public/` |
| `LOG_CHANNEL`, `LOG_LEVEL` | Logging |

### Database

```bash
php artisan migrate
php artisan db:seed --class=Rule_seeder   # creates the admin role (id 1)
php artisan db:seed --class=user_seeder   # creates sample users
```

`DatabaseSeeder` does not call these seeders, so run them by class name. Because only an admin can register users, the first admin account (`rule_id = 1`) has to come from a seeder or from `php artisan tinker`.

### File storage

Uploads are written straight to `public/upload` and profile pictures to `public/users`, so `php artisan storage:link` is **not** required. Make sure both directories exist and the web server can write to them.

### Front-end assets

```bash
npm run build    # production build
npm run dev      # Vite dev server with hot reload
```

### Run

```bash
php artisan serve
```

Open http://localhost:8000 and sign in.

### Tests

```bash
php artisan test
```

The suite contains the default Breeze feature tests (authentication, registration, email verification, password reset and update, profile). The tests use `RefreshDatabase`, and the SQLite in-memory settings in `phpunit.xml` are commented out, so **point the tests at a separate test database** before running them, or they will wipe the database configured in `.env`.

## Routes

Every route below requires a signed-in user. Drive is server-rendered; it has no JSON API apart from Laravel's default `GET /api/user` (Sanctum).

**Files** (`DriveController`)

| Method | URI | Name | Action |
| --- | --- | --- | --- |
| GET | `/drives/index` | `drives.index` | List the current user's files |
| GET | `/drives/create` | `drives.create` | Upload form |
| POST | `/drives/store` | `drives.store` | Save an upload |
| GET | `/drives/show/{id}` | `drives.show` | File details and preview |
| GET | `/drives/edit/{id}` | `drives.edit` | Edit form |
| POST | `/drives/update/{id}` | `drives.update` | Update metadata or replace the file |
| GET | `/drives/destroy/{id}` | `drives.destroy` | Delete a file |
| GET | `/drives/download/{id}` | `drives.download` | Download a file |
| GET | `/drives/ChangeStatues/{id}` | `drive.ChangeStatues` | Toggle private/public |
| GET | `/drives/publicDrives` | `drive.publicDrives` | List all public files |

**Categories** (`CategogryController`)

| Method | URI | Name |
| --- | --- | --- |
| GET | `/category/index` | `category.index` |
| GET | `/category/create` | `category.create` |
| POST | `/category/store` | `category.store` |
| GET | `/category/edit/{id}` | `category.edit` |
| POST | `/category/update/{id}` | `category.update` |
| GET | `/category/destroy/{id}` | `category.destroy` |

**Users and accounts**

| Method | URI | Name | Notes |
| --- | --- | --- | --- |
| GET | `/register` | `register` | Registration form |
| POST | `/register` | | Admin only (`FullAccess`) |
| GET | `/alluser` | `user.index` | Admin only (`FullAccess`) |
| POST | `/user/changeImage/{id}` | `user.changeImage` | Change a profile picture |
| GET, PATCH, DELETE | `/profile` | `profile.*` | Breeze profile management |
| Various | `/login`, `/logout`, `/forgot-password`, `/reset-password`, `/verify-email`, `/confirm-password`, `/password` | | Breeze authentication (login and password reset are guest routes) |

## Known limitations

This is a learning project, and some parts are unfinished:

- **Schema drift:** the migrations do not add `users.image`, `users.rule_id`, `drives.user_id`, or `rules.title` and `rules.description`, all of which the code uses. `DriveController::show` and `edit` also read from a `drivecategory` database view that no migration creates.
- **Authorization:** there are no policies, so the show, edit, update, delete, download and visibility-toggle routes do not check that the file belongs to the current user. Private files are stored under `public/upload`, so anyone who knows a file name can fetch it directly. Any signed-in user can change any user's profile picture.
- **Validation:** uploads have no file type or size rules, and updates are not validated. Files are saved under their original names, so two uploads with the same name overwrite each other.
- **Destructive GET routes:** delete actions use GET links, which CSRF protection does not cover.
- **Categories** are shared by all users rather than owned by each user.
- **No sync or backup:** the app has no queued jobs, scheduled tasks or cloud storage integration.

Next steps: fix the migrations, add a `DrivePolicy`, move uploads to a private storage disk and serve them through authorized downloads, add upload validation, and switch destructive actions to DELETE requests.

## Author

**Ahmed Shalkamy**

- GitHub: [shalkamy1](https://github.com/shalkamy1)
- LinkedIn: [ahmed-shalkamy-a58885274](https://linkedin.com/in/ahmed-shalkamy-a58885274)
