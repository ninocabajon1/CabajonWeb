# Fix Database Connection Error

## Problem
The error "No connection could be made because the target machine actively refused it" means the application cannot connect to MySQL.

## Solution Options

### Option 1: Start Docker Desktop and MySQL Container (Recommended)

1. **Start Docker Desktop** - Make sure Docker Desktop is running on your Windows machine

2. **Navigate to project directory:**
   ```bash
   cd ONINS
   ```

3. **Start the MySQL container:**
   ```bash
   docker-compose up -d database
   ```

4. **Verify it's running:**
   ```bash
   docker ps
   ```
   You should see `symfony_mysql` container running.

5. **Configure your `.env` file** with the DATABASE_URL. Based on your docker-compose.yml, you need to set these environment variables in your `.env` file:
   ```env
   root=your_root_password
   onins_db=your_database_name
   symfony=your_mysql_username
   DATABASE_URL="mysql://${symfony}:${symfony}@127.0.0.1:3306/${onins_db}?serverVersion=8.0&charset=utf8mb4"
   ```

### Option 2: Use Local MySQL Server

If you have MySQL installed locally and running:

1. **Open your `.env` file** in the `ONINS` directory

2. **Add or update the DATABASE_URL:**
   ```env
   DATABASE_URL="mysql://root:your_password@127.0.0.1:3306/onins_db?serverVersion=8.0&charset=utf8mb4"
   ```
   Replace:
   - `root` with your MySQL username
   - `your_password` with your MySQL password
   - `onins_db` with your database name

3. **If MySQL is listening on IPv6**, try using `localhost` instead of `127.0.0.1`:
   ```env
   DATABASE_URL="mysql://root:your_password@localhost:3306/onins_db?serverVersion=8.0&charset=utf8mb4"
   ```

4. **Clear cache:**
   ```bash
   php bin/console cache:clear
   ```

### Option 3: Check MySQL Service Status

If MySQL is installed as a Windows service:

1. **Open Services** (Win+R, type `services.msc`)

2. **Find MySQL service** and make sure it's **Running**

3. **If not running**, right-click and select **Start**

## After Fixing

Test the connection:
```bash
php bin/console doctrine:schema:validate
```

If successful, you should see "The mapping files are correct."



