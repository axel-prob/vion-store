# VION - Sportswear E-Commerce Store

A full-featured PHP e-commerce platform built for sportswear, designed for the Zambian market.

![VION Sportswear](https://img.shields.io/badge/Version-1.0.0-brightgreen)
![PHP](https://img.shields.io/badge/PHP-8.0+-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)
![License](https://img.shields.io/badge/License-MIT-green)

## 🛍️ Features

### Customer Experience
- **Product Catalog**: Browse products with categories, filters, and search
- **Shopping Cart**: Session-based cart with add/remove/update functionality
- **Customer Accounts**: Registration, login, order history, profile management
- **Secure Checkout**: Multi-step checkout with multiple payment options
- **Order Tracking**: View order status and history

### Admin Panel
- **Dashboard**: Sales analytics, order statistics, recent activity
- **Product Management**: Full CRUD operations with image uploads
- **Order Management**: View, update, and process orders
- **Customer Management**: View customer accounts and order history
- **Category Management**: Organize products with nested categories
- **Coupon System**: Create discount codes with usage limits
- **Review Management**: Moderate customer reviews
- **Newsletter**: Manage subscriber list

### Payment Integration
- **Mobile Money**: MTN MoMo and Airtel Money (Zambia)
- **Card Payments**: Stripe integration (sandbox/production)
- **Cash on Delivery**: Local payment option

## 🚀 Tech Stack

- **Backend**: PHP 8.0+, PDO/MySQL
- **Frontend**: Custom CSS (Bebas Neue + DM Sans), Vanilla JavaScript
- **Database**: MySQL 5.7+
- **Payment APIs**: MTN MoMo, Airtel Money, Stripe
- **File Upload**: Image management for products

## 📋 Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- GD extension (for image processing)
- cURL extension (for payment APIs)

## 🛠️ Installation

### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/vion-store.git
cd vion-store
```

### 2. Database Setup
```bash
mysql -u root -p < sql/database.sql
```

### 3. Configuration
Copy and configure the database settings:
```bash
cp config/database.example.php config/database.php
```

Edit `config/database.php` with your credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'vion_store');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('SITE_URL', 'https://yourdomain.com');
```

### 4. Payment Configuration
Update payment API keys in `config/database.php`:
- **MTN MoMo**: Get from [momodeveloper.mtn.com](https://momodeveloper.mtn.com)
- **Airtel Money**: Get from [developers.airtel.africa](https://developers.airtel.africa)
- **Stripe**: Get from [dashboard.stripe.com](https://dashboard.stripe.com)

### 5. File Permissions
```bash
chmod 755 assets/images/products/
chmod 644 assets/images/products/*
```

### 6. Admin Access
- URL: `/admin/login.php`
- Default: `admin@vionsport.com` / `password`
- **IMPORTANT**: Change default password immediately!

## 📁 Project Structure

```
vion/
├── admin/                  # Admin panel
│   ├── index.php          # Dashboard
│   ├── products.php       # Product management
│   ├── orders.php         # Order management
│   ├── customers.php      # Customer management
│   ├── categories.php     # Category management
│   ├── coupons.php        # Coupon management
│   ├── reviews.php        # Review moderation
│   ├── newsletter.php     # Newsletter subscribers
│   └── login.php          # Admin login
├── assets/
│   ├── css/style.css      # Main stylesheet
│   └── js/main.js         # Frontend JavaScript
├── config/
│   └── database.php       # Database & API configuration
├── includes/
│   ├── header.php         # Site header
│   ├── footer.php         # Site footer
│   └── functions.php      # Core functions
├── payment/
│   ├── mobile-money.php   # Mobile money processing
│   └── card.php           # Card payment processing
├── sql/
│   └── database.sql       # Database schema & seed data
├── index.php              # Homepage
├── shop.php               # Product listing
├── product.php            # Product details
├── cart.php               # Shopping cart
├── checkout.php           # Checkout process
├── account.php            # Customer account
├── about.php              # About page
├── contact.php            # Contact form
└── faq.php                # FAQ page
```

## 💳 Payment Integration

### Mobile Money (Zambia)
- **MTN MoMo**: USSD-based payment processing
- **Airtel Money**: Direct payment integration
- **Manual Processing**: Current implementation with manual verification

### Card Payments
- **Stripe**: Secure card processing
- **PCI Compliance**: Never stores card details
- **Webhooks**: Real-time payment status updates

## 🚀 Deployment

### Recommended Hosting Options
1. **Shared Hosting** (cPanel, Plesk)
2. **VPS** (DigitalOcean, Linode)
3. **Cloud Platform** (AWS, Google Cloud)
4. **PHP Hosting** (Heroku, Render)

### Production Checklist
- [ ] Update database credentials
- [ ] Configure payment API keys
- [ ] Set up SSL certificate
- [ ] Configure email settings
- [ ] Set up backup system
- [ ] Monitor error logs
- [ ] Test payment flows

## 🧪 Testing

### Test Data
Default test coupons:
- `VION10` - 10% off (K500 minimum)
- `SPORT20` - 20% off (K1,000 minimum)
- `TRAIN5K` - K50 off (K300 minimum)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License.

## 🆘 Support

- **Email**: hello@vionsport.com
- **Phone**: +260 97 1234567

---

**Built with ❤️ for Zambian businesses**
