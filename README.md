# QR Lost Tag

![QR Lost Tag logo](assets/img/logo-full.png)

A smart item tagging and anonymous finder-to-owner messaging web application using PHP and MySQL.

The owner registers an item and generates a unique QR code. Anyone who finds the item scans the QR code, opens a public page, and sends a message to the owner. The owner's phone number and email are never shown to the finder.

## Features

- Register and login with hashed passwords and session protection
- Add items and auto-generate a unique QR code for each item
- Modern SaaS-style dashboard with statistics, charts and recent activity
- Animated QR mascot on login, dashboard and message pages
- Public mobile-friendly scan page
- Owner inbox with unread highlighting, item filters and a live badge
- Printable QR sticker page and copy-link button
- Automatic site-address detection for localhost and Wi-Fi phone scanning
- Prepared statements, escaped output and CSRF protection

## Screenshots

![Dashboard](docs/screenshots/dashboard.png)

![Login](docs/screenshots/login.png)

![Inbox](docs/screenshots/inbox.png)

## Technologies

- HTML and CSS
- PHP with PDO
- MySQL
- JavaScript
- Chart.js
- Bootstrap Icons
- QR image API

## Local Setup (XAMPP)

1. Start Apache and MySQL in XAMPP.
2. Place this project inside `C:\xampp\htdocs\`. Example: `C:\xampp\htdocs\qr\qr_lost_tag`.
3. For a fresh database, run `sql/database.sql` in MySQL Query Browser or phpMyAdmin.
4. Check `config/db.php` if your MySQL database name, user or password differs from the XAMPP defaults.
5. Open `http://localhost/qr/qr_lost_tag/` in your browser.
6. For phone scanning, connect the PC and phone to the same Wi-Fi, find the PC IPv4 address with `ipconfig`, open the dashboard using that address (for example `http://192.168.1.5/qr/qr_lost_tag/`), and then print or scan the QR code.

## Project Document

See [docs/QR_Lost_Tag_Project_Document_v4.docx](docs/QR_Lost_Tag_Project_Document_v4.docx) for setup steps, database design and full source code.

## Security Note

The default local database settings are for XAMPP development. Change the database password and review the configuration before deploying this project on a public server.
