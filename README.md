# IT0049 – TFA8: Locking It Down
### Resource Controllers and Authentication in Laravel (POS)

| | |
|---|---|
| **Course** | IT0049 – Web System Technologies |
| **Activity** | Technical Formative Assessment 8 |
| **Student** | Jose Luis P. Pascual |
| **Section** | TX33 |
| **Professor** | Mar Eli Sagsagat |
| **Live demo** | https://your-tfa8-subdomain.infinityfreeapp.com |
| **Repository** | https://github.com/jppascual-ux/IT0049-TFA8-Laravel-POS |
| **Demo login** | `admin@pos.test` / `password123` (every sample account uses `password123`) |

The point-of-sale app, built in **Laravel 13**. For TFA8:

- The customer and user account features were refactored into **resource routes and resource
  controllers**.
- **Laravel Breeze** was installed for login and registration.
- The **`auth` middleware** now protects every customer and user page.

The home page lets you **choose which activity to open** (TFA5–TFA8).

![Home page](docs/screenshots/home-desktop.png)

---

## Contents

1. [What TFA8 adds](#1-what-tfa8-adds)
2. [Screenshots](#2-screenshots)
3. [Requirements](#3-requirements)
4. [Run it on your computer](#4-run-it-on-your-computer)
5. [Test the access control](#5-test-the-access-control)
6. [Push to GitHub](#6-push-to-github)
7. [Deploy to InfinityFree](#7-deploy-to-infinityfree)
8. [How it works](#8-how-it-works)
9. [Routes](#9-routes)
10. [Project structure](#10-project-structure)
11. [Activity checklist](#11-activity-checklist)
12. [Troubleshooting](#12-troubleshooting)
13. [References](#13-references)

---

## 1. What TFA8 adds

| Laboratory step | What was done |
|---|---|
| 2. Refactor customer routes | `Route::resource('customers', CustomerController::class)` replaces the manual routes. `CustomerController` has the seven conventional methods: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`. |
| 3. Refactor user routes | `Route::resource('users', UserController::class)` with the same seven methods. |
| 4. Install Laravel Breeze | Breeze 2 (Blade stack) provides login, registration, logout, password reset and the profile page. |
| 5. Apply the `auth` middleware | Both resource routes and the dashboard sit inside `Route::middleware('auth')->group(...)`. |
| 6. Test access control | Logged out, every customer and user URL redirects to `/login`. Logged in, the same URL loads. This is checked by **36 automated tests** (61 including Breeze's own). |

**Each controller method has one job.**
- Validation lives in Form Requests: `StoreCustomerRequest`, `UpdateCustomerRequest`,
  `StoreUserRequest` and `UpdateUserRequest`.
- Passwords are hashed by Laravel's default `'password' => 'hashed'` cast on the `User` model.
- Sessions use Laravel's default database driver, and the session ID is regenerated on login and
  logout.
- Nothing in Breeze's authentication was weakened or bypassed.

**Extras:**
- The **TFA8 page** shows a live "Your access right now" panel. It reads `auth()->check()`, the
  user and the session ID on each request.
- The interface is **mobile-first**: on phones, tables become contact-style lists and the menu
  becomes a full-screen sheet.
- There's search and pagination on both list pages, confirmation before deleting, and a guard
  that stops you deleting the account you're logged in with.

## 2. Screenshots

### Access control
| Logged out → sent to the login page | Wrong password | Register (Breeze) |
|---|---|---|
| ![Login required](docs/screenshots/login-required-desktop.png) | ![Login error](docs/screenshots/login-error-mobile.png) | ![Register](docs/screenshots/register-desktop.png) |

**The TFA8 page reads the current session.** Logged out on top, logged in below. The session ID
changes because Laravel regenerates it on login.

![Logged out](docs/screenshots/access-logged-out.png)
![Logged in](docs/screenshots/access-logged-in.png)

### After logging in
| Dashboard | Customer Accounts (desktop) | Customer Accounts (phone) |
|---|---|---|
| ![Dashboard](docs/screenshots/dashboard-desktop.png) | ![Customers](docs/screenshots/customers-desktop.png) | ![Customers phone](docs/screenshots/customers-mobile.png) |

### Resource actions
| `create` → `store` with validation | `show` after `store` | `index` with search |
|---|---|---|
| ![Customer errors](docs/screenshots/customer-errors-desktop.png) | ![Customer added](docs/screenshots/customer-added-mobile.png) | ![Search](docs/screenshots/customers-search-mobile.png) |

| User Accounts `index` | `store` rejects a taken email and a weak password | `edit` |
|---|---|---|
| ![Users](docs/screenshots/users-desktop.png) | ![User errors](docs/screenshots/user-errors-desktop.png) | ![Edit user](docs/screenshots/user-edit-desktop.png) |

### More
| TFA8 page | Phone menu | Your own account | Profile (Breeze) |
|---|---|---|---|
| ![TFA8](docs/screenshots/tfa8-desktop.png) | ![Menu](docs/screenshots/menu-mobile.png) | ![Self](docs/screenshots/user-self-mobile.png) | ![Profile](docs/screenshots/profile-desktop.png) |

## 3. Requirements

| Tool | Version | Where |
|---|---|---|
| PHP | **8.3 or newer**, with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `intl` | XAMPP 8.3: https://www.apachefriends.org |
| Composer | 2.x | https://getcomposer.org/download (Windows installer) |
| Node.js | 20 or newer (LTS) | https://nodejs.org |
| MySQL / MariaDB | any recent | included in XAMPP |

All free. Laravel 13 needs PHP 8.3, and InfinityFree runs PHP 8.3.

## 4. Run it on your computer

1. **Get the code:**
   ```bash
   git clone https://github.com/jppascual-ux/IT0049-TFA8-Laravel-POS.git
   cd IT0049-TFA8-Laravel-POS
   ```
2. **Install the PHP and JavaScript packages:**
   ```bash
   composer install
   npm install
   npm run build
   ```
3. **Create the settings file:**
   ```bash
   copy .env.example .env        # Windows (use "cp" on macOS/Linux)
   php artisan key:generate
   ```
   `.env.example` is already set for XAMPP: database `pos_laravel`, user `root`, no password.
4. **Create the database:**
   1. Start **Apache** and **MySQL** in XAMPP.
   2. Open http://localhost/phpmyadmin → **New** → name it `pos_laravel` → collation
      `utf8mb4_unicode_ci` → **Create**.
   3. Then fill it using **one** of these:
      ```bash
      php artisan migrate --seed            # migrations + seeders
      ```
      or, in phpMyAdmin, select `pos_laravel` → **Import** → `database/sql/pos_laravel.sql`.
5. **Run it:**
   ```bash
   php artisan serve
   ```
   Open http://localhost:8000 and log in with `admin@pos.test` / `password123`.

## 5. Test the access control

### Automated
```bash
php artisan test
```
Expected: **61 passed**.

| Test file | What it proves |
|---|---|
| `tests/Feature/AccessControlTest.php` | All 9 protected pages redirect guests to `/login` and load for a logged-in user. Guests can't create, update or delete anything. Public pages stay open. Logging out locks the pages again. Login returns you to the page you wanted. All 14 customer and user routes are resource routes with the `auth` middleware. |
| `tests/Feature/CustomerResourceTest.php` | `index` (with search), `store` (valid and invalid), `show`, `edit`, `update`, `destroy`. |
| `tests/Feature/UserResourceTest.php` | Passwords are hashed. Duplicate emails are rejected. A blank password on edit keeps the old one. New users can log in. You can't delete yourself. |
| `tests/Feature/Auth/*` | Breeze's own login, registration and password tests. |

### By hand
| # | Do this | Expected |
|---|---|---|
| 1 | While logged out, open `/customers`, `/customers/create`, `/customers/1`, `/customers/1/edit`, `/users`, `/users/create`, `/users/1/edit`, `/dashboard` | Each one goes to `/login` |
| 2 | Log in with a wrong password | "These credentials do not match our records." |
| 3 | Open `/customers/create` while logged out, then log in | You land on `/customers/create` |
| 4 | Logged in, open every page from step 1 | All load normally |
| 5 | **New customer** → save with an invalid email | Error under the field; your typing stays |
| 6 | Add, edit, then delete a customer | "Customer added." → "Changes saved." → "Customer deleted." |
| 7 | **New user** with an email that's already used | "The email has already been taken." |
| 8 | Open `/tfa/8` logged in, then logged out | The access panel changes from "Logged in" to "Logged out" |
| 9 | Log out (top-right menu, or the menu on phones), then open `/customers` | Sent to `/login` |
| 10 | **Register** a new account | You're logged in and can manage records |

## 6. Push to GitHub

1. On GitHub: **+ → New repository** → name `IT0049-TFA8-Laravel-POS` → **Public** → leave
   README, `.gitignore` and license **unticked** → **Create repository**.
2. In the project folder (VS Code → Terminal):
   ```bash
   git init
   git add .
   git status        # .env, vendor/ and node_modules/ must NOT be listed
   git commit -m "TFA8: resource controllers, Breeze authentication, auth middleware"
   git branch -M main
   git remote add origin https://github.com/jppascual-ux/IT0049-TFA8-Laravel-POS.git
   git push -u origin main
   ```
   If Git says `remote origin already exists`, run
   `git remote set-url origin https://github.com/jppascual-ux/IT0049-TFA8-Laravel-POS.git` and
   push again.
3. After the site is live, replace `your-tfa8-subdomain` at the top of this README with your real
   address, then:
   ```bash
   git add README.md
   git commit -m "Add live demo link"
   git push
   ```

## 7. Deploy to InfinityFree

InfinityFree has no command line, so you upload a copy that is **already installed**. It
contains `vendor/` (production packages only) and `public/build/` (compiled CSS and JS). The
root `.htaccess` routes every request into `public/` and blocks `.env`, `composer.json` and SQL
files.

> Use the **InfinityFree package** (`IT0049-TFA8-InfinityFree-upload`). It already has
> `vendor/` and `public/build/`. To make it yourself instead:
> `composer install --no-dev --optimize-autoloader` and `npm run build`.

### Step 1: Hosting account
1. Register at https://www.infinityfree.com.
2. **Create Account** → free subdomain, e.g. `jolo-tfa8`.
3. Wait until it shows **Active**.
4. **Control Panel → PHP Version → PHP 8.3** (Laravel 13 needs it).

### Step 2: Database
1. **Control Panel → MySQL Databases** → create a database, e.g. `pos`.
2. Write down the **MySQL Hostname** (`sqlXXX.infinityfree.com`), **DB Name**
   (`if0_XXXXXXXX_pos`) and **Username** (`if0_XXXXXXXX`). The password is your hosting
   account password (Account details → **Show**).
3. Click **Admin** (phpMyAdmin) → select the database → **Import** →
   `database/sql/pos_laravel.sql` → **Go**.
4. You should see 10 tables, including `users`, `customers` and `sessions`.

### Step 3: Settings
1. Open `.env.infinityfree` in VS Code. It already has a secure `APP_KEY`.
2. Replace every value marked **CHANGE**:
   - `APP_URL`: your https address, with no `/` at the end.
   - `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
3. Save.

### Step 4: Upload with FileZilla
1. In InfinityFree, open **FTP Details**: host `ftpupload.net`, your username and password,
   port `21`.
2. In FileZilla, turn on **Server → Force showing hidden files**. Otherwise `.htaccess` and
   `.env.infinityfree` won't upload.
3. Open `htdocs/` on the right and delete the default files.
4. Drag **everything inside** the `IT0049-TFA8-Laravel-POS` package folder into `htdocs/`:
   `app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`, `storage`,
   `vendor`, `.htaccess`, `.env.infinityfree`, `artisan`, `composer.json` and the rest.
   About 6,900 files, so it takes a while. Retry anything under **Failed transfers**.
5. On the server, rename `.env.infinityfree` to **`.env`**.
6. Right-click `htdocs/storage` → **File permissions** → `755`. Tick **Recurse into
   subdirectories** → **Apply to directories only**. Do the same for `htdocs/bootstrap/cache`.

Server layout:
```
htdocs/
├── .htaccess        ← sends every request to public/
├── .env             ← renamed from .env.infinityfree
├── app/  bootstrap/  config/  database/  resources/  routes/  storage/  vendor/
└── public/          ← index.php, .htaccess, build/ (CSS and JS)
```

### Step 5: Check it
1. Open your site. The home page should show the four activity tiles.
2. Open `/customers` → you should be sent to `/login`.
3. Log in with `admin@pos.test` / `password123`, and try adding a customer.
4. Log out, then open `/customers` again → back to `/login`.

## 8. How it works

### Routes (`routes/web.php`)
```php
Route::get('/', [ActivityController::class, 'index'])->name('home');
Route::get('/tfa/{number}', [ActivityController::class, 'show'])->name('tfa.show');
Route::view('/about', 'about')->name('about');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('customers', CustomerController::class);   // 7 routes
    Route::resource('users', UserController::class);           // 7 routes

    // Breeze profile routes …
});

require __DIR__.'/auth.php';   // Breeze: login, register, logout, password reset
```

### A resource controller (`app/Http/Controllers/CustomerController.php`)
```php
public function index(Request $request): View          // GET    /customers
public function create(): View                         // GET    /customers/create
public function store(StoreCustomerRequest $request)   // POST   /customers
public function show(Customer $customer): View         // GET    /customers/{customer}
public function edit(Customer $customer): View         // GET    /customers/{customer}/edit
public function update(UpdateCustomerRequest $request, Customer $customer)  // PUT/PATCH
public function destroy(Customer $customer)            // DELETE /customers/{customer}
```
Route-model binding turns `{customer}` into a `Customer` model automatically. A missing ID
returns 404.

### Passwords
`app/Models/User.php` casts `'password' => 'hashed'`, so anything assigned to `password` is
stored as a bcrypt hash. On the edit form a blank password is removed before saving, so the
current hash is kept.

### Delete and update from HTML forms
Browsers only send GET and POST, so the forms use Laravel's method spoofing:
```blade
<form method="POST" action="{{ route('customers.destroy', $customer) }}">
    @csrf
    @method('DELETE')
</form>
```

## 9. Routes

From `php artisan route:list`:

| Method | URL | Name | Action | Middleware |
|---|---|---|---|---|
| GET | `/` | `home` | `ActivityController@index` | — |
| GET | `/tfa/{number}` | `tfa.show` | `ActivityController@show` | — |
| GET | `/about` | `about` | view | — |
| GET | `/dashboard` | `dashboard` | `DashboardController` | **auth** |
| GET | `/customers` | `customers.index` | `CustomerController@index` | **auth** |
| GET | `/customers/create` | `customers.create` | `CustomerController@create` | **auth** |
| POST | `/customers` | `customers.store` | `CustomerController@store` | **auth** |
| GET | `/customers/{customer}` | `customers.show` | `CustomerController@show` | **auth** |
| GET | `/customers/{customer}/edit` | `customers.edit` | `CustomerController@edit` | **auth** |
| PUT/PATCH | `/customers/{customer}` | `customers.update` | `CustomerController@update` | **auth** |
| DELETE | `/customers/{customer}` | `customers.destroy` | `CustomerController@destroy` | **auth** |
| GET | `/users` | `users.index` | `UserController@index` | **auth** |
| GET | `/users/create` | `users.create` | `UserController@create` | **auth** |
| POST | `/users` | `users.store` | `UserController@store` | **auth** |
| GET | `/users/{user}` | `users.show` | `UserController@show` | **auth** |
| GET | `/users/{user}/edit` | `users.edit` | `UserController@edit` | **auth** |
| PUT/PATCH | `/users/{user}` | `users.update` | `UserController@update` | **auth** |
| DELETE | `/users/{user}` | `users.destroy` | `UserController@destroy` | **auth** |
| GET/POST | `/login`, `/register`, `/logout`, `/forgot-password`, … | Breeze | `Auth\*Controller` | guest / auth |
| GET/PATCH/DELETE | `/profile` | `profile.*` | `ProfileController` | **auth** |

## 10. Project structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── CustomerController.php     ← resource controller (TFA8)
│   │   ├── UserController.php         ← resource controller (TFA8)
│   │   ├── DashboardController.php
│   │   ├── ActivityController.php     ← home page + /tfa/{n}
│   │   ├── ProfileController.php      ← Breeze
│   │   └── Auth/                      ← Breeze login, register, logout, reset
│   └── Requests/
│       ├── StoreCustomerRequest.php, UpdateCustomerRequest.php
│       └── StoreUserRequest.php, UpdateUserRequest.php
├── Models/Customer.php, User.php
└── Providers/AppServiceProvider.php    ← https links when APP_URL is https
config/activities.php                   ← text of the TFA5–TFA8 pages
database/
├── migrations/                         ← users, cache, jobs, customers
├── seeders/                            ← UserSeeder, CustomerSeeder, DatabaseSeeder
├── factories/                          ← used by the tests
└── sql/pos_laravel.sql                 ← MySQL export (for InfinityFree)
resources/
├── css/app.css                         ← design system (Tailwind, dark mode, animations)
├── js/app.js                           ← Alpine.js + small interactions
└── views/
    ├── layouts/                        ← app, guest, navigation, footer
    ├── customers/, users/              ← index, create, edit, show, _form
    ├── auth/, profile/                 ← Breeze views, restyled
    ├── tfa/show.blade.php, home.blade.php, about.blade.php, dashboard.blade.php
    └── components/, partials/
routes/web.php, routes/auth.php
tests/Feature/                          ← AccessControlTest, CustomerResourceTest, UserResourceTest
docs/screenshots/                       ← README images
.htaccess                               ← InfinityFree: route requests into public/
```

## 11. Activity checklist

| Requirement | Done | Where |
|---|---|---|
| Customer routes → one `Route::resource()` + resource controller | ✅ | `routes/web.php`, `CustomerController` |
| User routes → one `Route::resource()` + resource controller | ✅ | `routes/web.php`, `UserController` |
| Laravel Breeze installed and configured | ✅ | `routes/auth.php`, `app/Http/Controllers/Auth`, `resources/views/auth` |
| `auth` middleware on customer and user routes | ✅ | `Route::middleware('auth')->group(…)` |
| Logged out → `/login`; logged in → page loads | ✅ | `AccessControlTest`, screenshots |
| GitHub repo with project files + **migrations and seeders** + **database export** | ✅ | `database/migrations`, `database/seeders`, `database/sql/pos_laravel.sql` |
| Hosted, working version | ✅ | Live demo link at the top |

| Rubric | How it's met |
|---|---|
| Functionality & Requirements (35) | Resource routes and Breeze work. Guests are redirected; logged-in users can use every account page. |
| Resource Controller Structure (25) | One `Route::resource()` per record type. Conventional method names, each with one job. Validation in Form Requests. |
| Authentication & Security (25) | Breeze defaults kept: bcrypt hashing, CSRF on every form, session regeneration, rate-limited login. `auth` on all 14 resource routes. |
| Documentation & Submission (15) | This README, screenshots, migrations, seeders, SQL export, tests, live link. |

## 12. Troubleshooting

| Problem | Fix |
|---|---|
| `composer install` says PHP 8.3 is required | Install XAMPP with PHP 8.3, or newer |
| White page or "500 Server Error" on InfinityFree | In `htdocs/.env` set `APP_DEBUG=true` for a moment to see the error, then set it back to `false` |
| "No application encryption key has been specified" | `.env` is missing or wasn't renamed, or `APP_KEY` is empty |
| `SQLSTATE[HY000] [2002]` or "Access denied" | Check `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` in `.env`. On InfinityFree the host is `sqlXXX.infinityfree.com`, not `localhost` |
| `Base table or view not found: sessions` | The SQL file wasn't imported. Import `database/sql/pos_laravel.sql` |
| Page has no styling | `public/build/` wasn't uploaded, or `APP_URL` is wrong |
| 404 on every page except the home page | The root `.htaccess` is missing. Turn on hidden files in FileZilla and upload it |
| "419 Page Expired" | The page sat open too long. Reload and submit again. On https, keep `SESSION_SECURE_COOKIE=true` |
| Login works locally but not on the live site | Set `storage/` and `bootstrap/cache/` to `755`, and make sure `APP_URL` starts with `https://` |
| Forgot-password email never arrives | InfinityFree's free plan can't send email (`MAIL_MAILER=log`). Use the demo account or register a new one |

## 13. References

- Laravel Documentation — Resource Controllers: https://laravel.com/docs/13.x/controllers#resource-controllers
- Laravel Documentation — Starter Kits (Breeze): https://laravel.com/docs/13.x/starter-kits#laravel-breeze
- Laravel Documentation — Route Group Middleware: https://laravel.com/docs/13.x/routing#route-group-middleware
- Stauffer, M. (2024). *Laravel: Up & Running* (3rd ed.). O'Reilly.
- Correa, D., & Vallejo, P. (2022). *Practical Laravel: Develop clean MVC web applications.*
