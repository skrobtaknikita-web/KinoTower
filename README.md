# KinoTower — Laravel 12
Административная панель онлайн-кинотеатра. Задания 1–6.

## Запуск
Требуются PHP 8.2+, Composer, MySQL 8.4, расширения PHP Laravel (включая pdo_mysql, mbstring, XML).
Создайте БД `kinotower` в MySQL. В Open Server используйте хост `mysql-8.4`.

```bash
composer install
cp .env.example .env
php artisan key:generate
```
В Windows PowerShell вместо cp можно использовать `Copy-Item .env.example .env`.
В `.env` задайте DB_USERNAME, DB_PASSWORD и собственный ADMIN_PASSWORD (минимум 12 символов). ADMIN_EMAIL по умолчанию admin@kinotower.test.

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```
Откройте http://127.0.0.1:8000/admin/ и войдите с ADMIN_EMAIL и ADMIN_PASSWORD. Сидер не меняет пароль уже существующего администратора.

## Реализация
- Миграции по PDF: genders, countries, categories, users, films, category_films, reviews, ratings; дополнительно admins. Стандартная миграция users адаптирована под предметную область; системные таблицы Laravel сохранены.
- Фабрики и сидеры справочников, фабрика и сидер администратора.
- Модели Eloquent, отношения, fillable и SoftDeletes по схеме.
- Собственный адаптивный Blade layout, форма входа, главная со счётчиками.
- Отдельный guard admin, RouteServiceProvider, middleware, AuthController, CSRF, ограничение попыток входа.
- CRUD не входит в задания 1–6.

## Проверка
`php artisan route:list` и `php artisan test`. Для тестов установите pdo_sqlite: phpunit.xml использует отдельную БД в памяти.

## GitHub
Создайте пустой публичный репозиторий kinotower на GitHub. Затем:
```bash
git remote add origin https://github.com/USERNAME/kinotower.git
git push -u origin main
```
Не публикуйте .env и реальные пароли.
