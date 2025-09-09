# ExpenseTracker Pro - Installation Guide

## 🚀 Quick Start

ExpenseTracker Pro is a professional-grade expense tracking application built with PHP, MySQL, and modern web technologies.

## 📋 Prerequisites

Before installing, ensure you have:

- **Web Server**: Apache or Nginx
- **PHP**: Version 8.0 or higher
- **Database**: MySQL 5.7+ or MariaDB 10.3+
- **Browser**: Modern browser with JavaScript enabled

## 🛠️ Installation Steps

### 1. Download & Extract

Clone or download this repository to your web server directory:

```bash
git clone https://github.com/yourusername/expense-tracker-pro.git
cd expense-tracker-pro
```

### 2. Database Setup

#### Create Database
1. Open your MySQL client (phpMyAdmin, MySQL Workbench, or command line)
2. Create a new database named `expense_tracker_pro`
3. Import the database schema:

```sql
-- Run the contents of database/schema.sql
```

Or use command line:
```bash
mysql -u your_username -p expense_tracker_pro < database/schema.sql
```

#### Configure Database Connection
1. Open `config/database.php`
2. Update the database credentials:

```php
define('DB_HOST', 'localhost');      // Your database host
define('DB_USERNAME', 'your_user');  // Your database username
define('DB_PASSWORD', 'your_pass');  // Your database password
define('DB_NAME', 'expense_tracker_pro');
```

### 3. Web Server Configuration

#### Apache (.htaccess included)
Make sure mod_rewrite is enabled. The included `.htaccess` file handles URL routing.

#### Nginx
Add this to your server block:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

### 4. File Permissions

Set proper permissions:

```bash
# Make uploads directory writable (if you add file upload features)
chmod 755 assets/
chmod 755 assets/images/
```

### 5. Test Installation

1. Navigate to your application URL in a browser
2. You should be redirected to the login page
3. Use the demo account to test:
   - **Username**: `demo`
   - **Password**: `demo123`

## 🔧 Configuration Options

### Environment Configuration
For production, create a `config/local_config.php` file:

```php
<?php
// Production database settings
define('DB_HOST', 'your_production_host');
define('DB_USERNAME', 'your_production_user');
define('DB_PASSWORD', 'your_secure_password');
define('DB_NAME', 'expense_tracker_pro');

// Security settings
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
?>
```

### Security Hardening

1. **Change Default Passwords**: Update the demo user password
2. **SSL Certificate**: Enable HTTPS in production
3. **Database Security**: Use strong passwords and limit privileges
4. **File Permissions**: Restrict access to config files

```bash
chmod 600 config/database.php
chmod 600 config/local_config.php
```

## 🎯 Features Included

- ✅ **User Authentication** (Login/Signup/Logout)
- ✅ **Dashboard** with expense overview
- ✅ **Expense Management** (Add/View expenses)
- ✅ **Interactive Charts** (Monthly trends, categories)
- ✅ **Professional Design** (Responsive, modern UI)
- ✅ **Category System** (Predefined + custom categories)
- ✅ **Reports & Analytics** (Visual expense analysis)
- ✅ **Mobile Responsive** (Works on all devices)

## 🔍 Troubleshooting

### Common Issues

**1. Database Connection Error**
- Check database credentials in `config/database.php`
- Ensure MySQL service is running
- Verify database exists and user has proper permissions

**2. Page Not Loading**
- Check web server configuration
- Ensure PHP is properly configured
- Check error logs for specific issues

**3. Charts Not Displaying**
- Ensure JavaScript is enabled in browser
- Check browser console for errors
- Verify Chart.js CDN is accessible

**4. Login Issues**
- Verify database tables were created properly
- Check if session handling is working
- Ensure demo user exists in database

### Debug Mode

To enable error reporting for debugging, add to `config/database.php`:

```php
// Add at the top for development only
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

**⚠️ Remove debug settings in production!**

## 📱 Browser Compatibility

- ✅ Chrome 80+
- ✅ Firefox 75+
- ✅ Safari 13+
- ✅ Edge 80+
- ✅ Mobile browsers (iOS Safari, Chrome Mobile)

## 🎨 Customization

### Changing Colors
Edit `assets/css/style.css` and modify the CSS variables:

```css
:root {
    --primary-color: #3498db;    /* Change primary color */
    --success-color: #27ae60;    /* Change success color */
    /* ... other colors ... */
}
```

### Adding Features
The application is built with a modular structure:
- Add new pages in `/pages/`
- Include database functions in `/includes/`
- Add JavaScript functionality in `/assets/js/`

## 🚀 Production Deployment

1. **Upload files** to your web hosting
2. **Create database** and import schema
3. **Configure database** connection
4. **Set file permissions** appropriately
5. **Enable HTTPS** for security
6. **Test all functionality**

## 📞 Support

For issues or questions:

1. Check this installation guide
2. Review the troubleshooting section
3. Check application logs
4. Verify all prerequisites are met

## 🏆 Academic Standards

This project demonstrates:
- **Professional PHP Development**
- **Modern Web Design Principles**
- **Database Design & Security**
- **Responsive User Interface**
- **Interactive Data Visualization**
- **Clean Code Architecture**

Perfect for academic presentations and professional portfolios.

---

**Happy expense tracking! 💰📊**
