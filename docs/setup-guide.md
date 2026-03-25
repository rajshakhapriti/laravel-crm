# Setup Guide

## 1. Install dependencies

```bash
composer install
npm install
```

## 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Set your MySQL connection values in `.env`.

## 3. Run database setup

```bash
php artisan storage:link
php artisan migrate --seed
```

## 4. Start the app

```bash
composer run dev
```

## 5. Demo user

- Email: `admin@orbitcrm.test`
- Password: `password`

## 6. Portfolio demo flow

- Create a contact through the AJAX form
- Add custom field values
- Upload a profile image and supporting document
- Filter the contact list by status or source
- Merge duplicate records and inspect audit history through the API layer
