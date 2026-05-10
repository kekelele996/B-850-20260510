FROM php:8.2-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
  libpq-dev \
  git \
  unzip \
  && docker-php-ext-install pdo pdo_pgsql

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy composer files
COPY composer.json ./

# Install dependencies (installing separately to cache layers)
RUN composer install --no-scripts --no-autoloader

# Copy application source
COPY . .

# Finish composer
RUN composer dump-autoload --optimize

# Configure Apache DocumentRoot to point to public folder
# Configure Apache DocumentRoot to point to public folder
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

# Removed redundant sed for sites-available since we copy our own config
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

EXPOSE 80
