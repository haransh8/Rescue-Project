# Stage 1: Build assets
FROM node:20 as assets-builder
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# Stage 2: Main Application (Debian-based)
FROM php:8.4-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    nginx \
    supervisor \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libonig-dev \
    libssl-dev \
    libzstd-dev \
    zip \
    unzip \
    git \
    pkg-config \
    dos2unix \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install mbstring gd zip bcmath pcntl posix \
    && pecl install mongodb redis \
    && docker-php-ext-enable mongodb redis

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy application files
COPY . .
COPY --from=assets-builder /app/public/build ./public/build

# Install dependencies (ignoring scripts to avoid boot errors during build)
RUN composer install --no-dev --optimize-autoloader --no-scripts

# Setup Nginx and Supervisor
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisord.conf

# Configure PHP-FPM to not clear environment variables so Render env vars are accessible at runtime
RUN echo "clear_env = no" >> /usr/local/etc/php-fpm.d/www.conf

# Set permissions
RUN usermod -aG www-data nginx || true
RUN chown -R www-data:www-data storage bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache
RUN dos2unix docker/entrypoint.sh
RUN chmod +x docker/entrypoint.sh

EXPOSE 80

# Start command
ENTRYPOINT ["docker/entrypoint.sh"]
