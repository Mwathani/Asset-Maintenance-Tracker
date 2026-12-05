# Use the Alpine-based PHP 8.3 image for security and small footprint
FROM php:8.3-alpine

# Install system dependencies and build tools for PHP extensions
RUN apk add --no-cache \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    zip \
    unzip \
    git \
    icu-dev \
    libxml2-dev \
    oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql intl bcmath opcache

# Set the working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN git config --global --add safe.directory /var/www/html
RUN composer install --no-dev --optimize-autoloader

# Set permissions for Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Expose port 8000 (standard for PHP built-in server or Octane)
EXPOSE 8000

# Using the PHP built-in server for a lighter runtime on 4GB RAM
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]