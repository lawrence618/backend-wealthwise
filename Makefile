# WealthWise Laravel Docker Makefile
# Provides convenient commands for Docker management

.PHONY: help setup dev prod stop clean logs shell artisan npm test backup

# Default target
help:
	@echo "WealthWise Laravel Docker Commands"
	@echo "=================================="
	@echo ""
	@echo "Development:"
	@echo "  setup     - Initial setup of development environment"
	@echo "  dev       - Start development environment"
	@echo "  stop      - Stop all containers"
	@echo "  clean     - Clean up containers and volumes"
	@echo ""
	@echo "Production:"
	@echo "  prod      - Deploy to production"
	@echo "  prod-stop - Stop production environment"
	@echo ""
	@echo "Utilities:"
	@echo "  logs      - View container logs"
	@echo "  shell     - Access application container shell"
	@echo "  artisan   - Run Artisan command (usage: make artisan CMD='migrate')"
	@echo "  npm       - Run NPM command (usage: make npm CMD='install')"
	@echo "  test      - Run tests"
	@echo "  backup    - Create database backup"
	@echo ""

# Development setup
setup:
	@echo "🚀 Setting up WealthWise Laravel development environment..."
	@chmod +x docker/scripts/docker-setup.sh
	@./docker/scripts/docker-setup.sh

# Start development environment
dev:
	@echo "🏗️  Starting development environment..."
	@docker-compose up -d --build
	@echo "✅ Development environment started!"
	@echo "🌐 Application: http://localhost:8080"
	@echo "🔍 Telescope: http://localhost:8000"
	@echo "📧 Mailhog: http://localhost:8025"

# Stop all containers
stop:
	@echo "🛑 Stopping all containers..."
	@docker-compose down
	@echo "✅ All containers stopped!"

# Clean up containers and volumes
clean:
	@echo "🧹 Cleaning up containers and volumes..."
	@docker-compose down -v --remove-orphans
	@docker system prune -f
	@echo "✅ Cleanup completed!"

# Production deployment
prod:
	@echo "🚀 Deploying to production..."
	@chmod +x docker/scripts/docker-prod.sh
	@./docker/scripts/docker-prod.sh

# Stop production environment
prod-stop:
	@echo "🛑 Stopping production environment..."
	@docker-compose -f docker-compose.prod.yml down
	@echo "✅ Production environment stopped!"

# View logs
logs:
	@docker-compose logs -f

# Access application container shell
shell:
	@docker-compose exec app bash

# Run Artisan command
artisan:
	@docker-compose exec app php artisan $(CMD)

# Run NPM command
npm:
	@docker-compose exec app npm $(CMD)

# Run tests
test:
	@echo "🧪 Running tests..."
	@docker-compose exec app php artisan test
	@echo "✅ Tests completed!"

# Create database backup
backup:
	@echo "💾 Creating database backup..."
	@docker-compose exec mysql mysqldump -u root -p$(shell grep DB_PASSWORD .env | cut -d '=' -f2) $(shell grep DB_DATABASE .env | cut -d '=' -f2) > backup_$(shell date +%Y%m%d_%H%M%S).sql
	@echo "✅ Database backup created!"

# Install dependencies
install:
	@echo "📦 Installing dependencies..."
	@docker-compose exec app composer install
	@docker-compose exec app npm install
	@echo "✅ Dependencies installed!"

# Build assets
build:
	@echo "🎨 Building assets..."
	@docker-compose exec app npm run build
	@echo "✅ Assets built!"

# Run migrations
migrate:
	@echo "🗄️  Running migrations..."
	@docker-compose exec app php artisan migrate
	@echo "✅ Migrations completed!"

# Clear caches
cache-clear:
	@echo "🧹 Clearing caches..."
	@docker-compose exec app php artisan config:clear
	@docker-compose exec app php artisan cache:clear
	@docker-compose exec app php artisan route:clear
	@docker-compose exec app php artisan view:clear
	@echo "✅ Caches cleared!"

# Generate application key
key-generate:
	@echo "🔑 Generating application key..."
	@docker-compose exec app php artisan key:generate
	@echo "✅ Application key generated!"

# Show container status
status:
	@echo "📊 Container status:"
	@docker-compose ps

# Show container resource usage
stats:
	@echo "📈 Container resource usage:"
	@docker stats --no-stream

# Restart specific service
restart:
	@docker-compose restart $(SERVICE)

# Update containers
update:
	@echo "🔄 Updating containers..."
	@docker-compose pull
	@docker-compose up -d --build
	@echo "✅ Containers updated!"




