# ── PHP 8.2 + Apache ─────────────────────────────────────────
FROM php:8.2-apache

# Enable required PHP extensions
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache mod_rewrite (for clean URLs if needed later)
RUN a2enmod rewrite

# Copy project files into Apache's document root
COPY . /var/www/html/

# Ensure the uploads directory exists and is writable
RUN mkdir -p /var/www/html/assets/uploads/notes \
    && chown -R www-data:www-data /var/www/html/assets/uploads \
    && chmod -R 775 /var/www/html/assets/uploads

# Railway injects PORT as an env var — Apache must listen on it
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

EXPOSE ${PORT}
