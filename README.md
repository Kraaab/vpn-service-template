# Aurora VPN

Русскоязычный шаблон на Laravel 13, Blade, Tailwind CSS 4 и Alpine.js. В нём три макета — главная, документ и личный кабинет. Регистрация, подтверждение почты, вход, выход и восстановление пароля работают через Laravel. Подписка и устройства в кабинете — примеры. Подключение к VPN, оплата и выдача конфигураций в проект не входят.

![Главная страница Aurora VPN](docs/home-1440.png)

[Вид на телефоне](docs/home-360.png) · [Обзор UI-кита](docs/ui-kit.png) · [Мобильный UI-кит](docs/ui-kit-mobile.png) · [Техническое задание](docs/SPEC.md)

## Запуск из чистой копии

Понадобятся PHP 8.4.1 или новее с PDO SQLite, Composer 2, Node.js 22.12+ и npm.

```sh
git clone https://github.com/Kraaab/vpn-service-template.git
cd vpn-service-template
composer run setup
php artisan serve
```

Команда `setup` устанавливает зависимости, создаёт `.env`, генерирует ключ приложения, создаёт базу SQLite, применяет миграции и собирает стили и скрипты. Используйте её только при первом запуске. Для повторного запуска достаточно `php artisan serve`. Во время разработки можно запустить `npm run dev` в отдельном терминале.

| Локальная страница | Назначение |
| --- | --- |
| [Главная](http://127.0.0.1:8000/) | Продукт, устройства, вопросы и ответы |
| [Регистрация](http://127.0.0.1:8000/?auth=register) и [вход](http://127.0.0.1:8000/?auth=login) | Диалог на главной |
| [Обзор](http://127.0.0.1:8000/account) и [устройства](http://127.0.0.1:8000/account/devices) | Кабинет с подтверждённым адресом |
| [Политика](http://127.0.0.1:8000/privacy) и [соглашение](http://127.0.0.1:8000/terms) | Демонстрационные документы |
| [UI-кит](http://127.0.0.1:8000/ui-kit) | Интерактивный каталог для разработки |

## Проверка почты

В локальном окружении при `MAIL_MAILER=array` письма сохраняются как HTML-файлы в `storage/app/private/mailbox/`. Папка создаётся при первом письме. Внешней доставки нет. Файлы содержат персональные ссылки, поэтому папка закрыта от веб-доступа и исключена из Git.

1. Зарегистрируйтесь на главной с тестовым адресом. Откройте свежий HTML-файл в браузере и нажмите «Подтвердить адрес». Если письмо открыто в другом браузере, войдите там с тем же адресом.
2. Перейдите в «Устройства», затем выйдите. При прямом переходе в кабинет после входа откроется запрошенный раздел.
3. Откройте «Войти» → «Забыли пароль?». Укажите тот же адрес. Откройте новое письмо и дважды введите новый пароль. Ссылка сброса одноразовая, срок действия — 60 минут. После смены пароля войдите заново.

Для реальной доставки задайте в `.env` параметры своего провайдера — `MAIL_MAILER=smtp`, `MAIL_SCHEME`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` и `MAIL_FROM_NAME`. Письма отправляются синхронно. При смене настроек очистите кеш командой `php artisan config:clear`. Для публикации укажите точный адрес сайта в `APP_URL`, включите HTTPS и `SESSION_SECURE_COOKIE=true`, задайте `APP_ENV=production` и `APP_DEBUG=false`. Замените примеры документов перед публикацией.

## Настройка шаблона

- Название берётся из `APP_NAME`. Логотип и ссылка на репозиторий заданы в [config/brand.php](config/brand.php).
- [Тексты главной и навигация](config/product.php), [документы](config/documents.php) и [данные кабинета](config/demo.php) находятся в отдельных файлах. Новый документ добавляется в массив под свободным URL. Ссылка появится в футере автоматически.
- [Общая палитра и шрифт](resources/css/app.css), [стили компонентов](resources/css/components.css) и [стили сайта](resources/css/site.css) разделены. Основной цвет задаёт переменная `--brand`. После правок выполните `npm run build`.
- [Компоненты Blade](resources/views/components/ui) используются на сайте и в [примерах](resources/views/kit/previews). В каталоге работают Ctrl/⌘ + K, переключение темы, копирование цветов и названий иконок. Каталог доступен только в окружениях `local` и `testing`. Формы внутри каталога работают в деморежиме.

## Проверки

```sh
npm run build
php artisan test
```

Тесты используют отдельную SQLite в памяти и не затрагивают локальную базу.

<details>
<summary>Фон главной страницы</summary>

[Панорама](public/aurora.webp) создана встроенным Imagegen и сохранена в WebP. Запрос для воспроизведения изображения приведён ниже.

> Create a breathtaking ultra wide 2.2:1 full-bleed photographic website background. Pure landscape, NO text, NO letters, NO graphic elements, NO interface, NO objects floating over the photo. A cinematic Arctic night in the Norwegian Lofoten fjords with exquisite detail. On the RIGHT side a spectacular sharp rocky mountain peak covered in streaks of snow, cool icy blue tones and deep black shadows, reflected in a quiet black fjord at the very bottom. A stunning, very luminous, natural silky curtain of emerald mint / turquoise northern lights gracefully undulates across the starry midnight sky, sweeping through the upper right and curving down to the distant horizon in the middle. Vivid saturated aquamarine highlights and fine vertical texture to the aurora. Realistic stars scattered. Subtle cyan reflection. Clear crisp high contrast premium travel photography with a dark cinematic grade. Very intentional asymmetrical layout for a design: the LEFT 40% is extremely dark open negative space, shadowy midnight blue-black sky and distant dark silhouettes for an overlay to be added later. Strongest light and tallest craggy mountain peak at 75% across the image, halfway down; waterline at 80%, dark mountain silhouettes continue off right edge. Frame includes substantial night sky, a sliver of lake, dramatic sense of depth. No moon, no people, no lights of civilization, no buildings, no trees, no logos, no borders.

</details>
