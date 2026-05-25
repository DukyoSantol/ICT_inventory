# ICT Inventory and Supply Management System

A comprehensive Laravel-based inventory management system designed for tracking ICT equipment and office supplies with role-based access control and mobile-responsive design.

## 🚀 Features

### 🔐 User Roles & Permissions
- **Super Admin**: Full system control and user management
- **Admin**: Administrative access and reporting
- **Supply Officer**: Inventory and supply management
- **Personnel**: End-user access for viewing assigned items and making requests

### 👥 Personnel Management
- Complete personnel profiles with employee information
- Track division, position, and contact details
- Assign ICT equipment and office supplies
- View assignment history and current inventory

### 📦 Inventory Management
#### ICT Equipment
- Track laptops, desktops, monitors, printers, scanners
- Complete asset information (serial numbers, property numbers)
- Warranty and acquisition tracking
- Maintenance status monitoring

#### Office Supplies
- Consumable supplies management (paper, pens, ink, etc.)
- Stock level monitoring with low stock alerts
- Automatic status updates (available, low stock, out of stock)
- Unit cost and total value tracking

### 🔄 Item Assignment & Transactions
- Assign equipment and supplies to personnel
- Track issue and return dates
- Return condition monitoring (good, damaged, lost)
- Complete audit trail with stock logs

### 📊 Reporting & Analytics
- Inventory reports with filtering options
- Assignment history tracking
- Personnel equipment reports
- Export to PDF and Excel formats
- Dashboard with real-time statistics

### 📱 Mobile Responsive Design
- Fully responsive UI using Bootstrap/Tailwind CSS
- Works seamlessly on phones, tablets, and desktops
- Modern, professional interface

## 🛠️ Technical Stack

- **Backend**: Laravel 10.x
- **Database**: MySQL/PostgreSQL
- **Frontend**: Blade Templates with Tailwind CSS
- **Authentication**: Laravel Authentication
- **Permissions**: Spatie Laravel Permission
- **Exports**: Laravel Excel & DomPDF
- **Images**: Intervention Image

## 📋 System Requirements

- PHP 8.1+
- MySQL 8.0+ or PostgreSQL 12+
- Composer
- Node.js & NPM (for frontend assets)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd laravel-inventory-system
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Configure your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ict_inventory
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Run Migrations and Seeders
```bash
php artisan migrate
php artisan db:seed
```

### 5. Link Storage
```bash
php artisan storage:link
```

### 6. Compile Frontend Assets
```bash
npm run dev
```

### 7. Start the Development Server
```bash
php artisan serve
```

## 👤 Default Login Credentials

After running the seeders, you can use these accounts:

### Super Admin
- **Email**: superadmin@ict.com
- **Password**: password

### Admin
- **Email**: admin@ict.com
- **Password**: password

### Supply Officer
- **Email**: supply@ict.com
- **Password**: password

### Sample Personnel
- **Email**: john.doe@ict.com
- **Password**: password

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── PersonnelController.php
│   │   ├── IctEquipmentController.php
│   │   ├── OfficeSupplyController.php
│   │   ├── AssignmentController.php
│   │   ├── RequestController.php
│   │   └── AdminController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/
│   ├── User.php
│   ├── PersonnelProfile.php
│   ├── IctEquipment.php
│   ├── OfficeSupply.php
│   ├── AssignedItem.php
│   ├── ItemRequest.php
│   └── StockLog.php
database/
├── migrations/
│   ├── 2026_05_03_000001_create_personnel_profiles_table.php
│   ├── 2026_05_03_000002_create_roles_table.php
│   ├── 2026_05_03_000003_create_assigned_items_table.php
│   ├── 2026_05_03_000004_create_stock_logs_table.php
│   ├── 2026_05_03_000005_create_office_supplies_table.php
│   └── 2026_05_03_000006_create_item_requests_table.php
└── seeders/
    └── IctSystemSeeder.php
resources/
├── views/
│   ├── dashboard/
│   ├── personnel/
│   ├── ict-equipment/
│   ├── office-supplies/
│   ├── assignments/
│   ├── requests/
│   └── admin/
routes/
└── web.php
```

## 🎯 Module Overview

### Dashboard
- Real-time statistics and charts
- Low stock alerts
- Recent assignments
- Quick access to all modules

### Personnel Module
- Create and manage personnel profiles
- View assigned equipment and supplies
- Track personnel requests
- Export personnel reports

### ICT Equipment Module
- Add, edit, and delete ICT equipment
- Track equipment status and location
- Monitor warranty information
- Generate equipment reports

### Office Supplies Module
- Manage consumable supplies
- Stock level monitoring
- Automatic low stock alerts
- Stock adjustment tracking

### Assignment Module
- Assign items to personnel
- Track assignment history
- Process returns with condition tracking
- Generate assignment reports

### Request Module
- Personnel can request items
- Supply officers can approve/reject requests
- Track request status and history
- Automatic assignment on approval

### Admin Module
- User management with role assignment
- Comprehensive reporting system
- Export reports to PDF/Excel
- System configuration

## 🔧 Available Commands

### Database Operations
```bash
# Fresh installation with sample data
php artisan migrate:fresh --seed

# Create new seeder
php artisan make:seeder NewSeeder

# Backup database
php artisan db:backup
```

### Cache Operations
```bash
# Clear all caches
php artisan optimize:clear

# Clear specific caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Development
```bash
# Generate IDE helper files
php artisan ide-helper:generate
php artisan ide-helper:models

# Create new controller
php artisan make:controller NewController

# Create new model with migration
php artisan make:model NewModel -m
```

## 📊 Database Schema

### Core Tables
- **users**: User accounts and authentication
- **personnel_profiles**: Personnel information
- **ict_equipment**: ICT equipment inventory
- **office_supplies**: Office supplies inventory
- **assigned_items**: Item assignments to personnel
- **item_requests**: Personnel requests for items
- **stock_logs**: Stock movement tracking
- **categories**: Item categorization

### Relationships
- Users → Personnel Profiles (1:1)
- Personnel → Assigned Items (1:N)
- Equipment/Supplies → Assigned Items (1:N)
- Personnel → Item Requests (1:N)
- Equipment/Supplies → Stock Logs (1:N)

## 🎨 UI/UX Features

### Responsive Design
- Mobile-first approach
- Tablet and desktop optimization
- Touch-friendly interfaces

### Modern Interface
- Clean, professional design
- Intuitive navigation
- Real-time notifications
- Interactive charts and graphs

### Accessibility
- Semantic HTML structure
- ARIA labels where needed
- Keyboard navigation support
- High contrast mode support

## 🔒 Security Features

### Authentication & Authorization
- Role-based access control
- Secure password hashing
- Session management
- CSRF protection

### Data Protection
- Input validation and sanitization
- SQL injection prevention
- XSS protection
- File upload security

## 📈 Performance Optimization

### Database Optimization
- Efficient queries with proper indexing
- Eager loading for relationships
- Query result caching
- Database connection pooling

### Frontend Optimization
- Asset minification and compression
- Lazy loading for images
- Caching strategies
- CDN integration ready

## 🧪 Testing

### Run Tests
```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter FeatureTest

# Generate test coverage report
php artisan test --coverage
```

### Test Structure
- Unit tests for models and utilities
- Feature tests for controllers
- Browser tests for user flows
- API tests for endpoints

## 🚀 Deployment

### Production Setup
```bash
# Install production dependencies
composer install --no-dev --optimize-autoloader
npm install --production

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set up queue worker
php artisan queue:work --daemon
```

### Environment Variables for Production
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

MAIL_MAILER=smtp
MAIL_HOST=your-mail-host
MAIL_PORT=587
MAIL_USERNAME=your-mail-username
MAIL_PASSWORD=your-mail-password
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📞 Support

For support and questions:
- Email: support@ict-inventory.com
- Documentation: [Wiki](https://github.com/your-repo/wiki)
- Issues: [GitHub Issues](https://github.com/your-repo/issues)

## 🔄 Version History

- **v1.0.0** - Initial release with core functionality
- **v1.1.0** - Added reporting and export features
- **v1.2.0** - Enhanced mobile responsiveness
- **v1.3.0** - Added QR code tracking
- **v2.0.0** - Major UI overhaul and performance improvements

---

**Built with ❤️ using Laravel**
