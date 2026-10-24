#!/bin/sh
set -e

# Cria o .env caso não exista
if [ ! -f ".env" ] && [ -f ".env.example" ]; then
    echo "Criando arquivo .env a partir do .env.example..."
    cp .env.example .env
fi

# Instala dependências do Composer caso a pasta vendor não exista
if [ ! -f "vendor/autoload.php" ]; then
    echo "Instalando dependências do Composer..."
    composer install --no-interaction --prefer-dist
fi

# Gera APP_KEY caso ainda não esteja definida
if [ -f ".env" ] && ! grep -q "^APP_KEY=base64:" .env; then
    echo "Gerando APP_KEY do Laravel..."
    php artisan key:generate --ansi
fi

# Ajusta permissões das pastas de escrita do Laravel
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
chmod -R 775 /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true

exec "$@"
