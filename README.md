# Nike-Inspired Role-Based Business System

This is a complete, secure, role-based business system inspired by the core operations of a commercial store like Nike. Built on Laravel, it features complex role differentiation, dedicated dashboards, strict security measures, and an audit logging system.

## System Details & Roles

The system is designed with 5 distinct user roles, each with unique capabilities and dedicated dashboards:

### 1. Developer
The highest level of access focused on system health and overall configuration.
- **Audit Logs:** View a comprehensive log of security-related events across the platform (logins, failed attempts, etc.).
- **Global Advertisements:** Update the dynamic promotional ad text that appears on the homepage for all visitors.

### 2. Superadmin
Top-tier operational management.
- **Admin Management:** Has the authority to manage (update or remove) standard `admin` users.

### 3. Admin
Mid-level operational management.
- **Client Management:** Can create, update, and remove `client` accounts (Sellers).

### 4. Client (Seller)
Vendors or sellers using the platform.
- **Product Management:** Can add and publish new products to the shop.

### 5. Customer (Buyer)
The end-user of the platform.
- **Purchasing:** Can view and buy products (incrementing the product's sold quantity).

## Security Features

This platform is built with strict security protocols out-of-the-box:
- **No-Cache Authentication:** Ensures that authenticated pages cannot be backed into once a user logs out.
- **Rate Limiting:** Protects standard routes against abuse (brute-force attacks or spam).
- **Password Strength Enforcement:** Mandates strong passwords during user registration or password updates.
- **HTTP Security Headers:** Defense-in-depth with standardized security headers.
- **Audit Logging:** Logs user activities and auth attempts to monitor suspicious behavior.

## How to Set Up and Run

Follow these steps to configure and run the application locally:

### Prerequisites
- PHP 8.3 or higher
- Composer
- Node.js and NPM
- SQLite (or your preferred SQL database)

### Installation

1. **Clone the repository** (if you haven't already) and navigate to the project root directory.

2. **Install PHP Dependencies:**
   ```bash
   composer install
   ```

3. **Install NPM Dependencies:**
   ```bash
   npm install
   ```

4. **Environment Configuration:**
   Copy the example environment file to create your own local `.env`.
   ```bash
   cp .env.example .env
   ```

5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

6. **Database Setup:**
   Run the database migrations to set up the necessary tables (products, users, audit logs, etc.).
   ```bash
   php artisan migrate
   ```

### Running the Application

To run the application locally, you will need to start both the Laravel server and the frontend asset compiler.

1. **Start the Laravel Server:**
   ```bash
   php artisan serve
   ```

2. **Run Vite for Asset Compilation:**
   In a separate terminal window, start Vite:
   ```bash
   npm run dev
   ```

3. Visit `http://localhost:8000` in your web browser.

## Using the System

1. **Registration/Login:** Navigate to the site and use the top right navigation to Register or Login.
2. **Dashboards:** Upon logging in, the system will automatically direct you to the dashboard specific to your user's role.
3. **Role Specific Actions:**
   - If you register a new account, test logging in to see the respective dashboard.
   - For example, if you log in as a **Client**, you'll see options to create products.
   - If you log in as a **Customer**, you can browse and buy products.
   - If you log in as a **Developer**, you can access the powerful Audit Logs view and update the homepage layout ads.

---
Built with [Laravel](https://laravel.com).
