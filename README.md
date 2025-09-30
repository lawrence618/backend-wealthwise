# WealthWise Backend - Laravel API

This is the backend API for the WealthWise financial management application, built with Laravel 11.

## Project Structure

The project follows a modular architecture with clear separation of concerns:

### Core Application Structure

```
app/
├── Console/Commands/          # Artisan commands
├── Exceptions/               # Custom exception handlers
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── V1/          # API v1 controllers
│   │   │   └── V2/          # API v2 controllers (future)
│   │   └── Web/             # Web controllers
│   ├── Middleware/           # Custom middleware
│   ├── Requests/             # Form request validation
│   └── Resources/            # API resource transformers
├── Jobs/                     # Queue jobs
├── Listeners/                # Event listeners
├── Mail/                     # Mail classes
├── Models/                   # Eloquent models
│   ├── Traits/              # Model traits
│   └── Scopes/              # Query scopes
├── Notifications/            # Notification classes
├── Observers/                # Model observers
├── Policies/                 # Authorization policies
├── Providers/                # Service providers
├── Repositories/             # Data access layer
├── Scopes/                   # Global query scopes
├── Services/                 # Business logic services
│   ├── Auth/                # Authentication services
│   ├── Financial/           # Financial services
│   ├── User/                # User management services
│   ├── Notification/        # Notification services
│   ├── Analytics/           # Analytics services
│   ├── Integration/         # Third-party integrations
│   ├── Validation/          # Validation services
│   ├── Email/               # Email services
│   ├── File/                # File management services
│   ├── Payment/             # Payment processing services
│   ├── Report/              # Reporting services
│   ├── Audit/               # Audit logging services
│   ├── Logging/             # Logging services
│   ├── Queue/               # Queue management services
│   └── Background/          # Background job services
├── Traits/                   # Reusable traits
├── Validators/               # Custom validators
└── View/Components/          # Blade components
```

### Configuration Structure

```
config/
├── api.php                  # API configuration
├── services.php             # Third-party services
├── queue.php                # Queue configuration
├── mail.php                 # Mail configuration
├── payment.php              # Payment services config
├── notification.php         # Notification services config
├── analytics.php            # Analytics services config
├── integration.php          # Integration services config
├── validation.php           # Validation rules config
├── email.php                # Email templates config
├── file.php                 # File storage config
├── report.php               # Reporting config
├── audit.php                # Audit logging config
├── logging.php              # Logging configuration
└── background.php           # Background jobs config
```

### Database Structure

```
database/
├── migrations/
│   ├── auth/                # Authentication migrations
│   ├── financial/           # Financial data migrations
│   ├── user/                # User data migrations
│   ├── notification/        # Notification migrations
│   ├── analytics/           # Analytics migrations
│   ├── integration/         # Integration migrations
│   ├── validation/          # Validation migrations
│   ├── email/               # Email migrations
│   ├── file/                # File storage migrations
│   ├── payment/             # Payment migrations
│   ├── report/              # Report migrations
│   ├── audit/               # Audit migrations
│   ├── logging/             # Logging migrations
│   └── background/          # Background job migrations
├── seeders/                 # Database seeders
└── factories/               # Model factories
```

### API Routes Structure

```
routes/
├── api/
│   ├── v1.php              # API v1 routes
│   └── v2.php              # API v2 routes (future)
├── web.php                 # Web routes
├── console.php             # Console routes
└── channels.php            # Broadcasting channels
```

### Testing Structure

```
tests/
├── Feature/                # Feature tests
│   ├── Api/               # API tests
│   │   ├── V1/            # API v1 tests
│   │   └── V2/            # API v2 tests
│   ├── Web/               # Web tests
│   ├── Auth/              # Authentication tests
│   ├── Financial/         # Financial feature tests
│   ├── User/              # User management tests
│   ├── Notification/      # Notification tests
│   ├── Analytics/         # Analytics tests
│   ├── Integration/       # Integration tests
│   ├── Validation/        # Validation tests
│   ├── Email/             # Email tests
│   ├── File/              # File management tests
│   ├── Payment/           # Payment tests
│   ├── Report/            # Report tests
│   ├── Audit/             # Audit tests
│   ├── Logging/           # Logging tests
│   └── Background/        # Background job tests
├── Unit/                   # Unit tests
├── Browser/                # Browser tests
└── Helpers/                # Test helpers
```

### Storage Structure

```
storage/
├── app/
│   ├── private/            # Private files
│   ├── public/             # Public files
│   ├── financial/          # Financial documents
│   ├── user/               # User files
│   ├── notification/       # Notification files
│   ├── analytics/          # Analytics data
│   ├── integration/        # Integration files
│   ├── validation/         # Validation files
│   ├── email/              # Email attachments
│   ├── file/               # General files
│   ├── payment/            # Payment receipts
│   ├── report/             # Generated reports
│   ├── audit/              # Audit logs
│   ├── logging/            # Log files
│   └── background/         # Background job files
├── framework/              # Framework cache
└── logs/                   # Application logs
```

### Resources Structure

```
resources/
├── views/                  # Blade templates
│   ├── auth/              # Authentication views
│   ├── financial/         # Financial views
│   ├── user/              # User views
│   ├── notification/      # Notification views
│   ├── analytics/         # Analytics views
│   ├── integration/       # Integration views
│   ├── validation/        # Validation views
│   ├── email/             # Email templates
│   ├── file/              # File views
│   ├── payment/           # Payment views
│   ├── report/            # Report views
│   ├── audit/             # Audit views
│   ├── logging/           # Logging views
│   ├── background/        # Background job views
│   ├── components/        # Blade components
│   ├── layouts/           # Layout templates
│   └── partials/          # Partial templates
├── lang/                   # Language files
├── css/                    # Stylesheets
├── js/                     # JavaScript files
└── assets/                 # Static assets
```

### Public Structure

```
public/
├── assets/                 # Static assets
│   ├── images/            # Images
│   ├── icons/             # Icons
│   ├── fonts/             # Fonts
│   ├── documents/         # Documents
│   ├── financial/         # Financial assets
│   ├── user/              # User assets
│   ├── notification/      # Notification assets
│   ├── analytics/         # Analytics assets
│   ├── integration/       # Integration assets
│   ├── validation/        # Validation assets
│   ├── email/             # Email assets
│   ├── file/              # File assets
│   ├── payment/           # Payment assets
│   ├── report/            # Report assets
│   ├── audit/             # Audit assets
│   ├── logging/           # Logging assets
│   └── background/        # Background job assets
└── uploads/               # User uploads
```

### Documentation Structure

```
docs/
├── api/                    # API documentation
├── deployment/             # Deployment guides
├── development/            # Development guides
├── testing/                # Testing guides
├── security/               # Security documentation
├── performance/            # Performance guides
├── monitoring/             # Monitoring guides
├── maintenance/            # Maintenance guides
├── user/                   # User documentation
├── admin/                  # Admin documentation
├── financial/              # Financial module docs
├── user/                   # User module docs
├── notification/           # Notification module docs
├── analytics/              # Analytics module docs
├── integration/            # Integration module docs
├── validation/             # Validation module docs
├── email/                  # Email module docs
├── file/                   # File module docs
├── payment/                # Payment module docs
├── report/                 # Report module docs
├── audit/                  # Audit module docs
├── logging/                # Logging module docs
└── background/             # Background job docs
```

### Scripts and Tools

```
scripts/
├── deployment/             # Deployment scripts
├── maintenance/            # Maintenance scripts
├── backup/                 # Backup scripts
├── monitoring/             # Monitoring scripts
├── testing/                # Testing scripts
├── development/            # Development scripts
└── [module]/               # Module-specific scripts

tools/
├── deployment/             # Deployment tools
├── monitoring/             # Monitoring tools
├── testing/                # Testing tools
├── development/            # Development tools
└── [module]/               # Module-specific tools
```

## Key Features

- **Modular Architecture**: Clear separation of concerns with dedicated modules
- **API Versioning**: Support for multiple API versions (v1, v2)
- **Comprehensive Testing**: Feature, unit, and browser tests
- **Multi-language Support**: 50+ language support
- **Background Processing**: Queue-based background job processing
- **Audit Logging**: Comprehensive audit trail
- **Security**: Built-in security features and best practices
- **Documentation**: Comprehensive documentation for all modules

## Getting Started

1. Clone the repository
2. Install dependencies: `composer install`
3. Copy environment file: `cp .env.example .env`
4. Generate application key: `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Seed database: `php artisan db:seed`
7. Start development server: `php artisan serve`

## API Documentation

API documentation is available at `/api/docs` when the application is running.

## Testing

Run tests using:
- `php artisan test` - Run all tests
- `php artisan test --filter=AuthTest` - Run specific test
- `php artisan test --coverage` - Run tests with coverage

## Contributing

Please follow the established coding standards and create appropriate tests for new features.
