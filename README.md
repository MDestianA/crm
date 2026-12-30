# CRM System

Aplikasi Customer Relationship Management (CRM) berbasis web yang dikembangkan menggunakan Laravel untuk membantu pengelolaan data pelanggan, kontak, aktivitas, dan tugas dalam satu sistem terintegrasi.


## Tech Stack

- PHP 8.3
- Laravel 12
- MySQL
- Tailwind CSS
- Alpine.js
- Vite
- TailAdmin (Dashboard Template)

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- MySQL

## Installation

1. Clone repository:

   ```bash
   git clone https://github.com/USERNAME/REPOSITORY.git
   cd REPOSITORY
   ```

2. Install dependencies:

   ```bash
   composer install
   npm install
   ```

3. Configure environment:

   ```bash
   cp .env.example .env
   ```

4. Generate application key:

   ```bash
   php artisan key:generate
   ```

5. Configure database in `.env`.

6. Run migrations:

   ```bash
   php artisan migrate --seed
   ```

7. Build frontend assets:

   ```bash
   npm run build
   ```

8. Start development server:

   ```bash
   php artisan serve
   ```

## User Roles

| Role | Permissions |
|---|---|
| Admin | Manage CRM data and system operations |
| Staff | Manage assigned CRM activities and tasks |

## License

This project was developed for learning and portfolio purposes. The dashboard UI uses TailAdmin as its template foundation.
