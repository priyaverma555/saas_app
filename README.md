# Multi-Tenant SaaS (Laravel 12 + PostgreSQL Schemas)

A multi-tenant SaaS starter built with **Laravel 12**, **PHP 8.2+**, and **PostgreSQL** using a **single database with multiple schemas**.

## Architecture

| Layer            | Schema                                   | Tables                                           |
| ---------------- | ---------------------------------------- | ------------------------------------------------ |
| Central (public) | `public`                                 | `admins`, `tenants`, cache/jobs/sessions helpers |
| Tenant           | one schema per tenant (e.g. `acme_corp`) | `users`, `tasks`, tenant `password_reset_tokens` |

When a tenant request hits `/t/{schema}/...`, middleware switches PostgreSQL `search_path` to that tenant schema so data stays isolated without separate databases.

```
public          → admins, tenants (registry)
tenant_a        → users, tasks
tenant_b        → users, tasks
```

## Features

### Super Admin panel (`/admin`)

- Super Admin login
- Create / view tenants
- Activate / deactivate tenants
- Each create provisions a PostgreSQL schema + runs tenant migrations + seeds an initial user

### Tenant application (`/t/{schema}`)

- User registration & login
- Dashboard with task stats
- Task CRUD (pending / in progress / completed)

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm
- PostgreSQL 13+
- Laravel 12

## Setup

1. **Clone and install**

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install && npm run build
```

2. **Configure PostgreSQL** in `.env`

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=multi_tenant
DB_USERNAME=postgres
DB_PASSWORD=your_password

SESSION_DRIVER=file
CACHE_STORE=database
QUEUE_CONNECTION=database
```

3. **Create the database** (once)

```sql
CREATE DATABASE multi_tenant;
```

4. **Migrate & seed**

```bash
php artisan migrate --seed
```

5. **Run the app**

```bash
php artisan serve
# optional: npm run dev
```

Visit `http://127.0.0.1:8000`.

## Default credentials

| Portal      | URL            | Email               | Password   |
| ----------- | -------------- | ------------------- | ---------- |
| Super Admin | `/admin/login` | `admin@example.com` | `password` |

Tenant users are created when you add a tenant in the admin panel (credentials you enter on the create form).

## Usage flow

1. Log in as Super Admin.
2. Create a tenant (name + schema slug + initial user).
3. Open `/t/{schema}/login` and sign in with the tenant user.
4. Manage tasks inside that tenant only — other tenant schemas remain isolated.

## Project structure

```
app/
  Http/Controllers/Admin/     # Super Admin controllers
  Http/Controllers/Tenant/    # Tenant controllers
  Http/Middleware/            # IdentifyTenant, EnsureCentralConnection
  Models/                     # Admin, Tenant, User, Task
  Services/TenantManager.php  # Schema provisioning & search_path switching
database/
  migrations/                 # Central (public) migrations
  migrations/tenant/          # Per-tenant schema migrations
  seeders/AdminSeeder.php
routes/web.php                # Admin + tenant routes
resources/views/admin/
resources/views/tenant/
```

## Key routes

| Method   | URI                                 | Description              |
| -------- | ----------------------------------- | ------------------------ |
| GET      | `/admin/login`                      | Super Admin login        |
| GET      | `/admin/tenants`                    | List tenants             |
| POST     | `/admin/tenants`                    | Create tenant (+ schema) |
| PATCH    | `/admin/tenants/{id}/toggle-status` | Activate / deactivate    |
| GET      | `/t/{tenant}/login`                 | Tenant login             |
| GET      | `/t/{tenant}/dashboard`             | Tenant dashboard         |
| resource | `/t/{tenant}/tasks`                 | Task CRUD                |

## Notes

- Schema names must match `^[a-z][a-z0-9_]{1,30}$` and cannot use reserved names (`public`, `pg_catalog`, etc.).
- Deactivating a tenant blocks access to `/t/{schema}/*` with HTTP 403.
- Central and tenant connections share one PostgreSQL database; isolation is schema-level via `search_path`.

## License

MIT
