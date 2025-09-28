# Multi-stage build for Laravel application
FROM php:8.3-fpm-alpine AS base

# Set working directory
WORKDIR /var/www

# Install system dependencies
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    sqlite \
    sqlite-dev \
    oniguruma-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    libzip-dev \
    icu-dev \
    nodejs \
    npm

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
    pdo \
    pdo_mysql \
    pdo_sqlite \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    intl

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Create system user to run Composer and Artisan Commands
RUN addgroup -g 1000 www && \
    adduser -G www -g www -s /bin/sh -D www

# Copy existing application directory contents
COPY --chown=www:www . /var/www

# Install PHP dependencies
USER www
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Install Node.js dependencies and build assets
RUN npm ci && npm run build

# Production stage
FROM php:8.3-fpm-alpine AS production

WORKDIR /var/www

# Install runtime dependencies only
RUN apk add --no-cache \
    libpng \
    libxml2 \
    sqlite \
    oniguruma \
    freetype \
    libjpeg-turbo \
    libzip \
    icu

# Install PHP extensions (same as base)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
    pdo \
    pdo_mysql \
    pdo_sqlite \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    intl

# Create www user
RUN addgroup -g 1000 www && \
    adduser -G www -g www -s /bin/sh -D www

# Copy built application from base stage
COPY --from=base --chown=www:www /var/www /var/www

# Copy optimized PHP configuration
COPY docker/php/php.ini /usr/local/etc/php/conf.d/app.ini

# Set correct permissions
RUN chown -R www:www /var/www \
    && chmod -R 755 /var/www/storage \
    && chmod -R 755 /var/www/bootstrap/cache

USER www

# Expose port 9000 and start php-fpm server
EXPOSE 9000

CMD ["php-fpm"]

# Development stage
FROM base AS development

USER root

# Install Xdebug for development
RUN apk add --no-cache $PHPIZE_DEPS \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug

# Copy development PHP configuration
COPY docker/php/php-dev.ini /usr/local/etc/php/conf.d/app.ini
COPY docker/php/xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

USER www

# Install all dependencies including dev
RUN composer install --optimize-autoloader --no-interaction

CMD ["php-fpm"]