QR Lost Tag - SaaS theme update

"
"Theme based on your sample template: pale blue background, white rounded cards,
"
"slim icon sidebar, cute QR-code mascot dashboard hero, notifications, colourful stat cards.

"
"How to use in XAMPP:
"
"1. Keep a backup of your old qr_lost_tag folder.
"
"2. Extract this zip and replace the qr_lost_tag folder in C:\xampp\htdocs\.
"
"3. Keep your existing database. No MySQL table or query changes were made.
"
"4. If your database name/password is different, check config/db.php in your backup
"
"   and copy your own settings into the new config/db.php.
"
"5. Open http://localhost/qr_lost_tag/ and press Ctrl+F5 to refresh the CSS.

Animation:
The QR mascot gently floats, blinks, its tag swings, the scan corners pulse,
and a blue scan line moves across it. Hover the mascot to make the tag swing faster.

Selected animations:
- Login / Register: Animation 2 (Scan Line)
- Dashboard: Animation 5 (QR Blocks Pop)
- Message / Inbox page: Animation 1 (Float + Blink) with a small mascot hero and ringing bell.

Logo:
Logo 1 (Minimal QR) is used in the sidebar, login, register, sticker and browser favicon.
Logo files are in assets/img/ (logo.svg, logo.png, logo-full.png, favicon.png).

Important rectifications (from project document review):
- BASE_URL is auto-detected: no hardcoded localhost/IP/folder. Open dashboard with PC IPv4 before printing QR for phone scan.
- sql/database.sql now contains the full schema (it was empty).
- Delete item is POST + CSRF (was a GET link); login/register/add-item forms also use CSRF tokens.
- Unique QR code retries on collision; duplicate email no longer crashes registration.
- Session cookie is HttpOnly/SameSite; logout clears the session cookie.
- Dashboard warns when QR codes still use localhost.
