# MatiSmile (MVC) - dental clinic booking and locator for Mati City
Stack: HTML, CSS, JavaScript, PHP (plain MVC), MySQL.
APIs: Leaflet + OpenStreetMap tiles, Browser Geolocation, Nominatim, OSRM, PayMongo.

## Setup (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\matismile`.
2. Start Apache and MySQL in XAMPP.
3. Import `database.sql` (phpMyAdmin > Import, or MySQL Workbench). It includes 3 sample clinics.
4. Open http://localhost/matismile/index.php?r=auth/setup and create your admin. The page locks itself afterwards.
5. Open http://localhost/matismile/

Admins can upload a clinic photo and optionally add one clinic page URL with a display name from the clinic form. Photos accept JPG, PNG, or WebP up to 5 MB. Re-import `database.sql` to add the clinic page links table to an existing database; it is safe to re-import.

The default database settings are `localhost`, database `matismile`, and user `root` with a blank password. Set the `MATISMILE_DB_HOST`, `MATISMILE_DB_NAME`, `MATISMILE_DB_USER`, and `MATISMILE_DB_PASS` environment variables to use different credentials.

## How the MVC works
Every page goes through `index.php` (front controller): `index.php?r=controller/action`.
`clinic/index` runs `ClinicController::index()` in `app/controllers/ClinicController.php`.

| Folder | Job | Fix here when... |
|---|---|---|
| `app/models/` | Database queries and business rules | data is wrong or a query fails |
| `app/controllers/` | Handles the request, calls models, picks a view | a button or form does the wrong thing |
| `app/views/` | HTML pages (layout in `views/layouts/main.php`) | something looks wrong |
| `app/core/` | Router helpers, base classes, Auth, Database | login/session/security issues |
| `config/` | Database settings, PayMongo key, reservation fee | settings change |
| `public/` | CSS, JavaScript, logo | styling or map behavior |

Admin controllers are named `Admin*Controller` and extend `AdminController`, so only admins can open them.

## Payments
Default is DEMO mode. For real GCash, Maya, and card checkout in test mode, set the `MATISMILE_PAYMONGO_SECRET` environment variable to your PayMongo test key and enable `extension=curl` in php.ini.

## Final project additions
- **Design patterns** (`app/patterns/`, `app/core/Database.php`): Singleton, Factory Method, Builder (creational); Adapter, Decorator, Facade (structural); Observer, Strategy, State (behavioral). Each file starts with a comment naming its pattern.
- **REST API with CRUD**: `api.php/clinics`, `api.php/services`, `api.php/appointments` (GET, POST, PUT/PATCH, DELETE). Create an API key at `index.php?r=apikey/index` and send it as `X-API-Key`. 60 requests/minute per key.
- **Security**: CSRF tokens, prepared statements, hashed passwords and API keys, login lockout, security headers and CSP, session hardening, role checks, transaction-locked booking.
- **Sessions and cookies**: `app/core/Session.php`, `app/core/Cookie.php`, demo page at `index.php?r=account/session` (remember-me, recently viewed clinics, preferred time).
- **Activity log** for admins (`index.php?r=adminactivity/index`).
- If you imported an older `database.sql`, import the new one again. It keeps your data and only adds the new tables.
- Optional environment variables: `MATISMILE_DB_HOST`, `MATISMILE_DB_NAME`, `MATISMILE_DB_USER`, `MATISMILE_DB_PASS`, `MATISMILE_PAYMONGO_SECRET`.
