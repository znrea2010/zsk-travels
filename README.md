# ZSK Travels — New Starter Project

A premium, Pakistan-focused travel and visa-assistance website starter built with PHP, MySQL, HTML, CSS and JavaScript.

## Included
- Responsive homepage and navigation
- Pakistan visa-assistance enquiry form
- Travel enquiry form
- Pakistan destination directory and destination detail pages
- Sample tour-experience pages
- Enquiry reference generation and tracking
- Admin login and dashboard
- MySQL schema, prepared statements, password hashing and CSRF tokens

## Important service boundaries
ZSK Travels is presented as an independent assistance service, not a government authority. Government authorities decide visa applications. The website does not claim to submit applications to the government, guarantee approval, or access government visa status. Customers should verify current requirements and submit official applications through https://visa.nadra.gov.pk/.

The initial forms intentionally do not collect passport scans, national identity numbers or payment-card details. Before real launch, add an accurate privacy notice, business contact details, appropriate security controls, and any required legal/compliance review.

## Requirements
- PHP 8.1+ with PDO MySQL enabled
- MySQL 8+ or compatible MariaDB
- A local PHP environment or PHP-capable hosting

## Local setup
1. Extract the ZIP into your web server's document folder.
2. Create a MySQL database by importing `database.sql` using phpMyAdmin or the MySQL command line.
3. Copy `config.sample.php` to `config.php`.
4. Edit `config.php` with your database host, database name, username and password.
5. Open the project through your local PHP server, for example `http://localhost/zsk-travels/`.
6. Visit `/setup-admin.php` once to create an admin account. Use a strong password of at least 12 characters.
7. **Immediately delete `setup-admin.php` after the admin is created.**
8. Sign in at `/admin/login.php`.

If PHP is installed and on PATH, you can also run PHP's built-in development server from the project folder:
`php -S localhost:8000`
Then open `http://localhost:8000`. The built-in server is for local development, not production hosting.

## Database troubleshooting
If forms say the database is not connected:
- Confirm MySQL is running.
- Confirm `config.php` exists and its credentials are correct.
- Confirm `database.sql` was imported.
- Confirm PHP's `pdo_mysql` extension is enabled.

## Before public launch
- Replace sample business copy and add verified business contact information.
- Review and adapt `privacy.php` to actual practices and applicable laws.
- Add HTTPS, secure backups, rate limiting, logging and appropriate hosting configuration.
- Configure secure session cookies and production error handling.
- Obtain authorization before offering regulated or official application-submission services.
- Replace sample destination images with properly licensed images and verify every image and destination description.
- Add real tour itineraries, prices and availability only after confirming them.
- Never store passwords in plain text or ask customers to send identity documents through ordinary email.

## Structure
- `includes/` shared bootstrap, header and footer
- `assets/css/` styles
- `assets/js/` small navigation script
- `admin/` admin sign-in and dashboard
- `database.sql` database schema
