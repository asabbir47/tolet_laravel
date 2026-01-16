FROM php:8.3-cli

# Install cron & dependencies
RUN apt-get update && apt-get install -y \
    cron \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy cron config
COPY crontab /etc/cron.d/laravel-cron

RUN chmod 0644 /etc/cron.d/laravel-cron \
    && crontab /etc/cron.d/laravel-cron

RUN touch /var/log/cron.log

CMD ["cron", "-f"]
