<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=venom&color=0:DBEAFE,50:60A5FA,100:2563EB&height=240&section=header&text=QR%20Lost%20Tag&fontSize=64&fontColor=0B1F4B&fontAlignY=38&desc=Lost%20It%3F%20Scan%20It.%20Get%20It%20Back%20%E2%80%94%20Privately&descAlignY=62&descSize=18&descColor=1E3A8A" width="100%" />
</p>

<p align="center">
  <img src="https://readme-typing-svg.demolab.com?font=JetBrains+Mono&weight=600&size=20&duration=3000&pause=900&color=2563EB&center=true&vCenter=true&width=840&lines=Tag+every+item+with+a+unique+QR+code;Finder+scans+-+no+app+needed;Anonymous+message+straight+to+the+owner;No+phone+number.+No+email.+Just+reunited." alt="QR Lost Tag typing banner" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-0B1F4B?style=for-the-badge&logo=php&logoColor=93C5FD" />
  <img src="https://img.shields.io/badge/MySQL-0B1F4B?style=for-the-badge&logo=mysql&logoColor=38BDF8" />
  <img src="https://img.shields.io/badge/HTML5-0B1F4B?style=for-the-badge&logo=html5&logoColor=F97316" />
  <img src="https://img.shields.io/badge/CSS3-0B1F4B?style=for-the-badge&logo=css3&logoColor=60A5FA" />
  <img src="https://img.shields.io/badge/JavaScript-0B1F4B?style=for-the-badge&logo=javascript&logoColor=FACC15" />
  <img src="https://img.shields.io/badge/XAMPP-0B1F4B?style=for-the-badge&logo=xampp&logoColor=FB923C" />
  <img src="https://img.shields.io/badge/Privacy-100%25_Anonymous-2563EB?style=for-the-badge" />
</p>

<p align="center">
  <a href="#-about"><img src="https://img.shields.io/badge/About-2563EB?style=flat-square" /></a>
  <a href="#-features"><img src="https://img.shields.io/badge/Features-3B82F6?style=flat-square" /></a>
  <a href="#-how-it-works"><img src="https://img.shields.io/badge/How_It_Works-0EA5E9?style=flat-square" /></a>
  <a href="#-scan-states"><img src="https://img.shields.io/badge/Scan_States-0284C7?style=flat-square" /></a>
  <a href="#-tech-stack"><img src="https://img.shields.io/badge/Tech_Stack-0369A1?style=flat-square" /></a>
  <a href="#-getting-started"><img src="https://img.shields.io/badge/Getting_Started-1D4ED8?style=flat-square" /></a>
  <a href="#-developer"><img src="https://img.shields.io/badge/Developer-0B1F4B?style=flat-square" /></a>
</p>

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## 🏷️ About

**QR Lost Tag** is a smart lost-and-found web application that connects a finder to an item owner through a unique QR code — in real time, and completely anonymously. Register an item, print its QR sticker, and stick it on a bag, bottle, laptop, or set of keys. If it is ever lost, anyone who finds it scans the code, sends a message, and the owner receives it instantly in a modern SaaS-style inbox.

Built with a pale-blue SaaS dashboard, an animated QR mascot, and privacy at its core: the owner's phone number and email are **never** shown to the finder.

> [!TIP]
> The QR mascot, the dashboard, and every sticker in the app follow the same three states below.

<table align="center">
  <tr>
    <td align="center" width="220">🏷️<br><b>Tagged</b><br><sub>Item registered & protected</sub></td>
    <td align="center" width="220">📱<br><b>Scanned</b><br><sub>Finder reached the owner</sub></td>
    <td align="center" width="220">🎉<br><b>Reunited</b><br><sub>Item on its way home</sub></td>
  </tr>
</table>

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## ✨ Features

<table>
  <tr>
    <td width="50%" valign="top">

![Tag](https://img.shields.io/badge/TAG-2563EB?style=for-the-badge)

- 🔐 **Register & login** with hashed passwords
- 🎒 **Add items:** name, category, description
- 🔳 **Unique QR code** auto-generated per item
- 🖨️ **Printable QR sticker** for bags & bottles
- 🔗 **Copy-link** sharing in one tap

   </td>
   <td width="50%" valign="top">

![Scan](https://img.shields.io/badge/SCAN-0EA5E9?style=for-the-badge)

- 📷 **Phone-camera scanning** — no app needed
- 🌐 **Public scan page** for any finder
- 🙈 **Fully anonymous** — contact stays hidden
- ✉️ **Finder message form** with contact details
- 📱 **Mobile-friendly** small-screen layout

   </td>
  </tr>
  <tr>
    <td width="50%" valign="top">

![Manage](https://img.shields.io/badge/MANAGE-7C3AED?style=for-the-badge)

- 📊 **SaaS dashboard** with stat cards & charts
- 🔔 **Notifications column** + live unread badge
- 📥 **Inbox** with unread highlight & item filters
- 🔎 **Instant search** across items & messages
- 🗑️ **Safe delete** with confirmation

   </td>
   <td width="50%" valign="top">

![Delight](https://img.shields.io/badge/DELIGHT-EC4899?style=for-the-badge)

- 🎨 **Pale-blue SaaS theme**, white rounded cards
- 🤖 **Animated QR mascot** on every key page
- ✨ Scan-line login · blocks-pop dashboard · float & blink inbox
- ⚠️ **Localhost warning** before printing stickers
- 🌊 **Auto site-address** for Wi-Fi phone scanning

   </td>
  </tr>
</table>

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## 🔄 How It Works

```mermaid
flowchart LR
    A([🎒 Owner adds an item]):::owner --> B[🔳 Unique QR code<br/>generated]:::qr
    B --> C[🖨️ QR sticker printed<br/>& attached to item]:::qr
    C --> D([📱 Finder scans<br/>with phone camera]):::finder
    D --> E[🌐 Public scan page<br/>scan.php]:::ui
    E --> F[✉️ Anonymous message<br/>sent to owner]:::msg
    F --> G[(🗄️ MySQL<br/>messages table)]:::db
    G --> H[📥 Owner inbox<br/>live unread badge]:::ui
    H --> I([🎉 Item reunited<br/>with its owner]):::owner

    classDef owner fill:#DBEAFE,stroke:#2563EB,color:#0B1F4B,stroke-width:2px
    classDef qr fill:#EFF6FF,stroke:#60A5FA,color:#1E3A8A,stroke-width:2px
    classDef finder fill:#FEF3C7,stroke:#F59E0B,color:#78350F,stroke-width:2px
    classDef ui fill:#E0F2FE,stroke:#0EA5E9,color:#0C4A6E,stroke-width:2px
    classDef msg fill:#FCE7F3,stroke:#EC4899,color:#831843,stroke-width:2px
    classDef db fill:#DCFCE7,stroke:#16A34A,color:#14532D,stroke-width:2px
```

Every message is stored in MySQL the moment it is sent, so the owner's unread badge, inbox, and dashboard notifications update live — no refresh needed.

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## 🔳 Scan States

<p align="center">
  <img src="https://img.shields.io/badge/Owner-2563EB?style=flat-square" />
  <img src="https://img.shields.io/badge/Finder-0EA5E9?style=flat-square" />
  <img src="https://img.shields.io/badge/System-7C3AED?style=flat-square" />
</p>

<table>
  <tr>
    <th>🏷️ Owner Pages</th>
    <th>📱 Finder Page</th>
    <th>⚙️ System</th>
  </tr>
  <tr>
    <td valign="top">

![Dashboard](https://img.shields.io/badge/Dashboard-2563EB?style=flat-square)<br>
![Add Item](https://img.shields.io/badge/Add_Item-3B82F6?style=flat-square)<br>
![Sticker](https://img.shields.io/badge/Print_Sticker-60A5FA?style=flat-square)<br>
![Inbox](https://img.shields.io/badge/Inbox-7C3AED?style=flat-square)<br>
![Login](https://img.shields.io/badge/Login-0B1F4B?style=flat-square)

   </td>
   <td valign="top">

![Scan](https://img.shields.io/badge/Scan_Page-0EA5E9?style=flat-square)<br>
![Message](https://img.shields.io/badge/Send_Message-38BDF8?style=flat-square)<br>
![Anonymous](https://img.shields.io/badge/Anonymous-16A34A?style=flat-square)<br>
![No App](https://img.shields.io/badge/No_App_Needed-F59E0B?style=flat-square)

   </td>
   <td valign="top" align="center">
<br>
<b>Live</b><br>
unread badge<br>
<sub>api/unread_count.php</sub>
   </td>
  </tr>
</table>

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## 🛠️ Tech Stack

| Layer | Technologies |
|---|---|
| 🎨 **Frontend** | HTML · CSS (custom SaaS theme) · JavaScript · Bootstrap Icons · Chart.js |
| ⚙️ **Backend** | PHP with PDO prepared statements |
| 🗄️ **Database** | MySQL (MySQL Query Browser / phpMyAdmin) |
| 🔳 **QR Codes** | QR image API with unique per-item codes |
| 🖥️ **Local Server** | XAMPP (Apache + MySQL) |
| 🖌️ **Design** | Pale-blue SaaS dashboard · animated QR mascot |

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## 🗂️ Data Model

```text
users       → id, name, email, password (hashed), created_at
items       → id, user_id, item_name, category, description, qr_code (unique), created_at
messages    → id, item_id, finder_name, finder_contact, message, is_read, created_at
```

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## 🚀 Getting Started

**1. Clone the project**

```bash
git clone https://github.com/Subhashini-Anbalagan/qr_lost_tag.git
```

**2. Place it in XAMPP**

```text
C:\xampp\htdocs\qr\qr_lost_tag
```

**3. Start Apache and MySQL** from the XAMPP Control Panel.

**4. Create the database**

<details>
<summary>🗄️ Run the SQL file for a fresh setup</summary>

Run [`sql/database.sql`](sql/database.sql) in MySQL Query Browser or phpMyAdmin. If your MySQL database name, user, or password differs from the XAMPP defaults, update `config/db.php`.

</details>

> [!IMPORTANT]
> **Phone scanning:** connect the PC and phone to the same Wi-Fi, find the PC IPv4 address with `ipconfig`, and open the dashboard through that address — for example `http://192.168.1.5/qr/qr_lost_tag/`. The site address is detected automatically, so QR codes printed from that page scan perfectly from any phone.

**5. Open the app**

```text
http://localhost/qr/qr_lost_tag/
```

Register, add your first item, and print its QR sticker. 🏷️

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## 📁 Project Structure

```text
qr_lost_tag/
├── api/          → live unread-count endpoint
├── assets/       → SaaS theme CSS, logo & favicon
├── config/       → database + automatic site address
├── docs/         → full project document (v4)
├── includes/     → auth, SaaS layout & animated QR mascot
├── sql/          → database schema
├── *.php         → dashboard, scan, inbox, sticker & auth pages
└── README.md
```

📄 Complete setup steps, database design, and full source code: [Project Document v4](docs/QR_Lost_Tag_Project_Document_v4.docx)

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## 🔐 Quality & Security

<p>
  <img src="https://img.shields.io/badge/Passwords-Hashed-2563EB?style=for-the-badge" />
  <img src="https://img.shields.io/badge/SQL-Prepared_Statements-0EA5E9?style=for-the-badge" />
  <img src="https://img.shields.io/badge/Forms-CSRF_Protected-7C3AED?style=for-the-badge" />
  <img src="https://img.shields.io/badge/Owner_Contact-Never_Shown-16A34A?style=for-the-badge" />
</p>

Sessions use HttpOnly + SameSite cookies, output is escaped against XSS, QR generation retries on the rare code collision, and deletion requires a confirmed POST request. The bundled database settings are XAMPP development defaults — set a real password before any public deployment.

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:DBEAFE,50:60A5FA,100:2563EB&height=3" width="100%" />

## 👩‍💻 Developer

<table>
  <tr>
    <td>
      <b>A. Subhashini</b><br>
      🎓 M.Sc. Information Technology<br>
      🔗 <a href="https://github.com/Subhashini-Anbalagan">GitHub</a>
    </td>
  </tr>
</table>

<p align="center">
  <b>⭐ If QR Lost Tag can help bring a lost item home, give it a star! 🏷️</b>
</p>

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:2563EB,50:60A5FA,100:DBEAFE&height=120&section=footer" width="100%" />
