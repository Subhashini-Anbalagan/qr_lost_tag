# QR Lost Tag

### A lost item should be able to speak for its owner — without revealing the owner.

QR Lost Tag turns an ordinary object into a reachable one. Every registered item receives its own QR code. Stick that code on a bag, bottle, laptop, umbrella, or set of keys. If the item is ever lost, the person who finds it scans the code, writes a short message, and the owner receives it in a private inbox.

No phone number printed on a sticker. No email exposed to strangers. No app for the finder to install.

> **The idea in one line:** the QR code knows the item, the system knows the owner, and the finder knows neither — yet the message still arrives.

---

## Contents

- [Why QR Lost Tag](#why-qr-lost-tag)
- [The Journey of a Lost Item](#the-journey-of-a-lost-item)
- [What the Owner Gets](#what-the-owner-gets)
- [What the Finder Sees](#what-the-finder-sees)
- [Inside the Application](#inside-the-application)
- [Technology](#technology)
- [Database Design](#database-design)
- [Run It Locally](#run-it-locally)
- [Scanning From a Phone](#scanning-from-a-phone)
- [Project Layout](#project-layout)
- [Security](#security)
- [Project Document](#project-document)
- [Developer](#developer)

---

## Why QR Lost Tag

Writing a phone number on your belongings works — until anyone can read it. QR Lost Tag replaces that exposed number with a private bridge:

| Traditional label | QR Lost Tag |
| --- | --- |
| Phone number visible to everyone | Only a QR code is visible |
| Finder must call or text directly | Finder sends a message through the web page |
| One label works for one contact | Every item has its own unique code |
| No record of who tried to reach you | Every message is stored in the owner's inbox |
| Changing your number means new labels | The sticker keeps working; the account stays the same |

Privacy is not a setting in this project. It is the design.

---

## The Journey of a Lost Item

```text
  OWNER                          ITEM                         FINDER
  ─────                          ────                         ──────
  Registers an item   ───►   Receives a unique
                             QR code sticker
                             Sticker is attached
                             to the item
                                                              Item is found
                                                              QR code is scanned
                                                              with a phone camera
  Message appears     ◄───   Anonymous message   ◄───   Finder writes a message
  in the inbox               saved to MySQL             on the public scan page
  Owner replies and
  the item comes home
```

1. **Tag** — The owner adds an item and the system generates a unique QR code for it.
2. **Stick** — The owner prints the QR sticker and attaches it to the item.
3. **Lose** — The item is misplaced somewhere in the real world.
4. **Scan** — A finder points a phone camera at the sticker. A friendly public page opens.
5. **Message** — The finder describes where the item is and how to return it.
6. **Reunite** — The owner sees the message in the inbox, with a live unread badge, and arranges the return.

---

## What the Owner Gets

- **A modern SaaS-style dashboard** in a pale-blue theme — greeting hero card, notifications column, colourful statistic cards, and charts for items and recent activity.
- **Item management** — add items with name, category, and description; view each item's QR card; copy its scan link; print its sticker; or delete it safely with confirmation.
- **A private inbox** — finder messages with unread highlighting, filtering by item, and a header badge that updates live when a new message arrives.
- **Search everywhere** — the top search bar filters item cards, inbox messages, and activity rows as you type.
- **An animated QR mascot** that gives the product its personality: a scan-line animation on the login page, popping QR blocks on the dashboard, and a gentle float-and-blink in the message page.
- **A localhost safety warning** — if QR codes would contain `localhost` (which a phone cannot open), the dashboard warns the owner before printing.

## What the Finder Sees

- A clean, mobile-friendly page that opens straight from the phone camera — no login, no installation.
- The item's name, so the finder knows the code worked.
- A simple form: their name, a contact detail, and a message for the owner.
- Nothing about the owner. Ever.

---

## Inside the Application

| File | Purpose |
| --- | --- |
| `index.php` | Entry point that routes visitors to login or dashboard |
| `register.php` / `login.php` / `logout.php` | Account creation and secure session handling |
| `dashboard.php` | SaaS dashboard with statistics, charts, notifications, and item QR cards |
| `add_item.php` | Item registration with automatic unique QR code generation |
| `sticker.php` | Print-ready QR sticker for the physical item |
| `scan.php` | Public page a finder reaches by scanning the sticker |
| `inbox.php` | Owner's finder-message inbox with filters and unread state |
| `delete_item.php` | CSRF-protected item deletion |
| `api/unread_count.php` | Live unread-message count for the header badge |
| `config/db.php` | Database connection and automatic site-address detection |
| `includes/auth.php` | Session guard, CSRF tokens, and output escaping |
| `includes/header.php` / `footer.php` | Shared SaaS layout, sidebar, and top bar |
| `includes/qr-mascot.php` | The animated QR mascot used across pages |
| `assets/css/style.css` | The complete pale-blue SaaS theme |

---

## Technology

- **PHP** — server-side logic with PDO prepared statements
- **MySQL** — relational storage, managed through MySQL Query Browser or phpMyAdmin
- **HTML & CSS** — hand-built SaaS interface, no heavy framework
- **JavaScript** — live unread badge, instant search filtering, and chart rendering
- **Chart.js** — dashboard activity and category charts
- **Bootstrap Icons** — interface iconography
- **QR image API** — generates the scannable QR image for each item
- **XAMPP** — Apache and MySQL for local development

---

## Database Design

Three tables carry the whole system:

```text
users
  id · name · email (unique) · password (hashed) · created_at

items
  id · user_id → users.id · item_name · category · description
  qr_code (unique) · created_at

messages
  id · item_id → items.id · finder_name · finder_contact
  message · is_read · created_at
```

An owner can tag many items. An item can receive many finder messages. The `qr_code` value is the only thing printed on the sticker, and it reveals nothing about the owner.

The full schema lives in [`sql/database.sql`](sql/database.sql).

---

## Run It Locally

**Requirements:** XAMPP with Apache and MySQL.

1. Clone the repository:

   ```bash
   git clone https://github.com/Subhashini-Anbalagan/qr_lost_tag.git
   ```

2. Place the project inside the XAMPP `htdocs` folder, for example:

   ```text
   C:\xampp\htdocs\qr\qr_lost_tag
   ```

3. Start **Apache** and **MySQL** from the XAMPP Control Panel.

4. For a fresh database, run [`sql/database.sql`](sql/database.sql) in MySQL Query Browser or phpMyAdmin.

5. If your MySQL database name, user, or password differs from the XAMPP defaults, update `config/db.php`.

6. Open the application:

   ```text
   http://localhost/qr/qr_lost_tag/
   ```

7. Register an account, add your first item, and print its QR sticker.

---

## Scanning From a Phone

A QR code can only open an address the phone can reach, so `localhost` codes will not work on a phone. The project handles this automatically:

1. Connect the computer and the phone to the **same Wi-Fi network**.
2. Find the computer's IPv4 address with `ipconfig`.
3. Open the dashboard using that address, keeping the full project path:

   ```text
   http://192.168.1.5/qr/qr_lost_tag/
   ```

4. Print or scan the QR codes from that page. The site address is detected automatically — no code changes needed when the address changes.

If the dashboard is opened through `localhost`, it shows a warning before you print stickers that a phone could not open.

---

## Project Layout

```text
qr_lost_tag/
├── api/
│   └── unread_count.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── img/
│       ├── favicon.png
│       ├── logo.png
│       ├── logo-full.png
│       └── logo.svg
├── config/
│   └── db.php
├── docs/
│   └── QR_Lost_Tag_Project_Document_v4.docx
├── includes/
│   ├── auth.php
│   ├── footer.php
│   ├── header.php
│   ├── logo.php
│   └── qr-mascot.php
├── sql/
│   └── database.sql
├── add_item.php
├── dashboard.php
├── delete_item.php
├── inbox.php
├── index.php
├── login.php
├── logout.php
├── register.php
├── scan.php
├── sticker.php
└── README.md
```

---

## Security

- Passwords are stored only as secure hashes.
- All database queries use PDO prepared statements, preventing SQL injection.
- Output is escaped before display, preventing cross-site scripting.
- Login, registration, item creation, and deletion forms are CSRF-protected; deletion requires a POST request with confirmation.
- Sessions use HttpOnly and SameSite cookies, and logout fully clears the session.
- QR code generation retries automatically if a generated code ever collides with an existing one.
- The owner's email and phone number are never rendered on the public scan page.

> The bundled database settings are XAMPP development defaults. Before deploying to a public server, set a real database password and review `config/db.php`.

---

## Project Document

The complete project document — setup steps, database design, and full source code — is available at [`docs/QR_Lost_Tag_Project_Document_v4.docx`](docs/QR_Lost_Tag_Project_Document_v4.docx).

---

## Developer

**A. Subhashini**
M.Sc. Information Technology
GitHub: [Subhashini-Anbalagan](https://github.com/Subhashini-Anbalagan)

---

*Tag it today, so it can find its way back tomorrow.*
