# FamilyCare

### Family Medicine Management & Reminder System

FamilyCare is a web-based family medicine management system designed to help users organize and manage medicines for their family members. The system allows users to maintain family information, record medicines, schedule reminders, maintain medical records, and track whether medicines were taken or missed.

## Features

* 👤 **User Registration & Login**

  * Create a personal FamilyCare account
  * Secure password hashing
  * Login and logout functionality

* 👨‍👩‍👧‍👦 **Family Member Management**

  * Add family members
  * Edit and delete family member information
  * Associate medicines with specific family members

* 💊 **Medicine Management**

  * Add medicines
  * Record dosage and frequency
  * Set treatment start and end dates
  * Edit and delete medicines

* 🔔 **Medicine Reminders**

  * Create medicine reminders
  * Support daily, weekly, and monthly schedules
  * Automatic reminder checking
  * Reminder pop-up displaying the medicine and family member
  * Reminder alarm sound
  * "Taken" button to stop the alarm and record the medicine as taken

* 📋 **Medical Records**

  * Store and manage medical records for family members

* 📊 **Dashboard**

  * View registered family members
  * View total medicines and reminders
  * See today's scheduled reminders
  * Quick access to major features

* 📝 **Reminder Status Tracking**

  * Record medicines as **Taken**
  * Automatically mark reminders as **Missed** after the reminder window expires

## Technologies Used

### Frontend

* HTML5
* CSS3
* JavaScript
* Bootstrap 5.3.7
* Font Awesome 6.7.2

### Backend

* PHP

### Database

* MySQL
* MySQLi

### Development Tools

* Visual Studio Code
* XAMPP
* Apache
* phpMyAdmin
* Git
* GitHub

### Deployment

* InfinityFree

## Project Structure

```text
FamilyCare/
│
├── assets/
│   ├── css/
│   │   └── styles.css
│   ├── images/
│   ├── js/
│   │   ├── register.js
│   │   ├── reminder.js
│   │   └── script.js
│   └── sounds/
│       └── reminder.mp3
│
├── dashboard/
│   ├── dashboard.css
│   ├── index.php
│   ├── family.php
│   ├── medicines.php
│   ├── reminders.php
│   ├── medical_records.php
│   ├── take_reminder.php
│   └── ...
│
├── database/
│   └── familycare.sql
│
├── includes/
│   ├── auth.php
│   ├── db_connect.php
│   ├── footer.php
│   ├── header.php
│   └── navbar.php
│
├── index.php
├── login.php
├── register.php
├── logout.php
└── forget_password.php
```

## Database

FamilyCare uses a MySQL database to store and manage application data.

The database includes information related to:

* Users
* Family members
* Medicines
* Reminders
* Reminder logs
* Medical records

The database structure is available in:

```text
database/familycare.sql
```

## Running the Project Locally

### Requirements

* XAMPP
* PHP
* MySQL
* Web browser

### Setup

1. Install and start **XAMPP**.
2. Start **Apache** and **MySQL**.
3. Copy the project into:

```text
C:\xampp\htdocs\FamilyCare
```

4. Open **phpMyAdmin**.
5. Create a database named:

```text
familycare
```

6. Import:

```text
database/familycare.sql
```

7. Check the database configuration in:

```text
includes/db_connect.php
```

For a default XAMPP setup, the connection can use:

```text
Host: localhost
Username: root
Password: empty
Database: familycare
```

8. Open the project in a browser:

```text
http://localhost/FamilyCare/
```

## Reminder System

The reminder system checks scheduled medicines using PHP and JavaScript.

When a reminder becomes due:

1. PHP checks the reminder schedule and treatment period.
2. JavaScript periodically requests the reminder status.
3. A reminder pop-up displays the medicine name and family member.
4. The reminder sound starts when browser audio permission has been enabled.
5. The user can press **Taken** to stop the alarm.
6. The medicine is recorded as **Taken** in the database.
7. If the reminder is not taken within the defined reminder window, it is recorded as **Missed**.

> **Note:** Browser security restrictions may prevent automatic audio playback until the user has interacted with the website and enabled the reminder sound.

## Security

FamilyCare uses several basic security practices, including:

* Password hashing using PHP's `password_hash()`
* Session-based authentication
* Prepared statements for database operations
* User-specific database queries
* HTML output escaping with `htmlspecialchars()`

## Project Purpose

FamilyCare was developed as a **CSE university project** to demonstrate the practical use of frontend development, backend programming, database management, authentication, and interactive web functionality in a real-world healthcare-related application.

## Future Improvements

Possible future improvements include:

* Push notifications that work when the website is closed
* Mobile application support
* Email/SMS medicine reminders
* Doctor and prescription management
* Medicine stock tracking
* Advanced health reports
* Cloud deployment
* Progressive Web App (PWA) support

## Authors

**FamilyCare Project**

Developed as a university CSE project.

---

⭐ If you find this project useful, feel free to explore the source code and database structure.
