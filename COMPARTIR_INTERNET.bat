@echo off
setlocal
cd /d "%~dp0"
if not exist "vendor\autoload.php" goto missing
if not exist "public\build\manifest.json" goto missing
if exist "public\hot" (
    echo Deten npm run dev y ejecuta npm run build antes de compartir.
    exit /b 1
)
set "APP_ENV=production"
set "APP_DEBUG=false"
set "SESSION_SECURE_COOKIE=true"
php artisan config:clear
if errorlevel 1 exit /b 1
php scripts/share-game.php
if errorlevel 1 exit /b 1
echo Cuando PHP indique que el servidor inicio, ejecuta en otra terminal:
echo cloudflared tunnel --url http://127.0.0.1:8010
cd public
php -S 127.0.0.1:8010 -t . ../scripts/share-game.php
exit /b %errorlevel%
:missing
echo Primero ejecuta INSTALAR.bat. Si Laravel ya esta instalado, ejecuta npm run build.
exit /b 1
