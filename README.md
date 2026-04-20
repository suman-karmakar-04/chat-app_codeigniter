# ChatApp — CodeIgniter 3 + MySQL + PHP

A fully-featured **real-time chat application** built with **CodeIgniter 3**, **MySQL**, and **PHP**, featuring a beautiful responsive dark-mode UI.

---

## ✨ Features

- 🔐 User Registration & Login (bcrypt passwords, avatar upload)
- 💬 Private 1-on-1 Messaging
- 👥 Group Chats (create, add members)
- 🔄 Real-time AJAX Polling (new messages every 2.5 seconds)
- 🟢 Online / Away / Offline status indicators
- 🔴 Unread message badges
- 📎 File & Image Attachments
- 😀 Emoji Picker
- 📱 Fully Responsive (mobile sidebar toggle)
- 🌑 Dark Mode UI with purple/cyan gradient accents

---

## 🚀 Quick Start

### Prerequisites
- **XAMPP** / **Laragon** / **WAMP** (Apache + MySQL + PHP 7.4+)
- **mod_rewrite** enabled in Apache

### Step 1 — Place Files
Copy the `chatApp` folder into your web root:
- XAMPP: `C:\xampp\htdocs\chatApp\`
- Laragon: `C:\laragon\www\chatApp\`

### Step 2 — Import Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **Import** → Select `database/chatapp.sql`
3. Click **Go**

### Step 3 — Configure Database (if needed)
Open `application/config/database.php` and update:
```php
'username' => 'root',   // your MySQL username
'password' => '',       // your MySQL password
'database' => 'chatapp',
```

### Step 4 — Enable Apache mod_rewrite
In `httpd.conf`, ensure:
```
LoadModule rewrite_module modules/mod_rewrite.so
AllowOverride All   # in the <Directory> block for htdocs
```

### Step 5 — Open the App
Visit: **http://localhost/chatApp**

---

## 👤 Demo Users

| Username | Password    |
|----------|-------------|
| alice    | password    |
| bob      | password    |
| carol    | password    |

> All demo passwords are hashed with bcrypt. The plaintext is simply `password`.

---

## 📁 Project Structure

```
chatApp/
├── application/
│   ├── config/
│   │   ├── config.php     ← base_url, session settings
│   │   ├── database.php   ← DB credentials
│   │   └── routes.php     ← URL routing
│   ├── controllers/
│   │   ├── Auth.php       ← Register, Login, Logout
│   │   ├── Chat.php       ← Main chat dashboard
│   │   └── Api.php        ← AJAX endpoints
│   ├── models/
│   │   ├── User_model.php
│   │   ├── Conversation_model.php
│   │   └── Message_model.php
│   └── views/
│       ├── auth/login.php
│       ├── auth/register.php
│       └── chat/index.php
├── assets/
│   ├── css/
│   │   ├── style.css      ← Global design system
│   │   ├── auth.css       ← Auth page styles
│   │   └── chat.css       ← Chat UI styles
│   ├── js/
│   │   └── chat.js        ← AJAX, polling, emoji, modals
│   ├── img/
│   │   └── default_avatar.svg
│   └── uploads/
│       ├── avatars/       ← User profile pictures
│       └── files/         ← Chat attachments
├── database/
│   └── chatapp.sql        ← Full schema + seed data
├── system/                ← CodeIgniter 3 core (untouched)
├── .htaccess              ← Clean URL routing
└── index.php              ← CI front controller
```

---

## 🔧 Troubleshooting

| Issue | Fix |
|-------|-----|
| "Your system folder path does not appear to be set correctly" | Make sure `chatApp` is in your web root |
| 404 on all pages | Enable `mod_rewrite` and `AllowOverride All` |
| Database error | Check `application/config/database.php` credentials |
| Session errors | Ensure `sys_get_temp_dir()` is writable, or set a custom `sess_save_path` |
| Images not showing | Check `assets/uploads/avatars/` exists and is writable |

---

## 📄 License
MIT — free for personal and commercial use.
