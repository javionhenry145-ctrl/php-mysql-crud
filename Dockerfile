
FROM php:8.2-apache

# Allow Apache to read Render Secret Files
RUN groupadd --gid 1000 render-secrets \
    && usermod -a -G render-secrets www-data

# Install MySQL extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache modules
RUN a2enmod rewrite

# Copy application files
COPY . /var/www/html/

WORKDIR /var/www/html

# Configure Apache to use Render's assigned port
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 10000

# Start Apache
CMD ["apache2-foreground"]
