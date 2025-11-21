@echo off
title Pamilu Agro - Local Server
color 0A

echo ========================================
echo    PAMILU AGRO - LOCAL SERVER MODE
echo ========================================
echo.

echo Starting PHP built-in server...
echo This bypasses XAMPP setup issues
echo.

start "Pamilu Java API" cmd /k "cd java && mvn spring-boot:run"

echo Waiting for Java to start...
timeout /t 5 /nobreak >nul

echo Starting PHP server...
php -S localhost:8000

echo.
echo ► Website: http://localhost:8000
echo ► Admin: http://localhost:8000/admin
echo ► Java API: http://localhost:8080/api/java/products
echo.