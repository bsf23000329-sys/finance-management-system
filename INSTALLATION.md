# Installation Guide

## System Requirements

- **PHP**: 8.1 or higher
- **MySQL**: 5.7 or higher (or compatible)
- **Apache**: 2.4+
- **Browsers**: Modern browsers with JavaScript support

## Option 1: Local Installation with XAMPP

### Step 1: Install XAMPP
1. Download XAMPP from [apachefriends.org](https://www.apachefriends.org/)
2. Run the installer
3. Choose installation location (e.g., `C:\xampp`)
4. Select Apache, MySQL, PHP
5. Complete installation

### Step 2: Start Services
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL
4. Wait for both to show "Running"

### Step 3: Clone/Download Project
```bash
# Navigate to htdocs
cd C:\xampp\htdocs

# Option A: Clone from GitHub
git clone https://github.com/YOUR_USERNAME/p1.git

# Option B: Extract downloaded zip
# Extract to htdocs/p1
```

### Step 4: Create Database
1. Open browser, go to `http://localhost/phpmyadmin`
2. Login with username: `root` (password: leave blank)
3. Click "New" to create database
4. Database name: `management_project`
5. Click "Create"

### Step 5: Import Database Schema
1. In phpMyAdmin, select `management_project` database
2. Click "Import" tab
3. Choose file: `database-schema.sql` from project
4. Click "Go" to import

### Step 6: Configure Database
1. Open `e:\xampp\htdocs\p1\db.php`
2. Verify settings:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "management_project";
   ```
3. Save (usually no changes needed)

### Step 7: Set Permissions
```bash
# On Windows (from Command Prompt as Administrator)
icacls "C:\xampp\htdocs\p1\uploads" /grant Everyone:(OI)(CI)F
icacls "C:\xampp\htdocs\p1\logs" /grant Everyone:(OI)(CI)F

# On Linux/Mac
chmod 755 /var/www/html/p1/uploads
chmod 755 /var/www/html/p1/logs
```

### Step 8: Test Installation
1. Open browser
2. Go to `http://localhost/p1/test_connection.php`
3. Verify all tests pass (green ✓ marks)
4. If all pass, application is ready!

### Step 9: Access Application
1. Open browser
2. Go to `http://localhost/p1/login.php`
3. Use sample admin account (see below) or register new user

---

## Option 2: Installation with WAMP

### Prerequisites
- Download WampServer from [wampserver.com](https://www.wampserver.com/)

### Steps
1. Install WampServer to `C:\wamp64`
2. Copy project to `C:\wamp64\www\p1`
3. Start WampServer (click icon, wait for green circle)
4. Open `http://localhost/phpmyadmin`
5. Follow database creation steps (Step 4 above)
6. Rest of steps same as XAMPP

---

## Option 3: Installation on Linux (Ubuntu/Debian)

### Step 1: Install LAMP Stack
```bash
# Update package manager
sudo apt update && sudo apt upgrade -y

# Install Apache
sudo apt install apache2 -y

# Install MySQL
sudo apt install mysql-server -y

# Install PHP
sudo apt install php php-mysql php-curl php-gd php-json -y

# Enable necessary Apache modules
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### Step 2: Start Services
```bash
# Start Apache
sudo systemctl start apache2

# Start MySQL
sudo systemctl start mysql

# Enable on boot
sudo systemctl enable apache2
sudo systemctl enable mysql
```

### Step 3: Clone Project
```bash
# Navigate to web root
cd /var/www/html

# Clone repository
sudo git clone https://github.com/YOUR_USERNAME/p1.git

# Set permissions
sudo chown -R www-data:www-data p1
sudo chmod -R 755 p1
sudo chmod -R 777 p1/uploads p1/logs
```

### Step 4: Create Database
```bash
# Connect to MySQL
sudo mysql -u root

# Create database
CREATE DATABASE management_project;

# Create user (optional, for security)
CREATE USER 'finance_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON management_project.* TO 'finance_user'@'localhost';
FLUSH PRIVILEGES;

# Exit MySQL
EXIT;
```

### Step 5: Import Schema
```bash
# Import database schema
sudo mysql -u root management_project < /var/www/html/p1/database-schema.sql
```

### Step 6: Configure Apache
```bash
# Create virtual host (optional)
sudo nano /etc/apache2/sites-available/finance.conf
```

Add:
```apache
<VirtualHost *:80>
    ServerName finance.local
    ServerAlias www.finance.local
    DocumentRoot /var/www/html/p1
    
    <Directory /var/www/html/p1>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/finance_error.log
    CustomLog ${APACHE_LOG_DIR}/finance_access.log combined
</VirtualHost>
```

Enable and restart:
```bash
sudo a2ensite finance.conf
sudo systemctl restart apache2
```

### Step 7: Test Installation
```bash
# Test URL
http://localhost/p1/test_connection.php

# Or with virtual host
http://finance.local/test_connection.php
```

---

## Option 4: Docker Installation

### Prerequisites
- Docker and Docker Compose installed

### Step 1: Build Image
```bash
# Navigate to project directory
cd p1

# Build image
docker build -t finance-app:latest ./docker
```

### Step 2: Run Container
```bash
# Run container
docker run -d \
  -p 80:80 \
  -p 3306:3306 \
  -v $(pwd):/var/www/html \
  --name finance-app \
  -e MYSQL_DATABASE=management_project \
  -e MYSQL_ROOT_PASSWORD=root \
  finance-app:latest
```

### Step 3: Initialize Database
```bash
# Connect to container
docker exec -it finance-app bash

# Import schema
mysql -u root -proot management_project < /var/www/html/database-schema.sql

# Exit
exit
```

### Step 4: Access Application
```
http://localhost/p1/login.php
```

### Stopping Container
```bash
docker stop finance-app
docker rm finance-app
```

---

## Sample Login Credentials

After running database schema, the following admin account is created:

| Field | Value |
|-------|-------|
| Email | admin@example.com |
| Password | admin@123 |
| Role | Admin |

### Important Security Notice ⚠️
Change the admin password immediately after first login!

---

## Troubleshooting

### Error: Connection Failed
```
Solution:
1. Verify MySQL is running
2. Check database credentials in db.php
3. Verify database name is correct
```

### Error: 404 Not Found
```
Solution:
1. Verify project path: http://localhost/p1/
2. Check .htaccess file exists
3. Verify Apache mod_rewrite is enabled
```

### Error: Permission Denied (uploads)
```
Solution:
# Windows
icacls "path\to\uploads" /grant Everyone:(OI)(CI)F

# Linux/Mac
chmod 777 path/to/uploads
```

### Error: Database tables not found
```
Solution:
1. Open phpMyAdmin
2. Select management_project database
3. Click Import
4. Select database-schema.sql
5. Click Go
```

### Error: Blank page / White Screen
```
Solution:
1. Enable debug mode in config.php
2. Check PHP error logs
3. Visit http://localhost/p1/test_connection.php
```

### Error: PHP version too old
```
Solution:
Upgrade PHP to version 8.1 or higher:
# Ubuntu/Debian
sudo apt install php8.2 php8.2-mysql php8.2-curl php8.2-gd
```

---

## Post-Installation

### 1. Change Admin Password
1. Login with admin@example.com / admin@123
2. Go to "Edit Profile"
3. Change password
4. Save changes

### 2. Create Users
1. As admin, go to "Manage Users" or
2. Have users register themselves at `/register.php`

### 3. Test Features
- Add an expense
- Add income
- Set a budget
- View reports
- Upload profile picture

### 4. Configure Email (Optional)
If implementing email notifications, configure:
- SMTP server
- Email credentials
- From address

### 5. Setup SSL/HTTPS (Recommended)
For production:
```bash
# Using Let's Encrypt
sudo apt install certbot python3-certbot-apache -y
sudo certbot --apache
```

### 6. Schedule Backups
```bash
# Daily database backup script
0 2 * * * mysqldump -u root -ppassword management_project > /backups/db_$(date +\%Y\%m\%d).sql
```

---

## Next Steps

1. Read [README.md](README.md) for usage guide
2. Review [SECURITY.md](SECURITY.md) for security features
3. Check [DEPLOYMENT.md](DEPLOYMENT.md) for production deployment
4. See [CONTRIBUTING.md](CONTRIBUTING.md) to contribute

---

## Getting Help

- **Installation Issues**: Check troubleshooting section above
- **Feature Questions**: See README.md
- **Security Questions**: Review SECURITY.md
- **GitHub Issues**: Create issue on GitHub
- **Community**: Check GitHub Discussions

---

**Installation completed successfully!** 🎉

You're ready to start using the Personal Finance Management System.
