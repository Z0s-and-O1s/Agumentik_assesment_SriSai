FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git unzip libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

WORKDIR /app

# Copy ONLY the Laravel app
COPY livepoll/ /app/

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

RUN php artisan key:generate || true
RUN touch database/database.sqlite

EXPOSE 8000

CMD cp .env.example .env && \
    php artisan key:generate --force && \
    touch database/database.sqlite && \
    chmod 777 database && chmod 777 database/database.sqlite && \
    php artisan migrate --force && \
    php artisan serve --host=0.0.0.0 --port=8000

