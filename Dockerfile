FROM php:8.2-cli

# Install system deps
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Set working dir
WORKDIR /app

# Copy files
COPY . .

# Install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader

# Expose port
EXPOSE 8000

# Start app
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT

