@echo off
title Pamilu Agro Processing - Full Stack Launcher
color 0A

echo ========================================
echo    PAMILU AGRO PROCESSING LAUNCHER
echo ========================================
echo.

echo [1/4] Checking XAMPP...
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo ✓ Apache is running
) else (
    echo ✗ Apache not running - Please start XAMPP first
    pause
    exit
)

tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo ✓ MySQL is running
) else (
    echo ✗ MySQL not running - Please start XAMPP first
    pause
    exit
)

echo.
echo [2/4] Setting up database...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS pamilu_agro;" 2>NUL
if exist "database\schema.sql" (
    mysql -u root pamilu_agro < database\schema.sql
    echo ✓ Database initialized
) else (
    echo ✗ Database schema not found
)

echo.
echo [3/4] Starting Java Backend...
cd java
start "Pamilu Java API" cmd /k "echo Starting Java Backend... && mvn spring-boot:run"
cd ..

echo.
echo [4/4] Opening Website...
timeout /t 5 /nobreak >nul
start http://localhost/pamilu

echo.
echo ========================================
echo    ALL SERVICES STARTED SUCCESSFULLY
echo ========================================
echo.
echo ► Website: http://localhost/pamilu
echo ► Admin: http://localhost/pamilu/admin
echo ► Java API: http://localhost:8080/api/java/products
echo ► PHP API: http://localhost/pamilu/api/products.php
echo.
echo Press any key to exit...
pause >nul