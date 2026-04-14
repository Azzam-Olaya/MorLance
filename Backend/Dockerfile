FROM php:8.4-fpm

# Installer les dépendances et extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    libpq-dev \
    zip unzip git curl libpng-dev libonig-dev libxml2-dev \
  && docker-php-ext-install \
    pdo \
    pdo_pgsql \
    pgsql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
  && apt-get clean && rm -rf /var/lib/apt/lists/*

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copier la configuration PHP personnalisée
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

# Créer le répertoire log et les permissions tmp
RUN mkdir -p /var/log && chmod 777 /tmp

WORKDIR /var/www

COPY . .

RUN composer install

CMD ["php-fpm"]