<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=soft&color=0:C9D6EF,55:7FB2F0,100:2563EB&height=230&section=header&text=QR%20Lost%20Tag&fontSize=66&fontColor=0B1F4B&fontAlignY=42&desc=Tag%20it%20%C2%B7%20Scan%20it%20%C2%B7%20Get%20it%20back&descAlignY=66&descSize=20&descColor=1E3A8A" width="100%" />
</p>

<p align="center">
  <img src="https://readme-typing-svg.demolab.com?font=Poppins&weight=600&size=21&duration=2800&pause=1000&color=1D4ED8&center=true&vCenter=true&width=880&lines=Every+item+gets+its+own+QR+identity;One+scan+connects+finder+to+owner;No+phone+number.+No+email.+Just+a+message.;Lost+today.+Home+tomorrow." alt="QR Lost Tag typing banner" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" />
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" />
  <img src="https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white" />
</p>

<p align="center">
  <a href="#-the-idea"><img src="https://img.shields.io/badge/The_Idea-2563EB?style=flat-square" /></a>
  <a href="#-journey-of-a-lost-item"><img src="https://img.shields.io/badge/Journey-0EA5E9?style=flat-square" /></a>
  <a href="#-features"><img src="https://img.shields.io/badge/Features-7C3AED?style=flat-square" /></a>
  <a href="#-dashboard-experience"><img src="https://img.shields.io/badge/Dashboard-EC4899?style=flat-square" /></a>
  <a href="#-technology"><img src="https://img.shields.io/badge/Technology-F59E0B?style=flat-square" /></a>
  <a href="#-getting-started"><img src="https://img.shields.io/badge/Getting_Started-16A34A?style=flat-square" /></a>
  <a href="#-developer"><img src="https://img.shields.io/badge/Developer-0B1F4B?style=flat-square" /></a>
</p>

<p align="center">🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳</p>

## 💡 The Idea

**QR Lost Tag** gives every valuable item a voice of its own.

Register an item, print its unique QR sticker, and attach it to a bag, bottle, laptop, umbrella, or set of keys. If that item is ever lost, the finder simply scans the sticker with a phone camera and sends a message. The owner receives it in a private inbox — **without the finder's ever seeing a phone number or email address**.

> [!NOTE]
> The QR code knows the **item**. The system knows the **owner**. The finder knows **neither** — yet the message still arrives.

<table align="center">
  <tr>
    <td align="center" width="210">🏷️<br><b>TAG</b><br><sub>Unique QR identity<br>for every item</sub></td>
    <td align="center" width="210">📱<br><b>SCAN</b><br><sub>Any phone camera<br>no app needed</sub></td>
    <td align="center" width="210">💬<br><b>MESSAGE</b><br><sub>Anonymous finder<br>to owner</sub></td>
    <td align="center" width="210">🎉<br><b>REUNITE</b><br><sub>The item finds<br>its way home</sub></td>
  </tr>
</table>

<p align="center">🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳</p>

## 🧭 Journey of a Lost Item

```mermaid
flowchart LR
    A([🎒 Owner adds<br/>an item]):::owner --> B[🔳 Unique QR code<br/>is generated]:::qr
    B --> C[🖨️ Sticker printed<br/>& attached]:::qr
    C --> D([🔍 Item is lost<br/>& found]):::finder
    D --> E[📱 Finder scans<br/>the QR sticker]:::finder
    E --> F[🌐 Public scan page<br/>opens instantly]:::page
    F --> G[✉️ Anonymous message<br/>is sent]:::msg
    G --> H[(🗄️ MySQL stores<br/>the message)]:::db
    H --> I[📥 Owner inbox<br/>live unread badge]:::page
    I --> J([🏠 Item returns<br/>home]):::owner

    classDef owner fill:#DBEAFE,stroke:#2563EB,color:#0B1F4B,stroke-width:2px
    classDef qr fill:#EFF6FF,stroke:#60A5FA,color:#1E3A8A,stroke-width:2px
    classDef finder fill:#FEF3C7,stroke:#F59E0B,color:#78350F,stroke-width:2px
    classDef page fill:#E0F2FE,stroke:#0EA5E9,color:#0C4A6E,stroke-width:2px
    classDef msg fill:#FCE7F3,stroke:#EC4899,color:#831843,stroke-width:2px
    classDef db fill:#DCFCE7,stroke:#16A34A,color:#14532D,stroke-width:2px
```

<p align="center">🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳</p>

## ✨ Features

<table>
  <tr>
    <td width="50%" valign="top">

### 🏷️ For the Owner

- 🔐 Register & login with hashed passwords
- 🎒 Add items with name, category & description
- 🔳 Unique QR code generated for every item
- 🖨️ Print-ready QR sticker page
- 🔗 One-tap copy of the scan link
- 🗑️ Safe delete with confirmation

   </td>
   <td width="50%" valign="top">

### 📱 For the Finder

- 📷 Scan with any phone camera
- 🚀 Public page opens instantly — no login
- 🙈 Owner's contact details stay hidden
- ✉️ Simple message form with contact info
- 📲 Fully mobile-friendly layout

   </td>
  </tr>
  <tr>
    <td width="50%" valign="top">

### 📊 Dashboard & Inbox

- 🎨 Pale-blue SaaS dashboard with stat cards
- 📈 Charts for items & last-7-days activity
- 🔔 Notifications column + live unread badge
- 📥 Inbox with unread highlight & item filters
- 🔎 Instant search across items & messages

   </td>
   <td width="50%" valign="top">

### 🛡️ Privacy & Safety

- 🙊 Phone and email never shown to finders
- 🔑 Hashed passwords & protected sessions
- ✅ CSRF protection on important forms
- 🧱 Prepared statements against SQL injection
- ⚠️ Localhost warning before printing stickers

   </td>
  </tr>
</table>

<p align="center">🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳</p>

## 🎨 Dashboard Experience

The interface follows a modern SaaS design language built around the QR theme:

| Element | Experience |
| --- | --- |
| 🌊 **Pale-blue canvas** | Soft blue background with a large rounded dashboard panel |
| 🧭 **Slim icon sidebar** | Clean white navigation, just like a real SaaS product |
| 👋 **Greeting hero card** | “Hi, owner! What are we doing today?” with quick actions |
| 🤖 **Animated QR mascot** | Scan-line on login · QR blocks pop on dashboard · float & blink in messages |
| 🃏 **Colourful stat cards** | Items, messages, unread, and weekly activity at a glance |
| 🔔 **Notifications** | Latest finder messages beside the hero card |

<p align="center">🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳</p>

## 🧩 Pages at a Glance

| Page | Who | Purpose |
| --- | --- | --- |
| 🔐 `login.php` · `register.php` | Owner | Secure account access |
| 📊 `dashboard.php` | Owner | Stats, charts, notifications & item QR cards |
| ➕ `add_item.php` | Owner | Register an item & generate its QR code |
| 🖨️ `sticker.php` | Owner | Print the QR sticker |
| 📥 `inbox.php` | Owner | Read finder messages |
| 📱 `scan.php` | Finder | Public page opened by scanning |
| 🔔 `api/unread_count.php` | System | Live unread badge |

<p align="center">🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳</p>

## 🛠️ Technology

| Layer | Built With |
| --- | --- |
| 🎨 **Frontend** | HTML · CSS · JavaScript · Bootstrap Icons · Chart.js |
| ⚙️ **Backend** | PHP with PDO prepared statements |
| 🗄️ **Database** | MySQL — MySQL Query Browser / phpMyAdmin |
| 🔳 **QR Generation** | QR image API with unique per-item codes |
| 🖥️ **Local Server** | XAMPP — Apache + MySQL |
| 🖌️ **Design** | Pale-blue SaaS theme · animated QR mascot |

## 🗂️ Data Model

```text
users       →  id · name · email · password (hashed) · created_at
items       →  id · user_id · item_name · category · description · qr_code (unique)
messages    →  id · item_id · finder_name · finder_contact · message · is_read
```

One owner tags many items. Every item can receive many finder messages. The sticker carries only the unique `qr_code` — nothing personal.

<p align="center">🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳</p>

## 🚀 Getting Started

**1 · Clone the project**

```bash
git clone https://github.com/Subhashini-Anbalagan/qr_lost_tag.git
```

**2 · Place it in XAMPP**

```text
C:\xampp\htdocs\qr\qr_lost_tag
```

**3 · Start Apache and MySQL** from the XAMPP Control Panel.

**4 · Create the database** — run [`sql/database.sql`](sql/database.sql) in MySQL Query Browser or phpMyAdmin for a fresh setup. Update `config/db.php` if your MySQL settings differ from the XAMPP defaults.

**5 · Open the app**

```text
http://localhost/qr/qr_lost_tag/
```

Register, add your first item, and print its QR sticker. 🏷️

> [!IMPORTANT]
> **Scanning from a phone:** connect the PC and phone to the same Wi-Fi, find the PC IPv4 address with `ipconfig`, and open the dashboard through that address — for example `http://192.168.1.5/qr/qr_lost_tag/`. The site address is detected automatically, so QR codes printed from that page scan perfectly from any phone.

<p align="center">🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳</p>

## 📁 Project Structure

```text
qr_lost_tag/
├── api/          → live unread-count endpoint
├── assets/       → SaaS theme CSS, logo & favicon
├── config/       → database + automatic site address
├── docs/         → full project document (v4)
├── includes/     → auth, layout, logo & QR mascot
├── sql/          → database schema
├── *.php         → dashboard, scan, inbox, sticker & auth pages
└── README.md
```

📄 Complete setup steps, database design, and full source code: [Project Document v4](docs/QR_Lost_Tag_Project_Document_v4.docx)

## 🔐 Security

<p align="center">
  <img src="https://img.shields.io/badge/Passwords-Hashed-2563EB?style=for-the-badge" />
  <img src="https://img.shields.io/badge/SQL-Prepared_Statements-0EA5E9?style=for-the-badge" />
  <img src="https://img.shields.io/badge/Forms-CSRF_Protected-7C3AED?style=for-the-badge" />
  <img src="https://img.shields.io/badge/Owner_Contact-Never_Shown-16A34A?style=for-the-badge" />
</p>

Sessions use HttpOnly + SameSite cookies, output is escaped against XSS, QR generation retries on the rare code collision, and deletion requires a confirmed POST request. The bundled database settings are XAMPP development defaults — set a real password before any public deployment.

<p align="center">🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳 &nbsp;⬜&nbsp; 🔳</p>

## 👩‍💻 Developer

<table align="center">
  <tr>
    <td align="center">
      <b>A. Subhashini</b><br>
      🎓 M.Sc. Information Technology<br>
      🔗 <a href="https://github.com/Subhashini-Anbalagan">github.com/Subhashini-Anbalagan</a>
    </td>
  </tr>
</table>

<p align="center">
  <b>⭐ Tag it today, so it can find its way back tomorrow. 🏷️</b>
</p>

<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:2563EB,55:7FB2F0,100:C9D6EF&height=110&section=footer" width="100%" />
</p>
