# NoteHub — Student Note Sharing System

NoteHub is a full-stack, web-based platform built for students to upload, discover, search, and download academic notes and study materials. It is designed to be fast, responsive, and easy to use, featuring a modern dark-themed glassmorphism UI.

The project is built entirely from scratch using **Vanilla PHP, MySQL, HTML5, CSS3, and JavaScript** — without the use of any external frameworks or libraries.

---

## 🚀 Features

### For Students
* **Authentication:** Secure registration and login using PHP `password_hash()`.
* **Note Management:** Upload notes in various formats (PDF, DOCX, PPTX, Images) with an enforced size limit (10MB). Users can also edit or delete their uploaded notes.
* **Browse & Search:** Browse notes by department, sort by newest/oldest/downloads, or use the **Live AJAX Search** to find notes instantly without page reloads.
* **Interactivity:** Bookmark favorite notes for quick access, and leave comments on notes to discuss study materials.
* **Dashboard:** Personal dashboard tracking total uploads, total downloads received, and bookmarked notes.

### For Administrators
* **Admin Dashboard:** High-level analytics, including total users, notes, comments, and downloads.
* **Manage Users:** View all registered users and remove accounts if necessary.
* **Manage Notes:** Delete inappropriate or low-quality notes. (Automatically cleans up the physical uploaded files).
* **Manage Departments:** Create, view, and delete academic departments.
* **Reports:** View top-downloaded notes, most active users, and a dynamic bar chart of notes-per-department.

---

## 🛠️ Technology Stack

* **Frontend:** HTML5, CSS3 (Vanilla, CSS Custom Properties, Grid/Flexbox), JavaScript (Fetch API for AJAX, DOM manipulation).
* **Backend:** PHP 8.x
* **Database:** MySQL (using PDO for secure, prepared statements).

---

## 📂 Project Structure

```text
student-note-sharing/
├── admin/                  # Admin panel (dashboard, manage users, notes, etc.)
├── ajax/                   # Backend endpoints for Fetch API (live-search, bookmarks, etc.)
├── assets/                 # Static files
│   ├── css/                # Custom CSS files (style, auth, dashboard, responsive)
│   ├── js/                 # Vanilla JS (main, search, validation, ajax)
│   └── uploads/notes/      # Directory where user notes are stored
├── auth/                   # Authentication logic (login, register, logout)
├── database/               # Contains the database schema & seed data (student_notes.sql)
├── includes/               # Reusable PHP components (config, db connection, session guards, functions, header/footer)
├── user/                   # Student dashboard and note management (upload, edit, my-notes)
├── index.php               # Landing page with hero section and statistics
├── notes.php               # Browse and filter all notes
├── single-note.php         # Note details, download link, and comments
├── search.php              # Full search page
└── README.md               # Project documentation
```

---

## ⚙️ Installation & Setup

1. **Clone or Download the Repository:**
   Place the project folder (`Student-note-sharing`) into your local server environment (e.g., `C:\wamp64\www\` for WAMP, or `htdocs` for XAMPP).

2. **Database Setup:**
   * Open your MySQL management tool (e.g., phpMyAdmin).
   * Create a new database named `student_notes` (or simply import the SQL file, which will create the DB automatically).
   * Import the SQL schema located at `database/student_notes.sql`.
   * *Note: The SQL file includes seed data (sample departments, an admin user, and a student user).*

3. **Configure the Application:**
   * Open `includes/config.php`.
   * Update the database credentials (`DB_USER`, `DB_PASS`) if they differ from your local environment defaults.
   * *Note: The application dynamically adapts its `BASE_URL` whether you run it via WAMP or the PHP built-in server.*

4. **Run the Application:**
   * **Option A (WAMP/XAMPP):** Open your browser and navigate to `http://localhost/Student-note-sharing/`.
   * **Option B (PHP Built-in Server):** Open your terminal inside the project directory and run:
   
     ```bash
     php -S localhost:8000
     ```
     Then, open your browser and navigate to `http://localhost:8000/`.

---

## 🔐 Default Seed Accounts

If you imported the `student_notes.sql` file, you can log in using the following test accounts:

**Admin User:**
* **Email:** `admin@university.edu`
* **Password:** `admin123`

**Student User:**
* **Email:** `abebe@university.edu`
* **Password:** `student123`

---

## 🛡️ Security Measures

* **SQL Injection Prevention:** Uses PHP Data Objects (PDO) with prepared statements for all database queries.
* **XSS Protection:** Output is sanitized using `htmlspecialchars()` via a custom `sanitize()` function.
* **Password Protection:** User passwords are securely hashed using PHP's native `password_hash()` and verified with `password_verify()`.
* **File Upload Validation:** Validates MIME types (using `finfo`), file extensions, and file sizes before allowing uploads. Uploaded files are renamed using `uniqid()` to prevent file overwrites.
* **Access Control:** Includes session guards (`requireLogin()`, `requireAdmin()`) to protect private user pages and the administrative dashboard.
