#!/bin/bash

# Render Deployment Script for Laravel
# This script runs during the build phase to prepare the application

set -e

echo "🚀 Starting Laravel deployment..."

# Ensure storage directory exists and has correct permissions
echo "📁 Setting up storage directories..."
mkdir -p storage/logs
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
chmod -R 775 storage bootstrap/cache

# Clear any existing caches
echo "🧹 Clearing application caches..."
php artisan cache:clear 2>/dev/null || true
php artisan config:clear 2>/dev/null || true
php artisan route:clear 2>/dev/null || true

# Run migrations
echo "🗄️  Running database migrations..."
php artisan migrate --force

# Seed database if needed (optional - uncomment if you have seeders)
# echo "🌱 Seeding database..."
# php artisan db:seed --force

# Cache configuration for better performance
echo "⚡ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Deployment completed successfully!"
