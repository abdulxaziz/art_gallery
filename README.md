<<<<<<< HEAD
# 🎨 Olivia Wilson — Art Gallery Website
### Full-Stack PHP + MySQL Painting Gallery

---

## 📁 Folder Structure

```
painting_website/
├── index.php             ← Home page (featured paintings)
├── gallery.php           ← Full gallery with category filters + search
├── login.php             ← Login & Register (tabbed)
├── upload.php            ← Upload paintings (admin only)
├── cart.php              ← Cart page + checkout form
├── cart_action.php       ← AJAX handler for add/remove cart
├── admin.php             ← Admin panel (manage paintings + messages)
├── contact.php           ← Contact form
├── logout.php            ← Destroys session, redirects home
│
├── includes/
│   ├── db.php            ← MySQL connection + table creation + seed data
│   ├── auth.php          ← Session helpers (isLoggedIn, isAdmin, etc.)
│   ├── header.php        ← Shared nav header (included in all pages)
│   └── footer.php        ← Shared footer (included in all pages)
│
├── css/
│   └── style.css         ← Full responsive stylesheet (warm beige theme)
│
├── js/
│   └── main.js           ← Cart AJAX, toast, filters, form validation
│
└── uploads/              ← Uploaded painting images (auto-created)
```

---

## ⚙️ Setup Instructions

### Requirements
- PHP 7.4+ (or 8.x)
- MySQL 5.7+ (or MariaDB)
- Apache/Nginx with mod_rewrite (XAMPP / WAMP / LAMP / MAMP)

### Steps

1. **Copy the `painting_website/` folder** into your web server root:
   - XAMPP: `C:/xampp/htdocs/painting_website/`
   - WAMP:  `C:/wamp/www/painting_website/`
   - Linux: `/var/www/html/painting_website/`

2. **Configure database** in `includes/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');    // your MySQL username
   define('DB_PASS', '');        // your MySQL password
   define('DB_NAME', 'painting_db');
   ```

3. **Open in browser:**
   ```
   http://localhost/painting_website/
   ```

4. **Database setup is automatic!**
   - `db.php` creates the database and all tables on first run
   - Sample paintings and a default admin account are inserted automatically

---

## 🔐 Default Login

| Role  | Username | Password  |
|-------|----------|-----------|
| Admin | `admin`  | `admin123` |

You can register new user accounts from the Login page.

---

## 🗄️ Database Tables

### `users`
| Column     | Type          | Description             |
|------------|---------------|-------------------------|
| id         | INT PK AI     | User ID                 |
| username   | VARCHAR(50)   | Unique username         |
| email      | VARCHAR(100)  | Unique email            |
| password   | VARCHAR(255)  | MD5 hash                |
| role       | ENUM          | 'admin' or 'user'       |
| created_at | TIMESTAMP     | Registration time       |

### `paintings`
| Column      | Type          | Description             |
|-------------|---------------|-------------------------|
| id          | INT PK AI     | Painting ID             |
| title       | VARCHAR(150)  | Painting title          |
| description | TEXT          | Optional description    |
| image       | VARCHAR(255)  | Path to uploaded image  |
| price       | DECIMAL(10,2) | Price in USD            |
| artist      | VARCHAR(100)  | Artist name             |
| category    | VARCHAR(50)   | Category/genre          |
| created_at  | TIMESTAMP     | Upload time             |

### `cart`
| Column      | Type      | Description              |
|-------------|-----------|--------------------------|
| id          | INT PK AI | Cart item ID             |
| user_id     | INT FK    | References users.id      |
| painting_id | INT FK    | References paintings.id  |
| quantity    | INT       | Quantity (default 1)     |
| added_at    | TIMESTAMP | When added               |

### `contact_messages`
| Column  | Type         | Description         |
|---------|--------------|---------------------|
| id      | INT PK AI    | Message ID          |
| name    | VARCHAR(100) | Sender name         |
| email   | VARCHAR(100) | Sender email        |
| phone   | VARCHAR(20)  | Optional phone      |
| message | TEXT         | Message content     |
| sent_at | TIMESTAMP    | When sent           |

---

## ✨ Features

- 🏠 **Home Page** — Hero banner + featured paintings
- 🖼️ **Gallery** — All paintings, category filter, search
- 🛒 **Cart** — AJAX add/remove, checkout form
- 🔐 **Login/Register** — Tabbed form, MD5 auth, sessions
- 📤 **Upload** — Admin-only, image file upload with preview
- 🛡️ **Admin Panel** — Stats, manage/delete paintings, view messages
- 📬 **Contact** — Form sends to database, admin can view
- 📱 **Responsive** — Mobile-friendly with hamburger menu
- 🔔 **Toast notifications** — Smooth add-to-cart feedback

---

## 📝 Notes for Students

- Passwords use **MD5** hashing (simple, for learning — use bcrypt in production)
- Sessions handle authentication state
- AJAX calls go to `cart_action.php` and return JSON
- All SQL uses `real_escape_string()` for basic injection prevention
- Images stored in `uploads/` folder with timestamped filenames
=======
# ART-_GALLERY
>>>>>>> 29c64b7ff30a7e81861237d934c2985990406a50
