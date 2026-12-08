# KinoTower — Laravel 12
Административная панель онлайн-кинотеатра. Задания 1–6 и CRUD 1–7.

## Запуск с нуля в Laragon
Распакуйте проект в C:\laragon\www\kinotower, включите Start All, откройте Terminal в Laragon и выполните `cd /d C:\laragon\www\kinotower`, затем `START-LARAGON.bat` (в PowerShell: ` .\START-LARAGON.bat`). Скрипт создаёт .env, ключ, базу MySQL, выполняет миграции и сиды, запускает локальный сервер. Предполагается MySQL root без пароля на порту 3306. Если настройки другие, создайте БД вручную и измените .env.
В архиве включены зависимости vendor из исходного Laravel с идентичным composer.lock. PHP 8.2+ и расширения Laravel обязательны.
Откройте http://127.0.0.1:8000/admin/. Демо-сиды создают 20 пользователей, 18 вымышленных фильмов, отзывы и оценки. Видео-ссылки демонстрационные, не рабочие фильмы. Вход не требуется.

## Реализация
- Миграции по PDF: genders, countries, categories, users, films, category_films, reviews, ratings; дополнительно admins. Стандартная миграция users адаптирована под предметную область; системные таблицы Laravel сохранены.
- Фабрики и сидеры справочников, фабрика и сидер администратора.
- Модели Eloquent, отношения, fillable и SoftDeletes по схеме.
- Собственный адаптивный Blade layout, форма входа, главная со счётчиками.
- Сохранены guard admin и AuthController от предыдущей версии; вход для панели не требуется. CSRF и RouteServiceProvider сохранены.
- CRUD стран, жанров, фильмов, пользователей, отзывов и оценок реализован. Открытая панель предназначена только для локального учебного запуска; не публикуйте её в интернете.

## Проверка
`php artisan route:list` и `php artisan test`. Для тестов установите pdo_sqlite: phpunit.xml использует отдельную БД в памяти.

## GitHub
Создайте пустой публичный репозиторий kinotower на GitHub. Затем:
```bash
git remote add origin https://github.com/USERNAME/kinotower.git
git push -u origin main
```
Не публикуйте .env и реальные пароли.
