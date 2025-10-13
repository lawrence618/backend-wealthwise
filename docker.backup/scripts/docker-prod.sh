#!/bin/bash

# Docker production deployment script for WealthWise Laravel backend
# This script deploys the application to production

set -e

echo "🚀 Deploying WealthWise Laravel to production..."

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker is not running. Please start Docker and try again."
    exit 1
fi

# Check if Docker Compose is available
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose is not installed. Please install Docker Compose and try again."
    exit 1
fi

# Check if production environment file exists
if [ ! -f .env.production ]; then
    echo "❌ Production environment file (.env.production) not found."
    echo "Please create .env.production with production configuration."
    exit 1
fi

# Create necessary directories
echo "📁 Creating necessary directories..."
mkdir -p storage/logs
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache
mkdir -p docker/nginx/ssl
mkdir -p docker/mysql/backups

# Set proper permissions
echo "🔐 Setting proper permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Copy production environment
echo "📋 Setting up production environment..."
cp .env.production .env

# Build and start production containers
echo "🏗️  Building and starting production containers..."
docker-compose -f docker-compose.prod.yml up -d --build

# Wait for database to be ready
echo "⏳ Waiting for database to be ready..."
sleep 15

# Run database migrations
echo "🗄️  Running database migrations..."
docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force

# Install Composer dependencies (production)
echo "📦 Installing Composer dependencies..."
docker-compose -f docker-compose.prod.yml exec app composer install --no-dev --optimize-autoloader

# Install NPM dependencies and build assets
echo "🎨 Installing NPM dependencies and building assets..."
docker-compose -f docker-compose.prod.yml exec app npm ci --only=production
docker-compose -f docker-compose.prod.yml exec app npm run build

# Clear and cache configuration
echo "🧹 Clearing and caching configuration..."
docker-compose -f docker-compose.prod.yml exec app php artisan config:clear
docker-compose -f docker-compose.prod.yml exec app php artisan config:cache
docker-compose -f docker-compose.prod.yml exec app php artisan route:cache
docker-compose -f docker-compose.prod.yml exec app php artisan view:cache

# Set up SSL certificates (if provided)
if [ -f "docker/nginx/ssl/cert.pem" ] && [ -f "docker/nginx/ssl/key.pem" ]; then
    echo "🔒 SSL certificates found. Configuring HTTPS..."
else
    echo "⚠️  SSL certificates not found. Using HTTP only."
    echo "   To enable HTTPS, place cert.pem and key.pem in docker/nginx/ssl/"
fi

# Create initial database backup
echo "💾 Creating initial database backup..."
docker-compose -f docker-compose.prod.yml exec backup /backup.sh

echo "✅ Production deployment completed successfully!"
echo ""
echo "🌐 Application URLs:"
echo "   - Web: https://your-domain.com (or http://your-server-ip)"
echo ""
echo "📋 Production commands:"
echo "   - Start: docker-compose -f docker-compose.prod.yml up -d"
echo "   - Stop: docker-compose -f docker-compose.prod.yml down"
echo "   - Logs: docker-compose -f docker-compose.prod.yml logs -f"
echo "   - Backup: docker-compose -f docker-compose.prod.yml exec backup /backup.sh"
echo "   - Artisan: docker-compose -f docker-compose.prod.yml exec app php artisan [command]"
echo ""
echo "🔧 Monitoring:"
echo "   - Check container status: docker-compose -f docker-compose.prod.yml ps"
echo "   - View logs: docker-compose -f docker-compose.prod.yml logs -f [service]"
echo "   - Database backup location: docker/mysql/backups/"




