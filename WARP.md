# WARP.md

This file provides guidance to WARP (warp.dev) when working with code in this repository.

## Project Overview

ExpenseTracker Pro is a professional-grade expense tracking web application built with PHP, MySQL, and modern web technologies. It features user authentication, expense management, visual analytics with Chart.js, and a responsive design optimized for financial management and analysis.

## Architecture & Structure

### Backend Architecture
- **Database Layer**: MySQL with PDO for secure database operations
- **Authentication System**: Session-based authentication with bcrypt password hashing
- **Database Design**: Normalized schema with users, categories, expenses, sessions, and budgets tables
- **Security**: SQL injection prevention, XSS protection, CSRF tokens, and session security

### Frontend Architecture
- **Modern CSS**: Custom CSS with CSS variables for consistent theming and professional UI
- **JavaScript**: Vanilla JavaScript with Chart.js for data visualization
- **Responsive Design**: Mobile-first approach with professional styling
- **Interactive Elements**: Dashboard animations, tooltips, and smooth scrolling

### Key Components
- **Auth System** (`includes/auth.php`): Handles registration, login, logout, and session management
- **Database Class** (`config/database.php`): Singleton pattern for database connections
- **Dashboard** (`dashboard.php`): Main application interface with statistics and charts
- **Expense Management**: Add, view, and categorize expenses with category-based organization

## Development Commands

### Database Setup
```bash
# Import database schema (requires MySQL server running)
mysql -u root -p expense_tracker_pro < database/schema.sql

# Or using phpMyAdmin - import database/schema.sql
```

### Development Server (Windows)
```bash
# Using PHP built-in server for development
php -S localhost:8000

# Or setup with Apache/Nginx pointing to project root
```

### Testing Database Connection
```bash
# Test database connectivity
php -f config/database.php
```

### Asset Management
```bash
# No build process required - static assets in assets/ directory
# CSS: assets/css/style.css
# JavaScript: assets/js/dashboard.js, assets/js/auth.js
```

## Database Schema Key Points

### Core Tables
- **users**: User accounts with authentication and profile information
- **categories**: Expense categories (both default and custom)
- **expenses**: Individual expense records with amount, date, and categorization
- **user_categories**: Many-to-many relationship for user-specific categories
- **user_sessions**: Session management for security
- **budgets**: Future feature for budget tracking

### Important Relationships
- Users have many expenses through user_id foreign key
- Expenses belong to categories with cascade delete protection
- Categories can be default (system-wide) or user-specific
- Sessions are tracked per user for security monitoring

## Key Files and Their Purposes

### Entry Points
- `index.php`: Main entry point, redirects based on authentication status
- `dashboard.php`: Main application dashboard for authenticated users
- `pages/login.php`, `pages/signup.php`: Authentication pages

### Core Includes
- `includes/auth.php`: Authentication class with all auth-related methods
- `config/database.php`: Database connection singleton with PDO

### Frontend Assets
- `assets/css/style.css`: Professional CSS with CSS custom properties
- `assets/js/dashboard.js`: Dashboard functionality with Chart.js integration
- `assets/js/auth.js`: Authentication form handling

## Development Patterns

### Security Patterns
- All database queries use prepared statements
- Password hashing with PHP's `password_hash()` function
- Session-based authentication with secure session handling
- Input validation and sanitization throughout

### Code Organization
- Object-oriented approach for authentication and database handling
- Separation of concerns with includes/ directory for shared functionality
- Consistent error handling with try-catch blocks
- Professional HTML structure with semantic elements

### Database Patterns
- Foreign key constraints for data integrity
- Indexes on frequently queried columns
- ENUM types for constrained values (payment_method)
- Timestamps for audit trails

## Common Development Tasks

### Adding New Expense Categories
1. Insert into `categories` table with appropriate color and icon
2. Link to users through `user_categories` table
3. Categories use Font Awesome icons and hex color codes

### Creating New Pages
1. Add PHP file in `pages/` directory
2. Include `../includes/auth.php` and call `Auth::requireLogin()`
3. Follow existing navigation structure in dashboard.php
4. Use consistent card-based layout structure

### Database Modifications
1. Modify `database/schema.sql` for new installations
2. Create migration scripts for existing databases
3. Update relevant PHP classes (Auth, Database)
4. Test with demo user account (username: 'demo', password: 'demo123')

## Configuration

### Database Configuration
- Edit `config/database.php` for database credentials
- Default setup uses MySQL with 'expense_tracker_pro' database
- PDO configuration with error mode and fetch mode settings

### Environment Setup
- PHP 8.0+ required
- MySQL 5.7+ or MariaDB 10.3+
- Web server (Apache/Nginx) with PHP support
- No additional PHP extensions beyond standard MySQL PDO

### Demo Data
- Demo user: username 'demo', password 'demo123'
- Sample expenses and categories included in schema
- All default categories automatically assigned to new users

## Performance Considerations

- Database indexes on frequently queried columns (user_id, expense_date)
- Efficient queries with proper JOINs for category and user data
- Chart.js for client-side data visualization
- CSS animations and transitions for smooth user experience
- Session cleanup mechanism to prevent session table bloat

## Security Features

- bcrypt password hashing
- Prepared statements for SQL injection prevention
- Session security with IP and user agent tracking
- XSS protection through HTML escaping
- Session expiration and cleanup
- Input validation on all forms
