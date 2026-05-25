# Laravel Inventory Management System

A comprehensive, full-featured inventory management system built with Laravel 10. This system provides complete control over products, stock, orders, suppliers, and reporting.

## Features

### Core Features

- **Product Management**
  - SKU, barcode, and QR code support
  - Product categories with nested subcategories
  - Product variants support
  - Image uploads and galleries
  - Pricing and cost tracking
  - Reorder points and quantities

- **Inventory Management**
  - Multi-warehouse support
  - Real-time stock tracking
  - Stock transfers between warehouses
  - Physical stock counting
  - Reserved stock tracking
  - Low stock alerts
  - Location tracking (aisle, rack, shelf, bin)

- **Order Management**
  - Sales orders with customer management
  - Purchase orders with supplier management
  - Order status tracking (pending, processing, shipped, delivered, etc.)
  - Automatic inventory reservation
  - Order history and tracking

- **Supplier Management**
  - Supplier profiles and contact information
  - Preferred suppliers per product
  - Supplier ratings and evaluations
  - Purchase history per supplier

- **Customer Management**
  - Customer groups (Retail, Wholesale, VIP, Corporate)
  - Discount levels per group
  - Customer credit limits
  - Order history

- **Reporting & Analytics**
  - Inventory reports
  - Sales reports with charts
  - Purchase reports
  - Stock movement tracking
  - Product performance analysis
  - Low stock alerts

- **User Management & Security**
  - Role-based access control (RBAC)
  - Multiple user roles: Admin, Manager, Staff, Viewer
  - Granular permissions
  - Activity audit logging

## System Requirements

- PHP 8.1 or higher
- MySQL 5.7+ or PostgreSQL 12+
- Composer
- Node.js & NPM (for asset compilation)

## Installation

### Step 1: Clone the Repository

```bash
git clone https://github.com/your-repo/inventory-system.git
cd inventory-system
```

### Step 2: Install Dependencies

```bash
composer install
npm install
```

### Step 3: Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit the `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_system
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 4: Database Setup

```bash
php artisan migrate
php artisan db:seed
```

### Step 5: Storage Link

```bash
php artisan storage:link
```

### Step 6: Build Assets

```bash
npm run build
```

### Step 7: Start the Application

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Default Login Credentials

- **Admin User**
  - Email: `admin@inventory.com`
  - Password: `password`

- **Manager User**
  - Email: `manager@inventory.com`
  - Password: `password`

## Directory Structure

```
laravel-inventory-system/
├── app/
│   ├── Console/
│   ├── Events/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Notifications/
│   ├── Providers/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   ├── js/
│   ├── sass/
│   └── views/
│       ├── categories/
│       ├── dashboard/
│       ├── inventory/
│       ├── orders/
│       ├── products/
│       ├── purchase_orders/
│       ├── reports/
│       └── suppliers/
├── routes/
│   ├── api.php
│   ├── console.php
│   └── web.php
├── storage/
├── tests/
└── public/
```

## Key Features Explained

### Multi-Warehouse Support
The system supports multiple warehouses with:
- Independent stock tracking per warehouse
- Stock transfers between warehouses
- Warehouse-specific reporting
- Primary warehouse designation

### Stock Management
- **On Hand**: Physical stock in warehouse
- **Reserved**: Stock allocated to pending orders
- **Available**: Stock available for new orders (On Hand - Reserved)

### Order Workflow
1. Order created → Stock reserved
2. Order confirmed → Stock remains reserved
3. Order shipped → Stock deducted
4. Order cancelled → Reserved stock released

### Purchase Order Workflow
1. Draft → Sent to supplier
2. Confirmed → Awaiting delivery
3. Partial → Partially received
4. Received → Fully received

### Low Stock Alerts
- Automatic alerts when stock falls below reorder point
- Email notifications configurable
- Dashboard visual indicators
- Dedicated low stock report

## API Endpoints

The system includes RESTful API endpoints:

### Authentication
- `POST /api/login` - User login
- `POST /api/logout` - User logout

### Products
- `GET /api/products` - List products
- `POST /api/products` - Create product
- `GET /api/products/{id}` - Get product
- `PUT /api/products/{id}` - Update product
- `DELETE /api/products/{id}` - Delete product

### Inventory
- `GET /api/inventory` - Get inventory levels
- `POST /api/inventory/adjust` - Adjust stock

### Orders
- `GET /api/orders` - List orders
- `POST /api/orders` - Create order
- `GET /api/orders/{id}` - Get order

## Scheduled Tasks

Configure these in your server's cron:

```bash
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

### Automated Tasks
- **Daily at 8 AM**: Low stock check and email alerts
- **Daily at midnight**: Generate daily inventory report
- **Weekly**: Clean up old logs

## Customization

### Adding New Product Fields

1. Create migration: `php artisan make:migration add_fields_to_products_table`
2. Add fields to `$fillable` in `Product.php` model
3. Update forms in `resources/views/products/`
4. Update validation in `ProductRequest.php`

### Adding Reports

1. Create method in `ReportController.php`
2. Create view in `resources/views/reports/`
3. Add route in `routes/web.php`
4. Add menu item in sidebar

## Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=ProductTest
```

## Troubleshooting

### Common Issues

1. **Storage permissions**
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

2. **Database connection errors**
   - Check `.env` database credentials
   - Ensure database server is running
   - Verify database exists

3. **Image upload fails**
   - Ensure `storage/app/public` is writable
   - Check `php.ini` upload limits
   - Verify `storage:link` has been run

4. **404 Errors**
   - Check route exists in `routes/web.php`
   - Verify controller exists and namespace is correct
   - Check `.htaccess` or nginx configuration

## Security Considerations

- Always use HTTPS in production
- Keep `.env` file secure and out of version control
- Regularly update dependencies: `composer update`
- Use strong passwords for database and admin accounts
- Enable two-factor authentication for admin users
- Set up proper file permissions

## License

This project is open-sourced software licensed under the MIT license.

## Support

For issues and feature requests, please use the GitHub issue tracker.

## Credits

- Laravel Framework: [laravel.com](https://laravel.com)
- Bootstrap: [getbootstrap.com](https://getbootstrap.com)
- Icons: [Bootstrap Icons](https://icons.getbootstrap.com)

---

**Note**: This is a full-featured inventory management system suitable for small to medium businesses. For enterprise requirements, consider additional features like multi-company support, advanced workflows, and third-party integrations.