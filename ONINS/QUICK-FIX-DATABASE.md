# 🚨 QUICK FIX: Database Connection Error

## The Problem
You're getting: `SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it`

This means MySQL database is not accessible.

## ✅ SOLUTION (Choose One):

### Option 1: Start Docker MySQL (Easiest - Recommended)

1. **Start Docker Desktop**
   - Look for Docker Desktop icon in your system tray (whale icon)
   - If not running, open it from Start Menu → Docker Desktop
   - Wait until it says "Docker Desktop is running"

2. **Double-click `start-database.bat`** in the ONINS folder
   - OR run in terminal: `docker-compose up -d database`

3. **Wait 10-15 seconds** for MySQL to start

4. **Configure `.env` file** (create it if it doesn't exist):
   ```
   root=rootpassword
   onins_db=onins_db
   symfony=symfony
   DATABASE_URL="mysql://symfony:symfony@127.0.0.1:3306/onins_db?serverVersion=8.0&charset=utf8mb4"
   ```

5. **Clear cache:**
   ```
   php bin/console cache:clear
   ```

### Option 2: Use Existing MySQL

If you have MySQL already installed and running:

1. **Open `.env` file** in ONINS folder

2. **Add this line:**
   ```
   DATABASE_URL="mysql://root:YOUR_PASSWORD@127.0.0.1:3306/onins_db?serverVersion=8.0&charset=utf8mb4"
   ```
   Replace `YOUR_PASSWORD` with your MySQL root password

3. **Create the database:**
   ```
   php bin/console doctrine:database:create
   ```

4. **Run migrations:**
   ```
   php bin/console doctrine:migrations:migrate
   ```

5. **Clear cache:**
   ```
   php bin/console cache:clear
   ```

## 🧪 Test Connection

Run this to test:
```
php check-database-connection.php
```

## ⚠️ Still Not Working?

1. Make sure Docker Desktop is fully started (check system tray)
2. Check if port 3306 is already in use: `netstat -an | findstr 3306`
3. Try restarting Docker Desktop
4. Check `docker ps` to see if container is running



