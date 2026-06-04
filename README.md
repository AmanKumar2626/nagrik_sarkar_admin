# Social Welfare Admin Panel

Laravel-based admin panel for managing social welfare applications.

The project uses the Sneat Laravel admin template for the UI, but the
application-specific part of this codebase focuses on application tracking and
review workflows.

## Overview

This admin panel provides authenticated access to:

- Dashboard pages
- Profile management
- Application lists for:
  - New
  - Pending
  - Approved
  - Rejected

Application data is currently loaded from `resources/data/application.json`
and filtered in `ApplicationController`.

## Requirements

- PHP 8.2 or later
- Composer
- Node.js and npm

## Setup

1. Install PHP dependencies:

```bash
composer install
```

2. Copy and configure the environment file:

```bash
cp .env.example .env
php artisan key:generate
```

3. Install frontend dependencies:

```bash
npm install
```

4. Run database migrations if your setup uses them:

```bash
php artisan migrate
```

5. Start the Vite dev server:

```bash
npm run dev
```

6. In a separate terminal, start the Laravel server:

```bash
php artisan serve
```

## Application Routes

Protected application routes live under the `applications` prefix:

- `/applications/new`
- `/applications/pending`
- `/applications/approved`
- `/applications/rejected`

These routes require authentication.

## Data Source

The current implementation reads application records from:

```text
resources/data/application.json
```

If that file is missing, the controller returns a 404 response.

## Notes

- The project still contains the original Sneat template structure and many
  starter routes/components.
- If you want, the README can be expanded with screenshots, deployment steps,
  or role-based workflow documentation.
