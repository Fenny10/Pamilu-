@echo off
echo Testing Pamilu Setup...
echo.

echo [1] Checking XAMPP Apache...
netstat -an | find ":80 " >nul
if %ERRORLEVEL%==0 (
    echo ✓ Apache running on port 80
) else (
    echo ✗ Apache not running - Start XAMPP Control Panel
)

echo.
echo [2] Checking XAMPP MySQL...
netstat -an | find ":3306 " >nul
if %ERRORLEVEL%==0 (
    echo ✓ MySQL running on port 3306
) else (
    echo ✗ MySQL not running - Start XAMPP Control Panel
)

echo.
echo [3] Checking file location...
if exist "C:\xampp\htdocs\pamilu\index.php" (
    echo ✓ Files in correct location: C:\xampp\htdocs\pamilu\
    echo ► Try: http://localhost/pamilu
) else if exist "C:\Program Files\XAMPP\htdocs\pamilu\index.php" (
    echo ✓ Files in correct location: C:\Program Files\XAMPP\htdocs\pamilu\
    echo ► Try: http://localhost/pamilu
) else (
    echo ✗ Files not in XAMPP htdocs
    echo ► Run fix-setup.bat to copy files
)

echo.
echo [4] Testing direct PHP...
if exist "index.php" (
    echo ✓ index.php found in current directory
    echo ► Try running: php -S localhost:8000
) else (
    echo ✗ index.php not found
)

echo.
pause