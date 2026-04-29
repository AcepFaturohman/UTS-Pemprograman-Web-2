# Sewa Rental Mobil - Car Rental Website

A complete car rental management system built with PHP, MySQL, and Bootstrap. This system includes both user-facing features for browsing and booking cars, as well as an admin panel for managing the entire rental operation.

## Features

### User Features
- **User Registration & Login**: Secure authentication system with role-based access
- **Car Browsing**: View available cars with search functionality
- **Car Booking**: Easy booking process with date selection
- **Booking Management**: View and manage personal bookings
- **Responsive Design**: Mobile-friendly interface

### Admin Features
- **Dashboard**: Overview statistics and recent activities
- **Car Management**: Add, edit, and delete cars
- **Booking Management**: View, confirm, and manage all bookings
- **User Management**: Manage registered users
- **Role-based Access**: Separate admin and user interfaces

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Bootstrap 5.3
- **Icons**: Font Awesome 6.0

## Installation

### Prerequisites
- XAMPP, WAMP, or any PHP/MySQL server
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache recommended)

### Step 1: Setup Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `rental_mobil`
3. Import the `database.sql` file:
   - Click on the `rental_mobil` database
   - Click "Import" tab
   - Choose the `database.sql` file from the project
   - Click "Go"

### Step 2: Configure Database Connection

1. Open `config.php` file
2. Update database credentials if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'rental_mobil');
```

### Step 3: Setup Web Server

1. Place the project files in your web server's root directory:
   - For XAMPP: `C:/xampp/htdocs/Sewa Rental Mobil/`
   - For WAMP: `C:/wamp/www/Sewa Rental Mobil/`

2. Ensure the directory structure is maintained:
```
Sewa Rental Mobil/
├── admin/
│   ├── dashboard.php
│   ├── cars.php
│   ├── bookings.php
│   └── users.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
├── database.sql
├── config.php
├── index.php
├── login.php
├── register.php
├── logout.php
├── book_car.php
├── my_bookings.php
└── README.md
```

### Step 4: Access the Application

1. Start your Apache and MySQL servers
2. Open your web browser
3. Navigate to: `http://localhost/Sewa%20Rental%20Mobil/`

## Default Login Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `password`

### User Registration
- New users can register through the registration page
- Admin accounts can only be created directly in the database

## Usage Guide

### For Users

1. **Register/Login**: Create an account or login with existing credentials
2. **Browse Cars**: View available cars on the homepage
3. **Search Cars**: Use the search bar to find specific cars
4. **Book a Car**: 
   - Click "Sewa" on any available car
   - Select rental dates
   - Confirm booking
5. **Manage Bookings**: View and cancel bookings from "Pesanan Saya"

### For Admins

1. **Login**: Use admin credentials to access the admin panel
2. **Dashboard**: View statistics and recent bookings
3. **Manage Cars**:
   - Add new cars with details
   - Edit existing car information
   - Update car status (available/rented/maintenance)
   - Delete cars (if no active bookings)
4. **Manage Bookings**:
   - View all user bookings
   - Confirm pending bookings
   - Cancel bookings
   - Mark bookings as completed
5. **Manage Users**:
   - View all registered users
   - Delete users (except admins)
   - Filter by user role

## File Structure

```
Sewa Rental Mobil/
├── admin/                   # Admin panel files
│   ├── dashboard.php       # Admin dashboard
│   ├── cars.php           # Car management
│   ├── bookings.php       # Booking management
│   └── users.php          # User management
├── assets/                 # Static assets
│   ├── css/
│   │   └── style.css      # Custom styles
│   ├── js/
│   │   └── script.js      # JavaScript functionality
│   └── images/
│       └── cars/          # Car images
├── database.sql            # Database schema and sample data
├── config.php              # Configuration and helper functions
├── index.php              # Homepage
├── login.php              # User login
├── register.php           # User registration
├── logout.php             # Logout handler
├── book_car.php           # Car booking form
├── my_bookings.php        # User booking management
└── README.md              # This file
```

## Database Schema

### Tables

1. **users**: User accounts and authentication
2. **cars**: Vehicle information
3. **bookings**: Rental bookings
4. **payments**: Payment records (for future enhancement)

## Security Features

- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- Session-based authentication
- Role-based access control

## Customization

### Adding Car Images

1. Place car images in `assets/images/cars/`
2. Update the `image` field in the `cars` table with the filename
3. Default image will be used if no image is specified

### Customizing Colors

Edit `assets/css/style.css` to modify:
- Primary colors (buttons, links)
- Theme colors
- Font styles
- Layout spacing

### Adding New Features

The system is modular and can be extended with:
- Payment gateway integration
- Email notifications
- Advanced search filters
- Rating system
- Multi-language support

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check MySQL server is running
   - Verify database credentials in `config.php`
   - Ensure database `rental_mobil` exists

2. **404 Not Found Error**
   - Check file permissions
   - Verify Apache mod_rewrite is enabled
   - Check URL structure

3. **Images Not Displaying**
   - Verify image paths in database
   - Check file permissions in `assets/images/`
   - Ensure images exist in correct directory

4. **Login Issues**
   - Clear browser cookies/cache
   - Check session settings in `config.php`
   - Verify user exists in database

## Support

For issues and questions:
1. Check this README file
2. Review the code comments
3. Test with default credentials
4. Check error logs in your web server

## License

This project is for educational purposes. Feel free to modify and distribute as needed.

---

**Note**: This is a basic implementation. For production use, consider adding:
- HTTPS/SSL certificate
- Email verification for registration
- Backup system
- Advanced error handling
- Performance optimization
