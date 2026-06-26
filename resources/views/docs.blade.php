@extends('layouts.app')

@section('title', 'Documentation - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
      <div>
        <h1 class="fs-3 mb-1">Documentation</h1>
        <p>This documentation guides you through the setup, usage, and structure of this PHP Laravel version of the GoCart Admin Dashboard.</p>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body p-4">
        <!-- Prerequisites -->
        <div class="mb-4">
          <h2 class="h5 mb-2">Prerequisites</h2>
          <p>Ensure you have the following installed on your local environment:</p>
          <ul class="list-group list-group-flush">
            <li class="list-group-item ps-0">PHP (v8.2 or higher)</li>
            <li class="list-group-item ps-0">Composer (v2.0 or higher)</li>
            <li class="list-group-item ps-0">SQLite Extension (usually bundled with PHP)</li>
          </ul>
        </div>

        <!-- Setup & Installation -->
        <div class="mb-4">
          <h2 class="h5 mb-2">Setup & Installation</h2>
          <ol class="list-group list-group-numbered list-group-flush">
            <li class="list-group-item ps-0">Navigate to the project root directory in your terminal.</li>
            <li class="list-group-item ps-0">
              Install PHP dependencies via Composer:
              <pre class="bg-light border rounded p-3 mt-2"><code>composer install</code></pre>
            </li>
            <li class="list-group-item ps-0">
              Create environment file and set up keys:
              <pre class="bg-light border rounded p-3 mt-2"><code>cp .env.example .env
php artisan key:generate</code></pre>
            </li>
            <li class="list-group-item ps-0">
              Run migrations and seed the database with initial inventory:
              <pre class="bg-light border rounded p-3 mt-2"><code>php artisan migrate --seed</code></pre>
              <small class="text-muted d-block mt-1">This sets up the SQLite database and adds 8 default products along with the admin credentials: <strong>admin@admin.com</strong> / <strong>password</strong>.</small>
            </li>
          </ol>
        </div>

        <!-- Running Locally -->
        <div class="mb-4">
          <h2 class="h5 mb-2">Run the Server</h2>
          <p>To start the local PHP development server:</p>
          <pre class="bg-light border rounded p-3"><code>php artisan serve</code></pre>
          <p>Open <code>http://127.0.0.1:8000</code> in your browser to view the application.</p>
        </div>

        <!-- Project Structure -->
        <div class="mb-4">
          <h2 class="h5 mb-2">Project Structure (Laravel MVC)</h2>
          <pre class="bg-light border rounded p-3"><code>gocart-admin/
├── app/
│   ├── Http/Controllers/    # MVC Controllers (AuthController, DashboardController, etc.)
│   └── Models/              # Eloquent Database Models (Product, User)
├── database/
│   ├── migrations/          # DB Schema Definitions (products, users, sessions)
│   └── seeders/             # Database Initial Seeders (ProductSeeder, DatabaseSeeder)
├── public/
│   └── assets/              # Static frontend assets (style.css, custom chart.js, logos, images)
├── resources/
│   └── views/               # Blade layouts and templates
│       ├── layouts/         # Master layouts (app.blade.php, auth.blade.php)
│       ├── auth/            # Auth pages (login, register)
│       ├── inventory/       # Product CRUD pages (index, create, edit)
│       ├── dashboard/       # Main dashboard layout
│       └── reports.blade.php# Report analytics layout
└── routes/
    └── web.php              # Web Routing Definitions</code></pre>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection