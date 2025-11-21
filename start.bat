@echo off
echo Starting Pamilu Agro Processing Website...
echo.
echo 1. Make sure XAMPP is running
echo 2. Database is set up
echo 3. Starting Java backend...
echo.

cd java
start "Java Backend" cmd /k "mvn spring-boot:run"

echo.
echo Java backend starting...
echo Website available at: http://localhost/pamilu
echo Java API available at: http://localhost:8080/api/java/products
echo.
pause