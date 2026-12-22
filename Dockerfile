# Dockerfile for Ai-cms (CI4) - Apache/PHP
FROM php:8.1-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libicu-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    nodejs \
    npm

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip intl

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy existing application directory contents
COPY . /var/www/html

# Copy existing application directory permissions
COPY --chown=www-data:www-data . /var/www/html

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader

# Install Node dependencies and build assets (if applicable)
# RUN npm install && npm run build

# Create storage link
RUN php artisan storage:link || true  # CI4 equivalent if needed

# Set permissions
RUN chown -R www-data:www-data /var/www/html/writable

# Expose port 80
EXPOSE 80

# Serve the CodeIgniter public directory
RUN sed -ri 's!/var/www/html! /var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's!<Directory /var/www/>!<Directory /var/www/>!g' /etc/apache2/apache2.conf \
    && a2enmod rewrite

# Start Apache
CMD ["apache2-foreground"]