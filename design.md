# Student Note Sharing System

## Project Overview
The Student Note Sharing System is a web-based platform that allows students to upload, search, download, and manage academic notes and study materials. The system is designed for students in different departments and helps simplify note sharing within the university environment.

---
(no framework at all)
# Technologies Used

- HTML5
- CSS3
- JavaScript (Vanilla JS)
- PHP
- MySQL

---

# Main Features

## User Features
- User Registration & Login
- Upload Notes
- Edit/Delete Uploaded Notes
- Search Notes
- Download Notes
- Bookmark Notes
- Comment on Notes
- Profile Management

## Admin Features
- Manage Users
- Manage Notes
- Manage Departments
- Remove Inappropriate Content
- View Reports & Statistics

---

# Folder Structure

```txt
student-note-sharing/
│
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   ├── auth.css
│   │   ├── dashboard.css
│   │   └── responsive.css
│   │
│   ├── js/
│   │   ├── main.js
│   │   ├── search.js
│   │   ├── validation.js
│   │   └── ajax.js
│   │
│   ├── images/
│   │
│   └── uploads/
│       └── notes/
│
├── includes/
│   ├── config.php
│   ├── db.php
│   ├── session.php
│   ├── header.php
│   ├── navbar.php
│   ├── footer.php
│   └── functions.php
│
├── auth/
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   └── forgot-password.php
│
├── user/
│   ├── dashboard.php
│   ├── profile.php
│   ├── upload-note.php
│   ├── my-notes.php
│   ├── bookmarks.php
│   └── edit-note.php
│
├── admin/
│   ├── dashboard.php
│   ├── manage-users.php
│   ├── manage-notes.php
│   ├── manage-departments.php
│   └── reports.php
│
├── ajax/
│   ├── live-search.php
│   ├── bookmark-note.php
│   ├── delete-note.php
│   └── validate-email.php
│
├── database/
│   └── student_notes.sql
│
├── index.php
├── notes.php
├── single-note.php
├── search.php
├── about.php
└── contact.php
```

---

# Database Design

## 1. users Table

| Field | Type |
|---|---|
| id | INT |
| name | VARCHAR |
| email | VARCHAR |
| password | VARCHAR |
| role | VARCHAR |
| created_at | TIMESTAMP |

---

## 2. departments Table

| Field | Type |
|---|---|
| id | INT |
| department_name | VARCHAR |

---

## 3. notes Table

| Field | Type |
|---|---|
| id | INT |
| user_id | INT |
| department_id | INT |
| title | VARCHAR |
| description | TEXT |
| file_path | VARCHAR |
| download_count | INT |
| created_at | TIMESTAMP |

---

## 4. comments Table

| Field | Type |
|---|---|
| id | INT |
| user_id | INT |
| note_id | INT |
| comment | TEXT |
| created_at | TIMESTAMP |

---

## 5. bookmarks Table

| Field | Type |
|---|---|
| id | INT |
| user_id | INT |
| note_id | INT |

---

# Relationships

- One User can upload many Notes
- One Department can contain many Notes
- One Note can have many Comments
- One User can bookmark many Notes

---

# JavaScript Features

## AJAX Live Search
Users can search notes dynamically without refreshing the page.

### Flow
```txt
User Types
   ↓
fetch() Request
   ↓
PHP Searches Database
   ↓
Results Returned
   ↓
UI Updates Automatically
```

## Form Validation
- Email validation
- Password validation
- Empty field checking

---

# Security Features

- Password Hashing using `password_hash()`
- Prepared Statements using `mysqli` or `PDO`
- Input Sanitization
- File Upload Validation
- Session Authentication

---

# User Interface Design

## Home Page
- Hero Section
- Search Bar
- Latest Uploaded Notes
- Department Categories

## Dashboard
- Uploaded Notes Statistics
- Download Count
- Quick Actions

## Note Page
- Note Details
- Download Button
- Comments Section
- Bookmark Button

---

# Future Improvements

- Dark Mode
- Real-time Notifications
- PDF Preview
- Chat System
- Mobile App Version

---

# Conclusion

The Student Note Sharing System helps students easily share and access academic resources online. The project demonstrates frontend development, backend logic, database management, AJAX functionality, and web security using vanilla technologies.