# Laravel CRM System

Laravel CRM System is a production-style customer relationship management application built with Laravel for managing contacts, custom data, files, and audit-ready workflows. It is designed as a portfolio project that demonstrates clean architecture, practical business logic, and API-first thinking in a recruiter-friendly format.

The project goes beyond basic CRUD by supporting dynamic custom fields, duplicate contact merging, AJAX-driven interactions, searchable records, and REST API endpoints that mirror the web experience.

## Features

- Contact management with create, update, delete, and listing flows
- Dynamic custom fields with `text`, `date`, and `select` types
- Contact merge workflow for handling duplicate records
- Profile image and document upload support
- AJAX-based form submission with inline validation feedback
- Search and filtering by keyword, source, and contact status
- Activity log for audit trail and system transparency
- REST API support for CRM integrations and external clients
- MySQL-ready schema with migrations and seeders

## Tech Stack

- Laravel
- PHP 8.2+
- MySQL
- Blade
- JavaScript / Axios-style AJAX
- Laravel Sanctum

## Installation

1. Clone the repository:

```bash
git clone <your-repository-url>
cd <your-project-folder>
```

2. Install dependencies:

```bash
composer install
npm install
```

3. Configure environment variables:

```bash
cp .env.example .env
php artisan key:generate
```

4. Update your database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=orbitcrm
DB_USERNAME=root
DB_PASSWORD=
```

5. Run database migrations and seeders:

```bash
php artisan storage:link
php artisan migrate --seed
```

6. Start the development environment:

```bash
composer run dev
```

## Usage

1. Sign in with your seeded demo user or your own local account setup.
2. Open the contacts dashboard to view, search, and filter CRM records.
3. Create new contacts using the AJAX-powered form and attach files.
4. Add custom field values to store flexible CRM metadata.
5. Merge duplicate contacts and manage records through the API or web UI.

Demo seed credentials:

- Email: `admin@orbitcrm.test`
- Password: `password`

## Screenshots

Add screenshots here after running the project locally:

- `docs/screenshots/dashboard.png` - CRM dashboard and filters
- `docs/screenshots/contact-form.png` - contact creation form
- `docs/screenshots/merge-flow.png` - duplicate merge workflow
- `docs/screenshots/api-response.png` - sample API response

## API Endpoints

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/api/v1/contacts` | Get paginated contacts with search and filters |
| `POST` | `/api/v1/contacts` | Create a new contact |
| `PUT` | `/api/v1/contacts/{id}` | Update an existing contact |
| `DELETE` | `/api/v1/contacts/{id}` | Delete a contact |
| `POST` | `/api/v1/contacts/merge` | Merge duplicate contacts |

All API routes are intended to be protected with `auth:sanctum`.

## Future Improvements

- Role-based permissions and authorization policies
- CSV import/export for bulk contact management
- Notes, reminders, and follow-up scheduling
- Deal and pipeline management
- Automated tests and CI/CD pipeline
- Docker-based local setup

## Why It Stands Out

- Demonstrates Laravel architecture beyond simple CRUD
- Shows real-world CRM concerns like duplicates, flexible metadata, and auditability
- Combines web UI and REST API design in one coherent project
- Suitable for GitHub portfolios, interviews, and recruiter reviews
