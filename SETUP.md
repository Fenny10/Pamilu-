# Pamilu Agro Processing - Complete Setup Guide

## 🚀 Quick Start (Recommended)

### Option 1: One-Click Launch
1. **Start XAMPP** (Apache + MySQL)
2. **Double-click** `run-all.bat`
3. **Done!** Website opens automatically

### Option 2: Docker (All-in-One)
```bash
docker-compose up -d
```
Access: http://localhost

## 📋 Manual Setup

### Prerequisites
- XAMPP/WAMP (Apache + MySQL + PHP)
- Java 11+
- Maven 3.6+

### Step 1: Database Setup
```bash
# Start XAMPP
# Run in MySQL:
mysql -u root -p < database/schema.sql
```

### Step 2: Start Services
```bash
# Terminal 1 - Java Backend
cd java
mvn spring-boot:run

# Terminal 2 - Access Website
# http://localhost/pamilu (if in htdocs)
```

## 🌐 Access Points

| Service | URL | Purpose |
|---------|-----|---------|
| **Main Website** | http://localhost/pamilu | Frontend |
| **Admin Panel** | http://localhost/pamilu/admin | Management |
| **Java API** | http://localhost:8080/api/java/products | REST API |
| **PHP API** | http://localhost/pamilu/api/products.php | Fallback API |

## 🔧 Configuration

### Database (config/database.php)
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pamilu_agro');
```

### Java (java/src/main/resources/application.properties)
```properties
server.port=8080
spring.datasource.url=jdbc:mysql://localhost:3306/pamilu_agro
```

## 🏃‍♂️ Running Options

### Development Mode
```bash
# Option A: Batch Script
run-all.bat

# Option B: Docker
docker-compose up

# Option C: Manual
# 1. Start XAMPP
# 2. cd java && mvn spring-boot:run
# 3. Open http://localhost/pamilu
```

## 🔍 Troubleshooting

**Port 8080 in use?**
```bash
netstat -ano | findstr :8080
taskkill /PID <PID> /F
```

**Database connection failed?**
- Check XAMPP MySQL is running
- Verify database credentials
- Run schema.sql manually

**Java API not working?**
- Website automatically falls back to PHP API
- Check Java console for errors
- Verify Maven dependencies

## 📁 Project Structure
```
pamilu/
├── run-all.bat          # One-click launcher
├── docker-compose.yml   # Container setup
├── index.php           # Main website
├── admin/              # Admin panel
├── api/                # PHP APIs
├── java/               # Java Spring Boot
├── assets/             # CSS, JS, Images
└── database/           # SQL schema
```