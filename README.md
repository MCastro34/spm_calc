# SPM System

A web application for managing and completing **Sensory Processing Measure (SPM)** assessments.

The system provides a digital workflow for collecting responses, calculating scores, and managing assessment records through a Laravel API and Vue.js frontend.

## Technology Stack

### Backend

- Laravel 12
- PHP 8.2+
- MySQL
- Laravel Sanctum

### Frontend

- Vue.js 3
- Vue Router
- Axios
- Vite

## Features

- User authentication and authorization
- Digital SPM assessment forms
- Form submission and validation
- Assessment score calculation
- Results dashboard
- Responsive user interface
- REST API architecture

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8+
- Git

## Installation

### Clone Repository

```bash
git clone <repository-url>
cd spm-system
```

### Install Backend Dependencies

```bash
composer install
```

### Configure Environment

```bash
cp .env.example .env
```

Update the database credentials inside `.env`.

Generate the application key:

```bash
php artisan key:generate
```

### Run Database Migrations

```bash
php artisan migrate
```

If seeders are available:

```bash
php artisan db:seed
```

### Install Frontend Dependencies

```bash
npm install
```

## Running the Application

After completing the installation steps, start the application with:

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

or the port displayed in your terminal (for example, `http://127.0.0.1:8600`).

### Development Notes

This project uses Laravel as the application server and serves the Vue.js frontend through Laravel.

A separate Vue development server is **not required** to run the application. Once the frontend assets have been installed and built, the application can be accessed directly through the Laravel server.

If frontend dependencies change, rebuild the assets using:

```bash
npm install
npm run build
```

For active frontend development with hot module reloading (HMR), you may optionally run:

```bash
npm run dev
```

alongside:

```bash
php artisan serve
```

## Build for Production

```bash
npm run build
```

## Project Structure

```text
app/
├── Http/
├── Models/
├── Services/

resources/
└── js/
    ├── components/
    ├── pages/
    ├── router/
    └── stores/

database/
├── migrations/
└── seeders/

routes/
├── api.php
└── web.php
```

## API Authentication

Authentication is handled using Laravel Sanctum.

Protected endpoints require a valid authenticated session or API token.

## Testing

Run backend tests:

```bash
php artisan test
```

Run frontend linting:

```bash
npm run lint
```

## License

This project is licensed under the MIT License.
