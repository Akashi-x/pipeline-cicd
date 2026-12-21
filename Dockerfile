FROM php:8.4-cli

# Extension manquante dans l'image officielle (les autres sont déjà incluses)
RUN apt-get update && apt-get install -y --no-install-recommends unzip git \
 && docker-php-ext-install bcmath \
 && rm -rf /var/lib/apt/lists/*

# Composer, copié depuis l'image officielle
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /app
COPY . .

# Dépendances de production, configuration et clé de l'application
RUN composer install --no-dev --optimize-autoloader --no-interaction \
 && cp .env.example .env \
 && php artisan key:generate

EXPOSE 8000

# Au démarrage : base SQLite, migrations, puis serveur
CMD ["sh", "-c", "touch database/database.sqlite && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"]
