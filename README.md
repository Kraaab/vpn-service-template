# Сияние VPN

Адаптивный шаблон сайта на Laravel 13, Blade, Tailwind CSS 4 и Alpine.js. [Техническое задание](docs/SPEC.md).

## Локальный запуск

Понадобятся PHP 8.3+ с SQLite, Composer 2, Node.js 22.12+ и npm.

```sh
composer run setup
php artisan serve
```

Команда setup устанавливает зависимости, создаёт окружение, генерирует ключ приложения, запускает миграции SQLite и собирает стили и скрипты. Используйте её при первом запуске. Для разработки с автоматическим обновлением запустите в отдельном терминале `npm run dev`.

## Проверки

```sh
npm run build
php artisan test
```
