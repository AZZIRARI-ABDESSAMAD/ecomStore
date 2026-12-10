# ThermMus — Installation

This project has two separate applications:

- `frontend/` — React + Vite landing page
- `backend/` — Laravel API and admin dashboard

## Requirements

- Node.js 20+
- PHP 8.3+
- Composer 2+

## 1. Install the Laravel backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Configure `.env` for local SQLite:

```env
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
SESSION_DRIVER=database
ADMIN_PASSWORD=change-this-password
```

For Azure Database for MySQL, use the MySQL settings documented in
`backend/.env.example`. Set `FRONTEND_URL` to the exact deployed frontend
origin, and set the frontend's `VITE_API_URL` to the Laravel backend origin.

Create the SQLite file if it does not exist, then migrate:

```bash
touch database/database.sqlite
php artisan migrate
```

Run the backend:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

The order API is available at `http://127.0.0.1:8000/api/orders`.
The development dashboard is at `http://127.0.0.1:8000/dashboard`.
Sign in using the password configured as `ADMIN_PASSWORD`.

## 2. Install the React frontend

In another terminal:

```bash
cd frontend
npm install
npm run dev
```

Open the URL Vite prints, normally `http://localhost:5173`.

During development, Vite proxies `/api` requests to `http://127.0.0.1:8000`.
Keep the Laravel server running while testing order submission.

## Production builds

Build the frontend:

```bash
cd frontend
npm run build
```

Run Laravel migrations in production:

```bash
cd backend
php artisan migrate --force
```

Before deploying, set production values in the hosting environment:

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Set a unique `APP_KEY` and a strong `ADMIN_PASSWORD`.
- Configure a persistent production database; local SQLite is for development.
- Set `FRONTEND_URL` and `VITE_API_URL` to the deployed frontend and backend origins.
- Do not commit `.env` or production credentials.

## Current feature notes

- Customer orders are stored in the Laravel database with selected color quantities.
- The dashboard supports order listing, status changes, and deletion.
- CORS is configured for the `api/*` routes using `FRONTEND_URL`.
- CSV/Excel export is not currently implemented.

### Azure App Service (Linux PHP)

Deploy the contents of `backend/` as the App Service application root, so
`artisan` is located at `/home/site/wwwroot/artisan`. Configure the App Service
startup command as:

```text
bash /home/site/wwwroot/azure-startup.sh
```

The script points the default Nginx site at Laravel's `public/` directory,
requires Laravel's front-controller `try_files` rule, runs production
migrations, caches Laravel configuration, validates Nginx, and reloads it.
Ensure App Service has the MySQL PHP driver and Composer dependencies installed,
and set all production environment variables in App Service Configuration
before starting the application.
