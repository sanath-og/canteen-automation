# Campus Cart - Canteen Ordering System

Campus Cart is a PHP + MySQL web application for campus canteen ordering.
It includes a customer ordering interface, an admin dashboard, live order status handling, and email notifications using PHPMailer.

## Features

- User registration, login, logout, and password reset flow
- Role-based access (`user` and `admin`)
- Customer menu page with:
  - Category filters
  - Sorting (popular, price, least sold, A-Z)
  - Out-of-stock visibility toggle
  - Cart and order tracking UI
- Admin dashboard for:
  - Menu item CRUD (with image upload)
  - Inventory quantity updates
  - Order status updates (`Pending`, `Preparing`, `Completed`, `Cancelled`)
  - Sending order cancellation and confirmation-request emails
- Order confirmation page (`confirm_order.php`) for customer confirmation via secure token link
- PHPMailer integration for SMTP email notifications

## Tech Stack

- PHP (procedural + session-based auth)
- MySQL / MariaDB
- JavaScript (frontend interactions and API calls)
- PHPMailer (`PHPMailer-6.9.1`)
- XAMPP (Apache + MySQL)

## Project Structure

- `index.php`: Customer menu and ordering page
- `index-script.js`: Client-side menu/cart/order behavior
- `api.php`: User API endpoint for order placement and status sync
- `dashbord.php`: Admin dashboard and admin-side JSON actions
- `confirm_order.php`: Customer order confirmation from email token
- `server.php`: Authentication and user account logic
- `db_config.php`: Canteen DB connection + table creation
- `send_email.php`: Email helper functions using PHPMailer
- `mail_config.php`: SMTP credentials/configuration
- `uploads/`: Uploaded menu images

## Prerequisites

- XAMPP installed and running (Apache + MySQL)
- PHP 8.0+ recommended
- MySQL user with create/alter privileges (default root in local XAMPP setup)
- SMTP account (for email notifications)

## Setup Instructions (Local - XAMPP)

1. Place project in:
   - `C:\xampp\htdocs\project`
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open:
   - `http://localhost/project/`
4. On first run, `db_config.php` will auto-create:
   - database `campus_canteen`
   - tables `orders`, `order_items`, `menu_items`

### Create the User Database/Table

Authentication in `server.php` uses a separate database named `project`.
Create this manually in phpMyAdmin or MySQL:

```sql
CREATE DATABASE IF NOT EXISTS project;
USE project;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  usertype VARCHAR(20) NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

To create an admin user quickly:

```sql
UPDATE users SET usertype = 'admin' WHERE username = 'your_admin_username';
```

### Add Missing Columns for Confirmation Flow (if needed)

If your `orders` table was created before confirmation features were added, run:

```sql
USE campus_canteen;

ALTER TABLE orders
  ADD COLUMN IF NOT EXISTS confirmation_token VARCHAR(64) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS confirmation_requested_at DATETIME DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS customer_confirmed TINYINT(1) DEFAULT 0;
```

If your MySQL version does not support `IF NOT EXISTS` on `ADD COLUMN`, add each column manually only when missing.

## Email Configuration

Edit `mail_config.php`:

- `SMTP_HOST`
- `SMTP_PORT`
- `SMTP_USERNAME`
- `SMTP_PASSWORD`
- `SMTP_FROM_EMAIL`
- `SMTP_FROM_NAME`
- `EMAIL_ENABLED`

For Gmail SMTP:

- Enable 2FA on the Gmail account
- Generate an App Password
- Use the App Password in `SMTP_PASSWORD`

## Running the Application

- Customer UI: `http://localhost/project/index.php`
- Admin dashboard: `http://localhost/project/dashbord.php`
- Login page: `http://localhost/project/login.php`

## Default Flow

1. Register/login as user
2. Add items to cart and place order
3. Admin sees orders in dashboard and updates status
4. Customer receives status email updates (if email configured)
5. Admin can request customer confirmation; customer confirms via link

## Security Notes

- Move SMTP credentials out of source code for production (use environment variables)
- Use prepared statements to reduce SQL injection risk
- Add CSRF protection to form and JSON actions
- Disable verbose error logging in production

## Troubleshooting

- `Session expired` in dashboard/API:
  - Log in again and ensure cookies are enabled.
- Email not sent:
  - Check `mail_config.php` values
  - Verify SMTP credentials and App Password
  - Set `SMTP_DEBUG = 2` temporarily to inspect SMTP logs
- Confirmation link invalid:
  - Verify `confirmation_token` and related columns exist in `orders`
- Images not uploading:
  - Ensure `uploads/` is writable by Apache/PHP process

## License

This project does not currently define a root license file.
Add a `LICENSE` file if you plan to distribute it publicly.
