
# 💱 Конвертер Валют

Laravel приложение с Docker конфигурацией.

## 🚀 Быстрый старт

```bash
# Клонируйте
git clone https://github.com/artur-9/Convertator-valuta
cd -

# Скопируйте .env
cp .env.example .env

# Запустите Docker
docker-compose up -d --build

# Установите зависимости
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --force

# Откройте http://localhost:8080
