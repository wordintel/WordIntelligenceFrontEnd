#!/bin/bash

echo "🔧 Fixing Laravel permissions..."

# Get current directory
PROJECT_DIR="/home/israel/Downloads/wordintelli-main/GiftShare-Test (copy)/wordintell"
cd "$PROJECT_DIR"

# Stop any running server
echo "⏹️ Stopping Laravel server..."
pkill -f "php artisan serve" 2>/dev/null || true

# Set proper permissions
echo "📁 Setting directory permissions..."
sudo find . -type f -exec chmod 644 {} \; 2>/dev/null || true
sudo find . -type d -exec chmod 755 {} \; 2>/dev/null || true

# Special permissions for storage and cache
echo "🔐 Setting special permissions..."
sudo chmod -R 777 storage
sudo chmod -R 777 bootstrap/cache
sudo chmod -R 777 public/uploads 2>/dev/null || true

# Fix ownership
echo "👤 Fixing ownership..."
sudo chown -R $USER:www-data .
sudo chown -R $USER:www-data storage
sudo chown -R $USER:www-data bootstrap/cache

# Create necessary files
echo "📝 Creating necessary files..."
touch storage/logs/laravel.log
touch storage/logs/laravel-$(date +%Y-%m-%d).log
chmod 664 storage/logs/*.log

# Clear all caches
echo "🧹 Clearing caches..."
php artisan config:clear 2>/dev/null || true
php artisan cache:clear 2>/dev/null || true
php artisan view:clear 2>/dev/null || true
php artisan route:clear 2>/dev/null || true

# Remove problematic cache files
echo "🗑️ Removing cache files..."
rm -rf storage/framework/views/* 2>/dev/null || true
rm -rf storage/framework/cache/* 2>/dev/null || true
rm -rf bootstrap/cache/* 2>/dev/null || true

# Recreate cache directories
echo "📁 Recreating cache directories..."
mkdir -p storage/framework/views
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/cache/data
mkdir -p bootstrap/cache

# Set permissions for newly created directories
echo "🔐 Final permission settings..."
sudo chmod -R 775 storage
sudo chmod -R 775 bootstrap/cache
sudo chmod -R 775 public/storage 2>/dev/null || true

# Verify permissions
echo "✅ Verification..."
ls -la storage/logs/
ls -la storage/framework/
ls -la bootstrap/cache/

echo "🎉 Permission fix complete!"
echo "💡 To start the server: php artisan serve"
