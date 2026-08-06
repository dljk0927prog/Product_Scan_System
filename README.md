# 🏷️ Product Scan System

Scan a product barcode with your camera, a USB scanner, or manual entry — then look up name, category, price, and stock from MySQL. Built with PHP for XAMPP and shared hosting.

---

## ✨ Features

### 📷 Camera barcode scan
Start the live camera and point at a barcode. Supports common formats such as EAN-13, EAN-8, UPC, Code 128, Code 39, and QR (via html5-qrcode).

### ⌨️ Manual entry & USB scanner
Type or paste a barcode, or use a keyboard-wedge USB scanner (scan + Enter). Lookup runs through a JSON API without reloading the page.

### 🛒 Instant product card
When a match is found, the UI shows name, barcode, category, price, stock, status, and description. Sample demo barcodes are included after install.

### 🗂️ Admin product CRUD
Sign in to manage products: search, add, edit, delete, and set active/inactive. Admin APIs use prepared statements; page output is escaped for XSS safety.

### 🌐 Bilingual UI (中文 / English)
Switch language from the top bar. Scanner, admin, login, and the built-in User Manual follow the selected language.

### 📖 Built-in User Manual
Open `manual.php` for step-by-step usage notes in the current language.

---

## 🏗️ Tech Stack

| Category | Technology |
|---|---|
| 🖥️ Frontend | HTML5, CSS3, JavaScript, html5-qrcode |
| 🔙 Backend | PHP |
| 🗄️ Database | MySQL (required) |
| 🏠 Local Server | XAMPP (Apache + MySQL) |
| ☁️ Hosting | Shared hosting friendly (e.g. iFastNet) |

---

## 📁 Project Structure

```
Product_Scan_System/
├── index.php
├── install.php
├── login.php
├── logout.php
├── manual.php
├── admin/
│   └── products.php
├── api/
│   ├── lookup.php
│   └── products.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   ├── scanner.js
│   │   └── admin.js
│   └── screenshots/
├── config/
│   ├── app.php
│   └── database.php
├── includes/
│   ├── auth.php
│   ├── bootstrap.php
│   ├── helpers.php
│   └── i18n.php
├── lang/
│   ├── en.php
│   └── zh.php
├── scripts/
│   └── cli_install.php
├── sql/
│   └── schema.sql
└── README.md
```

---

## ⬇️ Download & Run on Localhost

1. Download this project from GitHub:  
   **[Code → Download ZIP](https://github.com/dljk0927prog/Product_Scan_System)**  
   or clone:
   ```bash
   git clone https://github.com/dljk0927prog/Product_Scan_System.git
   ```
2. Extract the ZIP (if downloaded), then rename the folder to `Product_Scan_System`.
3. Put the folder into XAMPP:
   ```
   C:\xampp\htdocs\Product_Scan_System\
   ```
4. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
5. Run the one-time installer in your browser:
   ```
   http://localhost/Product_Scan_System/install.php
   ```
   Then delete `install.php` (recommended for security).
6. Open the scanner:
   ```
   http://localhost/Product_Scan_System/
   ```

That’s it — you can start scanning right away.

> **Optional (shared hosting / phpMyAdmin):** create database `product_scan_system` in cPanel, select it, import `sql/schema.sql` (prefer tables + seed data; avoid relying on `CREATE DATABASE` on hosts that block it), then set `DB_*` in `config/database.php`.

**Default admin** (prefilled on the login page): `admin` / `admin123`  
Change defaults in `config/app.php` if needed.

---

## 🚀 How to Use the System

### 1) Scan or look up a product
1. Open the home page (`index.php`).
2. Click **Start camera** and point at a barcode, **or** type/paste a code and click **Lookup**.
3. A USB barcode scanner also works: focus the input field, scan, and press Enter if needed.
4. If the product exists, the result card shows details; if not, you get a clear “not found” status.

### 2) Try sample barcodes (after install)
| Barcode | Product |
|---|---|
| `1234567890128` | Demo Widget A |
| `8901030865563` | Sample Instant Noodles |
| `4902102072618` | Sample Green Tea |

### 3) Manage products (admin)
1. Open **Admin** → sign in with `admin` / `admin123`.
2. Search the product list, or click **Add** to create a new item (barcode, name, category, price, stock, status).
3. Edit or delete existing rows as needed, then test lookup again from the scanner page.

### 4) Language & manual
- Use the language switcher (中文 / English) in the top bar.
- Open **User Manual** (`manual.php`) for fuller on-screen help.

---

## 🖼️ Project Screenshots

| Scanner home | Product result |
|---|---|
| ![Scanner home](assets/screenshots/home.png) | ![Product result](assets/screenshots/result.png) |

| Admin products | Admin login |
|---|---|
| ![Admin products](assets/screenshots/admin.png) | ![Admin login](assets/screenshots/login.png) |

---

## 🎬 Demo Video

👉 **[Watch Demo Video](https://drive.google.com/file/d/1bOxV4VKkIp11tjNbQX1OwvLLYOCHhrQ_/view?usp=sharing)**

---

## 📺 Demo / Links

| Resource | Link |
|---|---|
| 🎬 Demo Video | [Watch](https://drive.google.com/file/d/1bOxV4VKkIp11tjNbQX1OwvLLYOCHhrQ_/view?usp=sharing) |
| 💻 Local (XAMPP) | `http://localhost/Product_Scan_System/` |
| 📦 GitHub Repository | [dljk0927prog/Product_Scan_System](https://github.com/dljk0927prog/Product_Scan_System) |

---

## ✅ Quick Test Plan

- [ ] Run `install.php`, then open the scanner home page
- [ ] Look up sample barcode `1234567890128` and confirm the product card
- [ ] Start camera (or use manual/USB input) and look up another sample code
- [ ] Log in as admin, add or edit a product, then look it up from the scanner
- [ ] Switch language 中文 ↔ English and open the User Manual

---

## 📄 License / Copyright

Copyright © 2026 Desmond Liew. All Rights Reserved.

---

⭐ If this project helps you, please star the repository!  
✨ Feel free to explore, fork, and improve it.
