# Pamilu Chemical Industries Website

A modern, responsive website for Pamilu Chemical Industries built with PHP, MySQL, JavaScript, and CSS with a professional, industrial theme.

## Features

- **Responsive Design**: Mobile-first approach with warm color scheme
- **Dynamic Content**: PHP-powered backend with MySQL database
- **Contact System**: Contact form with email notifications
- **Chemical Product Catalog**: Dynamic chemical product display with API integration
- **Admin Dashboard**: Simple admin interface for content management
- **Industrial UI/UX**: Clean, professional design optimized for chemical industry

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Styling**: Custom CSS with CSS Grid and Flexbox
- **Icons**: Font Awesome 6.0
- **Fonts**: Google Fonts (Poppins)

## Installation

1. **Prerequisites**:
   - XAMPP/WAMP/LAMP server
   - PHP 7.4 or higher
   - MySQL 5.7 or higher

2. **Setup Database**:
   ```sql
   -- Import the database schema
   mysql -u root -p < database/schema.sql
   ```

3. **Configuration**:
   - Update database credentials in `config/database.php`
   - Configure email settings in `api/contact.php`

4. **File Permissions**:
   - Ensure write permissions for uploads directory
   - Set appropriate permissions for config files

## Directory Structure

```
pamilu/
├── index.php              # Main homepage
├── assets/
│   ├── css/
│   │   └── style.css      # Main stylesheet
│   ├── js/
│   │   └── script.js      # JavaScript functionality
│   └── images/            # Image assets
├── api/
│   ├── products.php       # Products API endpoint
│   └── contact.php        # Contact form handler
├── config/
│   └── database.php       # Database configuration
├── admin/
│   └── index.php          # Admin dashboard
├── database/
│   └── schema.sql         # Database schema
└── README.md
```

## Key Features

### 1. Homepage
- Hero section with chemical company introduction
- About section with manufacturing statistics
- Chemical products showcase with dynamic loading
- Industrial services overview
- Contact form with validation

### 2. Chemical Product Management
- Dynamic chemical product loading via API
- Fallback to static chemical products if database unavailable
- Chemical categories, specifications, and pricing
- Responsive product grid layout

### 3. Contact System
- Contact form with client-side validation
- Server-side processing with PHP
- Email notifications
- Database storage of messages
- Admin dashboard for message management

### 4. Admin Dashboard
- Simple authentication system
- Dashboard with statistics
- Recent messages overview
- Quick access to site management

## Color Scheme (Industrial Theme)

- **Primary**: #1e3a8a (Deep Blue)
- **Secondary**: #3b82f6 (Blue)
- **Accent**: #06b6d4 (Cyan)
- **Dark Blue**: #1e40af (Navy)
- **Light Blue**: #dbeafe (Light Blue)
- **Steel Gray**: #f1f5f9 (Light Gray Background)

## API Endpoints

### Products API
- `GET /api/products.php` - Get all products
- `GET /api/products.php?id=1` - Get specific product

### Contact API
- `POST /api/contact.php` - Submit contact form
- `GET /api/contact.php?admin=1` - Get messages (admin)

## Database Schema

### Chemical Products Table
- id, name, description, price, image, category, cas_number, purity, status, timestamps

### Contact Messages Table
- id, name, email, subject, message, status, created_at

### Services Table
- id, title, description, icon, status, created_at

### Company Info Table
- id, field_name, field_value, updated_at

## Security Features

- Input sanitization and validation
- SQL injection prevention with PDO
- XSS protection with htmlspecialchars
- CSRF protection (can be enhanced)
- Admin authentication

## Responsive Breakpoints

- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Performance Optimizations

- Optimized images and assets
- Minified CSS and JavaScript
- Efficient database queries
- Lazy loading for images
- CSS Grid and Flexbox for layouts

## Future Enhancements

- User registration and login
- Chemical catalog with advanced search (by CAS number, molecular formula)
- Online ordering system with chemical safety data sheets
- Payment gateway integration
- Multi-language support
- SEO optimization
- Advanced admin panel with inventory management
- Safety data sheet (SDS) upload functionality
- Technical blog/News section
- Chemical compatibility checker

## Admin Credentials

- **Username**: admin
- **Password**: admin123
- **Note**: Change these credentials in production!

## Support

For technical support or questions about the website, contact the development team or refer to the documentation.

## License

This project is proprietary to Pamilu Chemical Industries. All rights reserved.