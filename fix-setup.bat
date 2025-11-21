@echo off
title Pamilu Agro - Setup Fix
color 0C

echo ========================================
echo    PAMILU AGRO - FIXING 404 ERROR
echo ========================================
echo.

echo [1/3] Locating XAMPP installation...
set XAMPP_PATH=
if exist "C:\xampp\htdocs" set XAMPP_PATH=C:\xampp
if exist "C:\Program Files\XAMPP\htdocs" set XAMPP_PATH=C:\Program Files\XAMPP
if exist "D:\xampp\htdocs" set XAMPP_PATH=D:\xampp

if "%XAMPP_PATH%"=="" (
    echo ✗ XAMPP not found in common locations
    echo Please manually copy the pamilu folder to your XAMPP htdocs directory
    echo Common locations:
    echo   - C:\xampp\htdocs\
    echo   - C:\Program Files\XAMPP\htdocs\
    pause
    exit
)

echo ✓ XAMPP found at: %XAMPP_PATH%

echo.
echo [2/3] Copying files to XAMPP htdocs...
xcopy /E /I /Y "%~dp0*" "%XAMPP_PATH%\htdocs\pamilu\"
if %ERRORLEVEL%==0 (
    echo ✓ Files copied successfully
) else (
    echo ✗ Copy failed - Run as Administrator
    pause
    exit
)

echo.
echo [3/3] Starting services...
cd /d "%XAMPP_PATH%\htdocs\pamilu\java"
start "Pamilu Java API" cmd /k "mvn spring-boot:run"

echo.
echo ========================================
echo    SETUP COMPLETE
echo ========================================
echo.
echo ► Website: http://localhost/pamilu
echo ► Admin: http://localhost/pamilu/admin
echo ► Java API: http://localhost:8080/api/java/products
echo.
timeout /t 3 /nobreak >nul
start http://localhost/pamilu

echo Press any key to exit...
pause >nul