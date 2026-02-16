# GitHub Deployment Guide for VION E-Commerce

This guide will help you deploy your VION e-commerce store from GitHub to various hosting platforms.

## 🚀 Quick Start

### 1. Install Git (if not already installed)

**Windows:**
- Download Git from [git-scm.com](https://git-scm.com/download/win)
- Install with default settings
- Restart your command prompt/PowerShell

**Mac:**
```bash
brew install git
```

**Linux (Ubuntu/Debian):**
```bash
sudo apt update
sudo apt install git
```

### 2. Set Up Git Configuration
```bash
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

### 3. Initialize Repository and Push to GitHub

```bash
# Navigate to your project directory
cd c:\xampp\htdocs\vion

# Initialize Git repository
git init

# Add all files (excluding those in .gitignore)
git add .

# Make initial commit
git commit -m "Initial commit: VION E-Commerce Store"

# Create a new repository on GitHub first, then:
git remote add origin https://github.com/yourusername/vion-store.git
git branch -M main
git push -u origin main
```

## 🌐 Deployment Options

### Option 1: Traditional Web Hosting (Recommended)

**Shared Hosting (cPanel/Plesk):**
1. Upload files via FTP or File Manager
2. Import database via phpMyAdmin
3. Update `config/database.php`
4. Set file permissions for uploads folder

**VPS Hosting (DigitalOcean, Linode):**
1. Clone repository: `git clone https://github.com/yourusername/vion-store.git`
2. Install LAMP/LEMP stack
3. Configure Apache/Nginx
4. Set up MySQL database
5. Update configuration

### Option 2: Platform as a Service (PaaS)

**Heroku:**
```bash
# Install Heroku CLI
# Create Procfile
echo "web: php -S localhost:$PORT" > Procfile

# Deploy
heroku create your-app-name
git push heroku main
```

**Render:**
1. Connect GitHub account to Render
2. Create new Web Service
3. Connect your repository
4. Set build command: `composer install`
5. Set start command: `php -S 0.0.0.0:$PORT`

### Option 3: Cloud Platforms

**AWS EC2:**
1. Launch EC2 instance with Amazon Linux 2
2. Install Apache, PHP, MySQL
3. Clone repository
4. Configure security groups
5. Set up Elastic IP

**Google Cloud Platform:**
1. Create Compute Engine instance
2. Install LAMP stack
3. Deploy application
4. Configure firewall rules

## 🔧 Configuration for Production

### 1. Environment Setup
```bash
# Copy example configuration
cp config/database.example.php config/database.php

# Edit with production values
nano config/database.php
```

### 2. Database Setup
```bash
# Import database schema
mysql -u username -p database_name < sql/database.sql

# Update admin password
mysql -u username -p -e "UPDATE admins SET password_hash = PASSWORD_HASH('your_secure_password', PASSWORD_DEFAULT) WHERE email = 'admin@vionsport.com';" database_name
```

### 3. File Permissions
```bash
# Set proper permissions
chmod 755 assets/images/products/
chmod 644 assets/images/products/*
chmod 644 config/database.php
```

### 4. SSL Certificate
**Let's Encrypt (Free):**
```bash
sudo certbot --apache -d yourdomain.com
```

## 🛡️ Security Considerations

### 1. Update Default Credentials
- Change admin password immediately
- Update database credentials
- Generate new API keys for payment providers

### 2. File Security
- Ensure `.gitignore` excludes sensitive files
- Set proper file permissions
- Disable directory listing

### 3. Database Security
- Use strong database password
- Limit database user privileges
- Enable SSL for database connections

### 4. Application Security
- Keep PHP updated
- Monitor for security updates
- Use HTTPS everywhere
- Implement rate limiting

## 🔄 Continuous Deployment

### GitHub Actions (Auto-Deploy)
Create `.github/workflows/deploy.yml`:

```yaml
name: Deploy to Production

on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
    - uses: actions/checkout@v2
    
    - name: Deploy to server
      uses: appleboy/ssh-action@master
      with:
        host: ${{ secrets.HOST }}
        username: ${{ secrets.USERNAME }}
        key: ${{ secrets.KEY }}
        script: |
          cd /var/www/html
          git pull origin main
          composer install --no-dev
          php artisan migrate --force
```

## 📊 Monitoring and Maintenance

### 1. Error Logging
```php
// Enable error logging in production
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/error.log');
```

### 2. Backup Strategy
- Daily database backups
- Weekly file backups
- Store backups off-site

### 3. Performance Monitoring
- Monitor page load times
- Track error rates
- Set up uptime monitoring

## 🆘 Troubleshooting

### Common Issues:

**500 Internal Server Error:**
- Check `.htaccess` file
- Verify file permissions
- Check error logs

**Database Connection Failed:**
- Verify database credentials
- Check database server status
- Test connection manually

**Payment Processing Issues:**
- Verify API keys
- Check webhook URLs
- Test in sandbox mode

**Image Upload Issues:**
- Check folder permissions
- Verify file size limits
- Ensure GD extension is installed

## 📞 Support Resources

- **GitHub Documentation**: [docs.github.com](https://docs.github.com)
- **PHP Documentation**: [php.net/docs](https://www.php.net/docs)
- **MySQL Documentation**: [dev.mysql.com/doc](https://dev.mysql.com/doc)
- **Hosting Provider Documentation**

## 🚀 Next Steps

1. Choose your hosting platform
2. Set up Git and GitHub
3. Deploy your application
4. Configure production settings
5. Test all functionality
6. Set up monitoring and backups

---

**Need help?** Check the main README.md or contact support at hello@vionsport.com
