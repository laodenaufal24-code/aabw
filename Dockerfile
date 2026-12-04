FROM php:8.2-apache

# Install system dependencies & PHP extensions required by CodeIgniter 4
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    && docker-php-ext-install intl mysqli pdo_mysql zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Point Apache DocumentRoot to CodeIgniter's public/ directory
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html

# Copy project files
COPY . .

# Install PHP dependencies (production)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Apply Myth:Auth compatibility patches for CodeIgniter 4.7+
RUN sed -i 's/use CodeIgniter\\Entity;/use CodeIgniter\\Entity\\Entity;/g' vendor/myth/auth/src/Authentication/Passwords/ValidatorInterface.php \
    && php -r '$f="vendor/myth/auth/src/Filters/RoleFilter.php"; $c=file_get_contents($f); $c=preg_replace("/if\s*\(\s*!\s*\\\$result\s*\)\s*\{[^}]*\}/s", "", $c); $c=str_replace("throw new PermissionException(lang(\x27Auth.notEnoughPrivilege\x27));", "return redirect()->to(site_url(\x27home/access_denied\x27))->with(\x27error\x27, lang(\x27Auth.notEnoughPrivilege\x27));", $c); file_put_contents($f, $c);'

# Ensure writable directories exist and have proper permissions
RUN mkdir -p writable/cache writable/logs writable/session writable/uploads writable/debugbar \
    && chown -R www-data:www-data writable \
    && chmod -R 775 writable

# Render sets $PORT dynamically (default 8080)
ENV PORT=8080
EXPOSE 8080

CMD ["sh", "-c", "sed -i \"s/80/${PORT}/g\" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground"]
