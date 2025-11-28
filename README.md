# 👕 MetalTees - Modern T-Shirt E-Commerce Store

A premium, responsive e-commerce platform for selling custom t-shirts with a modern metallic design theme. Built with PHP and MySQL, featuring a complete shopping cart system, user authentication, and admin management.

## 🚀 Technologies Used

### **Backend**
- **PHP 7.4+** - Server-side logic and API endpoints
- **MySQL 5.7+** - Database management system
- **PDO** - Database abstraction layer for security

### **Frontend** 
- **HTML5** - Modern semantic markup
- **CSS3** - Advanced styling with custom properties
- **Bootstrap 5.3.0** - Responsive framework
- **JavaScript ES6+** - Modern client-side functionality
- **jQuery 3.6.0** - DOM manipulation and AJAX
- **Font Awesome 6.0.0** - Icon library

### **Development**
- **XAMPP/WAMP** - Local development environment
- **Git** - Version control
- **Responsive Design** - Mobile-first approach

## 📋 Project Overview

MetalTees is a fully-functional e-commerce platform designed for selling premium t-shirts. The project features a modern, metallic-themed design with comprehensive shopping functionality, user management, and administrative capabilities.

### **Core Functionality**
- **Product Catalog** - Browse and filter t-shirts by category, size, and color
- **Shopping Cart** - Add, remove, and modify cart items with real-time updates
- **User Authentication** - Secure registration, login, and profile management
- **Checkout System** - Complete order processing with payment integration ready
- **Order Management** - Track orders and view order history
- **Admin Panel** - Manage products, categories, and user accounts

## ✨ Key Features

### **🛍️ Shopping Experience**
- **Dynamic Product Gallery** - Interactive product images with zoom and variants
- **Smart Filtering** - Filter by category, size, color, and price range
- **Real-time Cart Updates** - Instant cart count and total updates
- **Product Variants** - Multiple sizes and colors with individual pricing
- **Related Products** - Intelligent product recommendations
- **Wishlist Functionality** - Save products for later purchase

### **👤 User Management**
- **Secure Registration** - Email verification and password validation
- **Profile Management** - Update personal information and addresses
- **Order History** - View past orders and track current ones
- **Password Recovery** - Secure password reset via email
- **Session Management** - Secure login sessions with auto-logout

### **🎨 Design & UX**
- **Responsive Design** - Optimized for desktop, tablet, and mobile
- **Modern UI** - Clean, professional metallic theme
- **Smooth Animations** - CSS transitions and hover effects
- **Loading States** - Visual feedback for all user actions
- **Form Validation** - Real-time client-side and server-side validation
- **Notifications** - Toast notifications for user feedback

### **🔒 Security Features**
- **CSRF Protection** - Cross-site request forgery prevention
- **SQL Injection Prevention** - Prepared statements with PDO
- **Password Hashing** - Secure password storage with PHP password_hash()
- **Input Sanitization** - XSS protection on all user inputs
- **Email Verification** - Confirm user email addresses
- **Session Security** - Secure session handling and regeneration

### **📱 Technical Features**
- **AJAX Powered** - Dynamic content loading without page refresh
- **SEO Optimized** - Meta tags, semantic HTML, and clean URLs
- **Performance Optimized** - Efficient database queries and caching
- **Error Handling** - Comprehensive error logging and user feedback
- **Modular Architecture** - Clean, maintainable code structure

## 👥 User Roles

### **🛍️ Customer (Registered User)**
- Browse and search products
- Add items to cart and wishlist
- Complete secure checkout process
- Manage profile and addresses
- View order history and tracking
- Leave product reviews

### **👤 Guest User**
- Browse products and categories
- View product details
- Add items to session-based cart
- Register for account to complete purchase

### **🔧 Administrator** 
- Manage product catalog and inventory
- Process and manage orders
- Manage user accounts and permissions
- View sales analytics and reports
- Manage website content and settings

## 📁 Project Structure

```
tshirt-store/
├── 📄 index.php                 # Homepage with featured products
├── 📄 products.php              # Product catalog with filtering
├── 📄 product.php               # Individual product details
├── 📄 cart.php                  # Shopping cart management
├── 📄 checkout.php              # Secure checkout process
├── 📄 order-confirmation.php    # Order confirmation page
├── 📄 login.php                 # User authentication
├── 📄 register.php              # User registration
├── 📄 forgot-password.php       # Password recovery
├── 📄 reset-password.php        # Password reset form
├── 📄 verify.php                # Email verification
├── 📄 about.php                 # Company information
├── 📄 contact.php               # Contact form and info
├── 📄 track-order.php           # Order tracking system
├── 📄 logout.php                # Session logout
│
├── 📁 ajax/                     # AJAX API endpoints
│   ├── 📄 add-to-cart.php       # Add products to cart
│   ├── 📄 remove-from-cart.php  # Remove cart items
│   ├── 📄 update-cart.php       # Update cart quantities
│   ├── 📄 get-cart-count.php    # Get cart item count
│   ├── 📄 get-featured-products.php # Featured products API
│   └── 📄 get-product-variant.php   # Product variant details
│
├── 📁 includes/                 # Core system files
│   ├── 📄 config.php            # Application configuration
│   ├── 📄 database.php          # Database connection class
│   └── 📄 functions.php         # Utility functions
│
├── 📁 user/                     # User account pages
│   └── 📄 profile.php           # User profile management
│
├── 📁 css/                      # Stylesheets
│   └── 📄 style.css             # Main application styles
│
├── 📁 js/                       # JavaScript files
│   └── 📄 main.js               # Core application functionality
│
├── 📁 images/                   # Product and site images
│   ├── 📄 logo.png              # Company logo
│   ├── 📄 placeholder.jpg       # Default product image
│   └── 📄 tshirt-*.jpg          # Product images
│
└── 📁 sql/                      # Database files
    ├── 📄 database_schema.sql   # Database structure
    └── 📄 sample_data.sql       # Sample products and data
```

## 🛠️ Setup Instructions

### **Prerequisites**
- **XAMPP/WAMP/MAMP** - Local server environment
- **PHP 7.4 or higher** - Server-side language
- **MySQL 5.7 or higher** - Database server
- **Web Browser** - Chrome, Firefox, Safari, or Edge

### **Installation Steps**

1. **Clone or Download the Project**
   ```bash
   git clone https://github.com/noah-s-dev/tshirt-store.git
   cd tshirt-store
   ```

2. **Set Up Local Server**
   - Install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Start Apache and MySQL services
   - Place project folder in `htdocs` directory

3. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create new database named `tshirt_store`
   - Import `sql/database_schema.sql` to create tables
   - Import `sql/sample_data.sql` to add sample products

4. **Configure Database Connection**
   - Open `includes/config.php`
   - Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'tshirt_store');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

5. **Set Permissions**
   - Ensure web server has read/write access to project directory
   - Set appropriate file permissions for uploaded images

6. **Access Application**
   - Open browser and navigate to `http://localhost/tshirt-store` (or `http://localhost/project_name` if you renamed the folder)
   - The homepage should load with sample products
   - **Note:** Make sure you're using `http://localhost` (not `http://localhost:8080`) to access the application

### **Optional Configuration**

- **Email Settings** - Configure SMTP in `includes/functions.php` for email notifications
- **Payment Gateway** - Add payment processing in `checkout.php`
- **SSL Certificate** - Enable HTTPS for production environment

## 🎯 Usage

### **For Customers**

1. **Browse Products**
   - Visit homepage to see featured products
   - Use "Shop" menu to browse all products
   - Filter by categories, sizes, and colors

2. **Make a Purchase**
   - Select product size and color
   - Add items to cart
   - Proceed to checkout
   - Create account or login
   - Complete order with billing information

3. **Account Management**
   - Register for faster checkout
   - Update profile and addresses
   - View order history
   - Track current orders

### **For Administrators**

1. **Product Management**
   - Access admin panel (to be implemented)
   - Add/edit/delete products
   - Manage inventory and pricing
   - Upload product images

2. **Order Management**
   - Process incoming orders
   - Update order status
   - Handle customer inquiries
   - Generate sales reports

## 🎪 Intended Use

### **Primary Use Cases**
- **E-commerce Stores** - Sell t-shirts, apparel, or custom merchandise
- **Print-on-Demand** - Integration with printing services
- **Brand Merchandise** - Corporate or event merchandise sales
- **Learning Project** - Study modern PHP e-commerce development

### **Suitable For**
- Small to medium-sized businesses
- Startups launching apparel brands
- Educational institutions for web development courses
- Developers learning e-commerce systems
- Print shops expanding online presence

### **Production Considerations**
- Requires Pro license for commercial use
- Needs payment gateway integration
- Should implement proper SSL/TLS
- Requires regular security updates
- Needs backup and monitoring systems

## 🔐 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a Pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).
