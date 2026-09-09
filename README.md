# 🎓 University Management System

A web-based academic management platform built with PHP and MySQL, designed to bring students, lecturers, and admins onto one secure, role-based system.

## 📖 About

This system was independently created to streamline everyday academic operations. Students can register, choose courses, and view their grades; lecturers manage coursework and grading; and admins handle records and generate reports — all through a secure, role-based, and user-friendly interface.

## ✨ Features

**Student Portal**
- 📝 Registration & login
- 📚 Course selection
- 📊 View grades

**Lecturer Portal**
- 📖 Manage coursework
- ✏️ Grade students

**Admin Portal**
- 🗂️ Manage academic records
- 📈 Generate reports
- 🔐 Role-based access control across the system

## 🛠️ Built With

- **PHP** — server-side logic
- **HTML / CSS** — front-end structure & styling
- **MySQL** — database

## 📁 Project Structure

```
University-Management-System/
├── admin/                    # Admin portal
├── authe/                     # Authentication logic
├── config/                    # Database configuration
├── images/                     # Site assets
├── lecturer/                    # Lecturer portal
├── student/                      # Student portal
├── index.php                      # Homepage
├── about.php                       # About page
├── contact.php                      # Contact page
└── management_db.sql                 # Database schema
```

## 🚀 Getting Started

1. Clone the repository
   ```bash
   git clone https://github.com/kaushikagayashini-blip/University-Management-System.git
   ```
2. Move the project folder into your WAMP/XAMPP `www` (or `htdocs`) directory
3. Start Apache & MySQL from your WAMP/XAMPP control panel
4. Import `management_db.sql` into phpMyAdmin
5. Update database credentials in `config/`
6. Open in your browser:
   ```
   http://localhost/University-Management-System/
   ```

## 👩‍💻 Author

**Kaushi Ambegoda**
- GitHub: [@kaushikagayashini-blip](https://github.com/kaushikagayashini-blip)
- LinkedIn: [Kaushi Ambegoda](https://linkedin.com/in/kaushiambegoda)
