@echo off
cd /d "%~dp0"
where php >nul 2>&1 || (echo Open Laragon Terminal and run this file again. & pause & exit /b 1)
if not exist .env copy .env.example .env >nul
if not exist vendor\autoload.php (
 call composer install --no-interaction
 if errorlevel 1 goto fail
)
findstr /B /X "APP_KEY=" .env >nul && php artisan key:generate
if errorlevel 1 goto fail
php -r "$p=new PDO('mysql:host=127.0.0.1;port=3306','root',''); $p->exec('CREATE DATABASE IF NOT EXISTS kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');"
if errorlevel 1 goto fail
php artisan optimize:clear
if errorlevel 1 goto fail
php artisan migrate --seed --force
if errorlevel 1 goto fail
 echo Open http://127.0.0.1:8000/admin/
php artisan serve --host=127.0.0.1 --port=8000
exit /b
:fail
echo Setup failed. Check the error above and MySQL settings.
pause
exit /b 1
