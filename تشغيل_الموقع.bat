@echo off
chcp 65001 >nul
echo.
echo ========================================
echo    Marketplace - Laravel Server
echo ========================================
echo.
echo Starting server...
echo Open in browser:  http://127.0.0.1:8000
echo.
echo To stop: Press Ctrl+C then Y
echo ========================================
echo.
cd /d "d:\Progreming progect\Projects\marketplace"
d:\xampp\php\php.exe artisan serve
pause
