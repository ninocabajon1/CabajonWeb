# 🚨 URGENT: Fix Database Connection Error

## The Error
```
SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it
```

## ✅ SOLUTION (Choose the one that works for you):

---

### **Option 1: Use Docker MySQL (Recommended if Docker is available)**

1. **Start Docker Desktop**
   - Open **Docker Desktop** from Start Menu
   - Wait until you see the whale icon in system tray
   - Status should say "Docker Desktop is running"

2. **Run the fix script**
   - Double-click **`fix-database-now.bat`** in the ONINS folder
   - OR run: `docker-compose up -d database`

3. **Wait 20-30 seconds** for MySQL to start

4. **Done!** Try logging in again

---

### **Option 2: Use Local MySQL (If MySQL is already installed)**

If you see MySQL listening on port 3306, you can use it directly:

1. **Open `.env` file** in ONINS folder (create it if it doesn't exist)

2. **Add this line:**
   ```env
   DATABASE_URL="mysql://root:YOUR_PASSWORD@localhost:3306/onins_db?serverVersion=8.0&charset=utf8mb4"
   ```
   Replace `YOUR_PASSWORD` with your MySQL root password

3. **Create the database:**
   ```bash
   php bin/console doctrine:database:create
   ```

4. **Run migrations:**
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

5. **Clear cache:**
   ```bash
   php bin/console cache:clear
   ```

6. **Try logging in!**

---

### **Option 3: Quick Test Connection**

Run this to test what works:
```bash
php check-database-connection.php
```

This will try different connection methods and show you which one works.

---

## ⚠️ Still Not Working?

1. **Check Docker Desktop:**
   - Is it running? (Look for whale icon in system tray)
   - If not, start it and wait 1-2 minutes

2. **Check MySQL port:**
   ```bash
   netstat -an | findstr ":3306"
   ```
   If you see `LISTENING`, MySQL is running but might need different connection settings

3. **Try different hosts in DATABASE_URL:**
   - `127.0.0.1` (IPv4)
   - `localhost` (might use IPv6)
   - `[::1]` (IPv6 explicitly)

4. **Check .env file exists and has DATABASE_URL**

---

## ✅ After Database Works

Once the database connection is fixed:
- ✅ Login will work
- ✅ You'll be automatically redirected to `/admin` (admin dashboard) after login
- ✅ Everything is already configured correctly!

---

## 📞 Quick Checklist

- [ ] Docker Desktop is running (if using Docker)
- [ ] `.env` file exists with `DATABASE_URL`
- [ ] MySQL container is running (check: `docker ps`)
- [ ] Database is created (run: `php bin/console doctrine:database:create`)
- [ ] Migrations are run (run: `php bin/console doctrine:migrations:migrate`)
- [ ] Cache is cleared (run: `php bin/console cache:clear`)

---

**The easiest way:** Double-click `fix-database-now.bat` after starting Docker Desktop!



