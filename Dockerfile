FROM php:8.4.12RC1-zts-alpine3.21

# Install system dependencies
RUN apk add --no-cache \
    postgresql-dev \
    apache2 \
    apache2-utils \
    && rm -rf /var/cache/apk/*

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_pgsql

# Enable Apache mod_rewrite
RUN echo "LoadModule rewrite_module modules/mod_rewrite.so" >> /etc/apache2/httpd.conf

# Set working directory
WORKDIR /var/www/html

# Copy PHP files
COPY api/ /var/www/html/api/

# Set permissions
RUN chown -R apache:apache /var/www/html \
    && chmod -R 755 /var/www/html

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["httpd", "-D", "FOREGROUND"]
