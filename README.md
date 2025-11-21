# Todo Claudie

A modern note-taking and task management application built with Laravel 12 and Filament 4.

## 🚀 Features

- **📝 Notes Management** - Create, edit, and organize notes with rich text support
- **📁 Categories** - Organize notes into customizable categories
- **🏷️ Tags** - Tag notes for easy filtering and discovery
- **🎨 Custom Dashboard** - Personalized dashboard with widgets and statistics
- **🌓 Dark Mode** - Beautiful light and dark themes
- **🔐 Custom Auth Pages** - Stunning authentication pages with Filament Auth Designer
- **🌍 Multi-language Ready** - Complete translation system
- **📊 Analytics** - Track note creation, popular tags, and category distribution
- **🎯 Quick Actions** - Bulk operations and advanced filtering
- **📱 Responsive Design** - Works seamlessly on all devices

## 🛠️ Tech Stack

- **Backend**: Laravel 12
- **Admin Panel**: Filament 4
- **Frontend**: Livewire 3, Alpine.js 3, Tailwind CSS 4
- **Database**: SQLite (configurable)
- **Testing**: PHPUnit 11
- **Code Quality**: Laravel Pint, PHPStan

## 📋 Requirements

- PHP 8.4+
- Composer
- Node.js & NPM
- SQLite (or your preferred database)

## 🚀 Quick Start

### Installation

```bash
# Clone the repository
git clone <repository-url>
cd todo-claudie

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations and seeders
php artisan migrate --seed

# Build assets
npm run build
```

### Development

```bash
# Start the development server
php artisan serve

# Start Vite dev server (in another terminal)
npm run dev
```

### Access the Application

- **Frontend**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin

## 📚 Documentation

Comprehensive documentation is available in the [`docs/`](docs/) directory:

- **[Getting Started](docs/START_HERE.md)** - Project overview and setup
- **[Documentation Index](docs/INDEX.md)** - Complete documentation catalog
- **[Dashboard Guide](docs/DASHBOARD_USER_GUIDE.md)** - Dashboard features and customization
- **[Auth Designer](docs/FILAMENT_AUTH_DESIGNER_INTEGRATION.md)** - Auth page customization
- **[Translation System](docs/FILAMENT_TRANSLATION_COMPLETE.md)** - Localization guide
- **[Tasks](docs/tasks.md)** - Current development tasks

### Quick Links

- [Feature Integration Guides](docs/INDEX.md#feature-integration-guides)
- [Testing Documentation](docs/RESOURCE_TESTS_COMPLETE.md)
- [Project Management](docs/INDEX.md#project-management)

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --filter=NoteResourceTest

# Run with coverage
php artisan test --coverage
```

## 🎨 Customization

### Dashboard
The dashboard is fully customizable with drag-and-drop widgets. See the [Dashboard User Guide](docs/DASHBOARD_USER_GUIDE.md) for details.

### Authentication Pages
Custom authentication layouts powered by Filament Auth Designer. Add your background images to `public/assets/auth/`. See [integration guide](docs/FILAMENT_AUTH_DESIGNER_INTEGRATION.md).

### Theme
Dark mode is enabled by default. Users can toggle between light/dark/system themes.

## 📦 Key Packages

- **[Filament](https://filamentphp.com/)** - Admin panel and forms
- **[Filament Auth Designer](https://github.com/caresome/filament-auth-designer)** - Custom auth pages
- **[Livewire](https://livewire.laravel.com/)** - Dynamic interfaces
- **[Alpine.js](https://alpinejs.dev/)** - JavaScript framework
- **[Tailwind CSS](https://tailwindcss.com/)** - Utility-first CSS

## 🔧 Development Tools

```bash
# Format code
./vendor/bin/pint

# Check code style
./vendor/bin/pint --test

# Run static analysis
./vendor/bin/phpstan analyse

# Clear caches
php artisan optimize:clear
```

## 🌍 Localization

The application includes a complete translation system. Language files are located in `lang/en/`.

To add a new language, create a new directory in `lang/` (e.g., `lang/es/`) and copy the translation files.

## 📝 Project Structure

```
.
├── app/
│   ├── Filament/          # Filament resources, pages, widgets
│   ├── Http/              # Controllers and requests
│   └── Models/            # Eloquent models
├── database/
│   ├── factories/         # Model factories
│   ├── migrations/        # Database migrations
│   └── seeders/           # Database seeders
├── docs/                  # 📚 Project documentation
├── lang/                  # Translation files
├── resources/
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── views/             # Blade templates
├── routes/                # Application routes
└── tests/                 # Test suites
    ├── Feature/           # Feature tests
    └── Unit/              # Unit tests
```

## 🤝 Contributing

1. Check [current tasks](docs/tasks.md)
2. Create a feature branch
3. Write tests for new features
4. Ensure code passes `./vendor/bin/pint`
5. Submit a pull request

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🙏 Credits

Built with:
- [Laravel](https://laravel.com)
- [Filament](https://filamentphp.com)
- [Livewire](https://livewire.laravel.com)
- [Alpine.js](https://alpinejs.dev)
- [Tailwind CSS](https://tailwindcss.com)

---

**For detailed documentation, visit the [`docs/`](docs/) directory.**
