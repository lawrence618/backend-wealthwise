# Laravel Sail Quick Reference Card

## 🚀 **Your App is Already Running!**

### **Access URLs (Right Now):**
- **API**: http://localhost
- **Horizon**: http://localhost/horizon  
- **Telescope**: http://localhost/telescope
- **Mailpit**: http://localhost:8025
- **MySQL**: localhost:3306
- **Redis**: localhost:6380

---

## ⚡ **Essential Commands**

### **Container Management**
```bash
# Start all services (run this first!)
./vendor/bin/sail up -d

# Stop all services
./vendor/bin/sail down

# Restart services
./vendor/bin/sail restart

# View running containers
./vendor/bin/sail ps

# View logs
./vendor/bin/sail logs -f
```

### **Laravel Artisan**
```bash
# Run migrations
./vendor/bin/sail artisan migrate

# Seed database
./vendor/bin/sail artisan db:seed

# Create new migration
./vendor/bin/sail artisan make:migration create_example_table

# Create controller
./vendor/bin/sail artisan make:controller ExampleController

# Run tinker
./vendor/bin/sail artisan tinker

# Clear cache
./vendor/bin/sail artisan cache:clear

# Run tests
./vendor/bin/sail artisan test
```

### **Composer**
```bash
# Install dependencies
./vendor/bin/sail composer install

# Add package
./vendor/bin/sail composer require package/name

# Update packages
./vendor/bin/sail composer update
```

### **NPM/Node**
```bash
# Install dependencies
./vendor/bin/sail npm install

# Run dev server
./vendor/bin/sail npm run dev

# Build for production
./vendor/bin/sail npm run build
```

### **Database**
```bash
# Access MySQL CLI
./vendor/bin/sail mysql

# Run specific migration
./vendor/bin/sail artisan migrate --path=database/migrations/xxx.php

# Rollback migrations
./vendor/bin/sail artisan migrate:rollback

# Fresh migration (wipes database!)
./vendor/bin/sail artisan migrate:fresh

# Fresh + seed
./vendor/bin/sail artisan migrate:fresh --seed
```

### **Redis**
```bash
# Access Redis CLI
./vendor/bin/sail redis

# Clear Redis cache
./vendor/bin/sail artisan cache:forget key
```

### **Shell Access**
```bash
# Access container shell
./vendor/bin/sail shell

# Run as root
./vendor/bin/sail root-shell
```

---

## 🎯 **Current Status**

### **Containers Running:**
```
✅ laravel.test  (Your Laravel app)
✅ mysql         (Database)
✅ redis         (Cache/Sessions/Queues)
✅ mailpit       (Email testing)
```

### **Ports in Use:**
```
80    → Laravel Application
3306  → MySQL Database
5173  → Vite Dev Server
6380  → Redis (changed from 6379)
1025  → Mailpit SMTP
8025  → Mailpit Web Interface
```

---

## 📝 **Common Tasks**

### **Fresh Start**
```bash
./vendor/bin/sail down -v  # Remove volumes
./vendor/bin/sail up -d     # Start fresh
./vendor/bin/sail artisan migrate:fresh --seed
```

### **Update Dependencies**
```bash
./vendor/bin/sail composer update
./vendor/bin/sail npm update
```

### **Clear Everything**
```bash
./vendor/bin/sail artisan optimize:clear
```

### **Run Tests**
```bash
./vendor/bin/sail test
./vendor/bin/sail test --filter=TestName
./vendor/bin/sail test --coverage
```

---

## 🔧 **Configuration Files**

| File | Purpose |
|------|---------|
| `docker-compose.yml` | Sail services configuration |
| `.env` | Environment variables |
| `config/database.php` | Database configuration |
| `config/cache.php` | Redis configuration |

---

## ⚠️ **Important Notes**

1. **Web Server Runs Automatically** - No need for `php artisan serve`
2. **Redis Port Changed** - Using 6380 instead of 6379 (avoid conflicts)
3. **MySQL User** - Username: `wealthwise`, Password: `password`
4. **Always Use Sail** - Run commands through `./vendor/bin/sail`

---

## 🆘 **Troubleshooting**

### **Application Not Responding?**
```bash
./vendor/bin/sail restart
./vendor/bin/sail logs -f laravel.test
```

### **Database Connection Error?**
```bash
# Check MySQL is running
./vendor/bin/sail ps

# Test connection
./vendor/bin/sail artisan db:show
```

### **Port Already in Use?**
Edit `.env`:
```env
APP_PORT=8080
FORWARD_DB_PORT=33060
FORWARD_REDIS_PORT=63790
```

### **Redis Connection Issues?**
Check `.env`:
```env
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379  # Internal port (container)
```

---

## 🎉 **You're All Set!**

Your WealthWise API is running at: **http://localhost**

No need to run `php artisan serve` - Sail handles it automatically! 🚀



