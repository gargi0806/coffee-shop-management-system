# Brew & Bean — Coffee Shop Management System

A PHP and MySQL web application for day-to-day coffee shop operations. The app includes a staff sign-in, sales overview, product catalog, order workflow, stock adjustments, and sales reports.

## Features

- Secure sign-in using PHP sessions and password hashing
- Dashboard showing today's revenue, order count, orders in progress, and low-stock count
- Menu catalog with seeded sample products and add-item workflow
- Create customer orders with multiple products
- Server-side price calculation, 5% sample tax, and stock deduction in a database transaction
- Update order status: pending, preparing, ready, completed, or cancelled
- Inventory view and manual stock adjustment
- Daily sales summary and best-selling products
- Prepared SQL statements, output escaping, and CSRF tokens on forms

## Demo video

Watch the Brew & Bean application walkthrough: [Brew & Bean Dashboard Demo (MP4)](./Brew_and_Bean_Dashboard_Demo.mp4).

The video is a short visual walkthrough of the dashboard, menu, orders, inventory, and reports screens. The application itself runs locally with Docker Compose; it is not publicly hosted.

## Application walkthrough

The interface is organized around five staff workflows:

1. **Overview** — daily revenue, order count, in-progress orders, low-stock indicators, and recent activity.
2. **Menu** — browse the product catalog and add menu items with a category, price, description, and opening stock.
3. **Orders** — create customer orders, review the service queue, and update order status.
4. **Inventory** — review on-hand quantities and adjust stock levels.
5. **Reports** — review daily sales for the last seven days and best-selling products.

The application was launched locally with Docker Compose and the dashboard, menu, orders, inventory, and reports pages were manually checked in the browser. The reports page starts with empty sales data until the first order is created.

## Project links

- **Source code:** https://github.com/gargi0806/coffee-shop-management-system
- **Local demo address:** http://localhost:8080 (available only on the machine running Docker; this is not a public deployment)

## Built with

PHP 8.1+, MySQL 8 / MariaDB, HTML, CSS, JavaScript, Bootstrap 5, Apache.

## Run locally with Docker (recommended)

Requirements: Docker Desktop with Docker Compose enabled.

1. Clone the repository.
2. In the project folder, run:
   ```bash
   docker compose up --build -d
   ```
3. Create your administrator account:
   ```bash
   docker compose exec app php setup-admin.php
   ```
4. Open **http://localhost:8080** and sign in with the admin credentials you just created.
5. Stop the app with `docker compose down`. To also delete the local database volume and all local data, use `docker compose down -v`.

The Compose file starts MySQL, imports the sample schema on the first database initialization, builds the PHP/Apache app, and exposes it on port 8080. The included database password is for local development only; replace it before any internet-facing deployment.

## Run locally with XAMPP

1. Install XAMPP and start **Apache** and **MySQL**.
2. Clone or download this repository into `C:\xampp\htdocs\coffee-shop-management-system`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/schema.sql`. This creates the `coffee_shop` database and sample menu items.
5. Copy `config/config.example.php` to `config/config.php`. Update the database host, name, username, and password if yours differ. The local XAMPP defaults are usually host `127.0.0.1`, database `coffee_shop`, user `root`, blank password.
6. Open a terminal in the project folder and run:
   ```bash
   php setup-admin.php
   ```
   Enter an admin name, email, and password of at least 12 characters.
7. Visit **http://localhost/coffee-shop-management-system/public/** and sign in with the credentials you created.

### Important setup notes

- `config/config.php` is intentionally ignored by Git. Never commit real database credentials.
- Run the admin setup script only from the command line on your own machine. Do not expose it on a public server; remove it from hosted deployments after creating the first admin.
- The 5% tax is a demonstration rate, not tax or accounting advice. Change it in `public/order-create.php` if needed.
- This project is intended as a student portfolio/demo application. Test it in your own environment before using real customer or payment data.

## Project structure

```
config/                 Example database configuration
database/schema.sql     Database schema and sample menu data
includes/               Database, authentication, CSRF and layout helpers
public/                 Web root and application pages
public/assets/css/      Responsive dashboard styles
public/assets/js/       Small client-side form interaction
setup-admin.php         Local CLI admin account initializer
```

## Optional automated QA smoke tests

A Playwright test suite checks that unauthenticated users are redirected to sign-in, invalid credentials show an error, and a disposable local administrator can open the dashboard. These tests are source-reviewed against the login and dashboard PHP pages; a live execution requires the running Docker stack and Chromium and has not yet been verified in this environment.

With a local demo running, install Playwright and Chromium:

```bash
python -m pip install playwright
python -m playwright install chromium
```

Set `BREW_BEAN_BASE_URL` to your local app URL, and optionally set `BREW_BEAN_TEST_EMAIL` and `BREW_BEAN_TEST_PASSWORD` in your environment for the successful-login test. Use fictional test accounts only and never commit credentials. Run:

```bash
python -m unittest discover -s tests -v
```

## Current limitations

The app does not process real payments, send email/SMS, or provide printable tax invoices. Menu items can be added; edit/deactivate workflows and broader automated test coverage are future improvements.
