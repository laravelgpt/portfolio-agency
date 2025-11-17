# 🎨 Creative Portfolio - Laravel

A modern, responsive portfolio website built with Laravel 11, featuring a sleek frontend and powerful admin dashboard for content management.

<p align="center">
  <img src="https://laravel.com/img/logomark.min.svg" width="100" alt="Laravel Logo">
</p>

## 📢 Latest Updates

- **Bug Fixes**: Resolved issues with Vite development server, route inconsistencies, and validation mismatches
- **Enhanced Testing**: Added comprehensive test suite with 10 feature tests covering all core functionality
- **Improved Data Models**: Updated database schema to make fields nullable where appropriate
- **Better Factories**: Created model factories for all entities to support testing and seeding

## 🌟 Key Features

- **Responsive Design**: Fully responsive layout that works on all devices
- **Admin Dashboard**: Comprehensive admin panel for managing all content
- **CRUD Operations**: Create, read, update, and delete portfolio items, services, team members, and more
- **Authentication**: User authentication system with Laravel Breeze
- **Theme Toggle**: Light/dark mode toggle for enhanced user experience
- **Modern UI**: Clean, modern interface built with Tailwind CSS
- **SEO Friendly**: Optimized for search engines
- **Comprehensive Testing**: Full test coverage for all core functionality

## 📁 Project Structure

The portfolio is organized into the following main sections:

- **Main**: Homepage content and hero section
- **Services**: Services offered with icons and descriptions
- **Portfolio**: Project showcase with detailed modals
- **About**: Company/about section with multiple content blocks
- **Team**: Team member profiles
- **Contact**: Contact form with message storage

## 🛠️ Technology Stack

- **Backend**: Laravel 11 with PHP 8.2+
- **Frontend**: Blade templates, Tailwind CSS, Alpine.js
- **Database**: SQLite (default) with easy configuration for MySQL/PostgreSQL
- **Asset Management**: Vite for bundling
- **Authentication**: Laravel Breeze for scaffolding
- **Testing**: PHPUnit with comprehensive feature tests

## 🚀 Getting Started

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite (or MySQL/PostgreSQL)

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/laravelgpt/portfolio-agency.git
   cd portfolio
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install JavaScript dependencies:
   ```bash
   npm install
   ```

4. Set up environment file:
   ```bash
   cp .env.example .env
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Set up database:
   ```bash
   touch database/database.sqlite
   ```
   (Or configure your database in `.env`)

7. Run migrations:
   ```bash
   php artisan migrate
   ```

8. Seed the database (optional but recommended):
   ```bash
   php artisan db:seed
   ```

9. Compile assets:
   ```bash
   npm run dev
   ```

10. Start the development server:
    ```bash
    php artisan serve
    ```

Your portfolio will be available at `http://localhost:8000`

Admin dashboard: `http://localhost:8000/admin` (after logging in)

### Default Login Credentials

After seeding the database, you can log in with:

- Admin: `admin@portfolio.com` / `password`
- Test User: `test@example.com` / `password`

## 🎨 Frontend Features

- Responsive navigation with smooth scrolling
- Portfolio grid with modal details
- Theme toggle (light/dark mode)
- Animated elements with AOS (Animate On Scroll)
- Contact form with validation

## 🔧 Admin Dashboard

The admin dashboard allows you to manage all aspects of your portfolio:

- **Main Content**: Update hero section content
- **Services**: Add, edit, and remove services
- **Portfolios**: Manage project showcase
- **About Sections**: Update about content
- **Team Members**: Add team profiles
- **Contact Messages**: View messages from visitors

Access the dashboard by logging in and navigating to `/admin`.

## 🧪 Testing

Run tests with:

```bash
php artisan test
```

The test suite includes:
- Homepage loading test
- Main section CRUD operations
- Services CRUD operations
- Portfolio CRUD operations
- About section CRUD operations
- Team member CRUD operations
- Contact form functionality
- Admin dashboard access
- User authentication
- Validation error handling

## 📦 Custom Artisan Commands

- `php artisan seed:all`: Seed the entire database with sample data
- `php artisan portfolio:seed`: Seed only portfolio data
- `php artisan users:seed`: Seed only user data

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Support

If you have any questions or issues, please open an issue on GitHub.