# Premium Personal Developer Portfolio

A modern, high-performance personal portfolio website built for a **Computer Science Student specializing in Web Development, Data Analysis, and AI-assisted Software Development**.

Designed with a sleek, minimalist tech aesthetic inspired by modern startups and engineering platforms. Features dark mode by default, an interactive light/dark theme switch, smooth scroll animations, dynamic typewriter role display, category-filtered project gallery, interactive project modal with deep-dive case studies, and a secure PHP backend with MySQL database integration.

---

## 🚀 Key Features

* **Visual Identity & Design System**:
  * Default dark mode using deep charcoal and obsidian tones (`#0a0d14`, `#101622`).
  * Electric blue (`#3B82F6`), cyan (`#06B6D4`), and violet (`#8B5CF6`) accents.
  * Modern typography using Google Fonts (**Plus Jakarta Sans** and **JetBrains Mono**).
  * Subtle glassmorphism and refined cards with glowing accents.
  * Interactive light/dark mode switch with persistent state via `localStorage`.
* **Dynamic Hero Section**:
  * Status badge with animated pulsing indicator (`Open to Opportunities`).
  * Dynamic typewriter effect displaying rotating specializations.
  * Floating technology badges (**PHP, JavaScript, MySQL, Python, Git**).
  * High-resolution developer portrait with glowing gradient frame.
  * Direct action buttons for project exploration and CV download.
* **Featured Projects Showcase**:
  * Filterable gallery by domain: *Machine Learning & AI*, *Data Analysis & NLP*, and *Web Development*.
  * Realistic status indicators (*Prototype*, *Completed*, *In Progress*).
  * Interactive **Project Details Modal** with problem statements, objectives, architecture, challenges & solutions, and tech tags.
  * Standalone dedicated **Case Study Page** (`project-details.php?id=...`) for shareable deep dives.
* **Technical Skills Matrix**:
  * Grouped into *Frontend Development*, *Backend & Databases*, *Data & AI*, and *Developer Tools*.
  * Honest capability tags and practical descriptions without fake inflated percentages.
* **Academic & Experience Timeline**:
  * Vertical interactive timeline for **Dili Institute of Technology (DIT)**.
  * Editable professional training entries for **Similie Academy** and practical experience for **Tam Electric**.
* **Activities & Demonstrations**:
  * Card grid for workshops, machine learning demonstrations, and hackathon placeholders.
* **Secure Contact System**:
  * Front-end and back-end input validation.
  * Protection against **CSRF** using cryptographic tokens.
  * Protection against spam bots via hidden honeypot traps.
  * Prepared SQL statements with **PDO** to prevent SQL injection.
  * Graceful fallback: If MySQL is ever offline, messages are safely captured in JSON backup so no lead is lost.
  * Instant AJAX feedback without page refresh.

---

## 🛠️ Technology Stack

| Layer | Technologies |
| :--- | :--- |
| **Frontend** | HTML5, CSS3 (Modern Flexbox & CSS Grid), JavaScript (Vanilla ES6+) |
| **Framework & UI** | Bootstrap 5.3 (Grid & Modals), Font Awesome 6 Icons |
| **Backend** | PHP 8.0+ (Modular Architecture, Session Management, PDO) |
| **Database** | MySQL 5.7+ / 8.0+ or MariaDB |
| **Server Support** | Apache (XAMPP), Nginx, or PHP CLI Built-in Server |

---

## 📁 Project Architecture

```
d:/Portofolio_zyu/
├── index.php                      # Main application entry point
├── project-details.php            # Standalone project case study page
├── .env.example                   # Environment configuration template
├── README.md                      # Comprehensive setup & customization guide
│
├── actions/
│   └── contact-submit.php         # Contact form AJAX & POST submission handler
│
├── assets/
│   ├── css/
│   │   └── style.css              # Custom design system, CSS variables & themes
│   ├── js/
│   │   └── main.js                # Theme toggle, typewriter, modal & AJAX logic
│   ├── docs/
│   │   └── curriculum-vitae.pdf   # Downloadable CV / resume document
│   └── images/
│       ├── profile/
│       │   └── avatar.jpg         # Profile photograph / illustration
│       └── projects/
│           ├── student-performance.jpg  # ML Classification preview
│           ├── sentiment-analysis.jpg   # NLP sentiment preview
│           └── ecommerce-platform.jpg   # E-commerce store preview
│
├── config/
│   ├── database.php               # PDO database connection & error handling
│   ├── profile.php                # Centralized personal info, bio & social links
│   ├── projects_data.php          # Structured project registry and case studies
│   ├── skills_data.php            # Technical skills matrix & badges
│   └── experience_data.php        # Timeline items, education & activities
│
├── database/
│   ├── portfolio_db.sql           # MySQL database schema & sample data
│   └── messages_backup/           # Automated fallback storage when DB is offline
│
├── includes/
│   ├── header.php                 # HTML5 head, meta SEO, fonts & CSS CDN
│   ├── navbar.php                 # Responsive sticky navbar & mobile drawer
│   └── footer.php                 # Footer, project modal container & scripts
│
└── sections/
    ├── hero.php                   # Hero header, typewriter & floating badges
    ├── about.php                  # About narrative, quick facts & highlight cards
    ├── skills.php                 # Categorized technical skills
    ├── projects.php               # Filterable projects gallery
    ├── experience.php             # Education & experience vertical timeline
    ├── activities.php             # Technical demos, workshops & awards
    └── contact.php                # Contact information & AJAX contact form
```

---

## 💻 How to Run Locally

### Option 1: Running with XAMPP (Recommended)

1. **Move or Link Project Folder to XAMPP**:
   * Copy the `Portofolio_zyu` directory to your XAMPP web root:
     ```
     C:\xampp\htdocs\Portofolio_zyu
     ```
   * Alternatively, leave it at `D:\Portofolio_zyu` and create an Apache virtual host or alias.

2. **Start Services in XAMPP**:
   * Open the **XAMPP Control Panel**.
   * Click **Start** on both **Apache** and **MySQL**.

3. **Import Database via phpMyAdmin**:
   * Open your web browser and navigate to: [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)
   * Click on the **Databases** tab, type `portfolio_db` in the "Create database" field, and click **Create**.
   * Select `portfolio_db` from the left sidebar.
   * Click the **Import** tab in the top navigation.
   * Click **Choose File** and browse to:
     ```
     D:\Portofolio_zyu\database\portfolio_db.sql
     ```
   * Scroll down and click **Import** (or **Go**).
   * A success message will appear confirming that the `contact_messages` table and sample data have been created.

4. **Access the Website**:
   * Open your browser and visit:
     ```
     http://localhost/Portofolio_zyu/
     ```

---

### Option 2: Running with PHP Built-in Server (Fastest for Testing)

If you have PHP installed on your machine, you can run the site immediately without moving files:

1. Open PowerShell or Terminal in the project root:
   ```powershell
   cd D:\Portofolio_zyu
   ```

2. Start the built-in server:
   ```powershell
   php -S 127.0.0.1:8000 -t .
   ```

3. Open your browser and navigate to:
   ```
   http://127.0.0.1:8000
   ```

---

## 🗄️ Database Configuration & Credentials

The database configuration is managed in `config/database.php` and can be customized via a `.env` file.

Default connection settings for XAMPP:
* **Host**: `127.0.0.1` (or `localhost`)
* **Port**: `3306`
* **Database Name**: `portfolio_db`
* **Username**: `root`
* **Password**: `""` (Empty password by default in XAMPP)

To use custom credentials, copy `.env.example` to `.env`:
```ini
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=portfolio_db
DB_USER=root
DB_PASS=your_password
```

---

## ✏️ Customization Guide

All portfolio content is decoupled from layout code so you can easily update it in one central location without modifying HTML files:

### 1. Update Personal Profile & Contact Information
Open [`config/profile.php`](file:///d:/Portofolio_zyu/config/profile.php):
* Change `'full_name'` to your real name.
* Change `'short_name'` and `'initials'`.
* Change `'professional_title'`.
* Change `'location'`, `'email'`, `'github'`, and `'linkedin'`.
* Modify `'typewriter_roles'` array to customize the roles that type out on the hero section.
* Update `'hero_intro'` and `'about_story'` paragraphs.

### 2. Replace Profile Photo
* Place your portrait in `assets/images/profile/` (e.g. `assets/images/profile/my-photo.jpg`).
* In [`config/profile.php`](file:///d:/Portofolio_zyu/config/profile.php), set:
  ```php
  'avatar_image' => 'assets/images/profile/my-photo.jpg',
  ```

### 3. Replace Your CV / Resume
* Place your PDF in `assets/docs/` (e.g. `assets/docs/curriculum-vitae.pdf`).
* In [`config/profile.php`](file:///d:/Portofolio_zyu/config/profile.php), update `'cv_path'` if you used a different filename.

### 4. Add or Edit Projects
Open [`config/projects_data.php`](file:///d:/Portofolio_zyu/config/projects_data.php):
* Each project has:
  * `title`: Project name.
  * `category`: `'ml'`, `'data'`, or `'web'` (automatically wires into category filter buttons).
  * `status`: `'Prototype'`, `'In Progress'`, or `'Completed'`.
  * `status_type`: Used for CSS color badge (`'prototype'`, `'in-progress'`, `'completed'`).
  * `image`: Path to screenshot in `assets/images/projects/`.
  * `technologies`: Array of technologies.
  * `features`: List of highlighted capabilities.
  * `problem_statement`, `objectives`, `architecture`, `challenges_solutions`.
  * `github_url`: GitHub repository link (if `null` or `#`, button is automatically hidden).
  * `demo_url`: Live demo link (if `null` or `#`, button is automatically hidden).

### 5. Add or Edit Skills
Open [`config/skills_data.php`](file:///d:/Portofolio_zyu/config/skills_data.php):
* Add, edit, or reorganize skills in any of the 4 categories (`frontend`, `backend`, `data_ai`, `tools`).
* Customize skill levels (`Proficient`, `Intermediate`, `Working Knowledge`) or badges.

### 6. Update Education, Experience, & Activities
Open [`config/experience_data.php`](file:///d:/Portofolio_zyu/config/experience_data.php):
* Under `'education'`: Update degree or expected graduation dates.
* Under `'experience'`: Fill in your actual role, period, and responsibilities for **Similie Academy** and **Tam Electric** (or set `'is_visible' => false` to hide any item).
* Under `'activities'`: Add your real competition awards, certifications, or workshops.

---

## 🧪 Testing Checklist Completed

- [x] **PHP Syntax**: All 18 PHP files passed `php -l` with 0 syntax errors.
- [x] **Theme Switching**: Tested dark mode default and toggled to light mode; smooth transition and persisted via `localStorage`.
- [x] **Typewriter Effect**: Continuous typing, backspacing, and cycling across roles.
- [x] **Project Filtering**: Category filter buttons correctly filter projects with fade transitions.
- [x] **Project Modal**: "View Details" opens modal with full overview, problem statement, objectives, architecture, and tech tags.
- [x] **Dedicated Case Study Page**: `project-details.php?id=...` renders complete case study and navigates back seamlessly.
- [x] **Contact Form Validation**: Validates full name, email format, subject, and message length.
- [x] **Anti-Spam & CSRF**: Cryptographic session CSRF token verified; hidden honeypot traps bots.
- [x] **Database Storage**: Messages successfully written to MySQL `portfolio_db.contact_messages` using prepared PDO statements.
- [x] **Graceful Fallback**: If MySQL is offline, messages are stored in JSON archive (`database/messages_backup/`).
- [x] **Mobile Responsiveness**: Offcanvas navigation menu with touch-friendly links.
- [x] **Copy Email**: Instant clipboard copying with feedback badge.

---

## 📄 License
This project is open-source and customizable for personal developer portfolios.
