# WealthWise Laravel Docker Setup

This directory contains Docker configuration files for the WealthWise Laravel backend application.

## 📁 Directory Structure

```
docker/
├── nginx/                 # Nginx configuration
│   ├── default.conf       # Development nginx config
│   ├── nginx-prod.conf    # Production nginx config
│   └── ssl/               # SSL certificates directory
├── php/                   # PHP configuration
│   ├── php.ini            # Development PHP config
│   ├── php-prod.ini       # Production PHP config
│   └── php-dev.ini        # Development PHP config with Xdebug
├── mysql/                 # MySQL configuration
│   ├── my.cnf             # Development MySQL config
│   ├── my-prod.cnf        # Production MySQL config
│   └── backups/           # Database backup directory
├── redis/                 # Redis configuration
│   ├── redis.conf         # Development Redis config
│   └── redis-prod.conf    # Production Redis config
├── scripts/               # Utility scripts
│   ├── docker-setup.sh    # Development setup script
│   ├── docker-prod.sh     # Production deployment script
│   └── backup.sh          # Database backup script
└── env.docker             # Docker environment template
```

## 🚀 Quick Start

### Development Environment

1. **Setup the environment:**
   ```bash
   # Make setup script executable
   chmod +x docker/scripts/docker-setup.sh
   
   # Run setup script
   ./docker/scripts/docker-setup.sh
   ```

2. **Manual setup:**
   ```bash
   # Copy environment file
   cp docker/env.docker .env
   
   # Start containers
   docker-compose up -d --build
   
   # Install dependencies
   docker-compose exec app composer install
   docker-compose exec app npm install
   
   # Run migrations
   docker-compose exec app php artisan migrate
   
   # Generate application key
   docker-compose exec app php artisan key:generate
   ```

### Production Environment

1. **Create production environment file:**
   ```bash
   cp .env.example .env.production
   # Edit .env.production with production values
   ```

2. **Deploy to production:**
   ```bash
   # Make production script executable
   chmod +x docker/scripts/docker-prod.sh
   
   # Run production deployment
   ./docker/scripts/docker-prod.sh
   ```

## 🐳 Docker Services

### Development Services

| Service | Port | Description |
|---------|------|-------------|
| `app` | 9000 | Laravel PHP-FPM application |
| `nginx` | 8080 | Nginx web server |
| `mysql` | 3306 | MySQL database |
| `redis` | 6379 | Redis cache and queue |
| `horizon` | - | Laravel Horizon queue worker |
| `mailhog` | 8025 | Email testing (Web UI) |
| `telescope` | 8000 | Laravel Telescope debugging |

### Production Services

| Service | Port | Description |
|---------|------|-------------|
| `app` | 9000 | Laravel PHP-FPM application |
| `nginx` | 80/443 | Nginx web server (HTTP/HTTPS) |
| `mysql` | 3306 | MySQL database |
| `redis` | 6379 | Redis cache and queue |
| `horizon` | - | Laravel Horizon queue worker |
| `backup` | - | Database backup service |

## 🔧 Configuration

### Environment Variables

Key environment variables for Docker setup:

```bash
# Application
APP_ENV=local|production
APP_DEBUG=true|false
APP_URL=http://localhost:8080

# Database
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=wealthwise
DB_USERNAME=wealthwise
DB_PASSWORD=password

# Redis
REDIS_HOST=redis
REDIS_PORT=6379

# Mail (Development)
MAIL_HOST=mailhog
MAIL_PORT=1025
```

### PHP Configuration

- **Development**: Optimized for debugging with Xdebug
- **Production**: Optimized for performance and security

### MySQL Configuration

- **Development**: Basic configuration for local development
- **Production**: Optimized for performance and reliability

### Redis Configuration

- **Development**: Basic configuration
- **Production**: Security enabled with password protection

## 📋 Common Commands

### Development

```bash
# Start all services
docker-compose up -d

# Stop all services
docker-compose down

# View logs
docker-compose logs -f

# Access application container
docker-compose exec app bash

# Run Artisan commands
docker-compose exec app php artisan [command]

# Run NPM commands
docker-compose exec app npm [command]

# Rebuild containers
docker-compose up -d --build

# View specific service logs
docker-compose logs -f [service_name]
```

### Production

```bash
# Start production services
docker-compose -f docker-compose.prod.yml up -d

# Stop production services
docker-compose -f docker-compose.prod.yml down

# View production logs
docker-compose -f docker-compose.prod.yml logs -f

# Create database backup
docker-compose -f docker-compose.prod.yml exec backup /backup.sh

# Access production container
docker-compose -f docker-compose.prod.yml exec app bash
```

## 🔒 Security Considerations

### Development

- Debug mode enabled
- Xdebug configured for IDE integration
- Mailhog for email testing
- Laravel Telescope for debugging

### Production

- Debug mode disabled
- OPcache enabled for performance
- Security headers configured
- SSL/TLS support
- Database backup automation
- Resource limits configured

## 📊 Monitoring

### Development

- **Laravel Telescope**: http://localhost:8000
- **Mailhog**: http://localhost:8025
- **Application**: http://localhost:8080

### Production

- **Application**: https://your-domain.com
- **Health Check**: https://your-domain.com/health
- **Database Backups**: `docker/mysql/backups/`

## 🛠️ Troubleshooting

### Common Issues

1. **Port conflicts**: Change ports in docker-compose.yml
2. **Permission issues**: Run `chmod -R 755 storage bootstrap/cache`
3. **Database connection**: Ensure MySQL container is running
4. **Redis connection**: Ensure Redis container is running

### Debugging

```bash
# Check container status
docker-compose ps

# View container logs
docker-compose logs [service_name]

# Access container shell
docker-compose exec [service_name] bash

# Check PHP configuration
docker-compose exec app php -i

# Check MySQL status
docker-compose exec mysql mysql -u root -p -e "SHOW PROCESSLIST;"

# Check Redis status
docker-compose exec redis redis-cli ping
```

## 📚 Additional Resources

- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)
- [Laravel Documentation](https://laravel.com/docs)
- [Nginx Documentation](https://nginx.org/en/docs/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Redis Documentation](https://redis.io/documentation)
