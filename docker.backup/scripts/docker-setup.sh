#!/bin/bash

# Docker setup script for WealthWise Laravel backend
# This script sets up the development environment

set -e

echo "🚀 Setting up WealthWise Laravel Docker environment..."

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

# Create necessary directories
echo "📁 Creating necessary directories..."
mkdir -p storage/logs
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache
mkdir -p docker/nginx/ssl

# Set proper permissions
echo "🔐 Setting proper permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Copy environment file if it doesn't exist
if [ ! -f .env ]; then
    echo "📋 Creating .env file from docker/env.docker..."
    cp docker/env.docker .env
    echo "✅ .env file created. Please update the configuration as needed."
fi

# Generate application key if not set
if ! grep -q "APP_KEY=" .env || grep -q "APP_KEY=$" .env; then
    echo "🔑 Generating application key..."
    docker-compose run --rm app php artisan key:generate
fi

# Build and start containers
echo "🏗️  Building and starting containers..."
docker-compose up -d --build

# Wait for database to be ready
echo "⏳ Waiting for database to be ready..."
sleep 10

# Run database migrations
echo "🗄️  Running database migrations..."
docker-compose exec app php artisan migrate --force

# Install Composer dependencies
echo "📦 Installing Composer dependencies..."
docker-compose exec app composer install

# Install NPM dependencies and build assets
echo "🎨 Installing NPM dependencies and building assets..."
docker-compose exec app npm install
docker-compose exec app npm run build

# Clear and cache configuration
echo "🧹 Clearing and caching configuration..."
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache

echo "✅ Docker setup completed successfully!"
echo ""
echo "🌐 Application URLs:"
echo "   - Web: http://localhost:8080"
echo "   - Telescope: http://localhost:8000"
echo "   - Mailhog: http://localhost:8025"
echo ""
echo "📋 Useful commands:"
echo "   - Start: docker-compose up -d"
echo "   - Stop: docker-compose down"
echo "   - Logs: docker-compose logs -f"
echo "   - Shell: docker-compose exec app bash"
echo "   - Artisan: docker-compose exec app php artisan [command]"
echo "   - NPM: docker-compose exec app npm [command]"




