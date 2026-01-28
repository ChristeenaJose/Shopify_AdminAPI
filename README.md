# Shopify Admin Dashboard (PHP)

A premium-designed web application for managing Shopify products using the Admin API. Built with vanilla PHP and CSS for performance and fluid "Cosmic Neon" animations.

## 🚀 Features

### 1. Authentication System
- **Secure Login & Registration**: PHP Session-based auth with `password_hash` encryption.
- **Forgot Password**: Token-based password reset flow.
- **Data Storage**: Simple JSON file storage (`data/users.json`) - *No database required.*

### 2. Premium UI/UX ("Cosmic Neon")
- **Design**: Deep void purple background, neon accents, and glassmorphism cards.
- **Animations**:
    - Floating background particles.
    - 3D Tilt effects on cards.
    - Staggered entrance animations.

### 3. Shopify Integration
The app acts as a secure proxy to the Shopify Admin API, keeping credentials hidden from the frontend.

- **Dashboard**: View user details and quick actions.
- **Fetch Products**: 
    - Endpoint: `GET /api/get_products.php`
    - Displays a grid of products from your store.
- **Update Product**: 
    - Endpoint: `PUT /api/shopify_update.php`
    - Automatically finds the first product and appends a timestamp to its title (Demo Mode).

---

## 🛠 Directory Structure

```
├── api/
│   ├── get_products.php   # Proxy for GET /products.json
│   └── shopify_update.php # Proxy for PUT /products/{id}.json
├── assets/
│   └── style.css          # Global "Cosmic Neon" styles
├── data/
│   └── users.json         # Flat-file database
├── auth.php               # Auth helpers (Login/Register/Reset)
├── dashboard.php          # Main Hub
├── products.php           # Product Grid View
├── index.php              # Router/Redirect
└── ... (login.php, register.php, etc.)
```

---

## 📋 Implementation Plans

### Phase 1: Core Setup (Completed)
- [x] **Tech Stack**: Switched from React to PHP for simpler deployment.
- [x] **Basic Auth**: Implemented `login.php`, `register.php`.
- [x] **Simple Dashboard**: Basic user profile view.

### Phase 2: Shopify Connectivity (Completed)
- [x] **Proxy Logic**: Verified cURL connection to `foodeza-3.myshopify.com`.
- [x] **Auto-Discovery**: Scripts automatically find a valid Product ID to update.

### Phase 3: Enhancements (Completed)
- [x] **Password Reset**: Added `forgot_password.php` and `reset_password.php`.
- [x] **Theme Overhaul**: Implemented "Cosmic Neon" design.
- [x] **Product Fetch**: Added `products.php` grid view.

### Phase 4: Security & Deployment (Upcoming)
*To be implemented before hosting.*
- [ ] **Data Protection**: Add `.gitignore` to exclude `data/` and `config.php`.
- [ ] **Config Extraction**: Move hardcoded API tokens from `api/*.php` to a separate `config.php`.
- [ ] **Git Init**: Initialize repository.

---

## ⚙️ Configuration

Currently, credentials are located in `api/shopify_update.php` and `api/get_products.php`.

```php
// Example Configuration
$shop_url = 'foodeza-3.myshopify.com';
$access_token = 'shpat_...';
```

## 🏃‍♂️ How to Run

1. Open Terminal.
2. Run the built-in PHP server:
   ```bash
   php -S localhost:8000
   ```
3. Visit `http://localhost:8000`.
