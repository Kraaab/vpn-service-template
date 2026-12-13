# Aurora VPN

Шаблон сайта VPN-сервиса на русском и английском языках. Использует Laravel 13, Blade, Tailwind CSS 4 и Alpine.js. Работают регистрация, подтверждение почты, вход, выход и восстановление пароля. Google и Apple подключаются через переменные окружения. Подписка и устройства в кабинете показаны для примера. Оплата, подключение к VPN и выдача конфигураций в проект не входят.

![Главная страница Aurora VPN](docs/home-1440.png)

[Вид на телефоне](docs/home-360.png) · [Обзор UI-кита](docs/ui-kit.png) · [Мобильный UI-кит](docs/ui-kit-mobile.png) · [Техническое задание](docs/SPEC.md)

## Запуск из чистой копии

Понадобятся PHP 8.4.1 или новее с OpenSSL и PDO SQLite, Composer 2, Node.js 22.12+ и npm.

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
| [Политика](http://127.0.0.1:8000/privacy), [соглашение](http://127.0.0.1:8000/terms) и [cookie](http://127.0.0.1:8000/cookies) | Демонстрационные документы с оглавлением |
| [UI-кит](http://127.0.0.1:8000/ui-kit) | Интерактивный каталог для разработки |

## Структура и ориентиры

В проекте три шаблона. [Главная и загрузки](resources/views/home.blade.php) используют общие блоки выбора системы, FAQ и регистрации. [Документы](resources/views/document.blade.php) собираются из разделов с оглавлением. [Кабинет](resources/views/account.blade.php) объединяет обзор и устройства. UI-кит и примеры состояний доступны только при разработке и тестировании.

| Что изучили | Решение в Aurora VPN |
| --- | --- |
| [NordVPN](https://nordvpn.com/download/) объединяет выбор устройства и инструкции по началу работы. [Proton VPN](https://protonvpn.com/download-windows) выделяет отдельную страницу под Windows. | Выбор системы доступен на главной. На каждой странице загрузки есть подсказка, где найти файл именно на этом устройстве. Пользователь сразу видит формат файла и может сменить платформу. |
| [Mullvad](https://mullvad.net/en/help/privacy-policy) разделяет вопросы о целях обработки, получателях и хранении данных, а сведения о cookie выносит отдельно. | Три документа в футере. В политике разделены данные регистрации и демонстрационные сведения кабинета. Условия объясняют, что пробная загрузка не устанавливает VPN. |
| [Proton VPN](https://protonvpn.com/privacy-policy) выделяет правила обработки данных конкретного продукта. | В документах описаны только возможности самого сайта. Обещаний о хранении трафика или журналов VPN-серверов нет. |

### Поисковая оптимизация

Публичные страницы рендерятся на сервере. [Карта сайта](http://127.0.0.1:8000/sitemap.xml) содержит 16 адресов — по два на главную, четыре платформы и три документа. Варианты `?lang=ru` и `?lang=en` возвращают выбранный язык независимо от cookie. Адрес без параметров учитывает сохранённый выбор. Для каждого варианта выводятся [ссылки на переводы](https://developers.google.com/search/docs/specialty/international/localized-versions), canonical, заголовок, описание и метаданные Open Graph. На главной есть разметка WebSite.

Перед публикацией укажите основной домен в `APP_URL`, проверьте доступность [robots.txt](http://127.0.0.1:8000/robots.txt) и [карты сайта](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap) на этом домене. Адреса локального сервера предназначены для проверки. Уточните данные владельца, контакты, сроки хранения и поставщиков услуг в юридических текстах до открытия сайта для реальных пользователей.

## Языки и загрузки

Переключатель RU / EN сохраняет выбор в cookie на год. Русский установлен по умолчанию. [Английскую версию](http://127.0.0.1:8000/?lang=en) можно открыть напрямую. Письма формируются на языке текущего запроса. Для изменения переводов отредактируйте [словарь](lang/en.json) и выполните `npm run build`. Локальный каталог компонентов ведётся на русском языке.

В блоке [«На ваших устройствах»](http://127.0.0.1:8000/#devices) доступны [Windows](http://127.0.0.1:8000/download/windows), [macOS](http://127.0.0.1:8000/download/macos), [iOS](http://127.0.0.1:8000/download/ios) и [Android](http://127.0.0.1:8000/download/android). Один шаблон использует [список платформ](config/downloads.php). Кнопка скачивает демонстрационный файл `Aurora-VPN-<платформа>.txt`, содержащий только название системы.

## Вход через Google и Apple

После обновления существующей установки выполните `composer install`, `php artisan migrate` и `npm run build`. Укажите адрес сайта в `APP_URL`. Адрес возврата должен совпадать с фактическим протоколом, доменом, портом и путём. Для каждой интеграции заполните соответствующие поля в локальном `.env` или менеджере секретов.

| Провайдер | Поля окружения | Пример адреса возврата |
| --- | --- | --- |
| [Google OpenID Connect](https://developers.google.com/identity/openid-connect/openid-connect) | `GOOGLE_CLIENT_ID` и `GOOGLE_CLIENT_SECRET` веб-клиента OAuth | `https://example.com/auth/google/callback` |
| [Sign in with Apple](https://developer.apple.com/help/account/capabilities/configure-sign-in-with-apple-for-the-web/) | `APPLE_CLIENT_ID` (Services ID) и `APPLE_CLIENT_SECRET` (подписанный JWT) | `https://example.com/auth/apple/callback` |

Для Apple зарегистрируйте домен с HTTPS и [настройте возврат](https://developer.apple.com/documentation/signinwithapplerestapi/request-an-authorization-to-the-sign-in-with-apple-server). Секрет Apple требуется обновлять до истечения срока действия. Для нескольких экземпляров приложения используйте общее хранилище сессий и кеша. После изменения параметров выполните `php artisan config:clear`. Ключи и секреты в Git не добавляйте.

Без ключей кнопка предлагает использовать почту. Для регистрации через провайдера нужен подтверждённый адрес. При совпадении адреса с существующим аккаунтом сайт предложит войти прежним способом. Автоматического объединения аккаунтов нет. Проверки в `SocialAuthTest` используют локальные ключи и имитируют ответы провайдеров.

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

<details>
<summary>Сцены блока преимуществ</summary>

Созданы в Imagegen. Исходные запросы для воспроизведения сцен приведены ниже.

### [cafe](public/scene-cafe.webp)

Wide landscape photograph 16:9. A silver laptop open with a dark screen reflecting a green window softly on a rustic wooden table by a huge rain-streaked window in a modern Scandinavian coffee shop. A single plain cream ceramic coffee cup. Through the window: misty Bergen harbour, mountains, out of focus amber city lights and wet blue hour. Close-up side view, rich texture, focus on cup and laptop, reflections, backlight. Editorial cinematic travel photography campaign for a premium Nordic tech brand. Shot on 35mm film with muted cool blue green shadows, velvety deep blacks, faint golden highlights. Tactile realistic detail, subtle grain. Put the main subject at horizontal 65%, leave the left quarter dark negative space. No people, no graphical effects, no text, no legible symbols or screen contents, no logos, no watermarks, no collage. One edge-to-edge atmospheric photograph.

### [flight](public/scene-flight.webp)

Wide landscape photograph 16:9. Looking out of an airplane cabin window on a gorgeous silver plane wing with no markings, soaring high above dark jagged snowy mountain peaks and a coastal fjord in the pale cyan blue hour with a delicate warm sunrise glow on the horizon, curved edge of the nearly black window frame visible at the edges. Dramatic sense of altitude. Editorial cinematic travel photography campaign for a premium Nordic tech brand. Shot on 35mm film with muted cool blue green shadows, velvety deep blacks, faint golden highlights. Tactile realistic detail, subtle grain. Put the main subject at horizontal 65%, leave the left quarter dark negative space. No people, no graphical effects, no text, no legible symbols or screen contents, no logos, no watermarks, no collage. One edge-to-edge atmospheric photograph.

### [home](public/scene-home.webp)

Wide landscape photograph 16:9. Soft lived-in modern Scandinavian cabin interior at blue hour. Closeup of a dark smartphone lying face up casually on the corner of a wooden desk next to a slim half-open silver laptop, soft teal reflections glinting off both dark screens. A modern warm lamp on far right, deep shadow, panoramic picture window looking out onto a cold misty pine forest in the background. Intimate realistic shallow depth of field. Editorial cinematic travel photography campaign for a premium Nordic tech brand. Shot on 35mm film with muted cool blue green shadows, velvety deep blacks, faint golden highlights. Tactile realistic detail, subtle grain. Put the main subject at horizontal 65%, leave the left quarter dark negative space. No people, no graphical effects, no text, no legible symbols or screen contents, no logos, no watermarks, no collage. One edge-to-edge atmospheric photograph.

</details>
