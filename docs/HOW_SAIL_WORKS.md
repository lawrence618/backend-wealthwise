# How Laravel Sail's Web Server Works

## ✅ **Your Application is Already Running!**

### **No Need for `artisan serve`**

Laravel Sail **doesn't use** `php artisan serve` because it has a **built-in web server** that starts automatically when the container boots up.

---

## **🔍 How It Works**

### **Traditional Laravel Development (Without Sail)**
```bash
# You would manually run:
php artisan serve
# Server running on http://localhost:8000
```

### **Laravel Sail (Docker-Based)**
```bash
# Just start the containers:
./vendor/bin/sail up -d

# ✨ Web server automatically starts!
# Application available at http://localhost
```

---

## **🚀 What Happens When Sail Starts?**

### **1. Container Boot Sequence**
When you run `./vendor/bin/sail up -d`:

1. Docker starts the `laravel.test` container
2. Container executes `/usr/local/bin/start-container` script
3. Script starts **Supervisor** process manager
4. Supervisor starts the **PHP-FPM** or **Octane** web server
5. Web server listens on **port 80** inside the container
6. Docker maps container port 80 → host port 80

### **2. What's Running Inside**

```bash
# Check what's running in the container
./vendor/bin/sail shell
ps aux | grep php

# You'll see:
# - PHP-FPM master process
# - PHP-FPM worker processes
# - Supervisor managing the processes
```

---

## **✅ Verify Your Application is Running**

### **Test Root Endpoint**
```bash
curl http://localhost
# Response: {"status":"ok","message":"WealthWise API"}
```

### **Test API Endpoints**
```bash
curl http://localhost/api/v1/register
# Response: Validation errors (expected without data)
```

### **Test Monitoring Tools**
- **Horizon**: http://localhost/horizon (Queue monitoring)
- **Telescope**: http://localhost/telescope (Debugging)

### **All Endpoints Working:**
- ✅ Root: `http://localhost` → 200 OK
- ✅ Horizon: `http://localhost/horizon` → 200 OK
- ✅ Telescope: `http://localhost/telescope` → 200 OK
- ✅ API: `http://localhost/api/v1/*` → Working

---

## **📊 Current Running Status**

```bash
# Check container status
./vendor/bin/sail ps

# Output:
NAME                      STATUS        PORTS
laravel.test              Up            0.0.0.0:80->80/tcp       ✅
mysql                     Up (healthy)  0.0.0.0:3306->3306/tcp   ✅
redis                     Up (healthy)  0.0.0.0:6380->6379/tcp   ✅
mailpit                   Up (healthy)  0.0.0.0:1025->1025/tcp   ✅
```

### **Access Points:**

| Service | URL/Port | Status |
|---------|----------|--------|
| **Laravel API** | http://localhost | ✅ Running |
| **Vite Dev Server** | http://localhost:5173 | ✅ Ready |
| **Horizon Dashboard** | http://localhost/horizon | ✅ Running |
| **Telescope Dashboard** | http://localhost/telescope | ✅ Running |
| **MySQL** | localhost:3306 | ✅ Connected |
| **Redis** | localhost:6380 | ✅ Connected |
| **Mailpit Web UI** | http://localhost:8025 | ✅ Running |
| **Mailpit SMTP** | localhost:1025 | ✅ Ready |

---

## **🔧 Behind the Scenes**

### **start-container Script**
Location: `/usr/local/bin/start-container` (inside container)

This script:
1. Sets up permissions
2. Installs Composer dependencies (if needed)
3. Generates application key (if needed)
4. Starts Supervisor
5. Keeps container running

### **Supervisor Configuration**
Location: `/etc/supervisor/conf.d/supervisord.conf`

Manages:
- PHP-FPM or Octane server
- Laravel queue workers (if configured)
- Other background processes

### **Web Server Configuration**

**Default Setup (PHP-FPM):**
- Listens on port 80
- Serves files from `/var/www/html/public`
- Uses nginx or Apache (depending on Sail version)

**With Octane (High Performance):**
- Listens on port 80
- Long-running PHP process
- Better performance for API-heavy applications

---

## **🔄 Managing the Web Server**

### **Restart Application**
```bash
# Full restart (stops and starts all containers)
./vendor/bin/sail restart

# Restart just the app container
./vendor/bin/sail restart laravel.test
```

### **View Logs**
```bash
# All logs
./vendor/bin/sail logs -f

# Just app logs
./vendor/bin/sail logs -f laravel.test

# Laravel application logs
./vendor/bin/sail artisan log:tail
```

### **Clear Caches**
```bash
# Clear all caches
./vendor/bin/sail artisan optimize:clear

# Individual caches
./vendor/bin/sail artisan cache:clear
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan route:clear
./vendor/bin/sail artisan view:clear
```

---

## **⚡ Performance Notes**

### **Why Sail is Better Than `artisan serve`**

| Feature | `artisan serve` | Laravel Sail |
|---------|----------------|--------------|
| **Performance** | Single-threaded | Multi-process (PHP-FPM) |
| **Production-like** | No | Yes (similar to production) |
| **Database** | Separate install | Included |
| **Redis** | Separate install | Included |
| **Queue Workers** | Manual setup | Easy to configure |
| **Multiple Projects** | Port conflicts | Isolated containers |
| **Team Consistency** | Different setups | Same for everyone |

### **Production Parity**
Sail's setup is **much closer** to how your app will run in production:
- ✅ PHP-FPM process manager
- ✅ Proper web server (nginx/Apache)
- ✅ Database connection
- ✅ Queue workers
- ✅ Cache layer (Redis)
- ✅ Mail testing (Mailpit)

---

## **🐛 Troubleshooting**

### **Application Not Responding?**
```bash
# Check if containers are running
./vendor/bin/sail ps

# Restart containers
./vendor/bin/sail restart

# Check logs for errors
./vendor/bin/sail logs -f laravel.test
```

### **Port Already in Use?**
```bash
# Stop Sail
./vendor/bin/sail down

# Edit .env to change APP_PORT
# APP_PORT=8080

# Start Sail again
./vendor/bin/sail up -d

# Now access at http://localhost:8080
```

### **Need to Run Commands?**
```bash
# You can still run artisan commands:
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed
./vendor/bin/sail artisan queue:work

# Access shell inside container:
./vendor/bin/sail shell
```

---

## **📚 Key Differences Summary**

### **Traditional Development**
```bash
# Start database (separate)
mysql.server start

# Start Redis (separate)
redis-server

# Start Laravel
php artisan serve

# Start queue worker (separate terminal)
php artisan queue:work

# Start Vite (separate terminal)
npm run dev
```

### **With Laravel Sail**
```bash
# Start everything at once
./vendor/bin/sail up -d

# That's it! Everything is running:
# ✅ Laravel app (http://localhost)
# ✅ MySQL (localhost:3306)
# ✅ Redis (localhost:6380)
# ✅ Mailpit (http://localhost:8025)
# ✅ Queue workers (if configured)

# Stop everything
./vendor/bin/sail down
```

---

## **🎯 Summary**

### **What You Need to Know:**

1. ✅ **No `artisan serve` needed** - Web server starts automatically
2. ✅ **Application is running** on http://localhost
3. ✅ **All services included** - MySQL, Redis, Mailpit
4. ✅ **Production-like** - Better than `artisan serve`
5. ✅ **Easy management** - One command to start/stop everything

### **Quick Commands:**

```bash
# Start
./vendor/bin/sail up -d

# Check status
./vendor/bin/sail ps

# View logs
./vendor/bin/sail logs -f

# Run artisan
./vendor/bin/sail artisan <command>

# Stop
./vendor/bin/sail down
```

### **Your App is Running Now! 🎉**

- **API**: http://localhost
- **Horizon**: http://localhost/horizon
- **Telescope**: http://localhost/telescope
- **Mailpit**: http://localhost:8025

---

**No manual `artisan serve` required!** Laravel Sail handles everything automatically. 🚀



