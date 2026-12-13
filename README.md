# Brew & Bean — Coffee Shop Management System

A full-stack coffee shop operations app for managing the menu, customer orders, billing, inventory, and sales reporting.

> **Status:** Initial portfolio implementation. This repository contains a runnable PHP + MySQL application scaffold. Test locally with the setup steps below before using it as a production system.

## Features

- Admin/staff sign-in with PHP sessions and password hashing
- Dashboard with daily sales, order counts, and low-stock indicators
- Menu management (create, edit, deactivate products)
- Order workflow (create orders, add line items, update status)
- Bill totals calculated server-side from current menu prices
- Inventory quantity tracking and stock adjustment
- Sales summary and recent-order reporting
- Prepared SQL statements, CSRF protection, and server-side validation

## Tech stack

- PHP 8.1+
- MySQL 8.0+ / MariaDB
- HTML5, CSS3, vanilla JavaScript
- Bootstrap 5 (CDN)
- Apache / XAMPP

## Run locally

1. Install XAMPP (or PHP 8.1+, MySQL and Apache separately).
2. Clone this repository into your web root, e.g. `C:\\xampp\\htdocs\\coffee-shop-management-system`.
3. Start Apache and MySQL.
4. Open phpMyAdmin and import `database/schema.sql`.
5. Copy `config/config.example.php` to `config/config.php` and set your database credentials.
6. Visit `http://localhost/coffee-shop-management-system/public/`.

**Demo admin:** create the first admin via the one-time setup script at `/setup-admin.php`. Delete that script after creating the account. Do not deploy it publicly.

## Project structure

```
config/
  config.example.php
database/
  schema.sql
includes/
  auth.php
  csrf.php
  db.php
  functions.php
public/
  assets/css/style.css
  assets/js/app.js
  index.php
  login.php
  logout.php
  dashboard.php
  menu.php
  orders.php
  order-create.php
  inventory.php
  reports.php
setup-admin.php
```

## Security notes

- Keep `config/config.php` out of version control.
- Change the default credentials and use HTTPS in any hosted deployment.
- The setup script is only for local initialization; remove it after use.
- This is a learning/portfolio project, not a certified point-of-sale product.

## Roadmap

- Add automated tests and role-based permissions
- Add printable invoice view
- Add deployment guide for a managed PHP/MySQL host
- Add screenshots and a short demo video after testing
