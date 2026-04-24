# Deployment Guide

This guide covers deploying the Personal Finance Management System to various free hosting platforms.

## Prerequisites for All Platforms

1. Project pushed to GitHub (public repository)
2. Database schema ready (`database-schema.sql`)
3. All environment variables documented

## 1. Deployment on Heroku (Free Tier)

### Step 1: Prepare Project
```bash
# Create Procfile for Heroku
echo "web: vendor/bin/heroku-php-apache2 public/" > Procfile

# Create composer.json if not exists
{
  "require": {
    "php": "^8.1"
  }
}
```

### Step 2: Deploy
```bash
# Install Heroku CLI
# Login to Heroku
heroku login

# Create new app
heroku create your-app-name

# Set environment variables
heroku config:set DB_HOST=your_db_host
heroku config:set DB_USER=your_db_user
heroku config:set DB_PASS=your_db_password
heroku config:set DB_NAME=your_db_name

# Deploy
git push heroku main

# View logs
heroku logs --tail
```

**URL**: `https://your-app-name.herokuapp.com`

---

## 2. Deployment on 000webhost

### Step 1: Create Account
- Visit: https://www.000webhost.com/
- Sign up for free account
- Verify email

### Step 2: Upload Files
- Use File Manager or FTP
- Upload all project files to public_html/
- Ensure directory structure is maintained

### Step 3: Create Database
- Go to MySQL Databases
- Create new database
- Create new user with password
- Grant all privileges

### Step 4: Configure
- Edit `db.php` with new database credentials
- Upload `database-schema.sql` via phpMyAdmin
- Run SQL queries to create tables

### Step 5: Access Application
- URL: `https://yourname.000webhostapp.com`

---

## 3. Deployment on Render.com

### Step 1: Connect GitHub
- Visit: https://render.com/
- Sign up with GitHub account
- Authorize Render access

### Step 2: Create Web Service
- Click "New Web Service"
- Select your GitHub repository
- Choose PHP as runtime
- Set build command: `# nothing`
- Set start command: `service apache2 start && apache2ctl -D FOREGROUND`

### Step 3: Environment Variables
```
DB_HOST=postgresql-db-host
DB_USER=database_user
DB_PASS=database_password
DB_NAME=database_name
```

### Step 4: Deploy Database
- Use Render's PostgreSQL (optional)
- Or connect external MySQL database

**URL**: `https://your-app.onrender.com`

---

## 4. Deployment on Replit

### Step 1: Import Repository
- Visit: https://replit.com/
- Click "Create" and select "Import from GitHub"
- Paste your repository URL
- Click "Import"

### Step 2: Configure
- Replit auto-detects PHP
- Update `.env` file with database credentials

### Step 3: Run
- Click Run button
- Replit provides a live URL

**URL**: `https://your-replit-project.replit.dev`

---

## 5. Deployment on InfinityFree

### Step 1: Create Account
- Visit: https://www.infinityfree.net/
- Create account and activate

### Step 2: Upload via File Manager
- Use built-in File Manager
- Upload all project files
- Maintain directory structure

### Step 3: Database Setup
- Create MySQL database
- Import SQL schema

### Step 4: Configure App
- Edit database credentials
- Ensure uploads directory has write permissions

**URL**: `https://yourname.infinityfree.app`

---

## 6. Deployment on AWS Free Tier

### Step 1: Create EC2 Instance
```bash
# Launch Ubuntu 22.04 instance
# Security group: Open ports 80, 443, 22
```

### Step 2: Install Stack
```bash
# SSH into instance
ssh -i your-key.pem ubuntu@your-ip

# Update system
sudo apt update && sudo apt upgrade -y

# Install LAMP stack
sudo apt install -y apache2 mysql-server php php-mysql php-curl php-gd

# Enable Apache modules
sudo a2enmod rewrite
sudo systemctl restart apache2

# Start MySQL
sudo systemctl start mysql
```

### Step 3: Clone Repository
```bash
cd /var/www/html
sudo git clone your-repo-url .

# Fix permissions
sudo chown -R www-data:www-data .
sudo chmod -R 755 .
sudo chmod -R 777 uploads/ logs/
```

### Step 4: Setup Database
```bash
# Create database
sudo mysql -u root
CREATE DATABASE management_project;
# Import schema from database-schema.sql
```

### Step 5: Enable HTTPS
```bash
# Install Let's Encrypt
sudo apt install certbot python3-certbot-apache -y
sudo certbot --apache
```

---

## Post-Deployment Checklist

- [ ] Database connection verified
- [ ] User registration working
- [ ] File uploads working
- [ ] Email notifications configured (if applicable)
- [ ] HTTPS enabled
- [ ] Backups scheduled
- [ ] Monitoring set up
- [ ] Error logs accessible
- [ ] Database backups automated

## Environment Variables Template

```env
# Database
DB_HOST=localhost
DB_USER=root
DB_PASS=your_password
DB_NAME=management_project

# Site
SITE_URL=https://yourdomain.com
APP_ENV=production

# Security
DEBUG_MODE=false
```

## Troubleshooting Deployment Issues

### Connection Timeout
- Check database credentials
- Verify database host is reachable
- Check firewall rules

### File Upload Not Working
- Verify uploads directory exists
- Check file permissions (755 for directories, 644 for files)
- Check upload size limit in php.ini

### White Screen of Death
- Enable debug mode in config.php
- Check PHP error logs
- Verify all required PHP extensions installed

### Database Not Found
- Verify database created
- Check character encoding (UTF-8)
- Run database-schema.sql

## Database Connection String Examples

### MySQL
```php
$host = "your-mysql-host.com";
$user = "database_user";
$pass = "password";
$db = "management_project";
```

### PostgreSQL (if using)
```php
$dsn = "pgsql:host=your-host;dbname=management_project";
$user = "postgres";
$pass = "password";
```

## Security Recommendations for Production

1. **Use HTTPS**: Always use SSL/TLS certificates
2. **Hide errors**: Set DEBUG_MODE to false
3. **Secure database**: Use strong passwords
4. **Regular backups**: Automate database backups
5. **Update dependencies**: Keep PHP and libraries updated
6. **Monitor logs**: Check error logs regularly
7. **Set file permissions**: Proper permissions for security
8. **Disable directory listing**: Use .htaccess or Apache config
9. **Rate limiting**: Implement to prevent brute force attacks
10. **WAF**: Use Web Application Firewall if available

## Performance Tips

- Enable gzip compression
- Use CDN for static files
- Optimize database queries
- Cache frequently accessed data
- Minimize CSS/JS files
- Use database indexing

For additional support, contact your hosting provider or check their documentation.
