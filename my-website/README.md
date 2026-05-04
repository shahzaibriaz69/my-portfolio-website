# 🌐 My Portfolio Website — Setup Guide

## Files & Structure

```
my-website/
├── index.php       ← Main website (public)
├── admin.php       ← Admin panel (private)
├── config.php      ← Settings & database config
├── database.sqlite ← Auto-created on first run
└── uploads/        ← Project images go here
```

---

## ⚙️ Setup Instructions

### Step 1 — Upload to Server
Upload all files to your web hosting using FTP or File Manager.
Make sure your hosting supports **PHP 7.4+** and **SQLite**.

### Step 2 — Set Permissions
Give write permissions to these folders:
```
chmod 755 uploads/
chmod 755 .   (or the folder containing database.sqlite)
```

### Step 3 — Change Admin Password
Open `config.php` and change:
```php
define('ADMIN_PASS', 'admin123');  // ← Change this!
define('ADMIN_USER', 'admin');     // ← Change this too!
```

### Step 4 — Visit Your Site
- **Main website:** `https://yoursite.com/index.php`
- **Admin panel:**  `https://yoursite.com/admin.php`

---

## 🔐 Admin Login (Default)
| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `admin123` |

> ⚠️ **Change these immediately after first login!**

---

## ✨ How to Use

### Adding Services
1. Go to Admin Panel → Services
2. Fill in: Title, Icon (emoji), Price, Description
3. Click **Add Service**

### Adding Work / Projects
1. Go to Admin Panel → Work / Projects
2. Fill in: Title, Category, Description, Tags, Link
3. Upload a thumbnail image (optional)
4. Click **Add Project**

### Customizing Your Info
1. Go to Admin Panel → Site Settings
2. Update your name, bio, contact info, social links
3. Pick your accent color
4. Click **Save All Settings**

---

## 🛠 Requirements
- PHP 7.4 or higher
- SQLite extension (usually enabled by default)
- Web server (Apache / Nginx / LiteSpeed)

---

## 💡 Tips
- Use emoji as service icons: ⚡ 🎨 💻 📱 🚀 ✨ 🔥
- Keep project descriptions short and punchy
- Sort order: lower numbers appear first (0 = top)
- You can change the accent color from settings

---

Made with ❤️ using PHP + SQLite
