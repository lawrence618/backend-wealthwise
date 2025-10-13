# Multi-stage Dockerfile for Laravel application
# Stage 1: Base PHP image with extensions
FROM php:8.3-fpm-alpine AS base

# Install system dependencies
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    oniguruma-dev \
    libzip-dev \
    icu-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    libxpm-dev \
    postgresql-dev \
    sqlite-dev \
    nodejs \
    npm

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp --with-xpm \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        pdo_pgsql \
        pdo_sqlite \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache

# Install Redis extension
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy composer files
COPY composer.json composer.lock ./

# Copy application code first (needed for artisan)
COPY . .

# Create necessary directories and set permissions
RUN mkdir -p bootstrap/cache storage/logs storage/framework/cache storage/framework/sessions storage/framework/views \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Create minimal .env file for artisan commands
RUN echo "APP_NAME=Laravel" > .env \
    && echo "APP_ENV=local" >> .env \
    && echo "APP_KEY=" >> .env \
    && echo "APP_DEBUG=true" >> .env \
    && echo "APP_URL=http://localhost" >> .env \
    && echo "LOG_CHANNEL=stack" >> .env \
    && echo "LOG_DEPRECATIONS_CHANNEL=null" >> .env \
    && echo "LOG_LEVEL=debug" >> .env \
    && echo "DB_CONNECTION=sqlite" >> .env \
    && echo "DB_DATABASE=/var/www/html/database/database.sqlite" >> .env \
    && echo "BROADCAST_DRIVER=log" >> .env \
    && echo "CACHE_DRIVER=file" >> .env \
    && echo "FILESYSTEM_DISK=local" >> .env \
    && echo "QUEUE_CONNECTION=sync" >> .env \
    && echo "SESSION_DRIVER=file" >> .env \
    && echo "SESSION_LIFETIME=120" >> .env \
    && echo "MEMCACHED_HOST=127.0.0.1" >> .env \
    && echo "REDIS_HOST=127.0.0.1" >> .env \
    && echo "REDIS_PASSWORD=null" >> .env \
    && echo "REDIS_PORT=6379" >> .env \
    && echo "MAIL_MAILER=smtp" >> .env \
    && echo "MAIL_HOST=mailpit" >> .env \
    && echo "MAIL_PORT=1025" >> .env \
    && echo "MAIL_USERNAME=null" >> .env \
    && echo "MAIL_PASSWORD=null" >> .env \
    && echo "MAIL_ENCRYPTION=null" >> .env \
    && echo "MAIL_FROM_ADDRESS=\"hello@example.com\"" >> .env \
    && echo "MAIL_FROM_NAME=\"\${APP_NAME}\"" >> .env \
    && echo "AWS_ACCESS_KEY_ID=" >> .env \
    && echo "AWS_SECRET_ACCESS_KEY=" >> .env \
    && echo "AWS_DEFAULT_REGION=us-east-1" >> .env \
    && echo "AWS_BUCKET=" >> .env \
    && echo "AWS_USE_PATH_STYLE_ENDPOINT=false" >> .env \
    && echo "PUSHER_APP_ID=" >> .env \
    && echo "PUSHER_APP_KEY=" >> .env \
    && echo "PUSHER_APP_SECRET=" >> .env \
    && echo "PUSHER_HOST=" >> .env \
    && echo "PUSHER_PORT=443" >> .env \
    && echo "PUSHER_SCHEME=https" >> .env \
    && echo "PUSHER_APP_CLUSTER=mt1" >> .env \
    && echo "VITE_PUSHER_APP_KEY=\"\${PUSHER_APP_KEY}\"" >> .env \
    && echo "VITE_PUSHER_HOST=\"\${PUSHER_HOST}\"" >> .env \
    && echo "VITE_PUSHER_PORT=\"\${PUSHER_PORT}\"" >> .env \
    && echo "VITE_PUSHER_SCHEME=\"\${PUSHER_SCHEME}\"" >> .env \
    && echo "VITE_PUSHER_APP_CLUSTER=\"\${PUSHER_APP_CLUSTER}\"" >> .env

# Install PHP dependencies
RUN composer install --optimize-autoloader --no-interaction --no-progress

# Install Node dependencies
RUN npm ci --only=production

# Build assets
RUN npm run build

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Stage 2: Development image
FROM base AS development

# Install development dependencies
RUN composer install --optimize-autoloader --no-interaction --no-progress

# Install development tools
RUN apk add --no-cache \
    bash \
    vim \
    nano

# Copy development configuration
COPY docker/php/php-simple.ini /usr/local/etc/php/conf.d/99-dev.ini

# Expose port
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]

# Stage 3: Production image
FROM base AS production

# Remove development dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress \
    && npm prune --production

# Configure PHP for production
RUN echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.memory_consumption=256" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.interned_strings_buffer=8" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.max_accelerated_files=4000" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.revalidate_freq=2" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.fast_shutdown=1" >> /usr/local/etc/php/conf.d/opcache.ini

# Expose port
EXPOSE 9000

# Switch to non-root user
USER www-data

# Start PHP-FPM
CMD ["php-fpm"]

