FROM php:8.2-apache

# Install system dependencies and PostgreSQL client headers
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_pgsql

# Enable useful Apache modules
RUN a2enmod rewrite headers

# Ensure Apache serves main.php by default
RUN printf "<IfModule mod_dir.c>\n    DirectoryIndex main.php index.php index.html\n</IfModule>\n" > /etc/apache2/conf-available/dirindex.conf \
    && a2enconf dirindex

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY . /var/www/html/

# Copy php.ini if present
COPY php.ini /usr/local/etc/php/conf.d/php.ini

# Permissions
RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

# Expose HTTP port
EXPOSE 80

# Default Apache CMD provided by base image
