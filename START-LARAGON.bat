@echo off
setlocal
cd /d "%~dp0"
where php || goto fail
php -v
if not exist .env copy .env.example .env
if not exist vendor\autoload.php call composer install --no-interaction
if not exist vendor\autoload.php goto fail
php artisan key:generate --force || goto fail
php -r "$p=new PDO('mysql:host=127.0.0.1;port=3306','root',''); $p->exec('CREATE DATABASE IF NOT EXISTS kinotower_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');" || goto fail
php artisan config:clear || goto fail
php artisan migrate --seed --force || goto fail
start "" "http://127.0.0.1:8000/admin/"
php artisan serve --host=127.0.0.1 --port=8000
exit /b
:fail
echo Setup failed. See the command error above.
pause
exit /b 1
